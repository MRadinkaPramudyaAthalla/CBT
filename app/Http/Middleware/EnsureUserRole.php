<?php

namespace App\Http\Middleware;

use App\Models\SecurityAuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Cek apakah user yang login punya role yang dibutuhkan.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu!');
        }

        if (empty($roles)) {
            return $next($request);
        }

        $user = Auth::user();

        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        SecurityAuditLog::record(
            $user->id,
            'unauthorized_admin_access',
            $request,
            ['required_roles' => $roles, 'user_role' => $user->role]
        );

        abort(403, 'Anda tidak memiliki izin akses.');
    }
}
