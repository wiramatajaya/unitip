<x-layouts.app title="Pengambilan Barang">
    <h1 class="mb-6 text-2xl font-bold">Pengambilan Barang</h1>

    <div class="card max-w-md">
        <form method="POST" action="{{ route('admin.pengambilan.proses') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label" for="kode_qr">Kode QR pelanggan</label>
                <input class="input font-mono uppercase tracking-widest" id="kode_qr" name="kode_qr" value="{{ old('kode_qr') }}"
                       placeholder="UTP-XXXXXXXXXX" required autofocus>
                <p class="mt-1 text-xs text-slate-500">Pindai atau ketik kode yang ditunjukkan pelanggan.</p>
            </div>
            <button class="btn-primary w-full">Proses pengambilan</button>
        </form>
    </div>
</x-layouts.app>
