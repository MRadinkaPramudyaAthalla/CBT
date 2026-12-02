<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockMaliciousBotsMiddleware
{
    /**
     * Known malicious scanner bot signatures and attack tools.
     *
     * @var list<string>
     */
    private const MALICIOUS_USER_AGENTS = [
        'sqlmap',
        'nikto',
        'dirbuster',
        'gobuster',
        'wpscan',
        'acunetix',
        'havij',
        'nmap',
        'masscan',
        'burpcollaborator',
        'nessus',
        'metasploit',
        'arachni',
        'netsparker',
        'zaproxy',
        'openvas',
        'censys',
        'shodan',
    ];

    /**
     * Cek request masuk dan blokir scanner otomatis atau bot berbahaya.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = strtolower($request->userAgent() ?? '');

        // 1. Detect malicious scanners
        foreach (self::MALICIOUS_USER_AGENTS as $bot) {
            if (str_contains($userAgent, $bot)) {
                SecurityAuditLog::record(
                    $request->user()?->id,
                    'bot_scanner_blocked',
                    $request,
                    ['matched_bot' => $bot, 'raw_agent' => $userAgent]
                );

                return response()->json([
                    'error' => 'Akses ditolak: Scanner keamanan otomatis tidak diizinkan.',
                    'status' => 403,
                ], 403);
            }
        }

        // 2. Reject abnormally long query strings (Buffer overflow / DoS probe defense)
        if (strlen($request->getQueryString() ?? '') > 2048) {
            SecurityAuditLog::record(
                $request->user()?->id,
                'oversized_request_blocked',
                $request,
                ['query_length' => strlen($request->getQueryString() ?? '')]
            );

            return response()->json([
                'error' => 'Akses ditolak: Parameter permintaan melebihi batas aman.',
                'status' => 414,
            ], 414);
        }

        return $next($request);
    }
}
