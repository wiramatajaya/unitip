<x-layouts.app :title="'Transaksi #'.$transaksi->id_transaksi">
    @php
        $status = $transaksi->status->value;
        $bisaTerima = $status === 'MENUNGGU_BARANG';
        $p = $transaksi->pelanggan;
    @endphp

    <a href="{{ route('admin.transaksi.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-600"><x-icon name="arrow-left" class="size-4" /> Semua transaksi</a>

    <div class="card mb-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Transaksi #{{ $transaksi->id_transaksi }}</h1>
                    <x-status-badge :status="$transaksi->status" />
                    @if ($transaksi->terlambat())
                        <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">Terlambat {{ abs($transaksi->sisaHari()) }} hari</span>
                    @endif
                </div>
                <p class="mt-1 font-mono text-sm text-slate-500">{{ $transaksi->kode_qr ?? 'Kode QR terbit setelah pembayaran lunas' }}</p>
            </div>
            <div class="flex items-center gap-3 rounded-2xl bg-slate-50 px-4 py-3">
                <x-avatar :nama="$p->nama" size="size-11 text-sm" />
                <div>
                    <p class="font-bold text-slate-900">{{ $p->nama }}</p>
                    <p class="text-xs text-slate-500">{{ $p->no_hp }}</p>
                </div>
            </div>
        </div>
        <div class="mt-8"><x-stepper :status="$transaksi->status" /></div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <form method="POST" action="{{ route('admin.transaksi.terima', $transaksi) }}" enctype="multipart/form-data" class="card overflow-hidden p-0">
                @csrf
                <div class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6 pb-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Barang</h2>
                        @if ($bisaTerima)
                            <p class="text-sm text-slate-500">Foto kondisi tiap barang sebelum disimpan ke gudang.</p>
                        @endif
                    </div>
                    @if ($bisaTerima)
                        <span class="flex items-center gap-1.5 rounded-full bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700"><x-icon name="truck" class="size-3.5" /> Menunggu barang masuk</span>
                    @endif
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($transaksi->detail as $d)
                        <div class="flex flex-wrap items-center gap-4 px-6 py-4" x-data="{ preview: null }">
                            <div class="size-16 shrink-0 overflow-hidden rounded-xl">
                                @if ($d->foto_kondisi_masuk)
                                    <a href="{{ asset('storage/'.$d->foto_kondisi_masuk) }}" target="_blank"><img src="{{ asset('storage/'.$d->foto_kondisi_masuk) }}" class="size-full object-cover" alt="Kondisi"></a>
                                @else
                                    <img x-show="preview" :src="preview" class="size-full object-cover" x-cloak alt="">
                                    <span x-show="!preview" class="grid size-full place-items-center bg-gradient-to-br from-brand-50 to-brand-100 text-brand-600"><x-icon name="box" class="size-6" /></span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('admin.barang.show', $d->barang) }}" class="font-bold text-slate-900 hover:text-brand-600 hover:underline">{{ $d->barang->nama_barang }}</a>
                                <p class="text-xs text-slate-500">{{ ucfirst($d->barang->ukuran) }} · {{ $d->barang->berat }} kg · tarif {{ $d->tarif->ukuran }}</p>
                                @if ($d->barang->deskripsi)
                                    <p class="mt-1 text-xs text-slate-500 italic">“{{ $d->barang->deskripsi }}”</p>
                                @endif
                            </div>
                            @if ($bisaTerima && ! $d->foto_kondisi_masuk)
                                <label class="btn-secondary btn-sm cursor-pointer">
                                    <x-icon name="camera" class="size-3.5" /> <span x-text="preview ? 'Ganti foto' : 'Foto kondisi'"></span>
                                    <input type="file" name="foto_kondisi[{{ $d->id_detail }}]" accept="image/*" capture="environment" class="sr-only"
                                           @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                                </label>
                            @endif
                            <p class="w-28 text-right font-bold text-slate-900"><x-rupiah :value="$d->harga" /></p>
                        </div>
                    @endforeach
                </div>
                @if ($bisaTerima)
                    <div class="flex justify-end bg-slate-50 px-6 py-4">
                        <button class="btn-success"><x-icon name="warehouse" class="size-4" /> Terima & simpan di gudang</button>
                    </div>
                @endif
            </form>

            <div class="card">
                <h2 class="mb-5 text-lg font-extrabold text-slate-900">Pembayaran</h2>
                @forelse ($transaksi->pembayaran->sortByDesc('waktu_bayar') as $bayar)
                    <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 py-3 first:border-0 first:pt-0">
                        <span @class([
                            'grid size-10 place-items-center rounded-full',
                            'bg-emerald-100 text-emerald-600' => $bayar->status->value === 'LUNAS',
                            'bg-amber-100 text-amber-600' => $bayar->status->value === 'PENDING',
                            'bg-rose-100 text-rose-600' => $bayar->status->value === 'GAGAL',
                        ])><x-icon name="wallet" class="size-4" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-bold text-slate-900 capitalize">{{ $bayar->jenis }} · <x-rupiah :value="$bayar->jumlah" /></p>
                            <p class="text-xs text-slate-500">{{ strtoupper($bayar->metode) }} · {{ $bayar->waktu_bayar?->translatedFormat('d M Y H:i') }}</p>
                        </div>
                        <a href="{{ route('pembayaran.bukti', $bayar) }}" target="_blank" class="text-xs font-semibold text-brand-600 hover:underline">Bukti</a>
                        <x-status-badge :status="$bayar->status" />
                        @if ($bayar->status->value === 'PENDING')
                            <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $bayar) }}">
                                @csrf
                                <button class="btn-success btn-sm"><x-icon name="check" class="size-3.5" /> Konfirmasi</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <h2 class="mb-5 text-lg font-extrabold text-slate-900">Rincian</h2>
                <dl class="space-y-3 text-sm">
                    @foreach ([
                        ['Metode serah', ucfirst($transaksi->metode_serah).($transaksi->jarak ? ' · '.$transaksi->jarak.' km' : '')],
                        ['Alamat', $p->alamat],
                        ['Diajukan', $transaksi->waktu_titip->translatedFormat('d M Y H:i')],
                        ['Rencana ambil', $transaksi->tgl_rencana_ambil->translatedFormat('d M Y')],
                        ['Masuk gudang', $transaksi->waktu_masuk?->translatedFormat('d M Y H:i') ?? '—'],
                        ['Diambil', $transaksi->waktu_keluar?->translatedFormat('d M Y H:i') ?? '—'],
                        ['Petugas', $transaksi->petugas?->nama ?? '—'],
                    ] as [$label, $nilai])
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">{{ $label }}</dt>
                            <dd class="text-right font-semibold text-slate-900">{{ $nilai }}</dd>
                        </div>
                    @endforeach
                </dl>
                <div class="mt-5 space-y-2 border-t border-slate-100 pt-5 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Total biaya</span><span class="text-lg font-extrabold text-slate-900"><x-rupiah :value="$transaksi->total_biaya" /></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Denda berjalan</span><span @class(['font-bold', 'text-rose-600' => $dendaBerjalan > 0, 'text-slate-900' => $dendaBerjalan <= 0])><x-rupiah :value="$dendaBerjalan" /></span></div>
                </div>
            </div>

            @if ($transaksi->kode_qr && in_array($status, ['MENUNGGU_BARANG', 'DISIMPAN']))
                <div class="card text-center">
                    <p class="text-sm font-bold text-slate-500">Kode QR pelanggan</p>
                    <div class="mx-auto mt-3 w-fit rounded-2xl border border-slate-100 p-2"><canvas data-qr="{{ $transaksi->kode_qr }}" data-size="150"></canvas></div>
                    @if ($status === 'DISIMPAN')
                        <form method="POST" action="{{ route('admin.pengambilan.proses') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="kode_qr" value="{{ $transaksi->kode_qr }}">
                            <button class="btn-primary w-full"><x-icon name="check-circle" class="size-4" /> Serahkan barang</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
