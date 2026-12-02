<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleSession
{
    /**
     * Pastikan user yang login hanya aktif di satu sesi.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user      = Auth::user();
            $sessionId = $request->session()->getId();

            if ($user->current_session_id && $user->current_session_id !== $sessionId) {
                SecurityAuditLog::record(
                    $user->id,
                    'concurrent_session_terminated',
                    $request,
                    ['message' => 'Akun dikeluarkan otomatis karena sudah login di perangkat lain.']
                );

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Akun Anda sudah login di perangkat lain. Anda telah dikeluarkan demi keamanan.');
            }
        }

        return $next($request);
    }
}

