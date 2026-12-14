<x-layouts.app title="Ajukan Titipan">
    @php
        $dataBarang = $barang->values()->map(fn ($b) => [
            'id' => $b->id_barang, 'nama' => $b->nama_barang, 'berat' => (float) $b->berat, 'ukuran' => $b->ukuran,
        ]);
        $dataTarif = $tarif->map(fn ($t) => [
            'ukuran' => $t->ukuran, 'maks' => (float) $t->maks_berat, 'harga' => (float) $t->harga_per_hari,
        ]);
    @endphp

    <a href="{{ route('transaksi.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-brand-600"><x-icon name="arrow-left" class="size-4" /> Titipan saya</a>
    <x-page-header judul="Ajukan titipan" sub="Pilih barang, tentukan cara serah dan tanggal ambil. Biaya terhitung otomatis." />

    <form method="POST" action="{{ route('transaksi.store') }}" class="grid gap-6 lg:grid-cols-3"
          x-data="{
              barang: @js($dataBarang),
              tarif: @js($dataTarif),
              ongkos: {{ (float) $ongkosJemput }},
              dipilih: @js(array_map('intval', old('barang', []))),
              metode: @js(old('metode_serah', 'antar')),
              jarak: @js(old('jarak', '')),
              tanggal: @js(old('tgl_rencana_ambil', now()->addDays(7)->toDateString())),
              get hari() {
                  const t = new Date(this.tanggal + 'T00:00:00'), n = new Date(); n.setHours(0, 0, 0, 0);
                  return Math.max(1, Math.round((t - n) / 86400000));
              },
              tarifUntuk(b) {
                  return this.tarif.filter(t => t.ukuran === b.ukuran && t.maks >= b.berat).sort((a, c) => a.maks - c.maks)[0];
              },
              get rincian() {
                  return this.barang.filter(b => this.dipilih.includes(b.id)).map(b => {
                      const t = this.tarifUntuk(b);
                      return { ...b, tarif: t, harga: t ? t.harga * this.hari : null };
                  });
              },
              get biayaJemput() { return this.metode === 'jemput' ? (parseFloat(this.jarak) || 0) * this.ongkos : 0 },
              get total() { return this.rincian.reduce((s, r) => s + (r.harga || 0), 0) + this.biayaJemput },
              toggle(id) { this.dipilih.includes(id) ? this.dipilih = this.dipilih.filter(i => i !== id) : this.dipilih.push(id) },
          }">
        @csrf

        <div class="space-y-6 lg:col-span-2">
            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <span class="grid size-8 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">1</span>
                    <h2 class="text-lg font-extrabold text-slate-900">Pilih barang</h2>
                    <span class="ml-auto text-sm text-slate-500" x-text="dipilih.length + ' dipilih'"></span>
                </div>
                @if ($barang->isEmpty())
                    <x-empty icon="box" judul="Tidak ada barang tersedia" teks="Semua barangmu sedang dititipkan atau belum ada barang terdaftar.">
                        <a href="{{ route('barang.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Tambah barang</a>
                    </x-empty>
                @else
                    <div class="grid gap-3 sm:grid-cols-2">
                        <template x-for="b in barang" :key="b.id">
                            <button type="button" @click="toggle(b.id)"
                                    :class="dipilih.includes(b.id) ? 'border-brand-500 bg-brand-50 shadow-lg shadow-brand-500/10' : 'border-slate-200 hover:border-brand-200'"
                                    class="flex items-center gap-4 rounded-2xl border-2 p-4 text-left transition">
                                <span :class="dipilih.includes(b.id) ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-400'" class="grid size-11 shrink-0 place-items-center rounded-xl transition">
                                    <x-icon name="box" x-show="!dipilih.includes(b.id)" />
                                    <x-icon name="check" x-show="dipilih.includes(b.id)" x-cloak />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate font-bold text-slate-900" x-text="b.nama"></span>
                                    <span class="text-xs text-slate-500" x-text="b.ukuran.charAt(0).toUpperCase() + b.ukuran.slice(1) + ' · ' + b.berat + ' kg'"></span>
                                    <span class="block text-xs font-semibold" :class="tarifUntuk(b) ? 'text-brand-600' : 'text-rose-600'"
                                          x-text="tarifUntuk(b) ? rupiah(tarifUntuk(b).harga) + '/hari' : 'Melebihi batas tarif'"></span>
                                </span>
                            </button>
                        </template>
                    </div>
                    <template x-for="id in dipilih" :key="id"><input type="hidden" name="barang[]" :value="id"></template>
                @endif
            </div>

            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <span class="grid size-8 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">2</span>
                    <h2 class="text-lg font-extrabold text-slate-900">Cara serah barang</h2>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        'antar' => ['map-pin', 'Antar sendiri', 'Bawa barang ke gudang UniTip. Gratis.'],
                        'jemput' => ['truck', 'Dijemput petugas', 'Petugas datang ke kosmu. Rp '.number_format($ongkosJemput, 0, ',', '.').'/km.'],
                    ] as $nilai => [$ikon, $judul, $teks])
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_serah" value="{{ $nilai }}" x-model="metode" class="peer sr-only">
                            <div class="flex h-full gap-4 rounded-2xl border-2 border-slate-200 p-4 transition peer-checked:border-brand-500 peer-checked:bg-brand-50 hover:border-brand-200">
                                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-100"><x-icon :name="$ikon" /></span>
                                <span>
                                    <span class="block font-bold text-slate-900">{{ $judul }}</span>
                                    <span class="text-xs text-slate-500">{{ $teks }}</span>
                                </span>
                            </div>
                        </label>
                    @endforeach
                </div>
                <div x-show="metode === 'jemput'" x-transition x-cloak class="mt-5">
                    <label class="label" for="jarak">Jarak kos ke gudang</label>
                    <div class="relative max-w-xs">
                        <input class="input pr-12" id="jarak" type="number" step="0.1" min="0" max="100" name="jarak" x-model="jarak" placeholder="0">
                        <span class="absolute top-1/2 right-4 -translate-y-1/2 text-sm font-semibold text-slate-400">km</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="mb-5 flex items-center gap-3">
                    <span class="grid size-8 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">3</span>
                    <h2 class="text-lg font-extrabold text-slate-900">Tanggal rencana ambil</h2>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <input class="input max-w-xs" type="date" name="tgl_rencana_ambil" x-model="tanggal" min="{{ now()->addDay()->toDateString() }}" required>
                    <div class="flex flex-wrap gap-2">
                        @foreach ([7 => '1 minggu', 14 => '2 minggu', 30 => '1 bulan', 60 => '2 bulan'] as $h => $label)
                            <button type="button" @click="tanggal = '{{ now()->addDays($h)->toDateString() }}'"
                                    :class="hari === {{ $h }} ? 'chip-active' : 'chip-idle'">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ringkasan biaya --}}
        <div>
            <div class="sticky top-24 space-y-4">
                <div class="relative overflow-hidden rounded-3xl bg-slate-950 p-6 text-white shadow-2xl shadow-slate-900/20">
                    <div class="absolute -top-16 -right-16 size-48 rounded-full bg-brand-600/50 blur-3xl"></div>
                    <div class="relative">
                        <p class="text-sm font-semibold text-slate-400">Estimasi biaya</p>
                        <p class="mt-1 text-4xl font-extrabold tracking-tight" x-text="rupiah(total)"></p>
                        <p class="mt-1 text-sm text-slate-400"><span x-text="hari"></span> hari penitipan</p>

                        <div class="mt-6 space-y-3 border-t border-white/10 pt-5 text-sm">
                            <template x-for="r in rincian" :key="r.id">
                                <div class="flex justify-between gap-3">
                                    <span class="truncate text-slate-300" x-text="r.nama"></span>
                                    <span class="shrink-0 font-semibold" :class="r.harga === null && 'text-rose-400'" x-text="r.harga === null ? 'Tidak ada tarif' : rupiah(r.harga)"></span>
                                </div>
                            </template>
                            <div x-show="metode === 'jemput'" class="flex justify-between">
                                <span class="text-slate-300">Ongkos jemput</span>
                                <span class="font-semibold" x-text="rupiah(biayaJemput)"></span>
                            </div>
                            <p x-show="rincian.length === 0" class="text-slate-500">Belum ada barang dipilih.</p>
                        </div>
                    </div>
                </div>
                <button class="btn-primary w-full py-3.5 text-base" :disabled="dipilih.length === 0">
                    Ajukan titipan <x-icon name="arrow-right" class="size-5" />
                </button>
                <p class="text-center text-xs text-slate-500">Biaya final dihitung sistem saat titipan dibuat.</p>
            </div>
        </div>
    </form>
</x-layouts.app>
