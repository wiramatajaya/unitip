<x-layouts.app title="Titipan Saya">
    <x-page-header judul="Titipan Saya" sub="Riwayat dan status semua titipanmu.">
        <a href="{{ route('transaksi.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Ajukan titipan</a>
    </x-page-header>

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach ([null => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $kunci => $label)
            <a href="{{ route('transaksi.index', array_filter(['status' => $kunci])) }}" class="{{ $filter === ($kunci ?: null) ? 'chip-active' : 'chip-idle' }}">{{ $label }}</a>
        @endforeach
    </div>

    @if ($transaksi->isEmpty())
        <x-empty icon="receipt" judul="Belum ada titipan" :teks="$filter ? 'Tidak ada titipan dengan status ini.' : 'Titipan yang kamu ajukan akan tampil di sini.'">
            <a href="{{ route('transaksi.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Ajukan titipan</a>
        </x-empty>
    @else
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr><th>Titipan</th><th>Barang</th><th>Metode</th><th>Rencana ambil</th><th>Total</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi as $t)
                            <tr class="cursor-pointer" onclick="location.href='{{ route('transaksi.show', $t) }}'">
                                <td>
                                    <p class="font-bold text-slate-900">#{{ $t->id_transaksi }}</p>
                                    <p class="text-xs text-slate-500">{{ $t->waktu_titip->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="max-w-xs">
                                    <p class="truncate font-medium text-slate-700">{{ $t->detail->pluck('barang.nama_barang')->join(', ') }}</p>
                                    <p class="text-xs text-slate-500">{{ $t->detail->count() }} barang</p>
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1.5 text-slate-600"><x-icon :name="$t->metode_serah === 'jemput' ? 'truck' : 'map-pin'" class="size-4 text-slate-400" /> {{ ucfirst($t->metode_serah) }}</span>
                                </td>
                                <td class="text-slate-600">{{ $t->tgl_rencana_ambil->translatedFormat('d M Y') }}</td>
                                <td class="font-bold text-slate-900"><x-rupiah :value="$t->total_biaya" /></td>
                                <td><x-status-badge :status="$t->status" /></td>
                                <td class="text-right"><x-icon name="chevron-right" class="inline size-5 text-slate-300" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $transaksi->links() }}</div>
    @endif
</x-layouts.app>
