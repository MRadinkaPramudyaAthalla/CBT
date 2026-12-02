@extends('layouts.app', ['title' => 'Portal Pengurus Koperasi'])

@section('content')
<div class="min-h-[calc(100vh-14rem)] flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md">

        <!-- Header -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#3b5978] text-white mb-3 shadow-xs">
                <i data-lucide="lock" aria-hidden="true" class="w-5 h-5"></i>
            </div>
            <h1 class="text-2xl font-heading font-extrabold text-slate-900 dark:text-zinc-100 tracking-tight">Portal Pengurus Koperasi</h1>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">Manajemen Inventaris, Stok & Verifikasi Pengambilan Barang</p>
        </div>

        <div x-data="{ showPass: false }" class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 space-y-5">
            @if($errors->any())
                <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 p-3 text-sm text-rose-800 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">
                        Email Administrator
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                        @if($errors->has('email')) aria-invalid="true" aria-describedby="admin-email-error" @endif
                        class="w-full py-2.5 px-3 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg text-xs text-slate-900 dark:text-white placeholder:text-slate-400 focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none transition"
                        placeholder="Email pengurus">
                    @error('email')
                        <p id="admin-email-error" class="mt-1.5 text-sm font-medium text-rose-700 dark:text-rose-300">{{ $message }}</p>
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

                <div class="pt-2">
                    <button type="submit" class="framer-btn btn btn-sm h-10 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0">
                        Masuk Dashboard Inventaris
                    </button>
                </div>
            </form>

            <div class="pt-4 border-t border-slate-200 dark:border-zinc-800 text-center">
                <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 dark:hover:text-white">
                    &larr; Kembali ke Login Siswa
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
