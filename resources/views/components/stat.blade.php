@props(['label', 'value', 'icon' => 'chart', 'warna' => 'brand', 'href' => null, 'catatan' => null])
@php
    $tema = [
        'brand' => 'from-brand-500 to-brand-700 shadow-brand-500/30',
        'amber' => 'from-amber-400 to-orange-500 shadow-amber-500/30',
        'sky' => 'from-sky-400 to-blue-600 shadow-sky-500/30',
        'emerald' => 'from-emerald-400 to-teal-600 shadow-emerald-500/30',
        'rose' => 'from-rose-400 to-pink-600 shadow-rose-500/30',
    ][$warna];
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['card relative overflow-hidden p-5', 'card-hover' => $href]) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $value }}</p>
        </div>
        <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-gradient-to-br text-white shadow-lg {{ $tema }}">
            <x-icon :name="$icon" class="size-5" />
        </span>
    </div>
    @if ($catatan)
        <p class="mt-3 text-xs text-slate-500">{{ $catatan }}</p>
    @endif
</{{ $tag }}>
