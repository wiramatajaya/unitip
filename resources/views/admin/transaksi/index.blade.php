<x-layouts.app title="Transaksi">
    <x-page-header judul="Transaksi" sub="Semua titipan pelanggan dari pengajuan sampai pengambilan." />

    <div class="mb-6 flex flex-wrap items-center gap-3">
        <form method="GET" class="relative w-full sm:w-80">
            @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
            <input name="cari" value="{{ $cari }}" class="input pl-10" placeholder="Cari nama, #id, atau kode QR">
        </form>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.transaksi.index', array_filter(['cari' => $cari])) }}" class="{{ ! $status ? 'chip-active' : 'chip-idle' }}">Semua</a>
            @foreach ($daftarStatus as $s)
                <a href="{{ route('admin.transaksi.index', array_filter(['status' => $s->value, 'cari' => $cari])) }}" class="{{ $status === $s->value ? 'chip-active' : 'chip-idle' }}">{{ $s->label() }}</a>
            @endforeach
        </div>
    </div>

    @if ($transaksi->isEmpty())
        <x-empty icon="search" judul="Tidak ada transaksi" teks="Coba ubah kata kunci atau filter status." />
    @else
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead><tr><th>Titipan</th><th>Pelanggan</th><th>Barang</th><th>Rencana ambil</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($transaksi as $t)
                            <tr class="cursor-pointer" onclick="location.href='{{ route('admin.transaksi.show', $t) }}'">
                                <td>
                                    <p class="font-bold text-slate-900">#{{ $t->id_transaksi }}</p>
                                    <p class="font-mono text-[11px] text-slate-400">{{ $t->kode_qr ?? '—' }}</p>
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-avatar :nama="$t->pelanggan->nama" size="size-8 text-xs" />
                                        <span class="font-semibold text-slate-700">{{ $t->pelanggan->nama }}</span>
                                    </div>
                                </td>
                                <td class="max-w-[14rem]">
                                    <p class="truncate text-slate-600">{{ $t->detail->pluck('barang.nama_barang')->join(', ') }}</p>
                                    <p class="flex items-center gap-1 text-xs text-slate-400"><x-icon :name="$t->metode_serah === 'jemput' ? 'truck' : 'map-pin'" class="size-3" /> {{ ucfirst($t->metode_serah) }}</p>
                                </td>
                                <td>
                                    <p class="text-slate-600">{{ $t->tgl_rencana_ambil->translatedFormat('d M Y') }}</p>
                                    @if ($t->terlambat())
                                        <p class="text-xs font-bold text-rose-600">Terlambat {{ abs($t->sisaHari()) }} hari</p>
                                    @endif
                                </td>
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
