@props(['light' => false])
<a href="{{ route('landing') }}" {{ $attributes->class('group inline-flex items-center gap-2.5') }}>
    <span class="relative grid size-9 place-items-center rounded-xl bg-brand-gradient text-white shadow-lg shadow-brand-600/30 transition group-hover:rotate-6">
        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>
        <span class="absolute -top-1 -right-1 size-3 rounded-full border-2 border-white bg-amber-400"></span>
    </span>
    <span @class(['text-xl font-extrabold tracking-tight', 'text-white' => $light, 'text-slate-900' => ! $light])>Uni<span @class(['text-brand-300' => $light, 'text-brand-600' => ! $light])>Tip</span></span>
</a>
