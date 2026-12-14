<x-layouts.app :title="'Transaksi #'.$transaksi->id_transaksi">
    @use('App\Enums\StatusTransaksi')
    @php $bisaTerima = $transaksi->status === StatusTransaksi::MenungguBarang; @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Transaksi #{{ $transaksi->id_transaksi }}</h1>
            <p class="text-sm text-slate-500">{{ $transaksi->pelanggan->nama }} · {{ $transaksi->pelanggan->no_hp }}</p>
        </div>
        <x-status-badge :status="$transaksi->status" class="text-sm" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold">Barang</h2>
            <form method="POST" action="{{ route('admin.transaksi.terima', $transaksi) }}" enctype="multipart/form-data">
                @csrf
                <table class="table">
                    <thead><tr><th>Barang</th><th>Tarif</th><th>Harga</th><th>Foto kondisi masuk</th></tr></thead>
                    <tbody>
                        @foreach ($transaksi->detail as $d)
                            <tr>
                                <td>{{ $d->barang->nama_barang }}<div class="text-xs text-slate-500">{{ ucfirst($d->barang->ukuran) }} · {{ $d->barang->berat }} kg</div></td>
                                <td>{{ ucfirst($d->tarif->ukuran) }}</td>
                                <td><x-rupiah :value="$d->harga" /></td>
                                <td>
                                    @if ($d->foto_kondisi_masuk)
                                        <a href="{{ asset('storage/'.$d->foto_kondisi_masuk) }}" target="_blank">
                                            <img src="{{ asset('storage/'.$d->foto_kondisi_masuk) }}" alt="Kondisi" class="h-16 w-16 rounded object-cover">
                                        </a>
                                    @elseif ($bisaTerima)
                                        <input type="file" name="foto_kondisi[{{ $d->id_detail }}]" accept="image/*" class="text-xs">
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($bisaTerima)
                    <button class="btn-success mt-4">Terima barang</button>
                @endif
            </form>
        </div>

        <div class="space-y-6">
            <div class="card">
                <h2 class="mb-4 text-lg font-semibold">Info</h2>
                <dl class="grid grid-cols-2 gap-2 text-sm">
                    <dt class="text-slate-500">Metode serah</dt><dd>{{ ucfirst($transaksi->metode_serah) }}@if ($transaksi->jarak) ({{ $transaksi->jarak }} km)@endif</dd>
                    <dt class="text-slate-500">Alamat</dt><dd>{{ $transaksi->pelanggan->alamat }}</dd>
                    <dt class="text-slate-500">Waktu titip</dt><dd>{{ $transaksi->waktu_titip->translatedFormat('d M Y H:i') }}</dd>
                    <dt class="text-slate-500">Rencana ambil</dt><dd>{{ $transaksi->tgl_rencana_ambil->translatedFormat('d M Y') }}</dd>
                    <dt class="text-slate-500">Waktu masuk</dt><dd>{{ $transaksi->waktu_masuk?->translatedFormat('d M Y H:i') ?? '-' }}</dd>
                    <dt class="text-slate-500">Waktu keluar</dt><dd>{{ $transaksi->waktu_keluar?->translatedFormat('d M Y H:i') ?? '-' }}</dd>
                    <dt class="text-slate-500">Total biaya</dt><dd class="font-semibold"><x-rupiah :value="$transaksi->total_biaya" /></dd>
                    <dt class="text-slate-500">Denda berjalan</dt><dd @class(['font-semibold', 'text-rose-600' => $dendaBerjalan > 0])><x-rupiah :value="$dendaBerjalan" /></dd>
                    <dt class="text-slate-500">Kode QR</dt><dd class="font-mono">{{ $transaksi->kode_qr ?? '-' }}</dd>
                    <dt class="text-slate-500">Petugas</dt><dd>{{ $transaksi->petugas?->nama ?? '-' }}</dd>
                </dl>
            </div>

            <div class="card">
                <h2 class="mb-4 text-lg font-semibold">Pembayaran</h2>
                @forelse ($transaksi->pembayaran as $p)
                    <div class="flex items-center justify-between border-b border-slate-100 py-2 text-sm last:border-0">
                        <div>
                            {{ ucfirst($p->jenis) }} · <x-rupiah :value="$p->jumlah" />
                            <a href="{{ route('pembayaran.bukti', $p) }}" target="_blank" class="ml-1 text-xs text-indigo-600 hover:underline">bukti</a>
                        </div>
                        <x-status-badge :status="$p->status" />
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
