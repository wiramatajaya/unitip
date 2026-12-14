@props(['icon' => 'box', 'judul', 'teks' => null])
<div {{ $attributes->class('flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-white/60 px-6 py-14 text-center') }}>
    <div class="relative mb-5">
        <div class="absolute inset-0 rounded-full bg-brand-200 opacity-60 blur-xl"></div>
        <div class="relative grid size-16 place-items-center rounded-2xl bg-gradient-to-br from-brand-50 to-white text-brand-600 shadow-sm ring-1 ring-brand-100">
            <x-icon :name="$icon" class="size-8" />
        </div>
    </div>
    <h3 class="text-base font-bold text-slate-900">{{ $judul }}</h3>
    @if ($teks)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $teks }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
