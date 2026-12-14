<x-layouts.app title="Dashboard Admin">
    @php
        $tren = $pendapatanBulanLalu > 0 ? round(($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu * 100) : null;
    @endphp

    <div class="relative mb-8 overflow-hidden rounded-3xl bg-brand-950 p-8 text-white shadow-xl shadow-brand-950/20 sm:p-10">
        <img src="{{ asset('images/gudang.jpg') }}" alt="" class="absolute inset-0 size-full object-cover object-[center_60%] opacity-70">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/85 to-brand-950/30"></div>
        <div class="relative flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="eyebrow text-sun!"><span class="animate-pulse-dot size-2 rounded-full bg-sun"></span> Panel admin gudang</p>
                <h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">Halo, {{ \Illuminate\Support\Str::before(auth()->user()->nama, ' ') }}</h1>
                <p class="mt-3 max-w-lg text-white/70">Ringkasan operasional gudang UniTip hari ini. Ada <span class="font-bold text-sun">{{ $pembayaranPending + $menungguVerifikasi }}</span> hal yang menunggu tindakanmu.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.pengambilan') }}" class="btn-sun px-5 py-3"><x-icon name="scan" class="size-4" /> Proses pengambilan</a>
                <a href="{{ route('admin.transaksi.index') }}" class="btn-ghost-light px-5 py-3 backdrop-blur"><x-icon name="receipt" class="size-4" /> Semua transaksi</a>
            </div>
        </div>
    </div>

    <div class="mb-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat label="Pembayaran perlu dicek" :value="$pembayaranPending" icon="wallet" warna="amber" :href="route('admin.pembayaran.index')" catatan="Konfirmasi agar titipan diproses" />
        <x-stat label="Menunggu verifikasi" :value="$menungguVerifikasi" icon="shield-check" warna="rose" :href="route('admin.verifikasi.index')" catatan="Pelanggan baru mengunggah identitas" />
        <x-stat label="Menunggu barang" :value="$menungguBarang" icon="truck" warna="sky" :href="route('admin.transaksi.index', ['status' => 'MENUNGGU_BARANG'])" catatan="Sudah lunas, barang belum masuk" />
        <x-stat label="Barang di gudang" :value="$disimpan" icon="warehouse" :href="route('admin.transaksi.index', ['status' => 'DISIMPAN'])" catatan="Titipan berstatus disimpan" />
    </div>

    <div class="mb-6 grid gap-6 xl:grid-cols-3">
        <div class="card xl:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Pendapatan bulan ini</p>
                    <div class="mt-1 flex items-center gap-3">
                        <p class="text-3xl font-extrabold tracking-tight text-slate-900"><x-rupiah :value="$pendapatanBulanIni" /></p>
                        @if ($tren !== null)
                            <span @class(['inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-bold', 'bg-emerald-50 text-emerald-700' => $tren >= 0, 'bg-rose-50 text-rose-700' => $tren < 0])>
                                <x-icon name="arrow-up-right" :class="$tren >= 0 ? 'size-3.5' : 'size-3.5 rotate-90'" /> {{ abs($tren) }}%
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500">Pembayaran lunas · grafik 14 hari terakhir</p>
                </div>
                <span class="chip-idle"><x-icon name="calendar" class="size-3.5" /> 14 hari</span>
            </div>
            <div class="mt-6 h-72">
                <canvas data-chart='@json(['type' => 'bar', 'labels' => $grafikPendapatan['label'], 'data' => $grafikPendapatan['data']])'></canvas>
            </div>
        </div>

        <div class="card">
            <p class="text-sm font-semibold text-slate-500">Status transaksi</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ $grafikStatus->sum() }} <span class="text-base font-semibold text-slate-400">total</span></p>
            <div class="relative mx-auto mt-4 h-48 w-48">
                <canvas data-chart='@json(['type' => 'doughnut', 'labels' => $grafikStatus->keys(), 'data' => $grafikStatus->values()])'></canvas>
                <div class="pointer-events-none absolute inset-0 grid place-items-center text-center">
                    <div>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $totalPelanggan }}</p>
                        <p class="text-xs text-slate-500">pelanggan</p>
                    </div>
                </div>
            </div>
            <ul class="mt-6 space-y-2.5 text-sm">
                @foreach ($grafikStatus as $label => $jumlah)
                    <li class="flex items-center justify-between">
                        <span class="flex items-center gap-2 text-slate-600"><span class="size-2.5 rounded-full" style="background: {{ ['#f59e0b', '#0ea5e9', '#2552eb', '#10b981', '#f43f5e'][$loop->index] }}"></span>{{ $label }}</span>
                        <span class="font-bold text-slate-900">{{ $jumlah }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <div class="card p-0 xl:col-span-2">
            <div class="flex items-center justify-between px-6 pt-6 pb-4">
                <h2 class="text-lg font-extrabold text-slate-900">Pembayaran menunggu konfirmasi</h2>
                <a href="{{ route('admin.pembayaran.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">Semua</a>
            </div>
            @forelse ($pembayaranTerbaru as $p)
                <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 px-6 py-4">
                    <x-avatar :nama="$p->transaksi->pelanggan->nama" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold text-slate-900">{{ $p->transaksi->pelanggan->nama }}</p>
                        <p class="text-xs text-slate-500">#{{ $p->id_transaksi }} · {{ ucfirst($p->jenis) }} · {{ strtoupper($p->metode) }} · {{ $p->waktu_bayar?->diffForHumans() }}</p>
                    </div>
                    <p class="font-bold text-slate-900"><x-rupiah :value="$p->jumlah" /></p>
                    <div class="flex gap-2">
                        <a href="{{ route('pembayaran.bukti', $p) }}" target="_blank" class="btn-secondary btn-sm" title="Lihat bukti"><x-icon name="eye" class="size-3.5" /></a>
                        <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $p) }}">
                            @csrf
                            <button class="btn-success btn-sm"><x-icon name="check" class="size-3.5" /> Konfirmasi</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="border-t border-slate-100 px-6 py-10 text-center text-sm text-slate-500">
                    <x-icon name="check-circle" class="mx-auto mb-2 size-8 text-emerald-400" /> Semua pembayaran sudah diproses.
                </div>
            @endforelse
        </div>

        <div class="space-y-6">
            <div class="card">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-extrabold text-slate-900">
                    <span class="grid size-7 place-items-center rounded-lg bg-rose-100 text-rose-600"><x-icon name="alert" class="size-4" /></span> Terlambat diambil
                </h2>
                @forelse ($terlambat as $t)
                    <a href="{{ route('admin.transaksi.show', $t) }}" class="-mx-2 flex items-center justify-between rounded-xl px-2 py-2.5 transition hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $t->pelanggan->nama }}</p>
                            <p class="text-xs text-slate-500">#{{ $t->id_transaksi }} · jatuh tempo {{ $t->tgl_rencana_ambil->translatedFormat('d M') }}</p>
                        </div>
                        <span class="rounded-full bg-rose-50 px-2 py-0.5 text-xs font-bold text-rose-700">{{ abs($t->sisaHari()) }} hari</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">Tidak ada keterlambatan.</p>
                @endforelse
            </div>

            <div class="card">
                <h2 class="mb-4 text-lg font-extrabold text-slate-900">Aktivitas terbaru</h2>
                <ol class="space-y-4">
                    @foreach ($aktivitas as $t)
                        <li class="flex gap-3">
                            <span class="mt-1.5 size-2 shrink-0 rounded-full bg-brand-500 ring-4 ring-brand-100"></span>
                            <div class="min-w-0 text-sm">
                                <p class="text-slate-700"><span class="font-bold text-slate-900">{{ $t->pelanggan->nama }}</span> · #{{ $t->id_transaksi }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <x-status-badge :status="$t->status" />
                                    <span class="text-xs text-slate-400">{{ $t->updated_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</x-layouts.app>
