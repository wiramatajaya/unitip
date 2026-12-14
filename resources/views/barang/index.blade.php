<x-layouts.app title="Barang Saya">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Barang Saya</h1>
        <a href="{{ route('barang.create') }}" class="btn-primary">Tambah barang</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($barang as $b)
            <div class="card flex flex-col p-4">
                @if ($b->gambar_barang)
                    <img src="{{ asset('storage/'.$b->gambar_barang) }}" alt="{{ $b->nama_barang }}" class="mb-3 h-40 w-full rounded-lg object-cover">
                @else
                    <div class="mb-3 flex h-40 items-center justify-center rounded-lg bg-slate-100 text-sm text-slate-400">Tanpa gambar</div>
                @endif
                <h2 class="font-semibold">{{ $b->nama_barang }}</h2>
                <p class="text-sm text-slate-500">{{ ucfirst($b->ukuran) }} · {{ $b->berat }} kg</p>
                @if ($b->deskripsi)
                    <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $b->deskripsi }}</p>
                @endif
                <div class="mt-auto flex gap-2 pt-4">
                    <a href="{{ route('barang.edit', $b) }}" class="btn-secondary flex-1">Ubah</a>
                    <form method="POST" action="{{ route('barang.destroy', $b) }}" class="flex-1" onsubmit="return confirm('Hapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-danger w-full">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada barang. Tambahkan barang sebelum mengajukan titipan.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $barang->links() }}</div>
</x-layouts.app>
