<?php

use App\Http\Middleware\BlockMaliciousBotsMiddleware;
use App\Http\Middleware\EnsureSingleSession;
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\PathTraversalProtectionMiddleware;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Http\Middleware\SqlInjectionProtectionMiddleware;
use App\Http\Middleware\XssProtectionMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Global Web Application Firewall (WAF) Middleware Pipeline
        $middleware->append(BlockMaliciousBotsMiddleware::class);
        $middleware->append(SecurityHeadersMiddleware::class);
        $middleware->append(PathTraversalProtectionMiddleware::class);
        $middleware->append(SqlInjectionProtectionMiddleware::class);
        $middleware->append(XssProtectionMiddleware::class);

        $middleware->validateCsrfTokens(except: [
            'midtrans/callback',
        ]);

        $middleware->alias([
            'role' => EnsureUserRole::class,
            'single.session' => EnsureSingleSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
