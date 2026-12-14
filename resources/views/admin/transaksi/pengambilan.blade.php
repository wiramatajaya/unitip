<x-layouts.app title="Pengambilan Barang">
    <div class="mx-auto max-w-2xl">
        <x-page-header judul="Pengambilan barang" sub="Pindai atau ketik kode QR yang ditunjukkan pelanggan." class="justify-center text-center" />

        <div class="relative overflow-hidden rounded-[2rem] bg-slate-950 p-8 text-white shadow-2xl shadow-slate-900/30 sm:p-12">
            <div class="animate-blob absolute -top-24 -left-24 size-72 rounded-full bg-brand-600/40 blur-3xl"></div>
            <div class="animate-blob absolute -right-24 -bottom-24 size-72 rounded-full bg-amber-500/20 blur-3xl [animation-delay:-7s]"></div>

            <div class="relative">
                <div class="relative mx-auto mb-10 size-48">
                    @foreach (['top-0 left-0 border-t-4 border-l-4 rounded-tl-3xl', 'top-0 right-0 border-t-4 border-r-4 rounded-tr-3xl', 'bottom-0 left-0 border-b-4 border-l-4 rounded-bl-3xl', 'bottom-0 right-0 border-b-4 border-r-4 rounded-br-3xl'] as $sudut)
                        <span class="absolute size-10 border-brand-400 {{ $sudut }}"></span>
                    @endforeach
                    <div class="absolute inset-6 grid place-items-center rounded-2xl bg-white/5">
                        <x-icon name="qr" class="size-20 text-white/30" />
                    </div>
                    <span class="animate-scan absolute inset-x-3 h-0.5 rounded-full bg-brand-400 shadow-[0_0_20px_4px_rgb(147_115_255/0.7)]"></span>
                </div>

                <form method="POST" action="{{ route('admin.pengambilan.proses') }}" class="space-y-4">
                    @csrf
                    <label for="kode_qr" class="block text-center text-sm font-semibold text-slate-400">Kode QR</label>
                    <input id="kode_qr" name="kode_qr" value="{{ old('kode_qr') }}" required autofocus autocomplete="off"
                           placeholder="UTP-XXXXXXXXXX"
                           class="w-full rounded-2xl border-2 border-white/10 bg-white/5 px-6 py-4 text-center font-mono text-2xl font-bold tracking-[0.25em] text-white uppercase placeholder:text-white/20 focus:border-brand-400 focus:ring-4 focus:ring-brand-500/30 focus:outline-none">
                    <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-brand-500 py-4 text-base font-bold text-white shadow-lg shadow-brand-500/40 transition hover:bg-brand-400">
                        <x-icon name="check-circle" class="size-5" /> Proses pengambilan
                    </button>
                </form>
                <p class="mt-6 text-center text-xs text-slate-500">Scanner barcode USB akan mengetik kode otomatis lalu menekan Enter.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['qr', 'Pindai QR', 'Kode dicocokkan dengan titipan berstatus disimpan.'],
                ['alert', 'Cek denda', 'Jika terlambat, sistem meminta pelanggan bayar denda dulu.'],
                ['check-circle', 'Serahkan', 'Transaksi selesai dan barang keluar gudang.'],
            ] as [$ikon, $judul, $teks])
                <div class="card p-5">
                    <x-icon :name="$ikon" class="size-6 text-brand-600" />
                    <p class="mt-3 font-bold text-slate-900">{{ $judul }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.app>
