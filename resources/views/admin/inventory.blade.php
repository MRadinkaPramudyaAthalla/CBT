@extends('layouts.app', ['title' => 'Inventaris & Manajemen Toko'])

@section('content')
<div x-data="{ activeTab: 'orders', showAddProduct: false, showEditStock: false, orderQuery: '' }" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- PAGE TITLE -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-200 dark:border-zinc-800">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-zinc-400 mb-1">
                <span>Portal Pengurus</span>
                <span>/</span>
                <span class="text-slate-900 dark:text-zinc-100 font-semibold">Manajemen Koperasi</span>
            </div>
            <h1 class="text-3xl font-heading font-black text-slate-900 dark:text-zinc-100 tracking-tight">Inventaris Toko</h1>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Pengelolaan stok fisik, penambahan produk etalase, dan verifikasi antrean barang siswa.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button type="button" @click="showAddProduct = !showAddProduct; showEditStock = false"
                class="framer-btn btn btn-sm rounded-full text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-1.5">
                <i data-lucide="plus" aria-hidden="true" class="w-3.5 h-3.5"></i>
                <span x-text="showAddProduct ? 'Tutup Form Produk' : 'Tambah Produk Baru'"></span>
            </button>
            <button type="button" @click="showEditStock = !showEditStock; showAddProduct = false"
                class="framer-btn btn btn-sm rounded-full text-xs font-semibold text-[#2b4159] dark:text-sky-200 bg-white dark:bg-zinc-900 hover:bg-slate-100 dark:hover:bg-zinc-800 border border-slate-300 dark:border-zinc-700 gap-1.5">
                <i data-lucide="package-plus" aria-hidden="true" class="w-3.5 h-3.5"></i>
                <span x-text="showEditStock ? 'Tutup Tambah Stok' : 'Tambah Stok'"></span>
            </button>
            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#3b5978]/15 dark:bg-[#3b5978]/30 text-[#2b4159] dark:text-sky-200 border border-[#3b5978]/25 dark:border-sky-800 flex items-center gap-1.5">
                Mode Pengurus Koperasi
            </span>
        </div>
    </div>

    <!-- 4 METRIC CARDS -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Total Produk</span>
                <i data-lucide="package" aria-hidden="true" class="w-4 h-4 text-slate-400"></i>
            </div>
            <div class="text-3xl font-bold tabular-nums text-slate-900 dark:text-zinc-100 mt-2">{{ $totalProducts }}</div>
            <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1">Item etalase aktif</span>
        </div>

        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Total Stok Fisik</span>
                <i data-lucide="warehouse" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300"></i>
            </div>
            <div class="text-3xl font-bold tabular-nums text-[#2b4159] dark:text-sky-300 mt-2">{{ $totalStock }}</div>
            <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1">Unit tersedia di koperasi</span>
        </div>

        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Pesanan Masuk</span>
                <i data-lucide="clock" aria-hidden="true" class="w-4 h-4 text-slate-400"></i>
            </div>
            <div class="text-3xl font-bold tabular-nums text-slate-900 dark:text-zinc-100 mt-2">{{ $activeOrdersCount }}</div>
            <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1">Perlu disiapkan petugas</span>
        </div>

        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">Siap Diambil</span>
                <i data-lucide="check-circle-2" aria-hidden="true" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <div class="text-3xl font-bold tabular-nums text-emerald-700 dark:text-emerald-400 mt-2">{{ $pickupProgressCount }}</div>
            <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1">Menunggu siswa di kasir</span>
        </div>
    </div>

    <!-- ANALYTICS CHARTS (APEXCHARTS - REAL DB DATA) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-heading font-bold text-slate-900 dark:text-zinc-100">Distribusi Status Pesanan</h2>
                    <p class="text-[11px] text-slate-500 dark:text-zinc-400">Berdasarkan {{ $orders->count() }} transaksi terbaru</p>
                </div>
                <i data-lucide="pie-chart" aria-hidden="true" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <div id="chart-order-status" class="min-h-[220px]"></div>
        </div>

        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-heading font-bold text-slate-900 dark:text-zinc-100">Mutasi Stok Masuk vs Keluar</h2>
                    <p class="text-[11px] text-slate-500 dark:text-zinc-400">Berdasarkan {{ $stockLogs->count() }} log mutasi terbaru</p>
                </div>
                <i data-lucide="bar-chart-3" aria-hidden="true" class="w-4 h-4 text-emerald-600 dark:text-emerald-400"></i>
            </div>
            <div id="chart-stock-flow" class="min-h-[220px]"></div>
        </div>
    </div>

    <!-- FORM: TAMBAH / EDIT STOK PRODUK (Collapsible with Alpine.js) -->
    <div x-show="showEditStock" x-cloak x-transition
         class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs space-y-4 p-6 sm:p-8">
        <div class="border-b border-slate-200 dark:border-zinc-800 pb-3 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-heading font-black text-slate-900 dark:text-zinc-100 tracking-tight">Tambah & Edit Stok Produk</h2>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Masukkan angka positif untuk menambah stok (misal <code class="font-mono">10</code>) atau negatif untuk mengurangi (misal <code class="font-mono">-2</code>).</p>
            </div>
            <button type="button" @click="showEditStock = false" aria-label="Tutup form tambah stok" class="btn btn-ghost btn-xs btn-square text-slate-400">
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-zinc-900 border-b border-slate-200 dark:border-zinc-800 text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th class="text-right">Tambah / Ubah Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-zinc-800 text-xs">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-zinc-900/50 transition">
                            <td class="py-3 font-bold text-slate-900 dark:text-zinc-100">
                                {{ $prod->name }}
                                <div class="text-[11px] font-normal text-slate-500 dark:text-zinc-400 tabular-nums">{{ $prod->formatted_price }}</div>
                            </td>
                            <td class="py-3 text-slate-600 dark:text-zinc-300">
                                {{ $prod->category->name ?? '-' }}
                            </td>
                            <td class="py-3 font-bold tabular-nums {{ $prod->stock > 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $prod->stock }} unit
                            </td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.products.stock', $prod) }}" class="inline-flex items-center justify-end gap-2 flex-wrap">
                                    @csrf
                                    <input type="number" name="amount" required step="1" placeholder="+/- unit"
                                        aria-label="Jumlah perubahan stok untuk {{ $prod->name }}"
                                        class="w-24 py-1.5 px-2.5 text-xs bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 rounded-lg text-slate-900 dark:text-white tabular-nums focus:border-[#3b5978] focus:outline-none">
                                    <input type="text" name="notes" maxlength="255" placeholder="Catatan (opsional)"
                                        aria-label="Catatan perubahan stok untuk {{ $prod->name }}"
                                        class="w-40 py-1.5 px-2.5 text-xs bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 rounded-lg text-slate-900 dark:text-white focus:border-[#3b5978] focus:outline-none">
                                    <button type="submit"
                                        class="framer-btn btn btn-xs rounded-full bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 font-semibold text-[11px] px-3">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-xs text-slate-500 dark:text-zinc-400">
                                Belum ada produk terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- FORM: TAMBAH PRODUK (Collapsible with Alpine.js) -->
    <div x-show="showAddProduct" x-cloak x-transition
         class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="border-b border-slate-200 dark:border-zinc-800 pb-3 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-heading font-black text-slate-900 dark:text-zinc-100 tracking-tight">Tambah Produk Baru</h2>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Daftarkan seragam, atribut, atau perlengkapan baru ke sistem toko koperasi.</p>
            </div>
            <button type="button" @click="showAddProduct = false" aria-label="Tutup form" class="btn btn-ghost btn-xs btn-square text-slate-400">
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 mb-1.5">
                        Nama Produk *
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                        class="w-full py-2.5 px-3.5 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 dark:placeholder:text-zinc-500 focus:border-slate-900 focus:outline-none"
                        placeholder="Contoh: Seragam Batik Wikrama / Jas Almamater">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 mb-1.5">
                        Kategori *
                    </label>
                    <select id="category_id" name="category_id" required
                        class="select select-sm h-10 w-full bg-slate-50 dark:bg-zinc-900 border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-900 dark:text-zinc-100 focus:border-slate-900 focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="stock" class="block text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 mb-1.5">
                        Stok Fisik Awal *
                    </label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', 10) }}" min="0" required
                        class="w-full py-2.5 px-3.5 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                        placeholder="Jumlah kuantitas...">
                </div>

                <div>
                    <label for="price" class="block text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 mb-1.5">
                        Harga Koperasi (Rp) *
                    </label>
                    <input type="number" id="price" name="price" value="{{ old('price', 50000) }}" min="0" required
                        class="w-full py-2.5 px-3.5 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                        placeholder="Contoh: 85000">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 mb-1.5">
                        Foto Produk (Pilih File atau Masukkan URL)
                    </label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <input type="file" name="image_file" accept="image/png,image/jpeg,image/webp"
                                class="w-full py-2 px-3 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-500 dark:text-zinc-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-slate-900 dark:file:bg-white dark:file:text-slate-900 file:text-white cursor-pointer">
                            <span class="text-[11px] text-slate-500 dark:text-zinc-400 mt-1 block">Format: JPG, PNG, WEBP (Maks 2MB).</span>
                        </div>
                        <div class="flex-1">
                            <input type="url" name="image_url" value="{{ old('image_url') }}"
                                class="w-full py-2.5 px-3.5 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                                placeholder="Atau tautan gambar: https://...">
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 mb-1.5">
                        Deskripsi & Spesifikasi Produk
                    </label>
                    <textarea id="description" name="description" rows="3"
                        class="w-full py-2.5 px-3.5 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-xl text-xs text-slate-900 dark:text-zinc-100 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                        placeholder="Rincian bahan, ukuran, petunjuk pemakaian...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div>
                <button type="submit" class="framer-btn btn btn-sm h-10 px-6 rounded-full text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] shadow-md border-0">
                    + Tambahkan ke Etalase Toko
                </button>
            </div>
        </form>
    </div>

    <!-- TAB NAVIGATION FOR OPERATIONAL TABLES -->
    <div id="operational-tabs" role="group" aria-label="Bagian manajemen" class="flex items-center gap-2 overflow-x-auto pb-1">
        <button type="button" @click="activeTab = 'orders'" :aria-pressed="(activeTab === 'orders').toString()"
            :class="activeTab === 'orders' ? 'bg-[#3b5978] text-white border-[#3b5978]' : 'bg-[#f8fafc] dark:bg-[#171a21] text-slate-600 dark:text-zinc-300 border-slate-200 dark:border-slate-800'"
            class="btn btn-sm rounded-lg border text-xs font-semibold gap-1.5">
            <i data-lucide="clipboard-list" aria-hidden="true" class="w-3.5 h-3.5"></i>
            <span>Antrean Pesanan ({{ $orders->count() }})</span>
        </button>

        <button type="button" @click="activeTab = 'stock'" :aria-pressed="(activeTab === 'stock').toString()"
            :class="activeTab === 'stock' ? 'bg-[#3b5978] text-white border-[#3b5978]' : 'bg-[#f8fafc] dark:bg-[#171a21] text-slate-600 dark:text-zinc-300 border-slate-200 dark:border-slate-800'"
            class="btn btn-sm rounded-lg border text-xs font-semibold gap-1.5">
            <i data-lucide="history" aria-hidden="true" class="w-3.5 h-3.5"></i>
            <span>Mutasi Stok ({{ $stockLogs->count() }})</span>
        </button>

        <button type="button" @click="activeTab = 'security'" :aria-pressed="(activeTab === 'security').toString()"
            :class="activeTab === 'security' ? 'bg-[#3b5978] text-white border-[#3b5978]' : 'bg-[#f8fafc] dark:bg-[#171a21] text-slate-600 dark:text-zinc-300 border-slate-200 dark:border-slate-800'"
            class="btn btn-sm rounded-lg border text-xs font-semibold gap-1.5">
            <i data-lucide="shield-alert" aria-hidden="true" class="w-3.5 h-3.5"></i>
            <span>WAF Monitor ({{ $securityLogs->count() }})</span>
        </button>
    </div>

    <!-- TABLE: PENGAMBILAN BARANG -->
    <div x-show="activeTab === 'orders'" role="region" aria-label="Antrean pesanan" class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs space-y-4 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-zinc-800">
            <div>
                <h2 class="text-xl font-heading font-black text-slate-900 dark:text-zinc-100 tracking-tight">Antrean Pengambilan Barang Siswa</h2>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Kelola dan ubah status pesanan saat seragam sudah siap atau telah diserahkan di kasir.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <div class="relative">
                    <input type="text" x-model="orderQuery" aria-label="Cari nama siswa atau nomor pesanan"
                        placeholder="Cari nama / no. order..."
                        class="py-1.5 pl-8 pr-3 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg text-slate-900 dark:text-white focus:border-slate-900 focus:outline-none w-48">
                    <i data-lucide="search" aria-hidden="true" class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2 pointer-events-none"></i>
                </div>
                <span class="badge text-xs font-bold text-slate-900 dark:text-zinc-100 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-full px-3 py-3">
                    {{ $orders->count() }} Pesanan
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-zinc-900 border-b border-slate-200 dark:border-zinc-800 text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">
                    <tr>
                        <th>Nama Siswa / Pemesan</th>
                        <th>Daftar Barang</th>
                        <th>Metode</th>
                        <th>Tanggal Pesan</th>
                        <th>Status Antrean</th>
                        <th class="text-right">Aksi Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-zinc-800 text-xs">
                    @forelse($orders as $ord)
                        <tr x-show="orderQuery === '' || @js(strtolower($ord->recipient_name . ' ' . $ord->order_number)).includes(orderQuery.toLowerCase())"
                            class="hover:bg-slate-50/60 dark:hover:bg-zinc-900/50 transition">
                            <td class="py-3.5">
                                <div class="font-bold text-slate-900 dark:text-zinc-100">{{ $ord->recipient_name }}</div>
                                <div class="text-[11px] text-slate-500 dark:text-zinc-400">{{ $ord->recipient_phone }}</div>
                                <div class="text-[10px] tabular-nums font-bold text-emerald-700 dark:text-emerald-400">{{ $ord->order_number }}</div>
                            </td>
                            <td class="py-3.5">
                                <div class="space-y-0.5">
                                    @foreach($ord->items as $it)
                                        <div class="font-medium text-slate-900 dark:text-zinc-100">
                                            • {{ $it->product_name }}{{ $it->size ? ' · Ukuran ' . $it->size : '' }} <span class="text-slate-500 dark:text-zinc-400 tabular-nums">({{ $it->quantity }}x)</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5">
                                @if($ord->pickup_method === 'pickup_school')
                                    <span class="text-emerald-800 dark:text-emerald-400 font-bold inline-flex items-center gap-1.5">
                                        <i data-lucide="building-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Ambil di Koperasi</span>
                                    </span>
                                @else
                                    <span class="text-emerald-700 dark:text-emerald-400 font-bold inline-flex items-center gap-1.5">
                                        <i data-lucide="truck" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Kirim ke Rumah</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 text-slate-500 dark:text-zinc-400">
                                {{ $ord->created_at->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="py-3.5">
                                @if($ord->status === 'ready_for_pickup')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Siap Diambil
                                    </span>
                                @elseif($ord->status === 'paid')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Paid
                                    </span>
                                @elseif($ord->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Pending
                                    </span>
                                @elseif($ord->status === 'completed')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-50 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 border border-slate-200 dark:border-zinc-800">
                                        <i data-lucide="check" aria-hidden="true" class="w-3 h-3 text-emerald-600"></i>
                                        <span>Sudah Diserahkan</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 dark:bg-rose-950/70 text-rose-800 dark:text-rose-300">
                                        {{ ucfirst($ord->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                @if($ord->status === 'pending')
                                    <button type="button" disabled
                                        title="Pesanan masih pending (belum dibayar)"
                                        class="btn btn-xs rounded-full bg-slate-200 dark:bg-zinc-800 text-slate-400 dark:text-zinc-500 border-0 font-semibold text-[11px] cursor-not-allowed opacity-70">
                                        Siap Pickup
                                    </button>
                                    <button type="button" disabled
                                        title="Pesanan harus berstatus Paid terlebih dahulu"
                                        class="btn btn-xs rounded-full bg-slate-200 dark:bg-zinc-800 text-slate-400 dark:text-zinc-500 border-0 font-semibold text-[11px] cursor-not-allowed opacity-70">
                                        Tandai Selesai
                                    </button>
                                @elseif($ord->status === 'paid')
                                    <form method="POST" action="{{ route('admin.orders.status', $ord) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="ready_for_pickup">
                                        <button type="submit" class="framer-btn btn btn-xs rounded-full bg-emerald-600 hover:bg-emerald-700 text-white border-0 font-semibold text-[11px]">
                                            Siap Pickup
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.orders.status', $ord) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="button"
                                            onclick="window.confirmAction(this.closest('form'), 'Tandai Pesanan Selesai?', 'Pastikan barang pesanan #{{ $ord->order_number }} sudah diterima oleh siswa.', 'Ya, Selesai')"
                                            class="framer-btn btn btn-xs rounded-full bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 font-semibold text-[11px]">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @elseif($ord->status === 'ready_for_pickup')
                                    <form method="POST" action="{{ route('admin.orders.status', $ord) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="button"
                                            onclick="window.confirmAction(this.closest('form'), 'Tandai Pesanan Selesai?', 'Pastikan barang pesanan #{{ $ord->order_number }} sudah diterima oleh siswa.', 'Ya, Selesai')"
                                            class="framer-btn btn btn-xs rounded-full bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 font-semibold text-[11px]">
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @elseif($ord->status === 'completed')
                                    <span class="text-[11px] font-semibold text-slate-400 dark:text-zinc-500">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500 dark:text-zinc-400">
                                Belum ada pesanan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABLE: RIWAYAT STOK -->
    <div x-show="activeTab === 'stock'" x-cloak role="region" aria-label="Riwayat mutasi stok" class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-xs space-y-4 p-6 sm:p-8">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800">
            <div>
                <h2 class="text-xl font-heading font-black text-slate-900 dark:text-zinc-100 tracking-tight">Riwayat Mutasi Stok Fisik</h2>
                <p class="text-xs text-slate-500 dark:text-zinc-400">Pencatatan mutasi masuk dan keluar barang secara otomatis dari transaksi penjualan.</p>
            </div>
            <span class="text-xs font-bold text-slate-500 dark:text-zinc-400">Audit Trail Terpadu</span>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-zinc-900 border-b border-slate-200 dark:border-zinc-800 text-xs font-heading font-bold uppercase tracking-wider text-slate-500 dark:text-zinc-400">
                    <tr>
                        <th>Waktu Mutasi</th>
                        <th>Nama Produk</th>
                        <th>Jenis Mutasi</th>
                        <th>Perubahan Unit</th>
                        <th>Sisa Stok Akhir</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-zinc-800 text-xs">
                    @forelse($stockLogs as $log)
                        <tr class="hover:bg-slate-50/60 dark:hover:bg-zinc-900/50 transition">
                            <td class="py-3 text-slate-500 dark:text-zinc-400 tabular-nums">
                                {{ $log->created_at->format('d M Y, H:i') }} WIB
                            </td>
                            <td class="py-3 font-bold text-slate-900 dark:text-zinc-100">
                                {{ $log->product->name ?? 'Produk Dihapus' }}
                            </td>
                            <td class="py-3 font-semibold uppercase text-[10px]">
                                @if($log->type === 'out_order')
                                    <span class="text-rose-600 dark:text-rose-400 font-bold">Penjualan Siswa</span>
                                @elseif($log->type === 'initial')
                                    <span class="text-emerald-700 dark:text-emerald-400 font-bold">Stok Awal</span>
                                @elseif($log->type === 'adjustment')
                                    <span class="text-amber-700 dark:text-amber-400 font-bold">Penyesuaian Stok</span>
                                @else
                                    <span class="text-emerald-700 dark:text-emerald-400 font-bold">Barang Masuk</span>
                                @endif
                            </td>
                            <td class="py-3 tabular-nums font-bold {{ $log->quantity_changed >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $log->quantity_changed >= 0 ? "+{$log->quantity_changed}" : $log->quantity_changed }}
                            </td>
                            <td class="py-3 font-bold text-slate-900 dark:text-zinc-100 tabular-nums">
                                {{ $log->stock_after }} unit
                            </td>
                            <td class="py-3 text-slate-500 dark:text-zinc-400">
                                {{ $log->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500 dark:text-zinc-400">
                                Belum ada riwayat pergerakan stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABLE: SECURITY AUDIT & WAF LOGS -->
    <div x-show="activeTab === 'security'" x-cloak role="region" aria-label="Log keamanan" class="bg-[#1f242d] dark:bg-[#171a21] text-white rounded-xl border border-slate-700 dark:border-slate-800 overflow-hidden shadow-xl space-y-4 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-800 dark:border-zinc-800">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                    <h2 class="text-xl font-heading font-black tracking-tight text-white">Security Operations & WAF Live Monitor</h2>
                </div>
                <p class="text-xs text-white/60 mt-0.5">Pemantauan real-time serangan SQL Injection, XSS, Scanner Bots, dan Backdoor yang diblokir otomatis.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-[11px] tabular-nums font-semibold bg-white/10 text-emerald-300 border border-white/10">
                    WAF STATUS: ACTIVE (SHIELD ON)
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full text-left text-sm">
                <thead class="bg-slate-950/60 border-b border-slate-800 text-[11px] font-heading font-bold uppercase tracking-wider text-white/60">
                    <tr>
                        <th>Waktu Kejadian</th>
                        <th>Tipe Ancaman</th>
                        <th>Alamat IP & User Agent</th>
                        <th>Aktor / User</th>
                        <th>Rincian Insiden Terblokir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80 text-xs tabular-nums">
                    @forelse($securityLogs as $secLog)
                        <tr class="hover:bg-white/5 transition">
                            <td class="py-3.5 text-white/60 whitespace-nowrap">
                                {{ $secLog->created_at->format('d M Y, H:i:s') }} WIB
                            </td>
                            <td class="py-3.5 whitespace-nowrap">
                                @if(str_contains($secLog->event_type, 'sqli'))
                                    <span class="badge badge-xs rounded-full text-[10px] font-bold bg-rose-900/60 text-rose-200 border-rose-700 py-2 px-2.5">
                                        SQL INJECTION
                                    </span>
                                @elseif(str_contains($secLog->event_type, 'xss'))
                                    <span class="badge badge-xs rounded-full text-[10px] font-bold bg-amber-900/60 text-amber-200 border-amber-700 py-2 px-2.5">
                                        XSS EXPLOIT
                                    </span>
                                @elseif(str_contains($secLog->event_type, 'backdoor'))
                                    <span class="badge badge-xs rounded-full text-[10px] font-bold bg-purple-900/60 text-purple-200 border-purple-700 py-2 px-2.5">
                                        BACKDOOR UPLOAD
                                    </span>
                                @elseif(str_contains($secLog->event_type, 'bot'))
                                    <span class="badge badge-xs rounded-full text-[10px] font-bold bg-[#3b5978] text-white border-0 py-2 px-2.5">
                                        SCANNER BOT
                                    </span>
                                @elseif(str_contains($secLog->event_type, 'traversal'))
                                    <span class="badge badge-xs rounded-full text-[10px] font-bold bg-orange-900/60 text-orange-200 border-orange-700 py-2 px-2.5">
                                        PATH TRAVERSAL
                                    </span>
                                @else
                                    <span class="badge badge-xs rounded-full text-[10px] font-bold bg-white/10 text-white border-white/20 py-2 px-2.5">
                                        {{ strtoupper($secLog->event_type) }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5">
                                <div class="text-emerald-400 font-bold">{{ $secLog->ip_address ?? '127.0.0.1' }}</div>
                                <div class="text-[10px] text-white/50 truncate max-w-xs">{{ $secLog->user_agent ?? 'Unknown' }}</div>
                            </td>
                            <td class="py-3.5 text-white/80 font-sans">
                                {{ $secLog->user?->name ?? 'Guest / Anonim' }}
                            </td>
                            <td class="py-3.5 text-white/60 font-sans text-[11px] max-w-sm truncate">
                                @if(is_array($secLog->details))
                                    @foreach($secLog->details as $k => $v)
                                        <span class="text-white/40 tabular-nums">{{ $k }}:</span> <span class="text-white/80 tabular-nums">{{ is_array($v) ? json_encode($v) : $v }}</span>;
                                    @endforeach
                                @else
                                    {{ json_encode($secLog->details) }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-xs text-white/60 font-sans">
                                Sistem aman: Belum ada insiden serangan yang tercatat. Seluruh parameter dipantau oleh WAF.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@php
    $statusCounts = [
        'pending' => $orders->where('status', 'pending')->count(),
        'confirmed' => $orders->whereIn('status', ['paid', 'confirmed'])->count(),
        'ready' => $orders->where('status', 'ready_for_pickup')->count(),
        'completed' => $orders->where('status', 'completed')->count(),
    ];
    $stockIn = (int) $stockLogs->where('quantity_changed', '>', 0)->sum('quantity_changed');
    $stockOut = (int) abs($stockLogs->where('quantity_changed', '<', 0)->sum('quantity_changed'));
@endphp

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!window.ApexCharts) return;
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#a1a1aa' : '#64748b';

    const statusEl = document.querySelector('#chart-order-status');
    if (statusEl) {
        new window.ApexCharts(statusEl, {
            chart: { type: 'donut', height: 220, background: 'transparent', fontFamily: 'Plus Jakarta Sans, sans-serif' },
            series: [{{ $statusCounts['pending'] }}, {{ $statusCounts['confirmed'] }}, {{ $statusCounts['ready'] }}, {{ $statusCounts['completed'] }}],
            labels: ['Pending', 'Paid', 'Siap Diambil', 'Selesai'],
            colors: ['#d97706', '#64748b', '#4a6b8a', '#2b4159'],
            legend: { position: 'bottom', labels: { colors: textColor }, fontSize: '11px' },
            dataLabels: { enabled: false },
            stroke: { width: 0 },
            theme: { mode: isDark ? 'dark' : 'light' },
        }).render();
    }

    const stockEl = document.querySelector('#chart-stock-flow');
    if (stockEl) {
        new window.ApexCharts(stockEl, {
            chart: { type: 'bar', height: 220, background: 'transparent', toolbar: { show: false }, fontFamily: 'Plus Jakarta Sans, sans-serif' },
            series: [{ name: 'Unit', data: [{{ $stockIn }}, {{ $stockOut }}] }],
            xaxis: { categories: ['Stok Masuk / Awal', 'Terjual (Keluar)'], labels: { style: { colors: textColor, fontSize: '11px' } } },
            yaxis: { labels: { style: { colors: textColor, fontSize: '11px' } } },
            colors: ['#3b5978'],
            plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
            grid: { borderColor: isDark ? '#27272a' : '#e2e8f0' },
            theme: { mode: isDark ? 'dark' : 'light' },
        }).render();
    }
});
</script>
@endpush
@endsection
