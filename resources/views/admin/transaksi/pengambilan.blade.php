<x-layouts.app title="Pengambilan Barang">
    <div class="mx-auto max-w-2xl">
        <x-page-header judul="Pengambilan barang" sub="Pindai atau ketik kode QR yang ditunjukkan pelanggan." class="justify-center text-center" />

        <div x-data="qrScanner" class="bg-campus relative overflow-hidden rounded-[2rem] p-8 text-white shadow-2xl shadow-brand-950/30 sm:p-12">
            <div class="relative">
                {{-- tampilan kamera --}}
                <div x-show="aktif" x-cloak class="mx-auto mb-8 max-w-sm">
                    <div class="relative overflow-hidden rounded-3xl bg-black ring-4 ring-sun/40">
                        <div id="qr-reader" class="aspect-square w-full [&_video]:!h-full [&_video]:!w-full [&_video]:object-cover"></div>
                        <div x-show="memuat" class="absolute inset-0 grid place-items-center bg-brand-950/80 text-sm text-white/70">Membuka kamera…</div>
                    </div>
                    <button type="button" @click="berhenti()" class="btn-ghost-light mt-4 w-full"><x-icon name="x" class="size-4" /> Tutup kamera</button>
                </div>

                {{-- bingkai saat kamera mati --}}
                <div x-show="!aktif" class="relative mx-auto mb-8 size-48">
                    @foreach (['top-0 left-0 border-t-4 border-l-4 rounded-tl-3xl', 'top-0 right-0 border-t-4 border-r-4 rounded-tr-3xl', 'bottom-0 left-0 border-b-4 border-l-4 rounded-bl-3xl', 'bottom-0 right-0 border-b-4 border-r-4 rounded-br-3xl'] as $sudut)
                        <span class="absolute size-10 border-sun {{ $sudut }}"></span>
                    @endforeach
                    <div class="absolute inset-6 grid place-items-center rounded-2xl bg-white/5">
                        <x-icon name="qr" class="size-20 text-white/30" />
                    </div>
                    <span class="animate-scan absolute inset-x-3 h-0.5 rounded-full bg-sun shadow-[0_0_20px_4px_rgb(251_191_36/0.6)]"></span>
                </div>

                <button type="button" x-show="!aktif" @click="mulai()" class="btn-sun mb-3 w-full py-4 text-base">
                    <x-icon name="camera" class="size-5" /> Scan pakai kamera
                </button>
                <p x-show="galat" x-text="galat" x-cloak class="mb-3 rounded-xl bg-rose-500/15 px-4 py-3 text-center text-sm text-rose-200"></p>

                <div x-show="!aktif" class="my-6 flex items-center gap-3 text-xs font-semibold tracking-widest text-white/40 uppercase">
                    <span class="h-px flex-1 bg-white/10"></span> atau ketik / scanner USB <span class="h-px flex-1 bg-white/10"></span>
                </div>

                <form x-ref="form" method="POST" action="{{ route('admin.pengambilan.proses') }}" class="space-y-4">
                    @csrf
                    <label for="kode_qr" class="sr-only">Kode QR</label>
                    <input x-ref="kode" id="kode_qr" name="kode_qr" value="{{ old('kode_qr') }}" required autofocus autocomplete="off" spellcheck="false"
                           placeholder="UTP-XXXXXXXXXX" @input="$el.value = $el.value.toUpperCase()"
                           class="w-full rounded-2xl border-2 border-white/10 bg-white/5 px-6 py-4 text-center font-mono text-2xl font-bold tracking-[0.25em] text-white uppercase placeholder:text-white/20 focus:border-sun focus:ring-4 focus:ring-sun/20 focus:outline-none">
                    <button class="flex w-full items-center justify-center gap-2 rounded-2xl bg-white/10 py-4 text-base font-bold text-white ring-1 ring-white/20 transition hover:bg-white/15">
                        <x-icon name="check-circle" class="size-5" /> Proses pengambilan
                    </button>
                </form>
                <p class="mt-6 text-center text-xs text-white/40">Scanner barcode USB akan mengetik kode otomatis lalu menekan Enter.</p>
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
