<x-layouts.app :title="$tarif->exists ? 'Ubah Tarif' : 'Tambah Tarif'">
    <a href="{{ route('admin.tarif.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-600"><x-icon name="arrow-left" class="size-4" /> Tarif</a>
    <x-page-header :judul="$tarif->exists ? 'Ubah tarif '.$tarif->ukuran : 'Tambah tarif'" />

    <form method="POST" class="grid max-w-4xl gap-6 md:grid-cols-5"
          x-data="{ ukuran: @js(old('ukuran', $tarif->ukuran) ?? ''), berat: @js(old('maks_berat', $tarif->maks_berat) ?? ''), harga: @js(old('harga_per_hari', $tarif->harga_per_hari) ?? '') }"
          action="{{ $tarif->exists ? route('admin.tarif.update', $tarif) : route('admin.tarif.store') }}">
        @csrf
        @if ($tarif->exists)
            @method('PUT')
        @endif
        <div class="card space-y-5 md:col-span-3">
            <div>
                <label class="label" for="ukuran">Ukuran</label>
                <input class="input" id="ukuran" name="ukuran" x-model="ukuran" placeholder="kecil / sedang / besar" required>
                @error('ukuran')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="maks_berat">Berat maksimal</label>
                <div class="relative">
                    <input class="input pr-12" id="maks_berat" type="number" step="0.1" min="0.1" name="maks_berat" x-model="berat" required>
                    <span class="absolute top-1/2 right-4 -translate-y-1/2 text-sm font-semibold text-slate-400">kg</span>
                </div>
                @error('maks_berat')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="harga_per_hari">Harga per hari</label>
                <div class="relative">
                    <span class="absolute top-1/2 left-4 -translate-y-1/2 text-sm font-semibold text-slate-400">Rp</span>
                    <input class="input pl-11" id="harga_per_hari" type="number" step="500" min="0" name="harga_per_hari" x-model="harga" required>
                </div>
                @error('harga_per_hari')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="flex gap-3">
                <button class="btn-primary"><x-icon name="check" class="size-4" /> Simpan</button>
                <a href="{{ route('admin.tarif.index') }}" class="btn-secondary">Batal</a>
            </div>
        </div>

        <div class="md:col-span-2">
            <p class="mb-3 text-sm font-bold text-slate-500">Pratinjau</p>
            <div class="rounded-3xl bg-brand-gradient p-6 text-white shadow-xl shadow-brand-600/30">
                <p class="text-sm font-bold tracking-wider text-brand-200 uppercase" x-text="ukuran || 'ukuran'"></p>
                <p class="mt-3 text-3xl font-extrabold" x-text="rupiah(harga || 0)"></p>
                <p class="text-sm text-brand-200">per hari</p>
                <p class="mt-4 text-sm text-brand-100" x-text="'Maksimal ' + (berat || 0) + ' kg per barang'"></p>
                <div class="mt-5 space-y-1 border-t border-white/20 pt-4 text-sm">
                    <p class="flex justify-between"><span class="text-brand-200">1 minggu</span><span class="font-bold" x-text="rupiah((harga || 0) * 7)"></span></p>
                    <p class="flex justify-between"><span class="text-brand-200">1 bulan</span><span class="font-bold" x-text="rupiah((harga || 0) * 30)"></span></p>
                </div>
            </div>
        </div>
    </form>
</x-layouts.app>
