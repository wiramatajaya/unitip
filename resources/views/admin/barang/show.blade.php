<x-layouts.app :title="$barang->nama_barang">
    <a href="{{ route('admin.barang.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-600">
        <x-icon name="arrow-left" class="size-4" /> Barang titipan
    </a>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- info barang --}}
            <div class="card overflow-hidden p-0" x-data="{ foto: null }">
                <div class="grid sm:grid-cols-[16rem_1fr]">
                    <div class="relative h-56 bg-gradient-to-br from-brand-500 to-brand-800 sm:h-full">
                        @if ($barang->gambar_barang)
                            <button type="button" @click="foto = @js(asset('storage/'.$barang->gambar_barang))" class="size-full">
                                <img src="{{ asset('storage/'.$barang->gambar_barang) }}" alt="{{ $barang->nama_barang }}" class="size-full object-cover">
                            </button>
                        @else
                            <div class="grid size-full place-items-center text-white/80"><x-icon name="box" class="size-16" /></div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="eyebrow">Barang #{{ $barang->id_barang }}</p>
                                <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ $barang->nama_barang }}</h1>
                            </div>
                            @if ($aktif)
                                <x-status-badge :status="$aktif->transaksi->status" />
                            @endif
                        </div>
                        <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                            <div><dt class="text-slate-500">Ukuran</dt><dd class="font-semibold text-slate-900 capitalize">{{ $barang->ukuran }}</dd></div>
                            <div><dt class="text-slate-500">Berat</dt><dd class="font-semibold text-slate-900">{{ rtrim(rtrim(number_format($barang->berat, 1, ',', '.'), '0'), ',') }} kg</dd></div>
                            <div class="col-span-2"><dt class="text-slate-500">Deskripsi</dt><dd class="text-slate-700">{{ $barang->deskripsi ?: '—' }}</dd></div>
                            <div><dt class="text-slate-500">Didaftarkan</dt><dd class="text-slate-700">{{ $barang->created_at->translatedFormat('d M Y') }}</dd></div>
                            <div><dt class="text-slate-500">Jumlah titipan</dt><dd class="text-slate-700">{{ $barang->detailTransaksi->count() }} kali</dd></div>
                        </dl>
                    </div>
                </div>

                {{-- foto kondisi dari semua titipan --}}
                @php $fotoKondisi = $barang->detailTransaksi->whereNotNull('foto_kondisi_masuk'); @endphp
                @if ($fotoKondisi->isNotEmpty())
                    <div class="border-t border-slate-100 p-6">
                        <p class="text-sm font-bold text-slate-900">Foto kondisi saat masuk gudang</p>
                        <div class="mt-3 flex flex-wrap gap-3">
                            @foreach ($fotoKondisi as $d)
                                <button type="button" @click="foto = @js(asset('storage/'.$d->foto_kondisi_masuk))" class="group text-left">
                                    <img src="{{ asset('storage/'.$d->foto_kondisi_masuk) }}" alt="" class="size-24 rounded-xl object-cover ring-1 ring-slate-200 transition group-hover:ring-brand-400">
                                    <span class="mt-1 block text-[11px] text-slate-500">Titipan #{{ $d->id_transaksi }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div x-show="foto" x-cloak x-transition.opacity @click="foto = null" @keydown.escape.window="foto = null" class="fixed inset-0 z-50 grid place-items-center bg-slate-950/80 p-6 backdrop-blur-sm">
                    <img :src="foto" class="max-h-[85vh] max-w-full rounded-2xl shadow-2xl" alt="">
                </div>
            </div>

            {{-- riwayat titipan --}}
            <div class="card overflow-hidden p-0">
                <div class="p-6 pb-3">
                    <h2 class="text-lg font-bold text-slate-900">Riwayat titipan</h2>
                    <p class="text-sm text-slate-500">Setiap kali barang ini dititipkan.</p>
                </div>
                @if ($barang->detailTransaksi->isEmpty())
                    <p class="px-6 pb-8 text-sm text-slate-400">Barang ini belum pernah dititipkan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead><tr><th>Titipan</th><th>Masuk</th><th>Rencana ambil</th><th>Keluar</th><th>Biaya</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach ($barang->detailTransaksi as $d)
                                    <tr class="cursor-pointer" onclick="location.href='{{ route('admin.transaksi.show', $d->transaksi) }}'">
                                        <td><p class="font-bold text-slate-900">#{{ $d->id_transaksi }}</p><p class="font-mono text-[11px] text-slate-400">{{ $d->transaksi->kode_qr ?? '—' }}</p></td>
                                        <td class="text-slate-600">{{ $d->transaksi->waktu_masuk?->translatedFormat('d M Y') ?? '—' }}</td>
                                        <td class="text-slate-600">{{ $d->transaksi->tgl_rencana_ambil->translatedFormat('d M Y') }}</td>
                                        <td class="text-slate-600">{{ $d->transaksi->waktu_keluar?->translatedFormat('d M Y') ?? '—' }}</td>
                                        <td class="font-semibold text-slate-900"><x-rupiah :value="$d->harga" /></td>
                                        <td><x-status-badge :status="$d->transaksi->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            {{-- pemilik --}}
            <div class="card">
                <p class="text-sm font-bold text-slate-900">Pemilik</p>
                <div class="mt-4 flex items-center gap-3">
                    <x-avatar :nama="$barang->pemilik->nama" size="size-12 text-sm" />
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900">{{ $barang->pemilik->nama }}</p>
                        <p class="truncate text-xs text-slate-500">{{ '@'.$barang->pemilik->username }}</p>
                    </div>
                </div>
                <div class="mt-4 space-y-2 text-sm text-slate-600">
                    <p class="flex items-start gap-2"><x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-slate-400" /> {{ $barang->pemilik->no_hp ?: '—' }}</p>
                    <p class="flex items-start gap-2"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-slate-400" /> {{ $barang->pemilik->alamat ?: '—' }}</p>
                </div>
                @if ($barang->pemilik->no_hp)
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $barang->pemilik->no_hp)) }}" target="_blank" rel="noopener" class="btn-secondary mt-5 w-full">
                        <x-icon name="phone" class="size-4" /> Hubungi via WhatsApp
                    </a>
                @endif
            </div>

            {{-- titipan aktif --}}
            @if ($aktif)
                @php $trx = $aktif->transaksi; @endphp
                <div class="card">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-bold text-slate-900">Titipan aktif #{{ $trx->id_transaksi }}</p>
                        <x-status-badge :status="$trx->status" />
                    </div>
                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between"><dt class="text-slate-500">Kode QR</dt><dd class="font-mono font-bold text-slate-900">{{ $trx->kode_qr ?? '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Cara serah</dt><dd class="text-slate-700 capitalize">{{ $trx->metode_serah }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Masuk gudang</dt><dd class="text-slate-700">{{ $trx->waktu_masuk?->translatedFormat('d M Y H:i') ?? 'Belum' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-slate-500">Rencana ambil</dt><dd class="text-slate-700">{{ $trx->tgl_rencana_ambil->translatedFormat('d M Y') }}</dd></div>
                        @if ($trx->status === \App\Enums\StatusTransaksi::Disimpan)
                            <div class="flex justify-between"><dt class="text-slate-500">Sisa waktu</dt>
                                <dd @class(['font-bold', 'text-rose-600' => $trx->terlambat(), 'text-brand-700' => ! $trx->terlambat()])>{{ $trx->terlambat() ? 'Terlambat '.abs($trx->sisaHari()).' hari' : $trx->sisaHari().' hari' }}</dd>
                            </div>
                        @endif
                    </dl>
                    <a href="{{ route('admin.transaksi.show', $trx) }}" class="btn-primary mt-5 w-full">Buka transaksi <x-icon name="arrow-right" class="size-4" /></a>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
