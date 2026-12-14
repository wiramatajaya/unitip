<x-layouts.app title="Dashboard">
    <h1 class="mb-6 text-2xl font-bold">Halo, {{ auth()->user()->nama }}</h1>

    @unless (auth()->user()->isTerverifikasi())
        <div class="mb-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Akun Anda belum terverifikasi (status: <x-status-badge :status="auth()->user()->status_verifikasi" />).
            <a href="{{ route('profil.edit') }}" class="font-semibold underline">Unggah foto identitas</a> agar bisa mengajukan titipan.
        </div>
    @endunless

    <div class="mb-8 grid gap-4 sm:grid-cols-3">
        <div class="card">
            <p class="text-sm text-slate-500">Barang terdaftar</p>
            <p class="text-3xl font-bold">{{ $jumlahBarang }}</p>
        </div>
        <div class="card">
            <p class="text-sm text-slate-500">Titipan aktif</p>
            <p class="text-3xl font-bold">{{ $transaksiAktif->count() }}</p>
        </div>
        <div class="card flex flex-col justify-center gap-2">
            <a href="{{ route('transaksi.create') }}" class="btn-primary">Ajukan titipan</a>
            <a href="{{ route('barang.create') }}" class="btn-secondary">Tambah barang</a>
        </div>
    </div>

    <div class="card">
        <h2 class="mb-4 text-lg font-semibold">Titipan aktif</h2>
        @forelse ($transaksiAktif as $t)
            <a href="{{ route('transaksi.show', $t) }}" class="flex items-center justify-between border-b border-slate-100 py-3 last:border-0 hover:bg-slate-50">
                <div>
                    <p class="font-medium">Titipan #{{ $t->id_transaksi }}</p>
                    <p class="text-xs text-slate-500">Rencana ambil {{ $t->tgl_rencana_ambil->translatedFormat('d M Y') }}</p>
                </div>
                <x-status-badge :status="$t->status" />
            </a>
        @empty
            <p class="text-sm text-slate-500">Belum ada titipan aktif.</p>
        @endforelse
    </div>
</x-layouts.app>
