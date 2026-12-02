@extends('layouts.app', ['title' => 'Katalog Seragam & Produk'])

@section('content')
<div x-data="{
        quickViewOpen: false,
        qv: { id: null, name: '', category: '', price: '', stock: 0, description: '', image: '', url: '', cartUrl: '' },
        openQuickView(item) {
            this.qv = item;
            this.quickViewOpen = true;
        }
    }"
    @keydown.escape.window="quickViewOpen = false"
    class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- PROMO HERO CAROUSEL (SWIPER - SOLID CALM SLATE BLUE) -->
    @if(!empty($promos) && !request()->filled('search'))
        <div class="swiper promo-swiper h-44 sm:h-52 md:h-56 rounded-2xl overflow-hidden border border-slate-300/60 dark:border-slate-800 relative shadow-xs">
            <div class="swiper-wrapper h-full">
                @foreach($promos as $index => $promo)
                    <div class="swiper-slide relative h-full bg-[#2b4159] dark:bg-[#1a2431] overflow-hidden">
                        <div class="h-full flex items-center justify-between gap-4 pl-14 pr-12 sm:pl-16 sm:pr-14">
                            <div class="max-w-lg space-y-2 py-4">
                                <span class="badge badge-sm bg-slate-100/15 text-sky-100 border border-white/15 text-[10px] font-bold uppercase tracking-wider py-2 px-2.5">
                                    {{ $promo['tag'] }}
                                </span>
                                <h2 class="text-lg sm:text-3xl font-heading font-extrabold text-white tracking-tight leading-tight">
                                    {{ $promo['title'] }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                                    {{ $promo['subtitle'] }}
                                </p>
                            </div>
                            <div class="h-32 w-32 sm:h-44 sm:w-48 md:h-48 md:w-56 shrink-0 rounded-xl overflow-hidden border border-white/15 bg-slate-800 shadow-sm">
                                <img src="{{ $promo['image'] }}" alt="{{ $promo['title'] }}"
                                     width="224" height="192"
                                     @if($index === 0) fetchpriority="high" @else loading="lazy" @endif
                                     class="w-full h-full object-cover object-top">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <button type="button" aria-label="Promo sebelumnya" class="promo-prev hidden sm:flex absolute left-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-slate-900/50 hover:bg-slate-900/80 text-white items-center justify-center transition">
                <i data-lucide="chevron-left" aria-hidden="true" class="w-4 h-4"></i>
            </button>
            <button type="button" aria-label="Promo berikutnya" class="promo-next hidden sm:flex absolute right-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-full bg-slate-900/50 hover:bg-slate-900/80 text-white items-center justify-center transition">
                <i data-lucide="chevron-right" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- TOOLBAR & CATEGORY FILTERS -->
    <div class="space-y-4 pt-1">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-300/70 dark:border-slate-800">
            <div>
                <h1 class="text-2xl sm:text-3xl font-heading font-extrabold tracking-tight text-slate-800 dark:text-slate-100">
                    Katalog Seragam & Perlengkapan
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                    Pesan online seragam batik, perlengkapan belajar, dan produk karya siswa SMK Wikrama.
                </p>
            </div>

            <!-- Sort selector -->
            <div class="flex items-center gap-2 shrink-0">
                <label for="sort-select" class="text-xs font-medium text-slate-600 dark:text-slate-400 hidden sm:inline">Urutkan:</label>
                <select id="sort-select" onchange="location = this.value;" class="select select-sm bg-[#f8fafc] dark:bg-[#171a21] border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 focus:outline-none focus:border-[#4a6b8a]">
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                </select>
            </div>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
            <a href="{{ route('shop.index', ['search' => request('search')]) }}"
                class="btn btn-xs sm:btn-sm rounded-xl font-semibold whitespace-nowrap {{ !request('category') ? 'bg-[#3b5978] text-white border-[#3b5978] hover:bg-[#2f4964]' : 'bg-[#f8fafc] dark:bg-[#171a21] text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                Semua Koleksi ({{ $products->total() }})
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('shop.index', ['category' => $cat->slug, 'search' => request('search')]) }}"
                    class="btn btn-xs sm:btn-sm rounded-xl font-semibold whitespace-nowrap {{ request('category') === $cat->slug ? 'bg-[#3b5978] text-white border-[#3b5978] hover:bg-[#2f4964]' : 'bg-[#f8fafc] dark:bg-[#171a21] text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        @if(request()->filled('search') || request()->filled('category'))
            <div class="flex items-center justify-between flex-wrap gap-2 px-3.5 py-2.5 rounded-xl bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200 dark:border-slate-800 text-xs">
                <div class="text-slate-700 dark:text-slate-300">
                    Menampilkan <strong class="text-[#2b4159] dark:text-sky-300">{{ $products->total() }}</strong> produk
                    @if(request()->filled('search'))
                        untuk pencarian <strong>"{{ request('search') }}"</strong>
                    @endif
                </div>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-1 font-semibold text-[#3b5978] dark:text-sky-300 hover:underline">
                    <i data-lucide="rotate-ccw" aria-hidden="true" class="w-3 h-3"></i>
                    <span>Reset Filter</span>
                </a>
            </div>
        @endif
    </div>

    <!-- PRODUCT GRID (3D TILT CARDS) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 sm:gap-5 pt-1">
        @forelse($products as $prod)
            <div data-tilt class="bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200/90 dark:border-slate-800 rounded-2xl p-3.5 sm:p-4 flex flex-col justify-between framer-card group hover:border-slate-300 dark:hover:border-slate-700">
                <div>
                    <!-- Product Image Container -->
                    <div class="relative aspect-square rounded-xl overflow-hidden mb-3 bg-slate-200/50 dark:bg-[#1f242d]">
                        <a href="{{ route('shop.show', $prod) }}" class="block w-full h-full">
                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" width="400" height="400" class="w-full h-full object-cover framer-card-img" loading="lazy">
                        </a>
                        <button type="button"
                            data-product="{{ json_encode([
                                'id' => $prod->id,
                                'name' => $prod->name,
                                'category' => $prod->category->name,
                                'price' => $prod->formatted_price,
                                'stock' => (int) $prod->stock,
                                'description' => $prod->description ?? 'Produk resmi Koperasi SMK Wikrama Bogor.',
                                'image' => $prod->image_url,
                                'url' => route('shop.show', $prod),
                                'cartUrl' => route('cart.add', $prod),
                            ]) }}"
                            @click="openQuickView(JSON.parse($el.dataset.product))"
                            aria-label="Lihat cepat {{ $prod->name }}"
                            title="Lihat Cepat"
                            class="absolute top-2 right-2 w-8 h-8 rounded-xl bg-[#f8fafc]/95 dark:bg-[#1f242d]/95 text-slate-600 dark:text-slate-200 border border-slate-200 dark:border-slate-700 flex items-center justify-center opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition hover:bg-[#3b5978] hover:text-white hover:border-[#3b5978] shadow-xs">
                            <i data-lucide="eye" aria-hidden="true" class="w-3.5 h-3.5"></i>
                        </button>
                        @if($prod->stock > 0 && $prod->stock <= 5)
                            <span class="absolute bottom-2 left-2 badge badge-xs bg-amber-100 text-amber-900 border border-amber-200 font-bold text-[10px] py-2 px-2 rounded-lg">
                                Sisa {{ $prod->stock }}
                            </span>
                        @elseif($prod->stock == 0)
                            <div class="absolute inset-0 bg-slate-900/55 flex items-center justify-center pointer-events-none">
                                <span class="badge bg-slate-900 text-white border-0 text-xs font-semibold px-3 py-2 rounded-lg">Stok Habis</span>
                            </div>
                        @endif
                    </div>

                    <!-- Category & Title -->
                    <div class="space-y-1.5">
                        <span class="badge badge-xs rounded-lg uppercase tracking-wider font-semibold bg-slate-200/70 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-0 py-2 px-2">
                            {{ $prod->category->name }}
                        </span>

                        <a href="{{ route('shop.show', $prod) }}" class="text-sm font-bold text-slate-800 dark:text-slate-100 group-hover:text-[#3b5978] dark:group-hover:text-sky-300 transition-colors line-clamp-2 leading-snug block">
                            {{ $prod->name }}
                        </a>

                        <div class="pt-1 flex items-baseline justify-between gap-2">
                            <div class="text-sm sm:text-base font-extrabold tracking-tight tabular-nums text-[#2b4159] dark:text-sky-300">
                                {{ $prod->formatted_price }}
                            </div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400 tabular-nums shrink-0">
                                Stok {{ $prod->stock }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action CTA -->
                <div class="pt-3.5 mt-auto">
                    @if($prod->stock > 0)
                        @auth
                            <form method="POST" action="{{ route('cart.add', $prod) }}">
                                @csrf
                                <button type="submit" class="framer-btn btn btn-sm h-9 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-1.5 shadow-xs">
                                    <i data-lucide="shopping-bag" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                    <span>+ Keranjang</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="framer-btn btn btn-sm h-9 w-full rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-200/70 dark:bg-slate-800 hover:bg-slate-300/70 dark:hover:bg-slate-700 border-0">
                                Masuk untuk Beli
                            </a>
                        @endauth
                    @else
                        <button type="button" disabled class="btn btn-sm h-9 w-full rounded-xl text-xs font-medium text-slate-400 dark:text-slate-500 bg-slate-200/60 dark:bg-slate-800 border-0">
                            Habis
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full border border-slate-200 dark:border-slate-800 bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl p-12 text-center text-slate-500 dark:text-slate-400 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-slate-200/70 dark:bg-slate-800 text-[#3b5978] dark:text-sky-300 flex items-center justify-center mx-auto">
                    <i data-lucide="package-open" aria-hidden="true" class="w-6 h-6"></i>
                </div>
                <div class="text-base font-heading font-bold text-slate-800 dark:text-slate-100">Produk yang dicari belum ketemu</div>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Coba gunakan kata kunci lain atau lihat seluruh koleksi produk koperasi kami.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-sm rounded-xl bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 text-xs px-5 font-semibold">
                    Lihat Semua Produk
                </a>
            </div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="pt-6 border-t border-slate-300/70 dark:border-slate-800">
            {{ $products->links() }}
        </div>
    @endif

    <!-- QUICK VIEW MODAL -->
    <div x-show="quickViewOpen" x-cloak x-transition.opacity style="display: none;"
         role="dialog" aria-modal="true" aria-labelledby="qv-title"
         class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="quickViewOpen = false" class="bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200 dark:border-slate-800 rounded-2xl max-w-xl w-full p-5 sm:p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                <span class="badge badge-sm bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-0 text-[11px] font-semibold py-2 px-2.5 rounded-lg" x-text="qv.category"></span>
                <button type="button" @click="quickViewOpen = false" aria-label="Tutup pratinjau" class="btn btn-ghost btn-xs btn-square rounded-lg bg-slate-200/70 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-300/70 dark:hover:bg-slate-700">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-start">
                <div class="aspect-square rounded-xl overflow-hidden bg-slate-200/50 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800">
                    <img :src="qv.image" :alt="qv.name" class="w-full h-full object-cover">
                </div>

                <div class="space-y-3 flex flex-col justify-between h-full">
                    <div class="space-y-2">
                        <h3 id="qv-title" class="text-lg font-heading font-extrabold text-slate-800 dark:text-white leading-snug" x-text="qv.name"></h3>
                        <div class="text-xl font-extrabold text-[#2b4159] dark:text-sky-300 tabular-nums" x-text="qv.price"></div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            Stok tersedia: <strong class="text-slate-800 dark:text-slate-200 tabular-nums" x-text="qv.stock + ' unit'"></strong>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-4 leading-relaxed pt-1" x-text="qv.description"></p>
                    </div>

                    <div class="space-y-2 pt-3">
                        @auth
                            <form method="POST" :action="qv.cartUrl" x-show="qv.stock > 0">
                                @csrf
                                <button type="submit" class="btn btn-sm h-10 w-full rounded-xl bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 text-xs font-semibold gap-2">
                                    <i data-lucide="shopping-bag" aria-hidden="true" class="w-4 h-4"></i>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" x-show="qv.stock > 0" class="btn btn-sm h-10 w-full rounded-xl bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 text-xs font-semibold">
                                Masuk untuk Beli
                            </a>
                        @endauth
                        <a :href="qv.url" class="btn btn-sm h-9 w-full rounded-xl bg-slate-200/70 dark:bg-[#1f242d] text-slate-700 dark:text-slate-200 border-0 hover:bg-slate-300/70 text-xs font-semibold">
                            Lihat Detail Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const promoEl = document.querySelector('.promo-swiper');
    if (promoEl && window.Swiper && window.SwiperModules) {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        new window.Swiper(promoEl, {
            modules: [window.SwiperModules.Autoplay, window.SwiperModules.Navigation, window.SwiperModules.Pagination],
            loop: true,
            autoplay: reducedMotion ? false : { delay: 4500, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.promo-next', prevEl: '.promo-prev' },
        });
    }
});
</script>
@endpush
@endsection
