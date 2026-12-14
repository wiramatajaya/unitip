<x-layouts.app title="Pembayaran">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold">Pembayaran</h1>
        <div class="flex gap-1">
            @foreach (['PENDING' => 'Pending', 'LUNAS' => 'Lunas', 'GAGAL' => 'Gagal', 'semua' => 'Semua'] as $nilai => $label)
                <a href="{{ route('admin.pembayaran.index', ['status' => $nilai]) }}"
                   @class(['rounded-md px-3 py-1.5 text-sm', 'bg-indigo-600 text-white' => $status === $nilai, 'bg-white border border-slate-300' => $status !== $nilai])>{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <div class="card overflow-x-auto p-0">
        <table class="table">
            <thead><tr><th>Transaksi</th><th>Pelanggan</th><th>Jenis</th><th>Metode</th><th>Jumlah</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($pembayaran as $p)
                    <tr>
                        <td><a href="{{ route('admin.transaksi.show', $p->transaksi) }}" class="text-indigo-600 hover:underline">#{{ $p->id_transaksi }}</a></td>
                        <td>{{ $p->transaksi->pelanggan->nama }}</td>
                        <td>{{ ucfirst($p->jenis) }}</td>
                        <td>{{ strtoupper($p->metode) }}</td>
                        <td><x-rupiah :value="$p->jumlah" /></td>
                        <td><a href="{{ route('pembayaran.bukti', $p) }}" target="_blank" class="text-indigo-600 hover:underline">Lihat</a></td>
                        <td><x-status-badge :status="$p->status" /></td>
                        <td>
                            @if ($p->status === \App\Enums\StatusPembayaran::Pending)
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $p) }}">
                                        @csrf
                                        <button class="btn-success px-3 py-1">Konfirmasi</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pembayaran.tolak', $p) }}" onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        <button class="btn-danger px-3 py-1">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-6 text-center text-slate-500">Tidak ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $pembayaran->links() }}</div>
</x-layouts.app>
