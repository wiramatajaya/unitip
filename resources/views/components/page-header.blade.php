@props(['judul', 'sub' => null])
<div {{ $attributes->class('mb-8 flex flex-wrap items-end justify-between gap-4') }}>
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $judul }}</h1>
        @if ($sub)
            <p class="mt-1 text-sm text-slate-500">{{ $sub }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
