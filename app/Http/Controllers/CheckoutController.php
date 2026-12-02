<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman form checkout dan metode pembayaran.
     */
    public function show(): View|RedirectResponse
    {
        $user = Auth::user();

        if (empty($user->address) || empty($user->phone)) {
            return redirect()->route('profile.show')
                ->with('warning', 'Silakan lengapi alamat pengiriman dan nomor telepon pada profil Anda terlebih dahulu.');
        }

        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('info', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = $items->sum(function (CartItem $item): float {
            return (float) ($item->product ? $item->product->price * $item->quantity : 0);
        });

        $formattedSubtotal = 'Rp ' . number_format($subtotal, 0, ',', '.');

        return view('checkout.show', compact('user', 'items', 'subtotal', 'formattedSubtotal'));
    }

    /**
     * Memproses checkout dan menyimpan pesanan ke database secara atomik.
     */
    public function process(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'pickup_method' => ['required', 'in:pickup_school,delivery'],
            'shipping_address' => ['required_if:pickup_method,delivery', 'nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:qris,midtrans,cod'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($user, $validated): Order {
            $cartItems = CartItem::with('product')
                ->where('user_id', $user->id)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Keranjang belanja kosong.');
            }

            [$totalAmount, $itemsToCreate] = $this->prepareOrderItems($cartItems);
            $order = $this->createOrderRecord($user, $validated, $totalAmount);
            $this->persistOrderItemsAndLogs($order, $itemsToCreate, $user->id);

            CartItem::where('user_id', $user->id)->delete();
            $this->syncMissingProfileContact($user, $validated);

            return $order;
        });

        return redirect()->route('checkout.success', $order)
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    /**
     * Menampilkan halaman instruksi pembayaran dan struk pesanan.
     */
    public function success(Order $order, MidtransService $midtrans): View
    {
        $this->authorizeOrderAccess($order);

        $order->load('items.product');

        // kode unik sebagai isi QRCode (ilustrasi QRIS)
        $code = 'ORD-' . $order->id . '-' . Auth::id() . '-' . time();
        $qrCodeData = $code;

        $snapToken = null;
        if ($order->status === 'pending' && $order->payment_method !== 'cod') {
            $snapToken = $midtrans->getSnapToken($order);
        }

        $clientKey = config('midtrans.client_key');
        $snapScriptUrl = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';

        return view('checkout.success', compact('order', 'code', 'qrCodeData', 'snapToken', 'clientKey', 'snapScriptUrl'));
    }

    /**
     * Konfirmasi pembayaran dan ubah status pesanan menjadi lunas (paid).
     */
    public function confirmPayment(Order $order): RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        if ($order->status === 'paid' || $order->status === 'completed') {
            return back()->with('info', 'Pesanan ini sudah dibayar sebelumnya.');
        }

        $order->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('checkout.success', $order)
            ->with('success', 'Pembayaran berhasil diverifikasi! Pesanan Anda siap diproses/diambil di Gedung Wikrama.');
    }

    /**
     * Mengubah metode pembayaran untuk pesanan yang masih pending.
     */
    public function changePaymentMethod(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrderAccess($order);

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,midtrans,cod'],
        ]);

        if ($order->status !== 'pending') {
            return back()->with('info', 'Pesanan ini sudah tidak dalam status menunggu pembayaran.');
        }

        $newMethod = $validated['payment_method'];

        $order->update([
            'payment_method' => $newMethod,
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $pesan = $newMethod === 'cod'
            ? 'Metode pembayaran diubah menjadi Bayar Tunai di Kasir Koperasi.'
            : 'Metode pembayaran diubah menjadi QRIS.';

        return back()->with('success', $pesan);
    }

    /**
     * Mengunci stok produk, validasi ketersediaan, dan hitung total pesanan.
     *
     * @param  Collection<int, CartItem>  $cartItems
     * @return array{0: float, 1: array<int, array{product: Product, quantity: int, size: ?string, price: mixed, subtotal: float}>}
     */
    private function prepareOrderItems(Collection $cartItems): array
    {
        $totalAmount = 0.0;
        $itemsToCreate = [];
        $products = Product::whereIn('id', $cartItems->pluck('product_id')->unique())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($cartItems->groupBy('product_id') as $productId => $productItems) {
            $product = $products->get((int) $productId);

            if (! $product) {
                throw new \Exception('Salah satu produk di keranjang sudah tidak tersedia.');
            }

            $quantityForProduct = $productItems->sum('quantity');

            if ($product->stock < $quantityForProduct) {
                throw new \Exception("Stok untuk produk '{$product->name}' tidak mencukupi (tersisa {$product->stock}).");
            }
        }

        foreach ($cartItems as $cart) {
            $product = $products->get($cart->product_id);

            if ($product->hasSizeOptions() && ! in_array($cart->size, Product::SIZE_OPTIONS, true)) {
                throw new \Exception("Ukuran untuk produk '{$product->name}' tidak valid.");
            }

            if (! $product->hasSizeOptions() && $cart->size !== '') {
                throw new \Exception("Produk '{$product->name}' tidak mendukung pilihan ukuran.");
            }

            $itemSubtotal = (float) ($product->price * $cart->quantity);
            $totalAmount += $itemSubtotal;

            $itemsToCreate[] = [
                'product' => $product,
                'quantity' => $cart->quantity,
                'size' => $cart->size !== '' ? $cart->size : null,
                'price' => $product->price,
                'subtotal' => $itemSubtotal,
            ];
        }

        return [$totalAmount, $itemsToCreate];
    }

    /**
     * Menyimpan record pesanan utama ke tabel orders.
     *
     * @param  array<string, mixed>  $validated
     */
    private function createOrderRecord(User $user, array $validated, float $totalAmount): Order
    {
        $shippingAddress = ($validated['pickup_method'] === 'pickup_school')
            ? 'Koperasi SMK Wikrama Bogor (Gedung Wikrama)'
            : ($validated['shipping_address'] ?? $user->address);

        return Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $user->id,
            'total_amount' => $totalAmount,
            'pickup_method' => $validated['pickup_method'],
            'recipient_name' => $validated['recipient_name'],
            'recipient_phone' => $validated['recipient_phone'],
            'shipping_address' => $shippingAddress,
            'notes' => $validated['notes'] ?? null,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
            'paid_at' => null,
        ]);
    }

    /**
     * Menyimpan detail item pesanan dan mencatat mutasi stok keluar.
     *
     * @param  array<int, array{product: Product, quantity: int, size: ?string, price: mixed, subtotal: float}>  $itemsToCreate
     */
    private function persistOrderItemsAndLogs(Order $order, array $itemsToCreate, int $userId): void
    {
        foreach ($itemsToCreate as $itemData) {
            $prod = $itemData['product'];
            $qty = $itemData['quantity'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $prod->id,
                'product_name' => $prod->name,
                'size' => $itemData['size'],
                'price' => $itemData['price'],
                'quantity' => $qty,
                'subtotal' => $itemData['subtotal'],
            ]);

            // Stok produk otomatis dikurangi oleh database trigger (trg_reduce_product_stock_after_order) saat OrderItem dibuat
            $stockAfter = (int) $prod->fresh()->stock;

            StockLog::create([
                'product_id' => $prod->id,
                'type' => 'out_order',
                'quantity_changed' => -$qty,
                'stock_after' => $stockAfter,
                'notes' => "Pesanan #{$order->order_number}",
                'user_id' => $userId,
            ]);
        }
    }

    /**
     * Melengkapi data kontak profil user apabila masih kosong.
     *
     * @param  array<string, mixed>  $validated
     */
    private function syncMissingProfileContact(User $user, array $validated): void
    {
        $updates = [];

        if (! empty($validated['recipient_phone']) && empty($user->phone)) {
            $updates['phone'] = $validated['recipient_phone'];
        }

        if (! empty($validated['shipping_address']) && empty($user->address)) {
            $updates['address'] = $validated['shipping_address'];
        }

        if ($updates !== []) {
            $user->update($updates);
        }
    }

    /**
     * Memastikan hanya pemilik pesanan atau admin yang dapat mengakses pesanan.
     */
    private function authorizeOrderAccess(Order $order): void
    {
        abort_if($order->user_id !== Auth::id() && Auth::user()?->role !== 'admin', 403);
    }
}
