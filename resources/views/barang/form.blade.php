<x-layouts.app :title="$barang->exists ? 'Ubah Barang' : 'Tambah Barang'">
    <a href="{{ route('barang.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-600"><x-icon name="arrow-left" class="size-4" /> Barang saya</a>
    <x-page-header :judul="$barang->exists ? 'Ubah barang' : 'Tambah barang baru'" sub="Berat dan ukuran menentukan tarif per hari." />

    <form method="POST" enctype="multipart/form-data" x-data="{ preview: @js($barang->gambar_barang ? asset('storage/'.$barang->gambar_barang) : null), ukuran: @js(old('ukuran', $barang->ukuran)) }"
          action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($barang->exists)
            @method('PUT')
        @endif

        <div class="card space-y-5 lg:col-span-2">
            <div>
                <label class="label" for="nama_barang">Nama barang</label>
                <input class="input" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" placeholder="Contoh: Koper hitam 24 inch" required>
                @error('nama_barang')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label">Ukuran</label>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($ukuran as $u)
                        <label class="cursor-pointer">
                            <input type="radio" name="ukuran" value="{{ $u }}" x-model="ukuran" class="peer sr-only" required>
                            <div class="rounded-2xl border-2 border-slate-200 p-4 text-center transition peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:shadow-lg peer-checked:shadow-brand-500/10 hover:border-brand-200">
                                <x-icon name="box" :class="'mx-auto text-brand-600 '.['size-5', 'size-7', 'size-9'][min($loop->index, 2)]" />
                                <p class="mt-2 text-sm font-bold text-slate-900 capitalize">{{ $u }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('ukuran')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="berat">Berat (kg)</label>
                <div class="relative">
                    <input class="input pr-12" id="berat" type="number" step="0.1" min="0.1" name="berat" value="{{ old('berat', $barang->berat) }}" required>
                    <span class="absolute top-1/2 right-4 -translate-y-1/2 text-sm font-semibold text-slate-400">kg</span>
                </div>
                @error('berat')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="deskripsi">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
                <textarea class="input" id="deskripsi" name="deskripsi" rows="3" placeholder="Isi, kondisi, atau catatan khusus untuk petugas">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <p class="label">Foto barang</p>
                <label class="group relative flex aspect-square cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 text-center transition hover:border-brand-300">
                    <img x-show="preview" :src="preview" class="absolute inset-0 size-full object-cover" x-cloak>
                    <div x-show="!preview" class="p-6">
                        <span class="mx-auto mb-3 grid size-12 place-items-center rounded-xl bg-white text-brand-600 shadow-sm transition group-hover:scale-110"><x-icon name="camera" /></span>
                        <p class="text-sm font-bold text-slate-700">Unggah foto</p>
                        <p class="text-xs text-slate-500">Maks. 2 MB</p>
                    </div>
                    <input type="file" name="gambar_barang" accept="image/*" class="sr-only"
                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
                </label>
            </div>
            <div class="flex gap-3">
                <button class="btn-primary flex-1"><x-icon name="check" class="size-4" /> Simpan</button>
                <a href="{{ route('barang.index') }}" class="btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</x-layouts.app>
