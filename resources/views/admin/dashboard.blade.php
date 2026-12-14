<x-layouts.app title="Dashboard Admin">
    <h1 class="mb-6 text-2xl font-bold">Dashboard Admin</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.verifikasi.index') }}" class="card hover:border-indigo-300">
            <p class="text-sm text-slate-500">Menunggu verifikasi</p>
            <p class="text-3xl font-bold">{{ $menungguVerifikasi }}</p>
        </a>
        <a href="{{ route('admin.pembayaran.index') }}" class="card hover:border-indigo-300">
            <p class="text-sm text-slate-500">Pembayaran pending</p>
            <p class="text-3xl font-bold">{{ $pembayaranPending }}</p>
        </a>
        <a href="{{ route('admin.transaksi.index', ['status' => 'MENUNGGU_BARANG']) }}" class="card hover:border-indigo-300">
            <p class="text-sm text-slate-500">Menunggu barang</p>
            <p class="text-3xl font-bold">{{ $menungguBarang }}</p>
        </a>
        <a href="{{ route('admin.transaksi.index', ['status' => 'DISIMPAN']) }}" class="card hover:border-indigo-300">
            <p class="text-sm text-slate-500">Barang disimpan</p>
            <p class="text-3xl font-bold">{{ $disimpan }}</p>
        </a>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.pengambilan') }}" class="btn-primary">Proses pengambilan barang</a>
    </div>
</x-layouts.app>
