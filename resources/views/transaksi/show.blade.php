<x-layouts.app :title="'Titipan #'.$transaksi->id_transaksi">
    @php
        $status = $transaksi->status->value;
        $adaPending = $transaksi->pembayaran->contains(fn ($p) => $p->status->value === 'PENDING');
        $sisa = $transaksi->sisaHari();
    @endphp

    <a href="{{ route('transaksi.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-600"><x-icon name="arrow-left" class="size-4" /> Titipan saya</a>

    <div class="card mb-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Titipan #{{ $transaksi->id_transaksi }}</h1>
                    <x-status-badge :status="$transaksi->status" />
                </div>
                <p class="mt-1 text-sm text-slate-500">Diajukan {{ $transaksi->waktu_titip->translatedFormat('l, d F Y · H:i') }}</p>
            </div>
            @if (in_array($status, ['MENUNGGU_BARANG', 'DISIMPAN']))
                <div @class(['rounded-2xl px-5 py-2 text-center', 'bg-rose-50 text-rose-700' => $sisa < 0, 'bg-brand-50 text-brand-700' => $sisa >= 0])>
                    <p class="text-2xl font-extrabold">{{ abs($sisa) }}</p>
                    <p class="text-xs font-semibold">{{ $sisa < 0 ? 'hari terlambat' : 'hari lagi' }}</p>
                </div>
            @endif
        </div>
        <div class="mt-8"><x-stepper :status="$transaksi->status" /></div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @if ($status === 'MENUNGGU_PEMBAYARAN' && ! $adaPending)
                <div class="flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-amber-400 text-white"><x-icon name="wallet" /></span>
                    <p class="text-sm text-amber-900"><span class="font-bold">Selesaikan pembayaran</span> agar titipan diproses. Kirim bukti bayar di panel samping.</p>
                </div>
            @endif
            @if ($adaPending)
                <div class="flex items-center gap-4 rounded-2xl border border-sky-200 bg-sky-50 p-5">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-sky-500 text-white"><x-icon name="clock" /></span>
                    <p class="text-sm text-sky-900"><span class="font-bold">Pembayaran sedang dicek admin.</span> Biasanya kurang dari 1 jam.</p>
                </div>
            @endif
            @if ($dendaBerjalan > 0)
                <div class="flex items-center gap-4 rounded-2xl border border-rose-200 bg-rose-50 p-5">
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-rose-500 text-white"><x-icon name="alert" /></span>
                    <p class="text-sm text-rose-900"><span class="font-bold">Terlambat {{ abs($sisa) }} hari.</span> Denda <x-rupiah :value="$dendaBerjalan" class="font-bold" /> harus dibayar sebelum barang bisa diambil.</p>
                </div>
            @endif

            <div class="card overflow-hidden p-0">
                <div class="flex items-center justify-between px-6 pt-6 pb-4">
                    <h2 class="text-lg font-extrabold text-slate-900">Barang dititipkan</h2>
                    <span class="text-sm text-slate-500">{{ $transaksi->detail->count() }} barang</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($transaksi->detail as $d)
                        <div class="flex items-center gap-4 px-6 py-4">
                            @if ($d->foto_kondisi_masuk)
                                <img src="{{ asset('storage/'.$d->foto_kondisi_masuk) }}" class="size-14 rounded-xl object-cover" alt="">
                            @else
                                <span class="grid size-14 place-items-center rounded-xl bg-gradient-to-br from-brand-50 to-brand-100 text-brand-600"><x-icon name="box" class="size-6" /></span>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-slate-900">{{ $d->barang->nama_barang }}</p>
                                <p class="text-xs text-slate-500 capitalize">{{ $d->tarif->ukuran }} · {{ $d->barang->berat }} kg · <x-rupiah :value="$d->tarif->harga_per_hari" />/hari</p>
                            </div>
                            <p class="font-bold text-slate-900"><x-rupiah :value="$d->harga" /></p>
                        </div>
                    @endforeach
                </div>
                <div class="space-y-2 bg-slate-50 px-6 py-5 text-sm">
                    <div class="flex justify-between text-slate-600"><span>Metode serah</span><span class="font-semibold text-slate-900">{{ ucfirst($transaksi->metode_serah) }}@if ($transaksi->jarak) · {{ $transaksi->jarak }} km @endif</span></div>
                    <div class="flex justify-between text-slate-600"><span>Rencana ambil</span><span class="font-semibold text-slate-900">{{ $transaksi->tgl_rencana_ambil->translatedFormat('d F Y') }}</span></div>
                    @if ($transaksi->waktu_masuk)
                        <div class="flex justify-between text-slate-600"><span>Masuk gudang</span><span class="font-semibold text-slate-900">{{ $transaksi->waktu_masuk->translatedFormat('d M Y H:i') }}</span></div>
                    @endif
                    @if ($transaksi->waktu_keluar)
                        <div class="flex justify-between text-slate-600"><span>Diambil</span><span class="font-semibold text-slate-900">{{ $transaksi->waktu_keluar->translatedFormat('d M Y H:i') }}</span></div>
                    @endif
                    <div class="flex justify-between border-t border-slate-200 pt-3 text-base"><span class="font-bold text-slate-900">Total biaya</span><span class="font-extrabold text-brand-700"><x-rupiah :value="$transaksi->total_biaya" /></span></div>
                </div>
            </div>

            <div class="card">
                <h2 class="mb-5 text-lg font-extrabold text-slate-900">Riwayat pembayaran</h2>
                @forelse ($transaksi->pembayaran->sortByDesc('waktu_bayar') as $p)
                    <div class="relative flex gap-4 pb-6 last:pb-0">
                        @unless ($loop->last)<span class="absolute top-10 bottom-0 left-5 w-px bg-slate-200"></span>@endunless
                        <span @class([
                            'relative grid size-10 shrink-0 place-items-center rounded-full',
                            'bg-emerald-100 text-emerald-600' => $p->status->value === 'LUNAS',
                            'bg-amber-100 text-amber-600' => $p->status->value === 'PENDING',
                            'bg-rose-100 text-rose-600' => $p->status->value === 'GAGAL',
                        ])><x-icon :name="['LUNAS' => 'check', 'PENDING' => 'clock', 'GAGAL' => 'x'][$p->status->value]" class="size-4" /></span>
                        <div class="flex flex-1 flex-wrap items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-slate-900">Pembayaran {{ $p->jenis }}</p>
                                <p class="text-xs text-slate-500">{{ strtoupper($p->metode) }} · {{ $p->waktu_bayar?->translatedFormat('d M Y H:i') }}</p>
                                <a href="{{ route('pembayaran.bukti', $p) }}" target="_blank" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 hover:underline"><x-icon name="eye" class="size-3.5" /> Lihat bukti</a>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-slate-900"><x-rupiah :value="$p->jumlah" /></p>
                                <x-status-badge :status="$p->status" class="mt-1" />
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            @if ($transaksi->kode_qr && in_array($status, ['MENUNGGU_BARANG', 'DISIMPAN']))
                <div class="relative overflow-hidden rounded-3xl bg-brand-gradient p-6 text-center text-white shadow-2xl shadow-brand-600/30">
                    <div class="absolute inset-0 bg-grid opacity-20 invert"></div>
                    <div class="relative">
                        <p class="text-sm font-bold text-brand-100">Kode pengambilan</p>
                        <div class="mx-auto mt-4 w-fit rounded-2xl bg-white p-3 shadow-xl">
                            <canvas id="qr-transaksi" data-qr="{{ $transaksi->kode_qr }}" data-size="200"></canvas>
                        </div>
                        <p class="mt-4 font-mono text-lg font-bold tracking-[0.2em]">{{ $transaksi->kode_qr }}</p>
                        <p class="mt-1 text-xs text-brand-200">Tunjukkan QR ini ke petugas gudang</p>
                        <button type="button" onclick="downloadQr('qr-transaksi', '{{ $transaksi->kode_qr }}')" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2 text-sm font-bold ring-1 ring-white/30 transition hover:bg-white/25">
                            <x-icon name="download" class="size-4" /> Simpan QR
                        </button>
                    </div>
                </div>
            @endif

            @if (! $adaPending)
                @if ($status === 'MENUNGGU_PEMBAYARAN')
                    @include('transaksi.partials.form-bayar', ['jenis' => 'titip', 'judul' => 'Bayar titipan', 'jumlah' => $transaksi->total_biaya])
                @endif

                @if ($status === 'DISIMPAN' && $dendaBerjalan > 0)
                    @include('transaksi.partials.form-bayar', ['jenis' => 'denda', 'judul' => 'Bayar denda', 'jumlah' => $dendaBerjalan])
                @endif

                @if (in_array($status, ['MENUNGGU_BARANG', 'DISIMPAN']))
                    <div class="card" x-data="{ hari: {{ (int) old('hari', 3) }}, harian: {{ $transaksi->hargaHarian() }} }">
                        <div class="mb-1 flex items-center gap-2">
                            <x-icon name="refresh" class="size-5 text-brand-600" />
                            <h2 class="text-lg font-extrabold text-slate-900">Perpanjang titipan</h2>
                        </div>
                        <p class="mb-5 text-sm text-slate-500"><x-rupiah :value="$transaksi->hargaHarian()" /> per hari untuk semua barang.</p>
                        <form method="POST" action="{{ route('transaksi.perpanjang', $transaksi) }}" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <div class="flex items-center justify-between">
                                    <label class="label" for="hari">Tambah hari</label>
                                    <span class="text-sm font-bold text-brand-700" x-text="rupiah(hari * harian)"></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="1" max="60" x-model="hari" class="flex-1 accent-brand-600">
                                    <input class="input w-20 text-center" id="hari" type="number" min="1" max="90" name="hari" x-model="hari" required>
                                </div>
                            </div>
                            @include('transaksi.partials.metode-bukti')
                            <button class="btn-secondary w-full">Ajukan perpanjangan</button>
                        </form>
                    </div>
                @endif
            @endif

            @if ($transaksi->status->bisaDibatalkan())
                <form method="POST" action="{{ route('transaksi.batal', $transaksi) }}" onsubmit="return confirm('Yakin batalkan titipan ini?')">
                    @csrf
                    <button class="btn-ghost w-full text-rose-600 hover:bg-rose-50 hover:text-rose-700"><x-icon name="ban" class="size-4" /> Batalkan titipan</button>
                </form>
            @endif
        </div>
    </div>
</x-layouts.app>
