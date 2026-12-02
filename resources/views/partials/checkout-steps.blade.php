@php
    $currentStep = $step ?? 1;
    $steps = [
        1 => 'Keranjang Belanja',
        2 => 'Konfirmasi & Pengambilan',
        3 => 'Pembayaran & Selesai',
    ];
@endphp

<nav aria-label="Tahapan belanja" class="bg-[#f8fafc] dark:bg-[#171a21] rounded-2xl border border-slate-200/90 dark:border-slate-800 px-4 py-3 sm:px-6">
    <ol class="flex items-center justify-between gap-2 text-xs">
        @foreach($steps as $num => $label)
            @php
                $isDone = $num < $currentStep;
                $isActive = $num === $currentStep;
            @endphp
            <li class="flex items-center gap-2 {{ $num < 3 ? 'flex-1' : '' }}">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0 {{ $isDone || $isActive ? 'bg-[#3b5978] text-white' : 'bg-slate-200/80 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                    @if($isDone)
                        <i data-lucide="check" aria-hidden="true" class="w-3.5 h-3.5"></i>
                    @else
                        {{ $num }}
                    @endif
                </span>
                <span class="font-semibold truncate {{ $isActive ? 'text-[#2b4159] dark:text-sky-300' : ($isDone ? 'text-slate-700 dark:text-slate-200' : 'text-slate-400 dark:text-slate-500') }} hidden sm:inline">
                    {{ $label }}
                </span>
                @if($num < 3)
                    <span class="h-px flex-1 {{ $isDone ? 'bg-[#3b5978]' : 'bg-slate-200 dark:bg-slate-800' }} mx-1"></span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
