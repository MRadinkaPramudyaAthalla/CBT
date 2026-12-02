@extends('layouts.app', ['title' => $product->name])

@section('content')
<div x-data="{
        size: 'M',
        qty: 1,
        unitPrice: {{ (int) $product->price }},
        maxQty: {{ (int) $product->stock }},
        sizeModal: false,
        formatRupiah(num) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        }
    }"
    @keydown.escape.window="sizeModal = false"
    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 pb-20 md:pb-8">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
        <a href="{{ route('shop.index') }}" class="hover:text-[#3b5978] dark:hover:text-sky-300 transition">Katalog</a>
        <span>/</span>
        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-[#3b5978] dark:hover:text-sky-300 transition font-medium">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-slate-800 dark:text-slate-100 font-semibold truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <!-- Main Detail Card -->
    <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden p-5 sm:p-8 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-10 items-start">

            <!-- Product Image -->
            <div class="rounded-2xl overflow-hidden bg-slate-200/50 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 aspect-square relative group">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="600" height="600" fetchpriority="high" class="w-full h-full object-cover transition duration-300">
                <span class="absolute top-4 left-4 badge rounded-lg text-xs font-semibold bg-[#f8fafc]/95 dark:bg-[#1f242d]/95 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 py-2.5 px-2.5">
                    {{ $product->category->name }}
                </span>
                @if($product->stock <= 5 && $product->stock > 0)
                    <span class="absolute top-4 right-4 badge rounded-lg text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-200 py-2.5 px-2.5">
                        Sisa {{ $product->stock }} Unit
                    </span>
                @endif
            </div>

            <!-- Product Details -->
            <div class="flex flex-col justify-between h-full space-y-6">
                <div class="space-y-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-white tracking-tight leading-tight">
                            {{ $product->name }}
                        </h1>
                    </div>

                    <div class="flex items-baseline gap-3 pt-1">
                        <div class="text-3xl font-extrabold tracking-tight tabular-nums text-[#2b4159] dark:text-sky-300">
                            {{ $product->formatted_price }}
                        </div>
                        <div class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $product->stock > 0 ? 'bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300/70 dark:border-slate-700' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $product->stock > 0 ? "Stok Tersedia: {$product->stock} unit" : 'Stok Habis' }}
                        </div>
                    </div>

                    <!-- Size Selector -->
                    @if($product->hasSizeOptions())
                        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-heading font-bold uppercase tracking-wider text-slate-800 dark:text-slate-200">Pilih Ukuran</span>
                                <button type="button" @click="sizeModal = true" class="text-xs font-semibold text-[#3b5978] dark:text-sky-300 hover:underline flex items-center gap-1">
                                    <i data-lucide="ruler" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                    <span>Panduan Ukuran</span>
                                </button>
                            </div>
                            <div class="flex items-center flex-wrap gap-2">
                                @foreach(\App\Models\Product::SIZE_OPTIONS as $opt)
                                    <button type="button" @click="size = '{{ $opt }}'"
                                        :class="size === '{{ $opt }}'
                                            ? 'border-[#3b5978] bg-[#3b5978] font-bold text-white shadow-xs'
                                            : 'border-slate-200 dark:border-slate-700 bg-slate-100/70 dark:bg-[#1f242d] font-semibold text-slate-700 dark:text-slate-200 hover:border-[#3b5978]'"
                                        class="btn btn-sm rounded-xl border text-xs px-4">
                                        {{ $opt }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                        <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Produk</h2>
                        <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $product->description }}
                        </p>
                    </div>

                    <!-- Assurances -->
                    <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-200 dark:border-slate-800 text-xs text-slate-500">
                        <div class="flex items-center gap-2 p-3 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800">
                            <i data-lucide="check-circle-2" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span class="text-[11px] font-semibold text-slate-700 dark:text-slate-200">Garansi Tukar Ukuran 3 Hari</span>
                        </div>
                        <div class="flex items-center gap-2 p-3 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800">
                            <i data-lucide="building-2" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span class="text-[11px] font-semibold text-slate-700 dark:text-slate-200">Ambil di Gedung Wikrama</span>
                        </div>
                    </div>
                </div>

                <!-- Purchase Action Form -->
                @if($product->stock > 0)
                    <form id="purchase-form" method="POST" action="{{ route('cart.add', $product) }}" class="space-y-4 pt-6 border-t border-slate-200 dark:border-slate-800">
                        @csrf
                        @if($product->hasSizeOptions())
                            <input type="hidden" name="size" :value="size">
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <label for="quantity" class="text-xs font-heading font-bold uppercase text-slate-800 dark:text-slate-200">Jumlah</label>
                                <div class="flex items-center border border-slate-200 dark:border-slate-700 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] overflow-hidden">
                                    <button type="button" @click="if (qty > 1) qty--" :disabled="qty <= 1" aria-label="Kurangi jumlah" class="px-3.5 py-2 text-slate-700 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-800 font-bold transition disabled:opacity-40">-</button>
                                    <input type="number" id="quantity" name="quantity" x-model.number="qty" min="1" max="{{ $product->stock }}" class="w-12 py-2 text-center text-xs font-bold tabular-nums text-slate-800 dark:text-white bg-transparent border-0 focus:ring-0">
                                    <button type="button" @click="if (qty < maxQty) qty++" :disabled="qty >= maxQty" aria-label="Tambah jumlah" class="px-3.5 py-2 text-slate-700 dark:text-white hover:bg-slate-200 dark:hover:bg-slate-800 font-bold transition disabled:opacity-40">+</button>
                                </div>
                            </div>

                            <div class="text-right">
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block">Subtotal Pesanan</span>
                                <span class="text-base font-extrabold text-slate-800 dark:text-white tabular-nums" x-text="formatRupiah(qty * unitPrice)"></span>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <button type="submit" name="buy_now" value="0" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-200/70 dark:bg-[#1f242d] hover:bg-slate-300/70 dark:hover:bg-slate-800 border border-slate-300/80 dark:border-slate-700 gap-2">
                                <i data-lucide="shopping-bag" aria-hidden="true" class="w-4 h-4"></i>
                                <span>+ Masukkan Keranjang</span>
                            </button>

                            <button type="submit" name="buy_now" value="1" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-2 shadow-xs">
                                <span>Beli Sekarang</span>
                                <i data-lucide="arrow-right" aria-hidden="true" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-4 rounded-xl bg-slate-100 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 text-center text-xs font-semibold text-slate-500 dark:text-slate-400">
                        Produk ini sedang habis stok di Koperasi. Silakan hubungi petugas via WhatsApp untuk jadwal restock.
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="space-y-4 pt-2">
            <h2 class="text-lg font-heading font-extrabold text-slate-800 dark:text-white tracking-tight">Produk Koperasi Terkait</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($relatedProducts as $rel)
                    <a href="{{ route('shop.show', $rel) }}" class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-3.5 hover:border-slate-300 dark:hover:border-slate-700 transition group block framer-card">
                        <div class="aspect-square rounded-xl overflow-hidden bg-slate-200/50 dark:bg-[#1f242d] mb-2.5">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" width="300" height="300" loading="lazy" class="w-full h-full object-cover transition duration-300">
                        </div>
                        <div class="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#3b5978] dark:group-hover:text-sky-300 transition line-clamp-1">{{ $rel->name }}</div>
                        <div class="text-xs font-bold tracking-tight tabular-nums text-[#2b4159] dark:text-sky-300 mt-1">{{ $rel->formatted_price }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- SIZE GUIDE MODAL -->
    <div x-show="sizeModal" x-cloak x-transition.opacity style="display: none;"
         role="dialog" aria-modal="true" aria-labelledby="size-modal-title"
         class="fixed inset-0 z-50 bg-slate-900/55 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="sizeModal = false" class="bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200 dark:border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 text-slate-800 dark:text-white">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <div>
                    <h3 id="size-modal-title" class="text-base font-heading font-bold text-slate-800 dark:text-white">Panduan Ukuran Seragam</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Standar konveksi Koperasi SMK Wikrama Bogor</p>
                </div>
                <button type="button" @click="sizeModal = false" aria-label="Tutup panduan ukuran" class="btn btn-ghost btn-xs btn-square rounded-lg bg-slate-200/70 dark:bg-slate-800 text-slate-500 hover:text-slate-800 dark:hover:text-white">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="p-4 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 text-xs text-slate-600 dark:text-slate-300 leading-relaxed flex items-start gap-2.5">
                <i data-lucide="info" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300 shrink-0 mt-0.5"></i>
                <div>
                    Data LD (lingkar dada) dan panjang badan untuk produk ini belum tersedia. Tersedia ukuran standar S, M, L, dan XL dengan garansi tukar ukuran 3 hari di koperasi.
                </div>
            </div>

            <button type="button" @click="sizeModal = false" class="btn btn-sm h-10 w-full rounded-xl bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 font-semibold text-xs">
                Saya Mengerti
            </button>
        </div>
    </div>

</div>
@endsection
