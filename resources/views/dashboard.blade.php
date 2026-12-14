<x-layouts.app title="Dashboard">
    @php $user = auth()->user(); @endphp

    {{-- sapaan --}}
    <div class="relative mb-8 overflow-hidden rounded-3xl bg-brand-gradient p-8 text-white shadow-xl shadow-brand-600/20 sm:p-10">
        <div class="absolute inset-0 bg-grid opacity-20 invert"></div>
        <div class="animate-blob absolute -top-20 -right-10 size-72 rounded-full bg-pink-500/40 blur-3xl"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-6">
            <div>
                <p class="text-sm font-semibold text-brand-200">
                    {{ now()->hour < 11 ? 'Selamat pagi' : (now()->hour < 15 ? 'Selamat siang' : (now()->hour < 18 ? 'Selamat sore' : 'Selamat malam')) }} 👋
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $user->nama }}</h1>
                <p class="mt-2 max-w-lg text-brand-100">
                    @if ($transaksiAktif->isNotEmpty())
                        Kamu punya {{ $transaksiAktif->count() }} titipan aktif. Semua barangmu kami pantau.
                    @else
                        Belum ada titipan aktif. Mau titip barang untuk liburan ini?
                    @endif
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('transaksi.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-brand-700 shadow-lg transition hover:-translate-y-0.5"><x-icon name="plus" class="size-4" /> Titip barang</a>
                <a href="{{ route('barang.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/30 backdrop-blur transition hover:bg-white/25"><x-icon name="box" class="size-4" /> Tambah barang</a>
            </div>
        </div>
    </div>

    @unless ($user->isTerverifikasi())
        <div class="mb-8 flex flex-wrap items-center gap-4 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 to-orange-50 p-5">
            <span class="grid size-12 place-items-center rounded-xl bg-amber-400 text-white shadow-lg shadow-amber-500/30"><x-icon name="id-card" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-amber-900">Verifikasi akunmu dulu</p>
                <p class="text-sm text-amber-800">Status: <x-status-badge :status="$user->status_verifikasi" class="ml-1" />. Titipan hanya bisa diajukan setelah identitas diverifikasi admin.</p>
            </div>
            <a href="{{ route('profil.edit') }}" class="btn-primary bg-amber-500 shadow-amber-500/40 hover:bg-amber-600">Verifikasi sekarang</a>
        </div>
    @endunless

    <div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat label="Titipan aktif" :value="$transaksiAktif->count()" icon="receipt" :href="route('transaksi.index')" />
        <x-stat label="Barang terdaftar" :value="$jumlahBarang" icon="box" warna="sky" :href="route('barang.index')" />
        <x-stat label="Titipan selesai" :value="$jumlahSelesai" icon="check-circle" warna="emerald" />
        <x-stat label="Total pembayaran" value="Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}" icon="wallet" warna="amber" />
    </div>

    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-extrabold text-slate-900">Titipan aktif</h2>
        <a href="{{ route('transaksi.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat semua</a>
    </div>

    @if ($transaksiAktif->isEmpty())
        <x-empty icon="receipt" judul="Belum ada titipan aktif" teks="Ajukan titipan dan barangmu akan muncul di sini lengkap dengan statusnya.">
            <a href="{{ route('transaksi.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" /> Ajukan titipan</a>
        </x-empty>
    @else
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ($transaksiAktif as $t)
                @php $sisa = $t->sisaHari(); @endphp
                <a href="{{ route('transaksi.show', $t) }}" class="card card-hover group block">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs font-bold tracking-wider text-slate-400 uppercase">Titipan #{{ $t->id_transaksi }}</p>
                            <p class="mt-1 truncate text-lg font-bold text-slate-900">{{ $t->detail->pluck('barang.nama_barang')->join(', ') }}</p>
                        </div>
                        <x-status-badge :status="$t->status" />
                    </div>
                    <div class="mt-6"><x-stepper :status="$t->status" /></div>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4 text-sm">
                        <span class="flex items-center gap-2 text-slate-500"><x-icon name="calendar" class="size-4" /> Ambil {{ $t->tgl_rencana_ambil->translatedFormat('d M Y') }}</span>
                        @if ($t->status->value === 'MENUNGGU_PEMBAYARAN')
                            <span class="font-bold text-amber-600">Bayar <x-rupiah :value="$t->total_biaya" /></span>
                        @elseif ($sisa < 0)
                            <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">Terlambat {{ abs($sisa) }} hari</span>
                        @else
                            <span class="rounded-full bg-brand-50 px-2.5 py-1 text-xs font-bold text-brand-700">{{ $sisa === 0 ? 'Hari ini' : "Sisa {$sisa} hari" }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</x-layouts.app>
