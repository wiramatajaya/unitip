<x-layouts.app title="Transaksi">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Transaksi</h1>
        <form method="GET" class="flex gap-2">
            <select name="status" class="input py-1.5" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach ($daftarStatus as $s)
                    <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card overflow-x-auto p-0">
        <table class="table">
            <thead><tr><th>No.</th><th>Pelanggan</th><th>Metode</th><th>Rencana ambil</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($transaksi as $t)
                    <tr>
                        <td>#{{ $t->id_transaksi }}</td>
                        <td>{{ $t->pelanggan->nama }}</td>
                        <td>{{ ucfirst($t->metode_serah) }}</td>
                        <td>{{ $t->tgl_rencana_ambil->translatedFormat('d M Y') }}</td>
                        <td><x-rupiah :value="$t->total_biaya" /></td>
                        <td><x-status-badge :status="$t->status" /></td>
                        <td><a href="{{ route('admin.transaksi.show', $t) }}" class="font-medium text-indigo-600 hover:underline">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-6 text-center text-slate-500">Tidak ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $transaksi->links() }}</div>
</x-layouts.app>
