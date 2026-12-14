<x-layouts.app :title="$tarif->exists ? 'Ubah Tarif' : 'Tambah Tarif'">
    <h1 class="mb-6 text-2xl font-bold">{{ $tarif->exists ? 'Ubah Tarif' : 'Tambah Tarif' }}</h1>

    <div class="card max-w-md">
        <form method="POST" class="space-y-4"
              action="{{ $tarif->exists ? route('admin.tarif.update', $tarif) : route('admin.tarif.store') }}">
            @csrf
            @if ($tarif->exists)
                @method('PUT')
            @endif
            <div>
                <label class="label" for="ukuran">Ukuran</label>
                <input class="input" id="ukuran" name="ukuran" value="{{ old('ukuran', $tarif->ukuran) }}" placeholder="kecil / sedang / besar" required>
            </div>
            <div>
                <label class="label" for="maks_berat">Maks. berat (kg)</label>
                <input class="input" id="maks_berat" type="number" step="0.1" min="0.1" name="maks_berat" value="{{ old('maks_berat', $tarif->maks_berat) }}" required>
            </div>
            <div>
                <label class="label" for="harga_per_hari">Harga per hari (Rp)</label>
                <input class="input" id="harga_per_hari" type="number" step="500" min="0" name="harga_per_hari" value="{{ old('harga_per_hari', $tarif->harga_per_hari) }}" required>
            </div>
            <div class="flex gap-2">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('admin.tarif.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
