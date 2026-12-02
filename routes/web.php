<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Public Catalog / Home routes protected by Global Anti-DDoS Rate Limiter
Route::middleware('throttle:global')->group(function (): void {
    Route::get('/', [ShopController::class, 'index'])->name('shop.index');
    Route::get('/katalog', [ShopController::class, 'index'])->name('shop.catalog');
    Route::get('/produk/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
});

// Authentication routes (Guest) with anti-brute-force rate limiting (max 5 / min)
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:login');

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->middleware('throttle:login');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Customer routes with Single-Active-Session & Anti-Hijacking guard
Route::middleware(['auth', 'single.session'])->group(function (): void {
    // Shopping Cart with anti-flood limiter (Matching Figma "Keranjang")
    Route::prefix('keranjang')->name('cart.')->middleware('throttle:cart')->group(function (): void {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/{product}', [CartController::class, 'add'])->name('add');
        Route::patch('/{item}', [CartController::class, 'update'])->name('update');
        Route::delete('/{item}', [CartController::class, 'remove'])->name('remove');
    });

    // Checkout & Payment (Alur Simpel & Rapi seperti mini-gramedia)
    Route::prefix('pembayaran')->name('checkout.')->group(function (): void {
        Route::get('/', [CheckoutController::class, 'show'])->name('show');
        Route::post('/', [CheckoutController::class, 'process'])->name('process');
        Route::get('/{order}/berhasil', [CheckoutController::class, 'success'])->name('success');
        Route::post('/{order}/konfirmasi', [CheckoutController::class, 'confirmPayment'])->name('confirm_payment');
        Route::patch('/{order}/ubah-metode', [CheckoutController::class, 'changePaymentMethod'])->name('change_method');
    });

    // User Profile & Address (Matching Figma "Radinka")
    Route::prefix('profil')->name('profile.')->group(function (): void {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::post('/', [ProfileController::class, 'update'])->name('update');
    });
});

// Midtrans Webhook Callback (Public webhook from payment gateway)
Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle'])->name('midtrans.callback');

// Admin Inventaris & Order Management (Matching Figma "Inventaris")
Route::middleware(['auth', 'single.session', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/inventaris', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/produk', [AdminDashboardController::class, 'storeProduct'])->name('products.store');
    Route::patch('/pesanan/{order}', [AdminDashboardController::class, 'updateOrderStatus'])->name('orders.status');
    Route::post('/produk/{product}/stok', [AdminDashboardController::class, 'updateStock'])->name('products.stock');
});
