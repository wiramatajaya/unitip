@props(['nama', 'size' => 'size-9 text-sm'])
@php
    $inisial = collect(explode(' ', trim($nama)))->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->join('');
    $warna = ['from-brand-400 to-brand-700', 'from-indigo-400 to-indigo-700', 'from-amber-400 to-orange-600', 'from-sky-400 to-blue-600', 'from-emerald-400 to-teal-600'][crc32($nama) % 5];
@endphp
<span {{ $attributes->class(['grid shrink-0 place-items-center rounded-full bg-gradient-to-br font-bold text-white ring-2 ring-white', $size, $warna]) }}>{{ $inisial }}</span>
