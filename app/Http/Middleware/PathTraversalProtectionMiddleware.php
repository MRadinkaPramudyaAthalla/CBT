<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PathTraversalProtectionMiddleware
{
    /**
     * Pola regex untuk mendeteksi directory traversal.
     *
     * @var list<string>
     */
    private const TRAVERSAL_PATTERNS = [
        '/\.\.[\/\\\\]/',
        '/%2e%2e[\/\\\\]/i',
        '/%252e%252e[\/\\\\]/i',
        '/\.\.%2f/i',
        '/\.\.%5c/i',
        '/[\/\\\\]etc[\/\\\\](passwd|shadow|hosts)/i',
        '/[\/\\\\]windows[\/\\\\](win\.ini|system32)/i',
    ];

    /**
     * Cek request masuk dan blokir upaya directory traversal / LFI.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $uri = urldecode($request->getRequestUri());
        $inputs = $request->all();

        // 1. Check Request URI
        foreach (self::TRAVERSAL_PATTERNS as $pattern) {
            if (preg_match($pattern, $uri)) {
                SecurityAuditLog::record(
                    $request->user()?->id,
                    'path_traversal_attempt',
                    $request,
                    ['uri' => $uri]
                );

                return response()->json([
                    'error' => 'Akses ditolak: Upaya Path Traversal terdeteksi.',
                ], 403);
            }
        }

        // 2. Check input values
        $detected = $this->scanInputs($inputs);
        if ($detected !== null) {
            SecurityAuditLog::record(
                $request->user()?->id,
                'path_traversal_attempt',
                $request,
                ['payload' => $detected]
            );

            return response()->json([
                'error' => 'Akses ditolak: Upaya Path Traversal terdeteksi.',
            ], 403);
        }

        return $next($request);
    }

    /**
     * Recursively scan inputs for directory traversal.
     *
     * @param  mixed  $value
     */
    private function scanInputs(mixed $value): ?string
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                $res = $this->scanInputs($item);
                if ($res !== null) {
                    return $res;
                }
            }
            return null;
        }

        if (! is_string($value)) {
            return null;
        }

        foreach (self::TRAVERSAL_PATTERNS as $pattern) {
            if (preg_match($pattern, $value)) {
                return $value;
            }
        }

        return null;
    }
}
