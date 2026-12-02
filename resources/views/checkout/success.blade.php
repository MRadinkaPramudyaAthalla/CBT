@extends('layouts.app', ['title' => in_array($order->status, ['paid', 'confirmed', 'ready_for_pickup', 'completed']) ? 'Pembayaran Berhasil' : 'Pembayaran'])

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">
    @include('partials.checkout-steps', ['step' => 3])

    @if(in_array($order->status, ['paid', 'confirmed', 'ready_for_pickup', 'completed']))
        {{-- STATUS LUNAS / SUDAH DIBAYAR --}}
        <div class="max-w-xl mx-auto bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-3">
                <div class="w-14 h-14 rounded-full bg-[#3b5978]/15 dark:bg-[#3b5978]/30 border border-[#3b5978]/30 dark:border-sky-800 text-[#2b4159] dark:text-sky-300 flex items-center justify-center mx-auto">
                    <i data-lucide="check" aria-hidden="true" class="w-7 h-7"></i>
                </div>

                <div>
                    <span class="badge badge-sm rounded-md text-[10px] font-bold uppercase tracking-wider bg-[#3b5978]/15 dark:bg-[#3b5978]/30 text-[#2b4159] dark:text-sky-300 border-[#3b5978]/25 dark:border-sky-800 mb-1.5 py-2 px-2.5">
                        Pembayaran Lunas
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-heading font-extrabold text-slate-900 dark:text-zinc-100 tracking-tight">
                        Pembayaran Berhasil!
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 mt-1 max-w-md mx-auto leading-relaxed">
                        Terima kasih! Pesanan Anda di <strong class="text-slate-800 dark:text-zinc-200">WikramaShop</strong> telah berhasil dibayar dan sedang disiapkan oleh petugas Koperasi SMK Wikrama Bogor.
                    </p>
                </div>
            </div>

            <div class="bg-slate-100/80 dark:bg-[#1f242d] rounded-xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-700">
                    <div>
                        <div class="text-[10px] uppercase font-semibold text-slate-400">Nomor Pesanan</div>
                        <div class="font-bold text-slate-900 dark:text-zinc-100 text-base sm:text-lg">{{ $order->order_number }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] uppercase font-semibold text-slate-400">Waktu Pesan</div>
                        <div class="text-xs font-semibold text-slate-700 dark:text-zinc-300 tabular-nums">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                    </div>
                </div>

                <div class="space-y-2 text-xs">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between py-1">
                            <div class="text-slate-800 dark:text-zinc-200 flex items-center gap-2">
                                <span class="font-bold text-slate-400 tabular-nums">{{ $item->quantity }}x</span>
                                <span class="font-semibold">{{ $item->product_name }}{{ $item->size ? ' · Ukuran ' . $item->size : '' }}</span>
                            </div>
                            <div class="font-bold tabular-nums text-slate-900 dark:text-zinc-100">{{ $item->formatted_subtotal }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase text-slate-900 dark:text-zinc-100 block">Total Pembayaran</span>
                        <span class="text-[10px] text-slate-400">Metode: {{ $order->payment_method === 'cod' ? 'Tunai di Kasir' : 'Midtrans Online' }}</span>
                    </div>
                    <div class="text-xl sm:text-2xl font-extrabold tabular-nums text-[#2b4159] dark:text-sky-300">
                        {{ $order->formatted_total }}
                    </div>
                </div>
            </div>

            <div class="space-y-2.5">
                <a href="https://wa.me/6281234567890?text=Halo%20Koperasi%20Wikrama%2C%20saya%20sudah%20membayar%20pesanan%20nomor%20%23{{ $order->order_number }}%20atas%20nama%20{{ urlencode($order->recipient_name) }}%20total%20{{ urlencode($order->formatted_total) }}.%20Mohon%20disiapkan%20ya."
                   target="_blank" rel="noopener noreferrer"
                   class="framer-btn btn btn-sm h-10 w-full rounded-xl text-xs font-semibold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-2">
                    <i data-lucide="message-circle" aria-hidden="true" class="w-4 h-4"></i>
                    <span>Konfirmasi ke WhatsApp Koperasi Wikrama</span>
                </a>
                <div class="flex gap-2.5">
                    <a href="{{ route('profile.show') }}" class="btn btn-sm h-10 flex-1 rounded-lg text-xs font-semibold text-slate-700 dark:text-zinc-200 bg-slate-100 dark:bg-[#1f242d] hover:bg-slate-200 dark:hover:bg-slate-800 border-slate-200 dark:border-slate-700">
                        Lihat Pesanan Saya
                    </a>
                    <a href="{{ route('shop.index') }}" class="btn btn-sm h-10 flex-1 rounded-lg text-xs font-semibold text-white bg-[#2b4159] hover:bg-[#1f3144] dark:bg-[#3b5978] dark:hover:bg-[#4a6b8a] border-0">
                        Belanja Lagi
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- HALAMAN PEMBAYARAN MIDTRANS SNAP + FALLBACK --}}
        <div class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-xl sm:text-2xl font-heading font-extrabold text-slate-900 dark:text-zinc-100 tracking-tight">
                    Pembayaran
                </h1>
                <span class="badge badge-sm rounded-md text-[10px] font-bold uppercase tracking-wider bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800 py-2.5 px-3">
                    Menunggu Pembayaran
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- KOLOM KIRI (8/12): MIDTRANS SNAP / KASIR --}}
                <div class="lg:col-span-8 space-y-4">
                    @if($order->payment_method !== 'cod')
                        @if(!empty($snapToken))
                            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 space-y-6 shadow-xs">
                                <div class="text-center space-y-2">
                                    <div class="w-14 h-14 rounded-2xl bg-[#3b5978]/15 dark:bg-[#3b5978]/30 text-[#2b4159] dark:text-sky-300 border border-[#3b5978]/25 flex items-center justify-center mx-auto">
                                        <i data-lucide="credit-card" aria-hidden="true" class="w-7 h-7"></i>
                                    </div>
                                    <h2 class="text-lg sm:text-xl font-heading font-bold text-slate-900 dark:text-zinc-100">
                                        Pilih Metode Pembayaran di Midtrans
                                    </h2>
                                    <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 max-w-md mx-auto">
                                        Klik tombol di bawah untuk membuka popup Midtrans. Anda bisa memilih QRIS, Virtual Account bank (BCA, Mandiri, BNI, BRI, Permata), Kartu Kredit/Debit, atau e-wallet.
                                    </p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div class="p-3.5 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 space-y-1">
                                        <div class="font-bold text-slate-800 dark:text-zinc-200">Virtual Account Bank</div>
                                        <div class="text-slate-500 dark:text-zinc-400">BCA, Mandiri, BNI, BRI, Permata, dan bank lainnya</div>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 space-y-1">
                                        <div class="font-bold text-slate-800 dark:text-zinc-200">QRIS &amp; E-Wallet</div>
                                        <div class="text-slate-500 dark:text-zinc-400">GoPay QRIS, ShopeePay QRIS, DANA, OVO, LinkAja</div>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-slate-100/80 dark:bg-[#1f242d] border border-slate-200 dark:border-slate-800 space-y-1 sm:col-span-2">
                                        <div class="font-bold text-slate-800 dark:text-zinc-200">Kartu Kredit / Debit</div>
                                        <div class="text-slate-500 dark:text-zinc-400">Visa, Mastercard, JCB, American Express</div>
                                    </div>
                                </div>

                                <div class="pt-1 flex justify-center">
                                    <button type="button" id="midtrans-pay-btn" class="framer-btn btn btn-sm h-11 px-8 rounded-xl text-xs font-bold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0 gap-2">
                                        <i data-lucide="shield-check" aria-hidden="true" class="w-4 h-4"></i>
                                        <span>Bayar Sekarang via Midtrans</span>
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 text-center space-y-4 shadow-xs">
                                <h2 class="text-lg sm:text-xl font-heading font-bold text-slate-900 dark:text-zinc-100">Scan QR Code</h2>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400">
                                    Scan QR Code di bawah ini menggunakan aplikasi pembayaran QRIS
                                </p>

                                <div class="flex justify-center my-3">
                                    <div class="p-4 bg-white rounded-2xl border border-slate-200 inline-flex items-center justify-center">
                                        {!! QrCode::size(250)->generate($code) !!}
                                    </div>
                                </div>

                                <small class="text-xs text-slate-500 dark:text-zinc-400 block">Kode: {{ $code }}</small>
                            </div>
                        @endif
                    @else
                        <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 text-center space-y-4 shadow-xs">
                            <h2 class="text-lg sm:text-xl font-heading font-bold text-slate-900 dark:text-zinc-100">Bayar di Kasir Koperasi</h2>
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 max-w-md mx-auto">
                                Tunjukkan kode pesanan <strong class="text-slate-800 dark:text-zinc-200">#{{ $order->order_number }}</strong> ke kasir Koperasi SMK Wikrama Bogor untuk melakukan pembayaran tunai.
                            </p>
                            <small class="text-xs text-slate-500 dark:text-zinc-400 block">Kode: {{ $order->order_number }}</small>
                        </div>
                    @endif
                </div>

                {{-- KOLOM KANAN (4/12): DETAIL PESANAN --}}
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-5 sm:p-6 space-y-3 shadow-xs">
                        <h2 class="text-base font-heading font-bold text-slate-900 dark:text-zinc-100 mb-3">Detail Pesanan</h2>

                        <div class="flex justify-between text-xs">
                            <span class="text-slate-500 dark:text-zinc-400">No. Pesanan</span>
                            <span class="font-semibold text-slate-900 dark:text-zinc-100">{{ $order->order_number }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-500 dark:text-zinc-400">Penerima</span>
                            <span class="font-semibold text-slate-900 dark:text-zinc-100 text-right">{{ $order->recipient_name }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-500 dark:text-zinc-400">Pengambilan</span>
                            <span class="text-slate-700 dark:text-zinc-300">{{ $order->pickup_method === 'pickup_school' ? 'Ambil di Sekolah' : 'Kirim ke Alamat' }}</span>
                        </div>

                        <hr class="border-slate-200 dark:border-slate-800">

                        <div class="space-y-1.5 text-xs">
                            @foreach($order->items as $item)
                                <div class="flex justify-between gap-2">
                                    <span class="text-slate-700 dark:text-zinc-300">{{ $item->quantity }}x {{ $item->product_name }}{{ $item->size ? ' · Ukuran ' . $item->size : '' }}</span>
                                    <span class="font-semibold tabular-nums text-slate-900 dark:text-zinc-100 shrink-0">{{ $item->formatted_subtotal }}</span>
                                </div>
                            @endforeach
                        </div>

                        <hr class="border-slate-200 dark:border-slate-800">

                        <div class="flex justify-between items-center pt-1 pb-2">
                            <span class="font-bold text-sm text-slate-900 dark:text-zinc-100">Total Bayar</span>
                            <span class="font-bold text-lg text-[#2b4159] dark:text-sky-300 tabular-nums">
                                {{ $order->formatted_total }}
                            </span>
                        </div>

                        @if($order->payment_method !== 'cod' && !empty($snapToken))
                            <button type="button" id="midtrans-pay-btn-side" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-bold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0">
                                Bayar Sekarang
                            </button>
                            <form id="pay-form" action="{{ route('checkout.confirm_payment', $order) }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        @else
                            <form id="pay-form" action="{{ route('checkout.confirm_payment', $order) }}" method="POST">
                                @csrf
                                <button type="submit" id="pay-btn" class="framer-btn btn btn-sm h-11 w-full rounded-xl text-xs font-bold text-white bg-[#3b5978] hover:bg-[#2f4964] border-0">
                                    <span id="pay-text">{{ $order->payment_method === 'qris' ? 'Cek Pembayaran' : 'Konfirmasi Pembayaran Kasir' }}</span>
                                    <span id="pay-loading" class="hidden inline-flex items-center gap-2">
                                        <span class="loading loading-spinner loading-xs"></span>Memeriksa pembayaran...
                                    </span>
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- Ganti Metode Pembayaran --}}
                    <div class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200 dark:border-slate-800 p-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs font-heading font-bold text-slate-900 dark:text-zinc-100">
                            <span>Ingin Ganti Metode?</span>
                            <span class="text-[10px] text-slate-400 uppercase font-semibold">{{ $order->payment_method === 'cod' ? 'Kasir COD' : 'Midtrans Online' }}</span>
                        </div>

                        @if($order->payment_method !== 'cod')
                            <form method="POST" action="{{ route('checkout.change_method', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="payment_method" value="cod">
                                <button type="submit" class="framer-btn btn btn-sm h-9 w-full rounded-lg text-xs font-semibold text-slate-700 dark:text-zinc-200 bg-slate-100 dark:bg-[#1f242d] hover:bg-slate-200 dark:hover:bg-slate-800 border-slate-200 dark:border-slate-700 gap-1.5">
                                    Ganti ke Bayar di Kasir
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('checkout.change_method', $order) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="payment_method" value="qris">
                                <button type="submit" class="framer-btn btn btn-sm h-9 w-full rounded-lg text-xs font-semibold text-white bg-[#2b4159] hover:bg-[#1f3144] dark:bg-[#3b5978] dark:hover:bg-[#4a6b8a] border-0 gap-1.5">
                                    Ganti ke Midtrans (QRIS / Bank VA)
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
    @if($order->status === 'pending' && $order->payment_method !== 'cod' && !empty($snapToken))
        <script src="{{ $snapScriptUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            function openMidtransSnap() {
                if (!window.snap) {
                    window.wikramaToast?.('error', 'Script Midtrans belum siap. Silakan muat ulang halaman.');
                    return;
                }

                window.snap.pay(@json($snapToken), {
                    onSuccess: function () {
                        document.getElementById('pay-form')?.submit();
                    },
                    onPending: function () {
                        window.wikramaToast?.('info', 'Pembayaran menunggu diselesaikan. Silakan selesaikan sesuai instruksi.');
                    },
                    onError: function () {
                        window.wikramaToast?.('error', 'Pembayaran gagal diproses. Silakan coba lagi.');
                    },
                    onClose: function () {
                        window.wikramaToast?.('info', 'Jendela pembayaran ditutup. Klik Bayar Sekarang untuk melanjutkan.');
                    }
                });
            }

            document.getElementById('midtrans-pay-btn')?.addEventListener('click', openMidtransSnap);
            document.getElementById('midtrans-pay-btn-side')?.addEventListener('click', openMidtransSnap);
        </script>
    @else
        <script>
            const payForm = document.getElementById('pay-form');
            if (payForm) {
                payForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const btn = document.getElementById('pay-btn');
                    if (btn) btn.disabled = true;
                    document.getElementById('pay-text')?.classList.add('hidden');
                    document.getElementById('pay-loading')?.classList.remove('hidden');

                    // simulasi proses cek pembayaran, lalu simpan data
                    setTimeout(() => e.target.submit(), 2500);
                });
            }
        </script>
    @endif
@endpush
