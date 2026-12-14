<x-layouts.app title="Titipan">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Titipan Saya</h1>
        <a href="{{ route('transaksi.create') }}" class="btn-primary">Ajukan titipan</a>
    </div>

    <div class="card overflow-x-auto p-0">
        <table class="table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Barang</th>
                    <th>Metode</th>
                    <th>Rencana ambil</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $t)
                    <tr>
                        <td>#{{ $t->id_transaksi }}</td>
                        <td>{{ $t->detail->pluck('barang.nama_barang')->join(', ') }}</td>
                        <td>{{ ucfirst($t->metode_serah) }}</td>
                        <td>{{ $t->tgl_rencana_ambil->translatedFormat('d M Y') }}</td>
                        <td><x-rupiah :value="$t->total_biaya" /></td>
                        <td><x-status-badge :status="$t->status" /></td>
                        <td><a href="{{ route('transaksi.show', $t) }}" class="font-medium text-indigo-600 hover:underline">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-slate-500">Belum ada titipan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $transaksi->links() }}</div>
</x-layouts.app>
