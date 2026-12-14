<x-layouts.app title="Barang Saya">
    <x-page-header judul="Barang Saya" sub="Daftarkan barang sekali, titipkan kapan saja.">
        <a href="{{ route('barang.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Tambah barang</a>
    </x-page-header>

    @if ($barang->isEmpty())
        <x-empty icon="box" judul="Belum ada barang" teks="Tambahkan barang yang ingin dititipkan, lengkap dengan berat dan ukurannya.">
            <a href="{{ route('barang.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Tambah barang pertama</a>
        </x-empty>
    @else
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($barang as $b)
                @php
                    $tema = ['kecil' => 'from-sky-400 to-blue-600', 'sedang' => 'from-brand-400 to-brand-700', 'besar' => 'from-amber-400 to-orange-600'][$b->ukuran] ?? 'from-slate-400 to-slate-600';
                    $dititip = $b->sedangDititipkan();
                @endphp
                <div class="card card-hover group flex flex-col overflow-hidden p-0">
                    <div class="relative h-44 overflow-hidden">
                        @if ($b->gambar_barang)
                            <img src="{{ asset('storage/'.$b->gambar_barang) }}" alt="{{ $b->nama_barang }}" class="size-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="grid size-full place-items-center bg-gradient-to-br {{ $tema }}">
                                <div class="absolute inset-0 bg-grid opacity-20 invert"></div>
                                <x-icon name="box" class="relative size-16 text-white/90 transition duration-500 group-hover:scale-110 group-hover:rotate-6" />
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-bold text-slate-700 capitalize shadow backdrop-blur">{{ $b->ukuran }}</span>
                        @if ($dititip)
                            <span class="absolute top-3 right-3 flex items-center gap-1 rounded-full bg-brand-600 px-2.5 py-1 text-xs font-bold text-white shadow"><x-icon name="warehouse" class="size-3" /> Dititipkan</span>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <h2 class="text-base font-bold text-slate-900">{{ $b->nama_barang }}</h2>
                        <p class="mt-1 flex items-center gap-3 text-sm text-slate-500">
                            <span>{{ rtrim(rtrim(number_format($b->berat, 1, ',', '.'), '0'), ',') }} kg</span>
                        </p>
                        @if ($b->deskripsi)
                            <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ $b->deskripsi }}</p>
                        @endif
                        <div class="mt-auto flex gap-2 pt-5">
                            <a href="{{ route('barang.edit', $b) }}" class="btn-secondary btn-sm flex-1"><x-icon name="edit" class="size-3.5" /> Ubah</a>
                            <form method="POST" action="{{ route('barang.destroy', $b) }}" class="flex-1" onsubmit="return confirm('Hapus {{ $b->nama_barang }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-secondary btn-sm w-full text-rose-600 hover:border-rose-200 hover:bg-rose-50"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $barang->links() }}</div>
    @endif
</x-layouts.app>
