<x-layouts.app :title="$barang->exists ? 'Ubah Barang' : 'Tambah Barang'">
    <h1 class="mb-6 text-2xl font-bold">{{ $barang->exists ? 'Ubah Barang' : 'Tambah Barang' }}</h1>

    <div class="card max-w-xl">
        <form method="POST" enctype="multipart/form-data" class="space-y-4"
              action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}">
            @csrf
            @if ($barang->exists)
                @method('PUT')
            @endif
            <div>
                <label class="label" for="nama_barang">Nama barang</label>
                <input class="input" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="berat">Berat (kg)</label>
                    <input class="input" id="berat" type="number" step="0.1" min="0.1" name="berat" value="{{ old('berat', $barang->berat) }}" required>
                </div>
                <div>
                    <label class="label" for="ukuran">Ukuran</label>
                    <select class="input" id="ukuran" name="ukuran" required>
                        <option value="">Pilih ukuran</option>
                        @foreach ($ukuran as $u)
                            <option value="{{ $u }}" @selected(old('ukuran', $barang->ukuran) === $u)>{{ ucfirst($u) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="label" for="deskripsi">Deskripsi</label>
                <textarea class="input" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>
            <div>
                <label class="label" for="gambar_barang">Gambar (opsional, maks. 2 MB)</label>
                <input class="input" id="gambar_barang" type="file" name="gambar_barang" accept="image/*">
            </div>
            <div class="flex gap-2">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('barang.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>
