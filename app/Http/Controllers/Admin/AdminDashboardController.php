<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SecurityAuditLog;
use App\Models\StockLog;
use App\Services\Security\FileUploadSecurityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class AdminDashboardController extends Controller
{
    public function __construct(
        public FileUploadSecurityService $fileSecurityService
    ) {}

    /**
     * Menampilkan dashboard inventaris, pesanan, dan log keamanan admin.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalStock = (int) Product::sum('stock');
        $activeOrdersCount = Order::whereIn('status', ['pending', 'paid', 'confirmed'])->count();
        $pickupProgressCount = Order::where('status', 'ready_for_pickup')->count();

        $categories = Category::all();
        $products = Product::with('category')->latest()->get();

        // Orders table (Pengambilan Barang)
        $orders = Order::with(['user', 'items.product'])->latest()->take(15)->get();

        // Stock logs table (Riwayat Stok)
        $stockLogs = StockLog::with(['product', 'user'])->latest('id')->take(15)->get();

        // Security logs (WAF Audit Trail)
        $securityLogs = SecurityAuditLog::with('user')->latest('id')->take(10)->get();

        return view('admin.inventory', compact(
            'totalProducts',
            'totalStock',
            'activeOrdersCount',
            'pickupProgressCount',
            'categories',
            'products',
            'orders',
            'stockLogs',
            'securityLogs'
        ));
    }

    /**
     * Menyimpan produk baru beserta pemindaian keamanan file gambar.
     */
    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_file' => [
                'nullable',
                'file',
                'image',
                'mimes:jpeg,png,jpg,webp', // Disallow svg, html, php, exe
                'max:2048', // Max 2MB
            ],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $imagePath = null;

        // Secure file scanning & storage
        if ($request->hasFile('image_file')) {
            try {
                $imagePath = $this->fileSecurityService->scanAndStore(
                    $request->file('image_file'),
                    'products',
                    $request
                );
            } catch (RuntimeException $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        } elseif (! empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_active' => true,
        ]);

        // Record stock log
        StockLog::create([
            'product_id' => $product->id,
            'type' => 'initial',
            'quantity_changed' => (int) $validated['stock'],
            'stock_after' => (int) $validated['stock'],
            'notes' => 'Stok awal produk baru',
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', "Produk '{$product->name}' berhasil ditambahkan ke inventaris!");
    }

    /**
     * Memperbarui status pesanan (progres pengambilan barang).
     */
    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:paid,ready_for_pickup,completed,cancelled'],
        ]);

        $targetStatus = $validated['status'];

        if ($targetStatus === 'ready_for_pickup' && $order->status !== 'paid') {
            return back()->with('error', 'Pesanan harus berstatus Paid sebelum dapat disiapkan untuk pickup.');
        }

        if ($targetStatus === 'completed' && ! in_array($order->status, ['paid', 'ready_for_pickup'], true)) {
            return back()->with('error', 'Pesanan harus dibayar (Paid) terlebih dahulu sebelum ditandai selesai.');
        }

        $order->update(['status' => $targetStatus]);

        return back()->with('success', "Status pesanan #{$order->order_number} berhasil diperbarui.");
    }

    /**
     * Menyesuaikan jumlah stok produk secara manual.
     */
    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $change = (int) $validated['amount'];
        $newStock = max(0, $product->stock + $change);

        $product->update(['stock' => $newStock]);

        StockLog::create([
            'product_id' => $product->id,
            'type' => $change >= 0 ? 'in' : 'adjustment',
            'quantity_changed' => $change,
            'stock_after' => $newStock,
            'notes' => $validated['notes'] ?? 'Penyesuaian stok manual oleh admin',
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', "Stok {$product->name} berhasil diperbarui menjadi {$newStock}.");
    }
}

