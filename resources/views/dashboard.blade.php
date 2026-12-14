<x-layouts.app title="Dashboard">
    @php $user = auth()->user(); @endphp

    {{-- sapaan --}}
    <div class="relative mb-8 overflow-hidden rounded-3xl bg-brand-950 p-8 text-white shadow-xl shadow-brand-950/20 sm:p-10">
        <img src="{{ asset('images/kardus-kos.jpg') }}" alt="" class="absolute inset-0 size-full object-cover object-[center_40%] opacity-75">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/85 to-brand-950/20"></div>
        <div class="relative flex flex-wrap items-center justify-between gap-6">
            <div>
                <p class="eyebrow text-white/70!">
                    {{ now()->hour < 11 ? 'Selamat pagi' : (now()->hour < 15 ? 'Selamat siang' : (now()->hour < 18 ? 'Selamat sore' : 'Selamat malam')) }} 👋
                </p>
                <h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">{{ $user->nama }}</h1>
                <p class="mt-3 max-w-lg text-white/70">
                    @if ($transaksiAktif->isNotEmpty())
                        Kamu punya {{ $transaksiAktif->count() }} titipan aktif. Semua barangmu kami pantau.
                    @else
                        Belum ada titipan aktif. Mau titip barang untuk liburan ini?
                    @endif
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('transaksi.create') }}" class="btn-light px-5 py-3"><x-icon name="plus" class="size-4" /> Titip barang</a>
                <a href="{{ route('barang.create') }}" class="btn-ghost-light px-5 py-3 backdrop-blur"><x-icon name="box" class="size-4" /> Tambah barang</a>
            </div>
        </div>
    </div>

    @unless ($user->isTerverifikasi())
        <div class="mb-8 flex flex-wrap items-center gap-4 rounded-2xl border border-brand-100 bg-white p-5 shadow-sm">
            <span class="grid size-12 place-items-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-600/30"><x-icon name="id-card" /></span>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-slate-900">Verifikasi akunmu dulu</p>
                <p class="text-sm text-slate-600">Status: <x-status-badge :status="$user->status_verifikasi" class="ml-1" />. Titipan hanya bisa diajukan setelah identitas diverifikasi admin.</p>
            </div>
            <a href="{{ route('profil.edit') }}" class="btn-primary">Verifikasi sekarang</a>
        </div>
    @endunless

    <div class="mb-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat label="Titipan aktif" :value="$transaksiAktif->count()" icon="receipt" :href="route('transaksi.index', ['status' => 'aktif'])" />
        <x-stat label="Barang terdaftar" :value="$jumlahBarang" icon="box" warna="sky" :href="route('barang.index')" />
        <x-stat label="Titipan selesai" :value="$jumlahSelesai" icon="check-circle" warna="emerald" :href="route('transaksi.index', ['status' => 'selesai'])" />
        <x-stat label="Total pembayaran" value="Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}" icon="wallet" warna="amber" :href="route('transaksi.index')" catatan="Rincian ada di tiap titipan" />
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
