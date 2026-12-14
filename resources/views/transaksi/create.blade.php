<x-layouts.app title="Ajukan Titipan">
    <h1 class="mb-6 text-2xl font-bold">Ajukan Titipan</h1>

    <form method="POST" action="{{ route('transaksi.store') }}" class="grid gap-6 lg:grid-cols-3">
        @csrf
        <div class="card lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold">Pilih barang</h2>
            @forelse ($barang as $b)
                <label class="flex cursor-pointer items-center gap-3 border-b border-slate-100 py-3 last:border-0">
                    <input type="checkbox" name="barang[]" value="{{ $b->id_barang }}" class="rounded border-slate-300"
                           @checked(in_array($b->id_barang, old('barang', [])))>
                    <div>
                        <p class="font-medium">{{ $b->nama_barang }}</p>
                        <p class="text-xs text-slate-500">{{ ucfirst($b->ukuran) }} · {{ $b->berat }} kg</p>
                    </div>
                </label>
            @empty
                <p class="text-sm text-slate-500">
                    Tidak ada barang yang bisa dititipkan. <a href="{{ route('barang.create') }}" class="text-indigo-600 underline">Tambah barang</a>.
                </p>
            @endforelse
        </div>

        <div class="card space-y-4">
            <h2 class="text-lg font-semibold">Detail titipan</h2>
            <div>
                <label class="label" for="metode_serah">Metode serah</label>
                <select class="input" id="metode_serah" name="metode_serah" required
                        onchange="document.getElementById('jarak-wrap').classList.toggle('hidden', this.value !== 'jemput')">
                    <option value="antar" @selected(old('metode_serah') === 'antar')>Antar sendiri</option>
                    <option value="jemput" @selected(old('metode_serah') === 'jemput')>Dijemput petugas</option>
                </select>
            </div>
            <div id="jarak-wrap" @class(['hidden' => old('metode_serah') !== 'jemput'])>
                <label class="label" for="jarak">Jarak penjemputan (km)</label>
                <input class="input" id="jarak" type="number" step="0.1" min="0" name="jarak" value="{{ old('jarak') }}">
                <p class="mt-1 text-xs text-slate-500">Ongkos jemput <x-rupiah :value="config('unitip.ongkos_jemput_per_km')" /> per km.</p>
            </div>
            <div>
                <label class="label" for="tgl_rencana_ambil">Tanggal rencana ambil</label>
                <input class="input" id="tgl_rencana_ambil" type="date" name="tgl_rencana_ambil"
                       min="{{ now()->addDay()->toDateString() }}" value="{{ old('tgl_rencana_ambil') }}" required>
            </div>
            <p class="text-xs text-slate-500">Biaya dihitung otomatis dari tarif ukuran/berat barang dan lama titip.</p>
            <button class="btn-primary w-full" @disabled($barang->isEmpty())>Ajukan</button>
        </div>
    </form>
</x-layouts.app>
