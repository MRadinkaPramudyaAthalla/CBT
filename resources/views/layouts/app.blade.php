<!DOCTYPE html>
<html lang="id" class="h-full bg-[#e8edf3] text-slate-800">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Katalog Koperasi' }} - WikramaShop</title>

    <link rel="icon" type="image/webp" href="{{ asset('images/logo-wikshop.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.theme = isDark ? 'dark' : 'light';
        }
    </script>

    @stack('styles')
</head>
<body class="min-h-full bg-[#e8edf3] dark:bg-[#111318] text-slate-800 dark:text-slate-200 antialiased flex flex-col selection:bg-slate-200 selection:text-slate-900 pb-16 md:pb-0 relative">

    <!-- TOP ANNOUNCEMENT BAR (SOFT MATTE SLATE-BLUE) -->
    <div class="bg-[#334b66] dark:bg-[#1a222d] border-b border-slate-600/30 dark:border-slate-800 text-xs py-2 px-4 text-slate-200">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3 text-[11px]">
                <span class="font-semibold text-white">
                    Koperasi Resmi SMK Wikrama Bogor
                </span>
                <span class="text-slate-400">|</span>
                <span class="hidden sm:inline text-slate-200">Senin - Jumat 07.30 - 15.30 WIB</span>
                <span class="text-slate-400 hidden sm:inline">|</span>
                <span class="hidden md:inline text-slate-200">Ambil di Gedung Wikrama bebas antre</span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="font-semibold text-sky-200 hover:text-white transition-colors">
                    Bantuan CS
                </a>
            </div>
        </div>
    </div>

    <!-- MAIN NAVIGATION BAR -->
    <header x-data="{ mobileSearchOpen: false }" class="sticky top-0 z-40 bg-[#f8fafc]/95 dark:bg-[#171a21]/95 backdrop-blur-sm border-b border-slate-200/90 dark:border-slate-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3 sm:gap-6">

            <!-- Logo -->
            <a href="{{ route('shop.index') }}" class="flex items-center shrink-0 group rounded-lg dark:bg-white/95 dark:px-2 dark:py-1 transition">
                <img src="{{ asset('images/logo-wikshop.webp') }}" alt="Wikshop - Jastip Aman, Belanja Nyaman!" width="132" height="70" class="h-10 sm:h-11 w-auto object-contain">
            </a>

            <!-- Desktop Search Form -->
            <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-2">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ request('search') }}"
                        aria-label="Cari produk koperasi"
                        placeholder="Cari seragam batik, lanyard, tumbler, atau skincare..."
                        class="w-full py-2.5 pl-9 pr-9 text-xs text-slate-800 dark:text-slate-100 bg-slate-100/90 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-700 rounded-xl focus:bg-white dark:focus:bg-[#232934] focus:border-[#4a6b8a] focus:outline-none transition-colors placeholder:text-slate-400 dark:placeholder:text-slate-500">
                    <i data-lucide="search" aria-hidden="true" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-3 pointer-events-none"></i>
                    @if(request()->filled('search'))
                        <a href="{{ route('shop.index', ['category' => request('category')]) }}" aria-label="Hapus pencarian" class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">
                            <i data-lucide="x" aria-hidden="true" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Navigation Actions -->
            <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-2.5 text-xs">
                <a href="{{ route('shop.index') }}" class="text-xs font-semibold rounded-xl px-3 py-2 hidden sm:inline {{ request()->routeIs('shop.*') ? 'bg-slate-200/70 dark:bg-slate-800 text-slate-800 dark:text-slate-100' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800' }} transition-colors">
                    Katalog
                </a>

                <!-- Mobile Search Toggle -->
                <button type="button" @click="mobileSearchOpen = !mobileSearchOpen"
                    class="md:hidden btn btn-ghost btn-sm btn-square rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100/70 dark:bg-[#1f242d] text-slate-600 dark:text-slate-300"
                    :aria-expanded="mobileSearchOpen.toString()" aria-label="Cari produk">
                    <i data-lucide="search" aria-hidden="true" class="w-4 h-4"></i>
                </button>

                <!-- Toggle Theme -->
                <button type="button" onclick="toggleTheme()" class="framer-btn btn btn-ghost btn-sm btn-square rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100/70 dark:bg-[#1f242d] text-slate-600 dark:text-amber-300 hover:bg-slate-200/70 dark:hover:bg-slate-800" title="Mode Terang / Gelap" aria-label="Ubah tema tampilan">
                    <i data-lucide="moon" aria-hidden="true" class="w-4 h-4 block dark:hidden"></i>
                    <i data-lucide="sun" aria-hidden="true" class="w-4 h-4 hidden dark:block"></i>
                </button>

                @auth
                    @php $cartCount = auth()->user()->cartItems()->sum('quantity'); @endphp
                    <a href="{{ route('cart.index') }}" class="framer-btn btn btn-sm rounded-xl bg-slate-100/80 dark:bg-[#1f242d] hover:bg-slate-200/80 dark:hover:bg-slate-800 text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 font-semibold text-xs gap-1.5">
                        <i data-lucide="shopping-bag" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300"></i>
                        <span class="hidden sm:inline">Keranjang</span>
                        <span class="badge badge-sm bg-[#3b5978] text-white border-0 font-bold text-[10px] tabular-nums">
                            {{ $cartCount }}
                        </span>
                    </a>

                    <a href="{{ route('profile.show') }}" class="btn btn-sm rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border-slate-200 dark:border-slate-700 hover:bg-slate-200/80 dark:hover:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs font-semibold gap-1.5 px-2.5">
                        <span class="w-5 h-5 rounded-lg bg-[#3b5978] text-white flex items-center justify-center text-[10px] font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline max-w-[90px] truncate">{{ auth()->user()->name }}</span>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm rounded-xl bg-slate-200/80 dark:bg-slate-800 text-slate-800 dark:text-sky-200 border-slate-300 dark:border-slate-700 hover:bg-slate-300/70 text-xs font-semibold">
                            Admin
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm btn-square rounded-xl text-slate-400 dark:text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40" title="Keluar" aria-label="Keluar dari akun">
                            <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 rounded-xl hover:bg-slate-200/60 dark:hover:bg-slate-800 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="framer-btn btn btn-sm rounded-xl border-0 text-xs font-semibold bg-[#3b5978] hover:bg-[#2f4964] text-white px-4 shadow-xs">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>

        <!-- Mobile Search Drawer -->
        <div x-show="mobileSearchOpen" x-cloak x-transition @keydown.escape.window="mobileSearchOpen = false"
             class="md:hidden border-t border-slate-200 dark:border-slate-800 bg-[#f8fafc] dark:bg-[#171a21] px-4 py-3">
            <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                        aria-label="Cari produk koperasi"
                        placeholder="Cari seragam batik, jas, atribut..."
                        class="w-full py-2 pl-9 pr-3 text-xs text-slate-800 dark:text-white bg-slate-100 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-700 rounded-xl focus:border-[#4a6b8a] focus:outline-none">
                    <i data-lucide="search" aria-hidden="true" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2.5 pointer-events-none"></i>
                </div>
                <button type="submit" class="btn btn-sm rounded-xl bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 text-xs font-semibold">Cari</button>
            </form>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 py-6 sm:py-8">
        @yield('content')
    </main>

    <!-- FLOATING WHATSAPP HELP BUTTON -->
    <div class="fixed bottom-20 md:bottom-6 right-4 sm:right-6 z-40">
        <a href="https://wa.me/6281234567890?text=Halo%20Koperasi%20SMK%20Wikrama%2C%20saya%20ingin%20bertanya%20seputar%20pemesanan%20barang."
           target="_blank" rel="noopener noreferrer"
           class="btn btn-sm rounded-full bg-[#3b5978] hover:bg-[#2f4964] text-white border-0 shadow-lg framer-btn font-semibold text-xs gap-2 px-4 h-10">
            <i data-lucide="message-circle" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
            <span class="hidden sm:inline">Bantuan CS</span>
            <span class="sm:hidden">CS</span>
        </a>
    </div>

    <!-- MOBILE BOTTOM NAVIGATION BAR -->
    <nav aria-label="Navigasi seluler" class="md:hidden fixed bottom-0 inset-x-0 bg-[#f8fafc]/95 dark:bg-[#171a21]/95 backdrop-blur-sm border-t border-slate-200 dark:border-slate-800 z-50 flex items-center justify-around py-2.5">
        <a href="{{ route('shop.index') }}" class="flex flex-col items-center gap-1 text-[10px] font-semibold {{ request()->routeIs('shop.index') ? 'text-[#3b5978] dark:text-sky-300' : 'text-slate-400 dark:text-slate-400' }}">
            <i data-lucide="home" aria-hidden="true" class="w-5 h-5"></i>
            <span>Beranda</span>
        </a>

        <a href="{{ route('cart.index') }}" class="flex flex-col items-center gap-1 text-[10px] font-semibold relative {{ request()->routeIs('cart.*') ? 'text-[#3b5978] dark:text-sky-300' : 'text-slate-400 dark:text-slate-400' }}">
            <i data-lucide="shopping-bag" aria-hidden="true" class="w-5 h-5"></i>
            <span>Keranjang</span>
            @auth
                @if(isset($cartCount) && $cartCount > 0)
                    <span class="absolute -top-1 right-2 h-4 min-w-[16px] px-1 rounded-full bg-[#3b5978] text-white font-bold text-[9px] tabular-nums flex items-center justify-center">
                        {{ $cartCount }}
                    </span>
                @endif
            @endauth
        </a>

        <a href="{{ auth()->check() ? route('profile.show') : route('login') }}" class="flex flex-col items-center gap-1 text-[10px] font-semibold {{ request()->routeIs('profile.*', 'login') ? 'text-[#3b5978] dark:text-sky-300' : 'text-slate-400 dark:text-slate-400' }}">
            <i data-lucide="user" aria-hidden="true" class="w-5 h-5"></i>
            <span>{{ auth()->check() ? 'Profil' : 'Masuk' }}</span>
        </a>
    </nav>

    <!-- FOOTER -->
    <footer id="tentang" class="bg-[#f8fafc] dark:bg-[#171a21] border-t border-slate-200 dark:border-slate-800 py-10 text-slate-500 dark:text-slate-400 mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8 pb-8 border-b border-slate-200 dark:border-slate-800">
                <div class="md:col-span-2 space-y-3">
                    <div class="inline-flex items-center rounded-lg dark:bg-white/95 dark:px-2 dark:py-1">
                        <img src="{{ asset('images/logo-wikshop.webp') }}" alt="Wikshop" width="120" height="64" class="h-10 w-auto object-contain">
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md leading-relaxed">
                        Toko & Koperasi Resmi SMK Wikrama Bogor. Menyediakan seragam resmi sekolah, batik kejuruan, atribut kesiswaan, merchandise orisinal, dan kebutuhan belajar bagi siswa, guru, serta alumni.
                    </p>
                    <div class="text-xs text-slate-500 dark:text-slate-400 space-y-1 pt-1">
                        <div class="flex items-center gap-2">
                            <i data-lucide="map-pin" aria-hidden="true" class="w-3.5 h-3.5 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span>Sekolah SMK Wikrama Bogor, Jl. Raya Wangun No. 21, Sindangsari, Bogor Timur</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="phone" aria-hidden="true" class="w-3.5 h-3.5 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span>WhatsApp: 0812-3456-7890 • Email: koperasi@wikrama.sch.id</span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-800 dark:text-white mb-3">Layanan Toko</h3>
                    <ul class="space-y-2 text-xs text-slate-500 dark:text-slate-400">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-[#3b5978] dark:hover:text-sky-300 transition">Katalog Seragam & Produk</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-[#3b5978] dark:hover:text-sky-300 transition">Keranjang Belanja</a></li>
                        <li><a href="{{ route('profile.show') }}" class="hover:text-[#3b5978] dark:hover:text-sky-300 transition">Status Pengambilan Barang</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-[#3b5978] dark:hover:text-sky-300 transition">Portal Pengurus Koperasi</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-800 dark:text-white mb-3">Pengambilan & Pembayaran</h3>
                    <ul class="space-y-2 text-xs text-slate-500 dark:text-slate-400">
                        <li class="flex items-center gap-2">
                            <i data-lucide="building-2" aria-hidden="true" class="w-3.5 h-3.5 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span>Ambil di Gedung Wikrama (WikramaShop)</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="truck" aria-hidden="true" class="w-3.5 h-3.5 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span>Antar ke Alamat / Asrama Siswa</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i data-lucide="qr-code" aria-hidden="true" class="w-3.5 h-3.5 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                            <span>QRIS Instan & Tunai di Kasir</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 dark:text-slate-500 gap-3">
                <div>
                    &copy; {{ date('Y') }} <strong class="text-slate-700 dark:text-slate-300">WikramaShop</strong>. Koperasi Konsumen SMK Wikrama Bogor.
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <span>Tata Tertib Pengambilan</span>
                    <span>•</span>
                    <span>Garansi Tukar Ukuran 3 Hari</span>
                </div>
            </div>
        </div>
    </footer>

    @if(session('success') || session('info') || session('warning') || session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                @if(session('success'))
                    window.wikramaToast('success', @json(session('success')));
                @endif
                @if(session('info'))
                    window.wikramaToast('info', @json(session('info')));
                @endif
                @if(session('warning'))
                    window.wikramaToast('warning', @json(session('warning')));
                @endif
                @if(session('error'))
                    window.wikramaToast('error', @json(session('error')));
                @endif
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
