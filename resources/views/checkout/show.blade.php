@extends('layouts.app', ['title' => 'Pembayaran & Checkout'])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- Header Breadcrumb & Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200 dark:border-zinc-800">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-zinc-400 mb-1">
                <a href="{{ route('shop.index') }}" class="hover:text-slate-900 dark:hover:text-white transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('cart.index') }}" class="hover:text-slate-900 dark:hover:text-white transition">Keranjang</a>
                <span>/</span>
                <span class="text-slate-900 dark:text-zinc-100 font-semibold">Konfirmasi Pembayaran</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 dark:text-zinc-100 tracking-tight">Konfirmasi Pesanan & Pembayaran</h1>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Pilih jadwal pengambilan seragam di sekolah atau pengiriman ke rumah.</p>
        </div>
        <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#2b4159] dark:text-sky-300 hover:underline transition">
            <i data-lucide="arrow-left" aria-hidden="true" class="w-4 h-4"></i>
            <span>Kembali ke Keranjang</span>
        </a>
    </div>

    @include('partials.checkout-steps', ['step' => 2])

    @if($errors->any())
        <div role="alert" class="alert bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs rounded-xl flex items-start gap-3">
            <i data-lucide="alert-triangle" aria-hidden="true" class="w-4 h-4 shrink-0 mt-0.5"></i>
            <div class="space-y-1">
                <div class="font-bold">Mohon periksa kembali formulir Anda:</div>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form x-data="{ pickup: '{{ old('pickup_method', 'pickup_school') }}', payment: '{{ old('payment_method', 'qris') }}', submitting: false }"
          @submit="submitting = true"
          method="POST" action="{{ route('checkout.process') }}"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        @csrf

        <!-- LEFT 7 COLS: FORM & DETAIL PENGIRIMAN -->
        <div class="lg:col-span-7 space-y-5">

            <!-- Step 1: Metode Pengambilan / Pengiriman -->
            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-[#3b5978] text-white flex items-center justify-center text-[11px] font-bold">1</span>
                        <span>Metode Pengambilan Barang</span>
                    </h2>
                    <span class="text-[11px] text-slate-400 font-medium">Pilih salah satu</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- Option A: Pickup at School -->
                    <label :class="pickup === 'pickup_school' ? 'border-2 border-[#3b5978] dark:border-sky-400 bg-slate-100/70 dark:bg-[#1f242d]' : 'border border-slate-200 dark:border-slate-800 hover:border-slate-400 bg-[#f8fafc] dark:bg-[#171a21]'"
                           class="relative p-4 rounded-lg cursor-pointer flex flex-col justify-between space-y-2 transition">
                        <div class="flex items-start justify-between">
                            <div class="space-y-0.5">
                                <span class="inline-flex items-center gap-1.5 font-heading font-bold text-xs text-slate-900 dark:text-zinc-100">
                                    <i data-lucide="building-2" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300"></i>
                                    <span>Ambil di Gedung Wikrama</span>
                                </span>
                                <div class="text-[11px] text-[#2b4159] dark:text-sky-300 font-semibold">Gratis Biaya Pengambilan</div>
                            </div>
                            <input type="radio" name="pickup_method" value="pickup_school" x-model="pickup" class="radio radio-xs radio-neutral">
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-zinc-400 leading-relaxed">
                            Ambil langsung di Koperasi WikramaShop (Gedung Wikrama). Bebas antre, tinggal tunjukkan nomor pesanan.
                        </p>
                    </label>

                    <!-- Option B: Home Delivery -->
                    <label :class="pickup === 'delivery' ? 'border-2 border-[#3b5978] dark:border-sky-400 bg-slate-100/70 dark:bg-[#1f242d]' : 'border border-slate-200 dark:border-slate-800 hover:border-slate-400 bg-[#f8fafc] dark:bg-[#171a21]'"
                           class="relative p-4 rounded-lg cursor-pointer flex flex-col justify-between space-y-2 transition">
                        <div class="flex items-start justify-between">
                            <div class="space-y-0.5">
                                <span class="inline-flex items-center gap-1.5 font-heading font-bold text-xs text-slate-900 dark:text-zinc-100">
                                    <i data-lucide="home" aria-hidden="true" class="w-4 h-4 text-slate-600 dark:text-zinc-300"></i>
                                    <span>Pengiriman ke Rumah</span>
                                </span>
                                <div class="text-[11px] text-slate-500 font-medium">Kurir Ekspedisi Sekolah</div>
                            </div>
                            <input type="radio" name="pickup_method" value="delivery" x-model="pickup" class="radio radio-xs radio-neutral">
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-zinc-400 leading-relaxed">
                            Paket seragam dikirim langsung ke alamat rumah Anda melalui ekspedisi kurir mitra.
                        </p>
                    </label>
                </div>
                @error('pickup_method')
                    <p class="text-sm font-medium text-rose-700 dark:text-rose-300" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <!-- Step 2: Data Penerima & Pengiriman -->
            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-[#3b5978] text-white flex items-center justify-center text-[11px] font-bold">2</span>
                        <span>Identitas Penerima</span>
                    </h2>
                    <span class="text-[11px] text-slate-400">Data untuk verifikasi pengambilan</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="recipient_name" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">Nama Lengkap Siswa / Wali *</label>
                        <input type="text" id="recipient_name" name="recipient_name" autocomplete="name" required
                            value="{{ old('recipient_name', $user->name) }}"
                            @if($errors->has('recipient_name')) aria-invalid="true" aria-describedby="recipient-name-error" @endif
                            class="w-full py-2.5 px-3 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none text-slate-900 dark:text-white font-medium"
                            placeholder="Contoh: Muhammad Rayhan">
                        @error('recipient_name')
                            <p id="recipient-name-error" class="mt-1.5 text-sm font-medium text-rose-700 dark:text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="recipient_phone" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">Nomor WhatsApp Aktif *</label>
                        <input type="tel" id="recipient_phone" name="recipient_phone" autocomplete="tel" inputmode="tel" required
                            value="{{ old('recipient_phone', $user->phone) }}"
                            @if($errors->has('recipient_phone')) aria-invalid="true" aria-describedby="recipient-phone-error" @endif
                            class="w-full py-2.5 px-3 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none text-slate-900 dark:text-white font-medium"
                            placeholder="081234567890">
                        @error('recipient_phone')
                            <p id="recipient-phone-error" class="mt-1.5 text-sm font-medium text-rose-700 dark:text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Schedule Box for Pickup -->
                <div x-show="pickup === 'pickup_school'" x-transition class="p-3.5 rounded-lg bg-slate-100 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-700 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-[#3b5978]/15 dark:bg-[#3b5978]/30 text-[#2b4159] dark:text-sky-300 flex items-center justify-center shrink-0">
                        <i data-lucide="calendar" aria-hidden="true" class="w-4 h-4"></i>
                    </div>
                    <div class="text-[11px] text-slate-800 dark:text-zinc-200 leading-tight">
                        <span class="font-bold block">Jadwal Pengambilan Koperasi:</span>
                        <span class="text-slate-500 dark:text-zinc-400">Senin - Jumat, pukul 07.30 - 15.30 WIB di Ruang Koperasi Gedung Wikrama.</span>
                    </div>
                </div>

                <!-- Dynamic Address Container -->
                <div x-show="pickup === 'delivery'" x-cloak x-transition class="space-y-1">
                    <label for="shipping_address" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1">Alamat Lengkap Tujuan Pengiriman *</label>
                    <textarea id="shipping_address" name="shipping_address" rows="3" :required="pickup === 'delivery'"
                        @if($errors->has('shipping_address')) aria-invalid="true" aria-describedby="shipping-address-error" @endif
                        class="w-full py-2.5 px-3 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none text-slate-900 dark:text-white leading-relaxed font-medium"
                        placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota Bogor...">{{ old('shipping_address', $user->address) }}</textarea>
                    @error('shipping_address')
                        <p id="shipping-address-error" class="text-sm font-medium text-rose-700 dark:text-rose-300">{{ $message }}</p>
                    @enderror
                    <span class="text-[11px] text-slate-500">Pastikan alamat jelas dan dapat dijangkau kurir pengiriman.</span>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-700 dark:text-zinc-300 mb-1.5">Catatan Tambahan (Opsional)</label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes') }}" autocomplete="off"
                        @if($errors->has('notes')) aria-invalid="true" aria-describedby="notes-error" @endif
                        class="w-full py-2.5 px-3 text-xs bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-lg focus:bg-white dark:focus:bg-zinc-900 focus:border-slate-900 focus:outline-none text-slate-900 dark:text-white font-medium"
                        placeholder="Contoh: Kelas X PPLG 2 / Titip di guru piket">
                    @error('notes')
                        <p id="notes-error" class="mt-1.5 text-sm font-medium text-rose-700 dark:text-rose-300">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Step 3: Metode Pembayaran -->
            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-[#3b5978] text-white flex items-center justify-center text-[11px] font-bold">3</span>
                        <span>Metode Pembayaran</span>
                    </h2>
                    <span class="text-[11px] text-slate-400 font-medium">Pilih pembayaran</span>
                </div>

                <div class="space-y-3">
                    <!-- Option QRIS -->
                    <label :class="payment === 'qris' ? 'border-2 border-[#3b5978] dark:border-sky-400 bg-slate-100/70 dark:bg-[#1f242d]' : 'border border-slate-200 dark:border-slate-800 hover:border-slate-400 bg-[#f8fafc] dark:bg-[#171a21]'"
                           class="p-4 rounded-lg cursor-pointer flex flex-col gap-3 transition">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="qris" x-model="payment" class="radio radio-xs radio-neutral">
                                <div>
                                    <div class="font-bold text-xs text-slate-900 dark:text-zinc-100 flex items-center gap-2">
                                        <span>Pembayaran Online (Midtrans)</span>
                                        <span class="badge badge-xs bg-[#3b5978] text-white border-0 font-bold py-2 px-2">INSTAN</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 dark:text-zinc-400 mt-0.5">QRIS, Virtual Account (BCA, Mandiri, BNI, BRI, Permata), GoPay, ShopeePay, &amp; Kartu.</div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center flex-wrap gap-1.5 pt-2 border-t border-slate-200 dark:border-slate-700">
                            <span class="px-2 py-0.5 bg-white dark:bg-zinc-800 text-slate-700 dark:text-zinc-300 border border-slate-200 dark:border-zinc-700 rounded text-[10px] font-bold">GoPay QRIS</span>
                            <span class="px-2 py-0.5 bg-white dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 border border-slate-200 dark:border-zinc-700 rounded text-[10px] font-medium">VA BCA / Mandiri / BNI / BRI / Permata</span>
                            <span class="px-2 py-0.5 bg-white dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 border border-slate-200 dark:border-zinc-700 rounded text-[10px] font-medium">ShopeePay</span>
                            <span class="px-2 py-0.5 bg-white dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 border border-slate-200 dark:border-zinc-700 rounded text-[10px] font-medium">Kartu Visa / Mastercard</span>
                        </div>
                    </label>

                    <!-- Option Bayar di Kasir (COD) -->
                    <label :class="payment === 'cod' ? 'border-2 border-[#3b5978] dark:border-sky-400 bg-slate-100/70 dark:bg-[#1f242d]' : 'border border-slate-200 dark:border-slate-800 hover:border-slate-400 bg-[#f8fafc] dark:bg-[#171a21]'"
                           class="p-4 rounded-lg cursor-pointer flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="payment_method" value="cod" x-model="payment" class="radio radio-xs radio-neutral">
                            <div>
                                <div class="font-bold text-xs text-slate-900 dark:text-zinc-100">Bayar Tunai di Kasir (Koperasi Wikrama)</div>
                                <div class="text-[11px] text-slate-500 dark:text-zinc-400 mt-0.5">Bayar langsung secara tunai saat mengambil pesanan di Gedung Wikrama</div>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold text-[#2b4159] dark:text-sky-300 self-end sm:self-center">Bayar di Tempat</span>
                    </label>
                </div>
                @error('payment_method')
                    <p class="text-sm font-medium text-rose-700 dark:text-rose-300" role="alert">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- RIGHT 5 COLS: SUMMARY -->
        <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">
            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-xl border border-slate-200 dark:border-slate-800 p-6 space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-zinc-800">
                    <h2 class="text-xs font-heading font-bold uppercase tracking-wider text-slate-900 dark:text-zinc-100">
                        Rincian Pesanan
                    </h2>
                    <span class="text-xs font-semibold text-slate-500">{{ $items->count() }} Produk</span>
                </div>

                <div class="space-y-3.5 max-h-72 overflow-y-auto pr-1">
                    @foreach($items as $item)
                        @php $prod = $item->product; @endphp
                        <div class="flex items-center gap-3 text-xs">
                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" width="48" height="48" loading="lazy" class="w-12 h-12 rounded-lg object-cover border border-slate-200 dark:border-zinc-800 shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-slate-900 dark:text-zinc-100 truncate">{{ $prod->name }}</div>
                                <div class="text-[11px] text-slate-500 tabular-nums">{{ $item->quantity }}x {{ $prod->formatted_price }}</div>
                                @if($item->size !== '')
                                    <div class="text-[11px] font-semibold text-slate-700 dark:text-zinc-300">Ukuran: {{ $item->size }}</div>
                                @endif
                            </div>
                            <div class="font-bold tabular-nums text-slate-900 dark:text-zinc-100">{{ $item->formatted_subtotal }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-slate-200 dark:border-zinc-800 space-y-2 text-xs">
                    <div class="flex items-center justify-between text-slate-500 dark:text-zinc-400">
                        <span>Total Tagihan Produk</span>
                        <span class="font-bold tabular-nums text-slate-900 dark:text-zinc-100">{{ $formattedSubtotal }}</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500 dark:text-zinc-400">
                        <span>Ongkos Kirim / Pengambilan</span>
                        <span class="font-bold text-[#2b4159] dark:text-sky-300">Gratis (Rp 0)</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500 dark:text-zinc-400">
                        <span>Biaya Administrasi</span>
                        <span class="font-bold text-[#2b4159] dark:text-sky-300">Gratis (Rp 0)</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 dark:border-zinc-800 flex items-baseline justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-slate-900 dark:text-zinc-100 block">Total Akhir</span>
                        <span class="text-[10px] text-slate-400">Termasuk seluruh biaya</span>
                    </div>
                    <div class="text-2xl font-extrabold tabular-nums text-slate-900 dark:text-zinc-100">{{ $formattedSubtotal }}</div>
                </div>

                <button type="submit" :disabled="submitting" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-2 shadow-xs">
                    <span x-show="submitting" x-cloak class="loading loading-spinner loading-xs"></span>
                    <span x-show="!submitting" class="inline-flex"><i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i></span>
                    <span x-text="submitting ? 'Memproses Pesanan...' : 'Lanjutkan Pembayaran'"></span>
                </button>
            </div>

            <div class="p-4 rounded-xl bg-[#f8fafc] dark:bg-[#171a21] border border-slate-200 dark:border-slate-800 text-xs text-slate-500 dark:text-zinc-400 space-y-1.5">
                <div class="flex items-center gap-2 font-bold text-slate-800 dark:text-zinc-200">
                    <i data-lucide="shield-check" aria-hidden="true" class="w-4 h-4 text-[#3b5978] dark:text-sky-300 shrink-0"></i>
                    <span>Jaminan Resmi Koperasi Wikrama</span>
                </div>
                <p class="text-[11px] leading-relaxed">
                    Setiap transaksi dicatat resmi oleh pengurus Koperasi SMK Wikrama Bogor dengan jaminan penukaran ukuran jika diperlukan.
                </p>
            </div>
        </div>

    </form>

</div>
@endsection
