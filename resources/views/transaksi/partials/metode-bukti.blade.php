<div>
    <label class="label">Metode pembayaran</label>
    <div class="grid grid-cols-3 gap-2">
        @foreach ($metodePembayaran as $m)
            <label class="cursor-pointer">
                <input type="radio" name="metode" value="{{ $m }}" class="peer sr-only" @checked($loop->first) required>
                <span class="block rounded-xl border-2 border-slate-200 py-2 text-center text-xs font-bold text-slate-600 uppercase transition peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-700">{{ $m }}</span>
            </label>
        @endforeach
    </div>
</div>
<div x-data="{ nama: null }">
    <label class="label">Bukti bayar</label>
    <label class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-slate-200 px-4 py-3 transition hover:border-brand-300 hover:bg-brand-50/40">
        <x-icon name="image" class="size-5 shrink-0 text-slate-400" />
        <span class="truncate text-sm text-slate-600" x-text="nama || 'Pilih gambar (maks. 2 MB)'"></span>
        <input type="file" name="bukti_bayar" accept="image/*" class="sr-only" required @change="nama = $event.target.files[0]?.name">
    </label>
</div>
