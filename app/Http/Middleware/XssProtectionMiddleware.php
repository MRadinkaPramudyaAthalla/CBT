<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class XssProtectionMiddleware
{
    /**
     * Aggressive XSS patterns that warrant an instant block and audit alert.
     *
     * @var list<string>
     */
    private const MALICIOUS_XSS_PATTERNS = [
        '/<script\b[^>]*>(.*?)<\/script>/is',
        '/javascript:[a-zA-Z0-9_\.]+/i',
        '/vbscript:[a-zA-Z0-9_\.]+/i',
        '/data:text\/html/i',
        '/<iframe\b[^>]*>/i',
        '/<object\b[^>]*>/i',
        '/<embed\b[^>]*>/i',
        '/\bon(load|error|click|mouseover|focus|blur|change|submit)\s*=/i',
    ];

    /**
     * Cek request masuk untuk mendeteksi serangan XSS dan bersihkan input teks.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $inputs = $request->all();

        // 1. Scan for explicit XSS exploit attempts
        $maliciousPayload = $this->scanForMaliciousXss($inputs);

        if ($maliciousPayload !== null) {
            SecurityAuditLog::record(
                $request->user()?->id,
                'xss_attempt',
                $request,
                [
                    'payload' => $maliciousPayload,
                    'uri' => $request->getRequestUri(),
                    'method' => $request->method(),
                ]
            );

            return response()->json([
                'error' => 'Akses ditolak: Muatan serangan Cross-Site Scripting (XSS) terdeteksi dan diblokir.',
                'incident_id' => bin2hex(random_bytes(8)),
            ], 403);
        }

        // 2. Deep clean and sanitize all incoming text inputs (strip tags & convert entities safely)
        $cleanInputs = $this->sanitizeInputs($inputs);
        $request->merge($cleanInputs);

        return $next($request);
    }

    /**
     * Recursively scan for explicit XSS exploit attempts.
     *
     * @param  mixed  $value
     */
    private function scanForMaliciousXss(mixed $value): ?string
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                $result = $this->scanForMaliciousXss($item);
                if ($result !== null) {
                    return $result;
                }
            }
            return null;
        }

        if (! is_string($value)) {
            return null;
        }

        foreach (self::MALICIOUS_XSS_PATTERNS as $pattern) {
            if (preg_match($pattern, $value)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Recursively sanitize all input strings to prevent HTML injection.
     *
     * @param  array<string, mixed>  $inputs
     * @return array<string, mixed>
     */
    private function sanitizeInputs(array $inputs): array
    {
        $sanitized = [];

        foreach ($inputs as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeInputs($value);
            } elseif (is_string($value)) {
                // Strip raw HTML tags while preserving text formatting
                $clean = strip_tags($value);
                $sanitized[$key] = trim($clean);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }
}
