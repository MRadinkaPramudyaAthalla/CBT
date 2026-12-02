<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Menampilkan daftar isi keranjang belanja user.
     */
    public function index(): View
    {
        $items = CartItem::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $items->sum(function (CartItem $item): float {
            return (float) ($item->product ? $item->product->price * $item->quantity : 0);
        });

        $formattedTotal = 'Rp ' . number_format($subtotal, 0, ',', '.');

        return view('cart.index', compact('items', 'subtotal', 'formattedTotal'));
    }

    /**
     * Menambahkan produk ke keranjang belanja.
     */
    public function add(Request $request, Product $product): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'size' => $product->hasSizeOptions()
                ? ['required', 'string', 'in:' . implode(',', Product::SIZE_OPTIONS)]
                : ['prohibited'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $size = $validated['size'] ?? '';

        $quantityInCart = CartItem::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if ($product->stock < $quantityInCart + $quantity) {
            return back()->with('warning', 'Maaf, stok produk tersisa ' . $product->stock . ' buah.');
        }

        $cart = $user->getOrCreateCart();

        $cartItem = CartItem::firstOrNew([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'size' => $size,
        ]);

        $newQty = $cartItem->exists ? $cartItem->quantity + $quantity : $quantity;

        $cartItem->cart_id = $cart->cart_id;
        $cartItem->quantity = $newQty;
        $cartItem->save();

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.show');
        }

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang belanja!");
    }

    /**
     * Mengubah jumlah item di keranjang.
     */
    public function update(Request $request, CartItem $item): RedirectResponse
    {
        // Pastikan user hanya bisa mengubah item keranjang miliknya sendiri
        abort_if($item->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'action' => ['required', 'string', 'in:inc,dec,set'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = $item->product;
        $quantityInOtherSizes = CartItem::where('user_id', $item->user_id)
            ->where('product_id', $product->id)
            ->where('id', '!=', $item->id)
            ->sum('quantity');
        $maximumQuantity = max(0, $product->stock - $quantityInOtherSizes);

        if ($validated['action'] === 'inc') {
            if ($item->quantity + 1 > $maximumQuantity) {
                return back()->with('warning', 'Stok produk tidak mencukupi.');
            }
            $item->increment('quantity');
        } elseif ($validated['action'] === 'dec') {
            if ($item->quantity > 1) {
                $item->decrement('quantity');
            } else {
                $item->delete();
            }
        } elseif ($validated['action'] === 'set' && isset($validated['quantity'])) {
            if ($maximumQuantity < 1 || $validated['quantity'] > $maximumQuantity) {
                return back()->with('warning', 'Jumlah melebihi stok gabungan yang tersedia (' . $product->stock . ').');
            }

            $item->update(['quantity' => $validated['quantity']]);
        }

        return back()->with('success', 'Keranjang belanja diperbarui.');
    }

    /**
     * Menghapus item dari keranjang.
     */
    public function remove(CartItem $item): RedirectResponse
    {
        abort_if($item->user_id !== Auth::id(), 403);

        $item->delete();

        return back()->with('success', 'Item telah dihapus dari keranjang.');
    }
}

