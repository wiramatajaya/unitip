<div class="card ring-2 ring-brand-500/20">
    <div class="mb-1 flex items-center gap-2">
        <x-icon name="wallet" class="size-5 text-brand-600" />
        <h2 class="text-lg font-extrabold text-slate-900">{{ $judul }}</h2>
    </div>
    <p class="mb-5 text-3xl font-extrabold tracking-tight text-slate-900"><x-rupiah :value="$jumlah" /></p>
    <div class="mb-5 rounded-2xl bg-slate-50 p-4 text-sm">
        <p class="font-bold text-slate-700">Transfer ke</p>
        <p class="mt-1 text-slate-600">BNI <span class="font-mono font-bold text-slate-900">0123 4567 89</span></p>
        <p class="text-slate-600">a.n. UniTip Penitipan</p>
    </div>
    <form method="POST" action="{{ route('transaksi.bayar', $transaksi) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis }}">
        @include('transaksi.partials.metode-bukti')
        <button class="btn-primary w-full"><x-icon name="upload" class="size-4" /> Kirim bukti bayar</button>
    </form>
</div>
