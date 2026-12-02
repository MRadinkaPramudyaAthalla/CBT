<?php

namespace App\Providers;

use App\Models\SecurityAuditLog;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
    }

    /**
     * Configure enterprise-grade rate limiters for anti-DDoS, anti-brute force, and anti-carding.
     */
    private function configureRateLimiting(): void
    {
        // 1. Global DDoS / Traffic Flood Protection (120 req/minute per IP)
        RateLimiter::for('global', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip())->response(function (Request $request, array $headers) {
                SecurityAuditLog::record(
                    $request->user()?->id,
                    'ddos_rate_limit_exceeded',
                    $request,
                    ['limit' => 120, 'window' => '1 minute']
                );

                return response()->json([
                    'error' => 'Terlalu banyak permintaan (Rate limit terlampaui). Sistem mendeteksi potensi banjir lalu lintas (DDoS). Silakan tunggu sebentar.',
                    'retry_after' => $headers['Retry-After'] ?? 60,
                ], 429, $headers);
            });
        });

        // 2. Strict Authentication Rate Limiter (5 attempts per minute per IP + email)
        RateLimiter::for('login', function (Request $request) {
            $key = 'login:' . $request->ip() . '|' . strtolower((string) $request->input('email', ''));

            return Limit::perMinute(5)->by($key)->response(function (Request $request, array $headers) {
                SecurityAuditLog::record(
                    null,
                    'brute_force_blocked',
                    $request,
                    ['email' => $request->input('email')]
                );

                return back()->withInput()->with('error', 'Terlalu banyak percobaan login gagal. Demi keamanan, akun ditangguhkan sementara selama 1 menit.');
            });
        });

        // 3. Checkout & Payment Flood Limiter (10 orders per minute per IP / User)
        RateLimiter::for('checkout', function (Request $request) {
            $userKey = (string) ($request->user()?->id ?? $request->ip());

            return Limit::perMinute(10)->by($userKey)->response(function (Request $request, array $headers) {
                SecurityAuditLog::record(
                    $request->user()?->id,
                    'checkout_flood_blocked',
                    $request,
                    ['user_key' => $userKey]
                );

                return back()->with('error', 'Terlalu banyak permintaan transaksi dalam waktu singkat. Silakan tunggu 1 menit sebelum mencoba kembali.');
            });
        });

        // 4. Cart Operations Limiter (40 ops per minute)
        RateLimiter::for('cart', function (Request $request) {
            return Limit::perMinute(40)->by($request->ip());
        });
    }
}
