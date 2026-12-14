@props(['light' => false, 'tagline' => true])
<a href="{{ route('landing') }}" {{ $attributes->class('group inline-flex items-center gap-3') }}>
    <x-logo-mark class="size-10 shrink-0 drop-shadow-[0_6px_12px_rgb(12_26_75/0.35)] transition duration-300 group-hover:-rotate-6" />
    <span class="leading-none">
        <span @class(['block font-display text-[1.45rem] font-bold tracking-tight', 'text-white' => $light, 'text-brand-950' => ! $light])>Uni<span @class(['text-sun' => $light, 'text-brand-600' => ! $light])>Tip</span></span>
        @if ($tagline)
            <span @class(['mt-1 block text-[9px] font-bold tracking-[0.24em] uppercase', 'text-white/45' => $light, 'text-slate-400' => ! $light])>Penitipan Mahasiswa</span>
        @endif
    </span>
</a>
