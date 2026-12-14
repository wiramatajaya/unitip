<div class="card">
    <h2 class="mb-1 text-lg font-semibold">{{ $judul }}</h2>
    <p class="mb-4 text-2xl font-bold text-indigo-600"><x-rupiah :value="$jumlah" /></p>
    <form method="POST" action="{{ route('transaksi.bayar', $transaksi) }}" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis }}">
        @include('transaksi.partials.metode-bukti')
        <button class="btn-primary w-full">Kirim bukti bayar</button>
    </form>
</div>
