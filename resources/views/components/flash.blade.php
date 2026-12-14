@php
    $pesan = collect([
        ['success', session('success')],
        ['error', session('error')],
    ])->filter(fn ($p) => filled($p[1]));
@endphp

<div class="pointer-events-none fixed top-5 right-5 z-[60] flex w-full max-w-sm flex-col gap-3">
    @foreach ($pesan as [$jenis, $teks])
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
             x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-8 opacity-0"
             x-transition:leave="transition duration-200" x-transition:leave-end="translate-x-8 opacity-0"
             class="pointer-events-auto flex items-start gap-3 rounded-2xl border bg-white/95 p-4 shadow-xl shadow-slate-900/10 backdrop-blur {{ $jenis === 'success' ? 'border-emerald-200' : 'border-rose-200' }}">
            <span class="grid size-8 shrink-0 place-items-center rounded-full {{ $jenis === 'success' ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                <x-icon :name="$jenis === 'success' ? 'check' : 'alert'" class="size-4" />
            </span>
            <div class="flex-1 pt-1 text-sm">
                <p class="font-semibold text-slate-900">{{ $jenis === 'success' ? 'Berhasil' : 'Perhatian' }}</p>
                <p class="mt-0.5 text-slate-600">{{ $teks }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600"><x-icon name="x" class="size-4" /></button>
        </div>
    @endforeach
</div>

@if ($errors->any())
    <div class="mb-6 flex gap-3 rounded-2xl border border-rose-200 bg-rose-50/70 p-4 text-sm text-rose-800">
        <x-icon name="alert" class="mt-0.5 size-5 shrink-0 text-rose-500" />
        <ul class="space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
