<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil dan riwayat pesanan pengguna.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $orders = Order::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profile.show', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    /**
     * Memperbarui alamat pengiriman dan nomor telepon pengguna.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->update([
            'address' => $validated['address'] ?? $user->address,
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        return back()->with('success', 'Data profil dan alamat pengiriman berhasil diperbarui.');
    }
}

