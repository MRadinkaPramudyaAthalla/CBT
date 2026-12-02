@extends('layouts.app', ['title' => 'Keranjang Belanja'])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- Header Breadcrumb & Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200 dark:border-zinc-800">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-zinc-400 mb-1">
                <a href="{{ route('shop.index') }}" class="hover:text-slate-900 dark:hover:text-white transition">Beranda</a>
                <span>/</span>
                <span class="text-slate-900 dark:text-zinc-100 font-semibold">Keranjang Belanja</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 dark:text-zinc-100 tracking-tight">Keranjang Belanja</h1>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Kelola perlengkapan dan seragam sekolah sebelum checkout.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#2b4159] dark:text-sky-300 hover:underline transition">
            <i data-lucide="arrow-left" aria-hidden="true" class="w-4 h-4"></i>
            <span>Tambah Belanjaan Lain</span>
        </a>
    </div>

    @if($items->isNotEmpty())
        @include('partials.checkout-steps', ['step' => 1])
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

            <!-- LEFT 8 COLS: CART ITEMS LIST -->
            <div class="lg:col-span-8 space-y-4">

                <!-- Header bar -->
                <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 px-4 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-square" aria-hidden="true" class="w-4 h-4 text-slate-900 dark:text-white"></i>
                        <span class="text-xs font-heading font-bold text-slate-800 dark:text-zinc-200">Semua Item ({{ $items->count() }} Baris)</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs text-[#2b4159] dark:text-sky-300 font-semibold">
                        <i data-lucide="check-circle-2" aria-hidden="true" class="w-4 h-4"></i>
                        <span>Stok Terhubung ke Koperasi Wikrama</span>
                    </span>
                </div>

                <!-- Items Card List -->
                <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800 overflow-hidden">
                    @foreach($items as $item)
                        @php
                            $prod = $item->product;
                            $productQuantity = $items->where('product_id', $item->product_id)->sum('quantity');
                        @endphp
                        <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 dark:hover:bg-zinc-900/50 transition">
                            <div class="flex items-start gap-3.5">
                                <!-- Image -->
                                <a href="{{ route('shop.show', $prod) }}" class="w-20 h-20 rounded-lg overflow-hidden bg-slate-100 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shrink-0">
                                    <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" width="80" height="80" loading="lazy" class="w-full h-full object-cover">
                                </a>

                                <!-- Title and Info -->
                                <div class="space-y-1">
                                    <span class="badge badge-xs rounded-md font-semibold bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 border-0 py-2 px-2">
                                        {{ $prod->category->name ?? 'Koperasi' }}
                                    </span>
                                    <a href="{{ route('shop.show', $prod) }}" class="text-sm font-heading font-bold text-slate-900 dark:text-zinc-100 hover:text-[#3b5978] dark:hover:text-sky-300 transition line-clamp-1 block">
                                        {{ $prod->name }}
                                    </a>
                                    <div class="text-xs font-bold tabular-nums text-slate-800 dark:text-zinc-200">
                                        {{ $prod->formatted_price }}
                                    </div>
                                    @if($item->size !== '')
                                        <div class="text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Ukuran: {{ $item->size }}</div>
                                    @endif
                                    @if($prod->stock < $productQuantity)
                                        <div class="text-[11px] text-rose-600 font-semibold flex items-center gap-1">
                                            <i data-lucide="alert-triangle" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                            <span>Total ukuran melebihi stok gabungan {{ $prod->stock }} unit.</span>
                                        </div>
                                    @elseif($item->size !== '')
                                        <span class="text-[11px] text-slate-600 dark:text-zinc-300 font-medium">Ketersediaan ukuran dikonfirmasi petugas</span>
                                    @else
                                        <span class="text-[11px] text-[#2b4159] dark:text-sky-300 font-medium">Stok fisik tersedia</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Quantity Controls & Subtotal -->
                            <div class="flex items-center justify-between sm:justify-end gap-5 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-200 dark:border-zinc-800">
                                <div class="flex items-center border border-slate-200 dark:border-zinc-700 rounded-lg bg-slate-50 dark:bg-zinc-900 overflow-hidden">
                                    <form method="POST" action="{{ route('cart.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="dec">
                                        <button type="submit" aria-label="Kurangi kuantitas {{ $prod->name }}" class="px-3 py-1.5 text-slate-700 dark:text-zinc-200 hover:bg-slate-200/70 dark:hover:bg-zinc-800 font-bold text-xs transition">-</button>
                                    </form>

                                    <span class="w-9 text-center font-bold text-xs tabular-nums text-slate-900 dark:text-zinc-100">{{ $item->quantity }}</span>

                                    <form method="POST" action="{{ route('cart.update', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="inc">
                                        <button type="submit" aria-label="Tambah kuantitas {{ $prod->name }}{{ $item->size !== '' ? ' ukuran ' . $item->size : '' }}" class="px-3 py-1.5 text-slate-700 dark:text-zinc-200 hover:bg-slate-200/70 dark:hover:bg-zinc-800 font-bold text-xs transition disabled:opacity-40" {{ $productQuantity >= $prod->stock ? 'disabled' : '' }}>+</button>
                                    </form>
                                </div>

                                <div class="text-right min-w-[100px]">
                                    <div class="text-[10px] uppercase font-semibold text-slate-400">Subtotal</div>
                                    <div class="text-sm font-extrabold tabular-nums text-slate-900 dark:text-zinc-100">{{ $item->formatted_subtotal }}</div>
                                </div>

                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        onclick="window.confirmAction(this.closest('form'), 'Hapus Produk?', 'Hapus {{ addslashes($prod->name) }}{{ $item->size !== '' ? ' ukuran ' . $item->size : '' }} dari keranjang belanja?', 'Ya, Hapus')"
                                        class="btn btn-ghost btn-xs btn-square text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40"
                                        title="Hapus dari keranjang" aria-label="Hapus {{ $prod->name }} dari keranjang">
                                        <i data-lucide="trash-2" aria-hidden="true" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT 4 COLS: ORDER SUMMARY SIDEBAR -->
            <div class="lg:col-span-4 sticky top-24 space-y-4">
                <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 space-y-5">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 pb-3 border-b border-slate-200 dark:border-slate-800">
                        Ringkasan Belanja
                    </h2>

                    <div class="space-y-2.5 text-xs text-slate-500 dark:text-zinc-400">
                        <div class="flex items-center justify-between">
                            <span>Total Harga ({{ $items->sum('quantity') }} barang)</span>
                            <span class="font-bold tabular-nums text-slate-900 dark:text-zinc-100">{{ $formattedTotal }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Pengambilan di Sekolah</span>
                            <span class="font-bold text-[#2b4159] dark:text-sky-300">Gratis (Rp 0)</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex items-baseline justify-between">
                        <div>
                            <span class="text-xs font-bold uppercase text-slate-900 dark:text-zinc-100 block">Total Pembayaran</span>
                            <span class="text-[10px] text-slate-400">Termasuk seluruh biaya</span>
                        </div>
                        <div class="text-2xl font-extrabold tabular-nums text-slate-900 dark:text-zinc-100">{{ $formattedTotal }}</div>
                    </div>

                    <a href="{{ route('checkout.show') }}" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-2 shadow-xs">
                        <span>Lanjut ke Pembayaran</span>
                        <i data-lucide="arrow-right" aria-hidden="true" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="p-4 rounded-xl bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200 dark:border-slate-800 text-xs text-slate-500 dark:text-zinc-400 space-y-1.5">
                    <div class="flex items-center gap-2 font-bold text-slate-800 dark:text-zinc-200">
                        <i data-lucide="shield-check" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                        <span>Jaminan Resmi Koperasi</span>
                    </div>
                    <p class="text-[11px] leading-relaxed">
                        Pengambilan barang langsung di meja kasir Koperasi SMK Wikrama Bogor dengan menunjukkan bukti pemesanan digital.
                    </p>
                </div>
            </div>

        </div>
    @else
        <!-- EMPTY CART STATE -->
        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-12 text-center max-w-lg mx-auto space-y-4">
            <div class="w-14 h-14 rounded-xl bg-slate-100 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 text-slate-400 flex items-center justify-center mx-auto">
                <i data-lucide="shopping-bag" aria-hidden="true" class="w-7 h-7"></i>
            </div>
            <div>
                <h2 class="text-lg font-heading font-bold text-slate-900 dark:text-zinc-100">Keranjang belanja masih kosong</h2>
                <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Cari seragam batik, jas almamater, atau atribut kesiswaan yang Anda butuhkan.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="framer-btn btn btn-sm h-10 px-5 rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0">
                Mulai Belanja Sekarang
            </a>
        </div>
    @endif

</div>
@endsection
