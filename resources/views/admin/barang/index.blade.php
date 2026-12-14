<x-layouts.app title="Barang Titipan">
    <x-page-header judul="Barang titipan" sub="Semua barang milik pelanggan: yang ada di gudang, yang akan masuk, dan yang sudah diambil." />

    <div class="mb-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat label="Barang di gudang" :value="$jumlah['gudang']" icon="warehouse" :href="route('admin.barang.index', ['tab' => 'gudang'])" catatan="Sedang disimpan" />
        <x-stat label="Total berat di gudang" :value="rtrim(rtrim(number_format($beratGudang, 1, ',', '.'), '0'), ',').' kg'" icon="box" warna="sky" catatan="Untuk memantau kapasitas" />
        <x-stat label="Akan masuk" :value="$jumlah['masuk']" icon="truck" warna="amber" :href="route('admin.barang.index', ['tab' => 'masuk'])" catatan="Belum diterima petugas" />
        <x-stat label="Titipan terlambat" :value="$terlambat" icon="alert" warna="rose" :href="route('admin.transaksi.index', ['status' => 'DISIMPAN'])" catatan="Lewat tanggal rencana ambil" />
    </div>

    <div class="mb-6 flex flex-wrap items-center gap-3">
        <form method="GET" class="relative w-full sm:w-80">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
            <input name="cari" value="{{ $cari }}" class="input pl-10" placeholder="Cari nama barang atau pemilik">
        </form>
        <div class="flex flex-wrap gap-2">
            @foreach (['gudang' => 'Di gudang', 'masuk' => 'Akan masuk', 'diambil' => 'Sudah diambil', 'semua' => 'Semua barang'] as $kunci => $label)
                <a href="{{ route('admin.barang.index', array_filter(['tab' => $kunci, 'cari' => $cari])) }}" class="{{ $tab === $kunci ? 'chip-active' : 'chip-idle' }}">
                    {{ $label }} <span class="opacity-60">{{ $jumlah[$kunci] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    @if ($barang->isEmpty())
        <x-empty icon="box" judul="Belum ada barang di sini" :teks="$cari !== '' ? 'Tidak ada barang yang cocok dengan pencarian.' : 'Barang akan muncul di sini setelah pelanggan menitipkannya.'" />
    @else
        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($barang as $b)
                @php
                    $titip = $b->titipanTerakhir;
                    $trx = $titip?->transaksi;
                    $foto = $b->gambar_barang ?: $titip?->foto_kondisi_masuk;
                @endphp
                <a href="{{ route('admin.barang.show', $b) }}" class="card card-hover group flex flex-col overflow-hidden p-0">
                    <div class="relative h-40 overflow-hidden bg-gradient-to-br from-brand-500 to-brand-800">
                        @if ($foto)
                            <img src="{{ asset('storage/'.$foto) }}" alt="{{ $b->nama_barang }}" class="size-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="grid size-full place-items-center text-white/80"><x-icon name="box" class="size-14" /></div>
                        @endif
                        <span class="absolute top-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-bold text-slate-700 capitalize backdrop-blur">{{ $b->ukuran }}</span>
                        @if ($trx)
                            <span class="absolute top-3 right-3"><x-status-badge :status="$trx->status" /></span>
                        @else
                            <span class="absolute top-3 right-3 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-slate-500">Belum pernah dititip</span>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="font-display text-lg font-semibold text-slate-900">{{ $b->nama_barang }}</p>
                        <p class="text-sm text-slate-500">{{ rtrim(rtrim(number_format($b->berat, 1, ',', '.'), '0'), ',') }} kg @if ($titip) · tarif {{ $titip->tarif->ukuran }} @endif</p>

                        <div class="mt-4 flex items-center gap-3">
                            <x-avatar :nama="$b->pemilik->nama" size="size-8 text-xs" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $b->pemilik->nama }}</p>
                                <p class="truncate text-xs text-slate-400">{{ '@'.$b->pemilik->username }} · {{ $b->pemilik->no_hp }}</p>
                            </div>
                        </div>

                        @if ($trx)
                            <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4 text-xs">
                                <span class="text-slate-500">Titipan #{{ $trx->id_transaksi }} · ambil {{ $trx->tgl_rencana_ambil->translatedFormat('d M') }}</span>
                                @if ($trx->status === \App\Enums\StatusTransaksi::Disimpan)
                                    <span @class(['rounded-full px-2 py-0.5 font-bold', 'bg-rose-50 text-rose-700' => $trx->terlambat(), 'bg-brand-50 text-brand-700' => ! $trx->terlambat()])>
                                        {{ $trx->terlambat() ? 'Terlambat '.abs($trx->sisaHari()).' hari' : 'Sisa '.$trx->sisaHari().' hari' }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">{{ $barang->links() }}</div>
    @endif
</x-layouts.app>
