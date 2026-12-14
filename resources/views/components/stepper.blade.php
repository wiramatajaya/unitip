@props(['status'])
@php
    $langkah = [
        ['Diajukan', 'receipt'],
        ['Dibayar', 'wallet'],
        ['Disimpan', 'warehouse'],
        ['Diambil', 'check-circle'],
    ];
    $selesai = match ($status->value) {
        'MENUNGGU_PEMBAYARAN' => 1,
        'MENUNGGU_BARANG' => 2,
        'DISIMPAN' => 3,
        'SELESAI' => 4,
        default => 1,
    };
    $batal = $status->value === 'DIBATALKAN';
@endphp
<ol {{ $attributes->class('flex items-center') }}>
    @foreach ($langkah as $i => [$label, $ikon])
        @php
            $done = ! $batal && $i < $selesai;
            $aktif = ! $batal && $i === $selesai;
        @endphp
        <li class="flex flex-1 items-center last:flex-none">
            <div class="flex flex-col items-center gap-1.5">
                <span @class([
                    'grid size-9 place-items-center rounded-full ring-4 transition',
                    'bg-brand-600 text-white ring-brand-100' => $done,
                    'bg-white text-brand-600 ring-brand-200 border-2 border-brand-500 animate-pulse' => $aktif,
                    'bg-slate-100 text-slate-400 ring-white' => ! $done && ! $aktif && ! ($batal && $i === 0),
                    'bg-rose-500 text-white ring-rose-100' => $batal && $i === 0,
                ])>
                    <x-icon :name="$batal && $i === 0 ? 'x' : ($done ? 'check' : $ikon)" class="size-4" />
                </span>
                <span @class(['text-[11px] font-semibold whitespace-nowrap', 'text-slate-900' => $done || $aktif, 'text-slate-400' => ! $done && ! $aktif])>
                    {{ $batal && $i === 0 ? 'Dibatalkan' : $label }}
                </span>
            </div>
            @unless ($loop->last)
                <div class="mx-2 mb-5 h-1 flex-1 rounded-full {{ $done && $i + 1 < $selesai ? 'bg-brand-500' : ($done ? 'bg-gradient-to-r from-brand-500 to-slate-200' : 'bg-slate-200') }}"></div>
            @endunless
        </li>
    @endforeach
</ol>
