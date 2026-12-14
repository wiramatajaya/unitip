<x-layouts.app title="Tarif">
    <x-page-header judul="Tarif penitipan" sub="Barang otomatis masuk ke tarif dengan ukuran sama dan batas berat terkecil yang cukup.">
        <a href="{{ route('admin.tarif.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Tambah tarif</a>
    </x-page-header>

    @if ($tarif->isEmpty())
        <x-empty icon="tag" judul="Belum ada tarif" teks="Tambahkan tarif agar pelanggan bisa mengajukan titipan.">
            <a href="{{ route('admin.tarif.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Tambah tarif</a>
        </x-empty>
    @else
        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($tarif as $t)
                @php $tema = ['kecil' => 'from-sky-400 to-blue-600', 'sedang' => 'from-brand-400 to-brand-700', 'besar' => 'from-amber-400 to-orange-600'][$t->ukuran] ?? 'from-slate-400 to-slate-700'; @endphp
                <div class="card card-hover relative overflow-hidden">
                    <div class="absolute -top-12 -right-12 size-40 rounded-full bg-gradient-to-br opacity-10 {{ $tema }}"></div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="grid size-12 place-items-center rounded-2xl bg-gradient-to-br text-white shadow-lg {{ $tema }}"><x-icon name="tag" /></span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">≤ {{ rtrim(rtrim(number_format($t->maks_berat, 1, ',', '.'), '0'), ',') }} kg</span>
                        </div>
                        <p class="mt-5 text-sm font-bold tracking-wider text-slate-500 uppercase">{{ $t->ukuran }}</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900"><x-rupiah :value="$t->harga_per_hari" /><span class="text-base font-semibold text-slate-400">/hari</span></p>
                        <p class="mt-2 text-sm text-slate-500">7 hari = <x-rupiah :value="$t->harga_per_hari * 7" class="font-semibold text-slate-700" /> · 30 hari = <x-rupiah :value="$t->harga_per_hari * 30" class="font-semibold text-slate-700" /></p>
                        <div class="mt-6 flex gap-2">
                            <a href="{{ route('admin.tarif.edit', $t) }}" class="btn-secondary btn-sm flex-1"><x-icon name="edit" class="size-3.5" /> Ubah</a>
                            <form method="POST" action="{{ route('admin.tarif.destroy', $t) }}" class="flex-1" onsubmit="return confirm('Hapus tarif {{ $t->ukuran }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-secondary btn-sm w-full text-rose-600 hover:border-rose-200 hover:bg-rose-50"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.app>
