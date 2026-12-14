<x-layouts.app :title="'Titipan #'.$transaksi->id_transaksi">
    @php
        $adaPending = $transaksi->pembayaran->contains(fn ($p) => $p->status === \App\Enums\StatusPembayaran::Pending);
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Titipan #{{ $transaksi->id_transaksi }}</h1>
            <p class="text-sm text-slate-500">Diajukan {{ $transaksi->waktu_titip->translatedFormat('d M Y H:i') }}</p>
        </div>
        <x-status-badge :status="$transaksi->status" class="text-sm" />
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <h2 class="mb-4 text-lg font-semibold">Barang</h2>
                <table class="table">
                    <thead><tr><th>Barang</th><th>Tarif</th><th>Harga</th></tr></thead>
                    <tbody>
                        @foreach ($transaksi->detail as $d)
                            <tr>
                                <td>{{ $d->barang->nama_barang }} <span class="text-xs text-slate-500">({{ $d->barang->berat }} kg)</span></td>
                                <td>{{ ucfirst($d->tarif->ukuran) }} · <x-rupiah :value="$d->tarif->harga_per_hari" />/hari</td>
                                <td><x-rupiah :value="$d->harga" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <dl class="mt-4 grid grid-cols-2 gap-2 text-sm">
                    <dt class="text-slate-500">Metode serah</dt><dd>{{ ucfirst($transaksi->metode_serah) }}@if ($transaksi->jarak) ({{ $transaksi->jarak }} km)@endif</dd>
                    <dt class="text-slate-500">Rencana ambil</dt><dd>{{ $transaksi->tgl_rencana_ambil->translatedFormat('d M Y') }}</dd>
                    <dt class="text-slate-500">Total biaya</dt><dd class="font-semibold"><x-rupiah :value="$transaksi->total_biaya" /></dd>
                    @if ($dendaBerjalan > 0)
                        <dt class="text-slate-500">Denda keterlambatan</dt><dd class="font-semibold text-rose-600"><x-rupiah :value="$dendaBerjalan" /></dd>
                    @endif
                </dl>
            </div>

            <div class="card">
                <h2 class="mb-4 text-lg font-semibold">Riwayat pembayaran</h2>
                <table class="table">
                    <thead><tr><th>Jenis</th><th>Metode</th><th>Jumlah</th><th>Waktu</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($transaksi->pembayaran as $p)
                            <tr>
                                <td>{{ ucfirst($p->jenis) }}</td>
                                <td>{{ ucfirst($p->metode) }}</td>
                                <td><x-rupiah :value="$p->jumlah" /></td>
                                <td>{{ $p->waktu_bayar?->translatedFormat('d M Y H:i') }}</td>
                                <td><x-status-badge :status="$p->status" /></td>
                                <td><a href="{{ route('pembayaran.bukti', $p) }}" target="_blank" class="text-indigo-600 hover:underline">Bukti</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-slate-500">Belum ada pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            @if ($transaksi->kode_qr && in_array($transaksi->status, [\App\Enums\StatusTransaksi::MenungguBarang, \App\Enums\StatusTransaksi::Disimpan]))
                <div class="card text-center">
                    <h2 class="mb-2 text-lg font-semibold">Kode pengambilan</h2>
                    <p class="rounded-lg bg-slate-900 px-4 py-6 font-mono text-2xl font-bold tracking-widest text-white">{{ $transaksi->kode_qr }}</p>
                    <p class="mt-2 text-xs text-slate-500">Tunjukkan kode ini kepada petugas saat mengambil barang.</p>
                </div>
            @endif

            @if ($adaPending)
                <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Ada pembayaran yang menunggu konfirmasi admin.
                </div>
            @else
                @if ($transaksi->status === \App\Enums\StatusTransaksi::MenungguPembayaran)
                    @include('transaksi.partials.form-bayar', ['jenis' => 'titip', 'judul' => 'Bayar titipan', 'jumlah' => $transaksi->total_biaya])
                @endif

                @if ($transaksi->status === \App\Enums\StatusTransaksi::Disimpan && $dendaBerjalan > 0)
                    @include('transaksi.partials.form-bayar', ['jenis' => 'denda', 'judul' => 'Bayar denda', 'jumlah' => $dendaBerjalan])
                @endif

                @if (in_array($transaksi->status, [\App\Enums\StatusTransaksi::MenungguBarang, \App\Enums\StatusTransaksi::Disimpan]))
                    <div class="card">
                        <h2 class="mb-1 text-lg font-semibold">Perpanjang titipan</h2>
                        <p class="mb-4 text-xs text-slate-500">Biaya <x-rupiah :value="$transaksi->hargaHarian()" /> per hari.</p>
                        <form method="POST" action="{{ route('transaksi.perpanjang', $transaksi) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <label class="label" for="hari">Tambah hari</label>
                                <input class="input" id="hari" type="number" min="1" max="90" name="hari" value="{{ old('hari', 1) }}" required>
                            </div>
                            @include('transaksi.partials.metode-bukti')
                            <button class="btn-primary w-full">Ajukan perpanjangan</button>
                        </form>
                    </div>
                @endif
            @endif

            @if ($transaksi->status->bisaDibatalkan())
                <form method="POST" action="{{ route('transaksi.batal', $transaksi) }}" onsubmit="return confirm('Batalkan titipan ini?')">
                    @csrf
                    <button class="btn-danger w-full">Batalkan titipan</button>
                </form>
            @endif
        </div>
    </div>
</x-layouts.app>
