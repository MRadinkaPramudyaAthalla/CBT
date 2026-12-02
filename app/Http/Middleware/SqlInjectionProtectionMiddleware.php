<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SqlInjectionProtectionMiddleware
{
    /**
     * Regular expression patterns targeting common and advanced SQL Injection vectors.
     *
     * @var list<string>
     */
    private const SQLI_PATTERNS = [
        '/\b(union\s+all\s+select|union\s+select)\b/i',
        '/\b(select\s+.*\s+from\s+.*\bwhere\b)/i',
        '/\b(insert\s+into\s+.*\s+values)/i',
        '/\b(drop\s+(table|database|view|index|trigger|procedure))\b/i',
        '/\b(alter\s+table\b)/i',
        '/\b(truncate\s+table\b)/i',
        '/\b(delete\s+from\b)/i',
        '/\b(sleep\s*\(\s*\d+\s*\)|benchmark\s*\(\s*\d+\s*,|pg_sleep\s*\(\s*\d+\s*\))/i',
        '/\b(waitfor\s+delay\s+[\'\"])/i',
        '/\b(load_file\s*\(|into\s+(outfile|dumpfile))\b/i',
        '/\b(or|and)\s+[\'\"`]?\d+[\'\"`]?\s*=\s*[\'\"`]?\d+[\'\"`]?/i',
        '/\b(or|and)\s+[\'\"][a-zA-Z0-9_\-]+[\'\"]\s*=\s*[\'\"][a-zA-Z0-9_\-]+[\'\"]/i',
        '/\bexec(\s+|\+)+(s|x)p\w+/i',
        '/--\s*$/m',
        '/\/\*!.*?\*\//s',
    ];

    /**
     * Cek parameter request masuk untuk mendeteksi pola SQL Injection.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Collect all inputs to inspect: query string, post data, and route segments
        $inputs = array_merge(
            $request->query(),
            $request->all(),
            $request->route()?->parameters() ?? []
        );

        $detectedPayload = $this->scanForSqlInjection($inputs);

        if ($detectedPayload !== null) {
            SecurityAuditLog::record(
                $request->user()?->id,
                'sqli_attempt',
                $request,
                [
                    'payload' => $detectedPayload,
                    'uri' => $request->getRequestUri(),
                    'method' => $request->method(),
                ]
            );

            return response()->json([
                'error' => 'Akses ditolak: Aktivitas serangan SQL Injection terdeteksi dan diblokir oleh WAF WikramaShop.',
                'incident_id' => bin2hex(random_bytes(8)),
            ], 403);
        }

        return $next($request);
    }

    /**
     * Recursively scan an array or string value for SQL injection patterns.
     *
     * @param  mixed  $value
     */
    private function scanForSqlInjection(mixed $value): ?string
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                $result = $this->scanForSqlInjection($item);
                if ($result !== null) {
                    return $result;
                }
            }
            return null;
        }

        if (! is_string($value)) {
            return null;
        }

        foreach (self::SQLI_PATTERNS as $pattern) {
            if (preg_match($pattern, $value)) {
                return $value;
            }
        }

        return null;
    }
}
