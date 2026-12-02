@extends('layouts.app', ['title' => 'Profil & Riwayat Belanja - ' . $user->name])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- USER MEMBER CARD (3D TILT) -->
    <div class="bg-[#f8fafc] dark:bg-[#171a21] text-slate-900 dark:text-zinc-100 rounded-xl p-6 sm:p-8 shadow-xs relative overflow-hidden border border-slate-200 dark:border-slate-800">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 rounded-2xl bg-[#3b5978] text-white flex items-center justify-center text-2xl font-heading font-black shadow-md shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-2xl sm:text-3xl font-heading font-black tracking-tight text-slate-900 dark:text-zinc-100">{{ $user->name }}</h1>
                        <span class="badge badge-sm rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#3b5978]/15 dark:bg-[#3b5978]/30 text-[#2b4159] dark:text-sky-300 border-[#3b5978]/25 dark:border-sky-800 py-2.5 px-3">
                            {{ $user->role === 'admin' ? 'Pengurus Koperasi' : 'Anggota Koperasi Siswa' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-zinc-400 font-medium">{{ $user->email }}</p>
                    <div class="text-[11px] text-[#2b4159] dark:text-sky-300 tabular-nums pt-1">
                        ID Anggota: WKR-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }} • SMK Wikrama Bogor
                    </div>
                </div>
            </div>

            <div class="flex sm:flex-col items-center sm:items-end justify-between border-t sm:border-t-0 pt-4 sm:pt-0 border-slate-200 dark:border-zinc-800 gap-1">
                <div class="text-left sm:text-right">
                    <div class="text-[10px] uppercase font-bold text-slate-500 dark:text-zinc-400">Total Pesanan</div>
                    <div class="text-2xl font-bold tabular-nums text-slate-900 dark:text-zinc-100">{{ $orders->count() }}</div>
                </div>
                <span class="text-[11px] text-slate-500 dark:text-zinc-400">Status: <span class="text-emerald-700 dark:text-emerald-400 font-bold">Aktif</span></span>
            </div>
        </div>
    </div>

    <!-- PROFILE GRID: ADDRESS & PHONE -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Card 1: Alamat Pengiriman -->
        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800 mb-4">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-slate-50 dark:bg-zinc-900 text-emerald-700 dark:text-emerald-400 border border-slate-200 dark:border-zinc-800 flex items-center justify-center">
                            <i data-lucide="map-pin" aria-hidden="true" class="w-3.5 h-3.5"></i>
                        </span>
                        <span>Alamat Pengiriman Rumah</span>
                    </h2>
                    <span class="text-[10px] text-slate-500 dark:text-zinc-400 font-medium">Khusus Pengiriman Ekspedisi</span>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="address" class="block text-xs font-bold text-slate-900 dark:text-zinc-100 mb-1.5">
                            Alamat / Kota / Kecamatan Tujuan:
                        </label>
                        <textarea id="address" name="address" rows="3" required
                            class="w-full py-2.5 px-3.5 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none text-slate-900 dark:text-zinc-100 font-medium leading-relaxed"
                            placeholder="Tuliskan nama jalan, no rumah, RT/RW, kelurahan, kecamatan...">{{ old('address', $user->address) }}</textarea>
                        <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1 block">Alamat ini dipakai saat memilih opsi "Kirim ke Alamat Rumah".</span>
                    </div>

                    <button type="submit" class="framer-btn btn btn-sm h-10 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 shadow-xs">
                        Simpan Alamat Pengiriman
                    </button>
                </form>
            </div>
        </div>

        <!-- Card 2: No. Handphone -->
        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-xs flex flex-col justify-between space-y-4">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800 mb-4">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-slate-50 dark:bg-zinc-900 text-emerald-700 dark:text-emerald-400 border border-slate-200 dark:border-zinc-800 flex items-center justify-center">
                            <i data-lucide="phone" aria-hidden="true" class="w-3.5 h-3.5"></i>
                        </span>
                        <span>No. WhatsApp & Notifikasi</span>
                    </h2>
                    <span class="text-[10px] text-slate-500 dark:text-zinc-400 font-medium">Konfirmasi Pengambilan</span>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-900 dark:text-zinc-100 mb-1.5">
                            Nomor Handphone / WhatsApp Aktif:
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                            class="w-full py-2.5 px-3.5 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none text-slate-900 dark:text-zinc-100 font-medium"
                            placeholder="Contoh: 081234567890">
                        <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1 block">Petugas koperasi akan mengabari melalui nomor ini saat seragam atau barang siap diambil.</span>
                    </div>

                    <button type="submit" class="framer-btn btn btn-sm h-10 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 shadow-xs">
                        Simpan Nomor Handphone
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- ORDERS & PROGRESS TRACKER -->
    <div class="space-y-6 pt-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-xl font-heading font-black text-slate-900 dark:text-zinc-100 tracking-tight">Status Pengambilan & Riwayat Pesanan</h2>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Pantau progres penyiapan seragam dan jadwal ambil di Koperasi SMK Wikrama.</p>
            </div>
            <span class="badge text-xs font-bold text-slate-900 dark:text-zinc-100 bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200 dark:border-slate-800 rounded-full px-3 py-3 self-start sm:self-auto">
                {{ $orders->count() }} Transaksi
            </span>
        </div>

        @forelse($orders as $ord)
            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-zinc-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="tabular-nums font-bold text-emerald-700 dark:text-emerald-400 text-sm sm:text-base">{{ $ord->order_number }}</span>
                            <span class="text-slate-300 dark:text-zinc-600">•</span>
                            <span class="text-xs text-slate-500 dark:text-zinc-400">{{ $ord->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="text-[11px] text-slate-500 dark:text-zinc-400 mt-0.5">
                            Metode: <strong class="text-slate-900 dark:text-zinc-100">{{ $ord->pickup_method === 'pickup_school' ? 'Ambil di Koperasi Sekolah' : 'Kirim ke Rumah' }}</strong>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start sm:self-auto flex-wrap">
                        @if($ord->status === 'ready_for_pickup')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 dark:bg-emerald-950/80 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                SIAP DIAMBIL DI KOPERASI
                            </span>
                        @elseif($ord->status === 'confirmed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-950/60 text-slate-900 dark:text-zinc-100">
                                SEDANG DISIAPKAN PETUGAS
                            </span>
                        @elseif($ord->status === 'completed')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 text-slate-500 dark:text-zinc-400">
                                <i data-lucide="check" aria-hidden="true" class="w-3.5 h-3.5 text-emerald-600"></i>
                                <span>SELESAI / SUDAH DIAMBIL</span>
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-50 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 border border-slate-200 dark:border-zinc-800">
                                {{ strtoupper($ord->status) }}
                            </span>
                        @endif

                        <a href="https://wa.me/6281234567890?text=Halo%20Koperasi%20Wikrama%2C%20saya%20ingin%20konfirmasi%20pesanan%20saya%20%23{{ $ord->order_number }}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn btn-xs rounded-full border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:bg-slate-100 dark:hover:bg-zinc-800 text-[11px] font-semibold text-emerald-800 dark:text-emerald-400 gap-1">
                            <i data-lucide="message-circle" aria-hidden="true" class="w-3 h-3"></i>
                            <span>Chat CS</span>
                        </a>
                    </div>
                </div>

                <!-- 4-STEP TRACKER -->
                <div class="py-2">
                    <div class="grid grid-cols-4 gap-2 text-center text-xs">
                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full bg-[#3b5978] text-white font-bold flex items-center justify-center mx-auto text-xs shadow-xs">
                                <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                            </div>
                            <div class="font-bold text-slate-900 dark:text-zinc-100 text-[11px]">Pesanan Masuk</div>
                            <div class="text-[10px] text-slate-500 dark:text-zinc-400">Pembayaran Sah</div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full {{ in_array($ord->status, ['confirmed', 'ready_for_pickup', 'completed']) ? 'bg-[#3b5978] text-white' : 'bg-slate-100 dark:bg-[#1f242d] text-slate-500 dark:text-zinc-400 border border-slate-200 dark:border-slate-700' }} font-bold flex items-center justify-center mx-auto text-xs">
                                2
                            </div>
                            <div class="font-bold text-slate-900 dark:text-zinc-100 text-[11px]">Disiapkan</div>
                            <div class="text-[10px] text-slate-500 dark:text-zinc-400">Packing Seragam</div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full {{ in_array($ord->status, ['ready_for_pickup', 'completed']) ? 'bg-emerald-600 text-white ring-4 ring-emerald-100 dark:ring-emerald-950' : 'bg-slate-50 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 border border-slate-200 dark:border-zinc-800' }} font-bold flex items-center justify-center mx-auto text-xs">
                                3
                            </div>
                            <div class="font-bold text-slate-900 dark:text-zinc-100 text-[11px]">Siap Diambil</div>
                            <div class="text-[10px] text-slate-500 dark:text-zinc-400">Gedung Wikrama</div>
                        </div>

                        <div class="space-y-1.5">
                            <div class="w-8 h-8 rounded-full {{ $ord->status === 'completed' ? 'bg-[#3b5978] text-white' : 'bg-slate-100 dark:bg-[#1f242d] text-slate-500 dark:text-zinc-400 border border-slate-200 dark:border-slate-700' }} font-bold flex items-center justify-center mx-auto text-xs">
                                4
                            </div>
                            <div class="font-bold text-slate-900 dark:text-zinc-100 text-[11px]">Selesai</div>
                            <div class="text-[10px] text-slate-500 dark:text-zinc-400">Barang Diterima</div>
                        </div>
                    </div>
                </div>

                <!-- Breakdown -->
                <div class="bg-slate-50 dark:bg-zinc-900/70 rounded-2xl p-4 border border-slate-200 dark:border-zinc-800 space-y-2 text-xs">
                    @foreach($ord->items as $it)
                        <div class="flex items-center justify-between">
                            <div class="font-medium text-slate-900 dark:text-zinc-100">
                                • {{ $it->product_name }}{{ $it->size ? ' · Ukuran ' . $it->size : '' }} <span class="text-slate-500 dark:text-zinc-400 tabular-nums">({{ $it->quantity }}x)</span>
                            </div>
                            <div class="font-bold tabular-nums text-slate-900 dark:text-zinc-100">
                                Rp {{ number_format($it->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                    <div class="pt-2 border-t border-slate-200 dark:border-zinc-800 flex items-center justify-between font-bold">
                        <span class="text-slate-500 dark:text-zinc-400">Total Pembayaran:</span>
                        <span class="text-slate-900 dark:text-zinc-100 tabular-nums text-sm">{{ $ord->formatted_total }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-12 text-center text-xs text-slate-500 dark:text-zinc-400 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 border border-slate-200 dark:border-zinc-800 flex items-center justify-center mx-auto">
                    <i data-lucide="shopping-bag" aria-hidden="true" class="w-6 h-6"></i>
                </div>
                <div class="font-bold font-heading text-slate-900 dark:text-zinc-100 text-sm">Belum Ada Riwayat Pesanan</div>
                <p class="text-slate-500 dark:text-zinc-400 max-w-sm mx-auto">Pesan seragam, batik resmi, buku, dan perlengkapan sekolah sekarang tanpa perlu antre di koperasi.</p>
                <div class="pt-2">
                    <a href="{{ route('shop.index') }}" class="framer-btn btn btn-sm h-10 px-5 rounded-full bg-[#3b5978] hover:bg-[#2f4964] text-white font-semibold text-xs border-0">
                        Buka Katalog Toko
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
