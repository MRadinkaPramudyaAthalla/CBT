@extends('layouts.app', ['title' => 'Masuk Akun'])

@section('content')
<div class="min-h-[calc(100vh-14rem)] flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center rounded-xl dark:bg-white/95 dark:px-3 dark:py-1.5 mb-3">
                <img src="{{ asset('images/logo-wikshop.webp') }}" alt="Wikshop" width="150" height="80" class="h-12 w-auto object-contain">
            </div>
            <h1 class="text-2xl font-heading font-extrabold text-slate-900 dark:text-zinc-100 tracking-tight">Masuk ke WikramaShop</h1>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Layanan Koperasi Digital SMK Wikrama Bogor</p>
        </div>

        <div x-data="{ showPass: false }"
             class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 space-y-5 shadow-xs">
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                        @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                        class="w-full py-2.5 px-3 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none transition"
                        placeholder="nama@email.com">
                    @error('email')
                        <p id="email-error" class="mt-1.5 text-sm font-medium text-rose-700 dark:text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <input type="password" :type="showPass ? 'text' : 'password'" id="password" name="password" autocomplete="current-password" required
                            class="w-full py-2.5 pl-3 pr-10 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none transition"
                            placeholder="••••••••">
                        <button type="button" @click="showPass = !showPass"
                            :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700 dark:hover:text-zinc-200">
                            <span x-show="!showPass" class="inline-flex"><i data-lucide="eye" aria-hidden="true" class="w-4 h-4"></i></span>
                            <span x-show="showPass" x-cloak style="display: none;" class="inline-flex"><i data-lucide="eye-off" aria-hidden="true" class="w-4 h-4"></i></span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="checkbox checkbox-xs checkbox-neutral">
                        <span class="text-slate-600 dark:text-zinc-400 font-medium">Ingat saya</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-semibold text-[#2b4159] dark:text-sky-300 hover:underline">
                        Daftar akun &rarr;
                    </a>
                </div>

                <button type="submit" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 shadow-xs">
                    Masuk Sekarang
                </button>
            </form>

            <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                <a href="{{ route('admin.login') }}" class="block text-center text-sm font-semibold text-[#2b4159] hover:text-[#3b5978] dark:text-sky-300 dark:hover:text-sky-200">
                    Masuk sebagai pengurus koperasi
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
