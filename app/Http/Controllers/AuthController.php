<?php

namespace App\Http\Controllers;

use App\Models\SecurityAuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('shop.index');
        }

        return view('auth.login');
    }

    /**
     * Process customer login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            SecurityAuditLog::record(
                $user?->id,
                'login_failed',
                $request,
                ['attempted_email' => $credentials['email']]
            );

            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        if (! $user->is_active) {
            return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi admin.']);
        }

        $this->establishAuthenticatedSession($request, $user, $request->boolean('remember'), 'login_success', ['role' => $user->role]);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('shop.index'));
    }

    /**
     * Show customer registration page (Matching Figma "Daftar").
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('shop.index');
        }

        return view('auth.register');
    }

    /**
     * Process customer registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(6)],
            'phone' => ['nullable', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['current_session_id' => $request->session()->getId()]);

        SecurityAuditLog::record($user->id, 'customer_registered', $request);

        return redirect()->route('shop.index')->with('success', 'Selamat datang di WikramaShop! Pendaftaran Anda berhasil.');
    }

    /**
     * Show Admin Login page (Matching Figma "Login Admin").
     */
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin_login');
    }

    /**
     * Process Admin Login.
     */
    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->where('role', 'admin')->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            SecurityAuditLog::record(
                $user?->id,
                'admin_login_failed',
                $request,
                ['attempted_email' => $credentials['email']]
            );

            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Kredensial administrator tidak valid.',
            ]);
        }

        $this->establishAuthenticatedSession($request, $user, $request->boolean('remember'), 'admin_login_success');

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            SecurityAuditLog::record($user->id, 'logout', $request);
            $user->update(['current_session_id' => null]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.index')->with('success', 'Anda telah keluar dari WikramaShop.');
    }

    /**
     * Memulai sesi login, meregenerasi session ID (single-session), dan mencatat audit log.
     *
     * @param  array<string, mixed>  $auditDetails
     */
    private function establishAuthenticatedSession(
        Request $request,
        User $user,
        bool $remember,
        string $auditEvent,
        array $auditDetails = []
    ): void {
        Auth::login($user, $remember);
        $request->session()->regenerate();
        $user->update(['current_session_id' => $request->session()->getId()]);

        SecurityAuditLog::record($user->id, $auditEvent, $request, $auditDetails);
    }
}
