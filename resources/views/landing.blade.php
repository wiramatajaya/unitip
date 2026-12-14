<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-white font-sans text-slate-800" x-data="{ menu: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 20">

    {{-- NAVBAR --}}
    <header :class="scrolled ? 'bg-white/80 shadow-sm shadow-slate-900/5 backdrop-blur-xl' : 'bg-transparent'" class="fixed inset-x-0 top-0 z-50 transition duration-300">
        <nav class="mx-auto flex h-18 max-w-7xl items-center justify-between px-6 py-4">
            <x-logo />
            <div class="hidden items-center gap-8 text-sm font-semibold text-slate-600 md:flex">
                <a href="#cara-kerja" class="transition hover:text-brand-600">Cara kerja</a>
                <a href="#fitur" class="transition hover:text-brand-600">Keunggulan</a>
                <a href="#tarif" class="transition hover:text-brand-600">Tarif</a>
                <a href="#faq" class="transition hover:text-brand-600">FAQ</a>
            </div>
            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Buka dashboard <x-icon name="arrow-right" class="size-4" /></a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar gratis</a>
                @endauth
            </div>
            <button @click="menu = !menu" class="btn-ghost px-2 md:hidden"><x-icon name="menu" /></button>
        </nav>
        <div x-show="menu" x-cloak x-transition class="border-t border-slate-100 bg-white px-6 py-4 md:hidden">
            <div class="flex flex-col gap-3 text-sm font-semibold text-slate-700">
                <a href="#cara-kerja" @click="menu = false">Cara kerja</a>
                <a href="#fitur" @click="menu = false">Keunggulan</a>
                <a href="#tarif" @click="menu = false">Tarif</a>
                <a href="#faq" @click="menu = false">FAQ</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary mt-2">Buka dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary mt-2">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar gratis</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative overflow-hidden pt-32 pb-20 sm:pt-40 lg:pb-32">
        <div class="absolute inset-0 bg-grid [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_70%)]"></div>
        <div class="animate-blob absolute -top-40 left-1/4 size-[32rem] rounded-full bg-brand-300/40 blur-3xl"></div>
        <div class="animate-blob absolute top-20 right-0 size-[26rem] rounded-full bg-pink-300/30 blur-3xl [animation-delay:-6s]"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-16 px-6 lg:grid-cols-2">
            <div class="animate-fade-up">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white/70 px-3 py-1.5 text-xs font-bold text-brand-700 shadow-sm backdrop-blur">
                    <span class="relative flex size-2"><span class="absolute inline-flex size-full animate-ping rounded-full bg-brand-400 opacity-75"></span><span class="relative inline-flex size-2 rounded-full bg-brand-500"></span></span>
                    Penitipan barang khusus mahasiswa
                </span>
                <h1 class="mt-6 text-5xl leading-[1.05] font-extrabold tracking-tight text-slate-900 sm:text-6xl lg:text-7xl">
                    Titip barang kos,<br><span class="text-gradient">pulang tanpa beban.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                    Libur semester, KKN, atau pindah kos? Simpan barangmu di gudang UniTip yang aman.
                    Kami jemput ke kos, kamu ambil kapan saja cukup dengan scan kode QR.
                </p>
                <div class="mt-10 flex flex-wrap items-center gap-4">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn-primary px-6 py-3.5 text-base">
                        Mulai titip sekarang <x-icon name="arrow-right" class="size-5" />
                    </a>
                    <a href="#tarif" class="btn-secondary px-6 py-3.5 text-base">Lihat tarif</a>
                </div>
                <div class="mt-10 flex items-center gap-4">
                    <div class="flex -space-x-3">
                        @foreach (['Nabila Putri', 'Dimas Aditya', 'Salsa Azzahra', 'Fajar Maulana'] as $n)
                            <x-avatar :nama="$n" size="size-10 text-xs" />
                        @endforeach
                    </div>
                    <div class="text-sm">
                        <div class="flex text-amber-400">
                            @for ($i = 0; $i < 5; $i++)<x-icon name="star" class="size-4 fill-current" />@endfor
                        </div>
                        <p class="text-slate-600"><span class="font-bold text-slate-900">{{ max($statistik['pelanggan'], 1) }}+ mahasiswa</span> sudah percaya</p>
                    </div>
                </div>
            </div>

            {{-- mockup aplikasi --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -inset-4 rotate-3 rounded-[2.5rem] bg-gradient-to-br from-brand-500 to-pink-500 opacity-20 blur-2xl"></div>
                <div class="relative rounded-[2rem] border border-slate-200/80 bg-white/90 p-6 shadow-2xl shadow-brand-900/20 backdrop-blur-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400">TITIPAN #1024</p>
                            <p class="text-lg font-extrabold text-slate-900">Koper & kardus buku</p>
                        </div>
                        <x-status-badge status="DISIMPAN" />
                    </div>
                    <div class="mt-6 grid grid-cols-[auto_1fr] items-center gap-6">
                        <div class="rounded-2xl border border-slate-100 bg-white p-3 shadow-inner">
                            <canvas data-qr="UTP-DEMO2024XYZ" data-size="132"></canvas>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center gap-2 text-slate-600"><x-icon name="calendar" class="size-4 text-brand-500" /> Ambil 12 Jan 2027</div>
                            <div class="flex items-center gap-2 text-slate-600"><x-icon name="warehouse" class="size-4 text-brand-500" /> Gudang A · Rak 04</div>
                            <div class="flex items-center gap-2 text-slate-600"><x-icon name="truck" class="size-4 text-brand-500" /> Dijemput 3,5 km</div>
                            <div class="font-mono text-xs font-bold tracking-wider text-brand-700">UTP-DEMO2024XYZ</div>
                        </div>
                    </div>
                    <div class="mt-6 rounded-2xl bg-slate-50 p-4">
                        <x-stepper :status="\App\Enums\StatusTransaksi::Disimpan" />
                    </div>
                </div>

                <div class="animate-float absolute -top-14 -left-10 hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-xl sm:block">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-emerald-100 text-emerald-600"><x-icon name="check-circle" /></span>
                        <div>
                            <p class="text-xs text-slate-500">Pembayaran</p>
                            <p class="text-sm font-bold text-slate-900">Lunas · Rp 54.000</p>
                        </div>
                    </div>
                </div>
                <div class="animate-float absolute -right-6 -bottom-16 hidden rounded-2xl border border-slate-100 bg-white p-4 shadow-xl [animation-delay:-3s] sm:block">
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-brand-100 text-brand-600"><x-icon name="camera" /></span>
                        <div>
                            <p class="text-xs text-slate-500">Foto kondisi masuk</p>
                            <p class="text-sm font-bold text-slate-900">2 foto tersimpan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="border-y border-slate-100 bg-slate-50/60">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-6 py-12 text-center md:grid-cols-4">
            @foreach ([
                [$statistik['pelanggan'], 'Mahasiswa terdaftar'],
                [$statistik['barang'], 'Barang pernah dititip'],
                [$statistik['selesai'], 'Titipan selesai'],
                ['24/7', 'Gudang diawasi CCTV'],
            ] as [$angka, $label])
                <div>
                    <p class="text-4xl font-extrabold tracking-tight text-slate-900">{{ $angka }}</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section id="cara-kerja" class="scroll-mt-20 py-24">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-bold tracking-widest text-brand-600 uppercase">Cara kerja</p>
                <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">Empat langkah, barang aman.</h2>
                <p class="mt-4 text-lg text-slate-600">Semua dari ponselmu. Tidak perlu antre, tidak perlu nota kertas.</p>
            </div>
            <div class="relative mt-16 grid gap-8 md:grid-cols-4">
                <div class="absolute top-10 right-[12%] left-[12%] hidden h-0.5 bg-gradient-to-r from-brand-200 via-pink-200 to-amber-200 md:block"></div>
                @foreach ([
                    ['id-card', 'Daftar & verifikasi', 'Buat akun lalu unggah KTM/KTP. Admin memverifikasi dalam hitungan jam.'],
                    ['box', 'Ajukan titipan', 'Pilih barang, tanggal ambil, dan antar sendiri atau minta dijemput.'],
                    ['wallet', 'Bayar & serahkan', 'Bayar via transfer/QRIS, petugas memotret kondisi barang saat masuk.'],
                    ['qr', 'Ambil pakai QR', 'Tunjukkan kode QR di gudang. Barang langsung diserahkan.'],
                ] as $i => [$ikon, $judul, $teks])
                    <div class="relative text-center">
                        <div class="relative mx-auto grid size-20 place-items-center rounded-3xl border border-slate-100 bg-white text-brand-600 shadow-xl shadow-brand-900/10">
                            <x-icon :name="$ikon" class="size-8" />
                            <span class="absolute -top-2 -right-2 grid size-7 place-items-center rounded-full bg-brand-gradient text-xs font-bold text-white">{{ $i + 1 }}</span>
                        </div>
                        <h3 class="mt-6 text-lg font-bold text-slate-900">{{ $judul }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $teks }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FITUR (bento) --}}
    <section id="fitur" class="scroll-mt-20 bg-slate-950 py-24 text-white">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-2xl">
                <p class="text-sm font-bold tracking-widest text-brand-300 uppercase">Keunggulan</p>
                <h2 class="mt-3 text-4xl font-extrabold tracking-tight">Dibuat untuk ritme hidup mahasiswa.</h2>
            </div>
            <div class="mt-14 grid gap-5 md:grid-cols-3">
                <div class="group relative overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-brand-600/40 to-brand-900/20 p-8 md:col-span-2">
                    <div class="absolute -right-10 -bottom-10 size-60 rounded-full bg-brand-500/30 blur-3xl transition group-hover:scale-125"></div>
                    <x-icon name="shield-check" class="size-10 text-brand-300" />
                    <h3 class="mt-6 text-2xl font-bold">Aman & terdokumentasi</h3>
                    <p class="mt-3 max-w-md text-slate-300">Setiap barang difoto saat masuk gudang. Hanya pemilik dengan kode QR yang valid yang bisa mengambil barang.</p>
                </div>
                @foreach ([
                    ['truck', 'Antar-jemput', 'Petugas jemput ke kosmu, biaya dihitung per km.'],
                    ['zap', 'Biaya otomatis', 'Harga dihitung dari ukuran, berat, dan lama titip. Transparan.'],
                    ['refresh', 'Bisa diperpanjang', 'Rencana berubah? Perpanjang langsung dari aplikasi.'],
                    ['bell', 'Status real-time', 'Pantau titipan dari diajukan sampai diambil.'],
                ] as [$ikon, $judul, $teks])
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-8 transition hover:border-brand-400/40 hover:bg-white/[0.07]">
                        <x-icon :name="$ikon" class="size-8 text-brand-300" />
                        <h3 class="mt-5 text-lg font-bold">{{ $judul }}</h3>
                        <p class="mt-2 text-sm text-slate-400">{{ $teks }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TARIF --}}
    <section id="tarif" class="scroll-mt-20 py-24">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-bold tracking-widest text-brand-600 uppercase">Tarif</p>
                <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">Harga per hari, tanpa biaya tersembunyi.</h2>
                <p class="mt-4 text-lg text-slate-600">Biaya jemput <x-rupiah :value="$ongkosJemput" class="font-bold text-slate-900" /> per km. Antar sendiri gratis.</p>
            </div>
            <div class="mx-auto mt-14 grid max-w-5xl gap-6 md:grid-cols-3">
                @foreach ($tarif as $t)
                    @php $unggulan = $loop->iteration === 2; @endphp
                    <div @class([
                        'relative rounded-3xl p-8 transition',
                        'bg-brand-gradient text-white shadow-2xl shadow-brand-600/40 md:-translate-y-4' => $unggulan,
                        'card card-hover' => ! $unggulan,
                    ])>
                        @if ($unggulan)
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-amber-400 px-3 py-1 text-xs font-bold text-slate-900 shadow">Paling populer</span>
                        @endif
                        <p @class(['text-sm font-bold tracking-wider uppercase', 'text-brand-200' => $unggulan, 'text-brand-600' => ! $unggulan])>{{ $t->ukuran }}</p>
                        <p class="mt-4 flex items-baseline gap-1">
                            <span class="text-4xl font-extrabold tracking-tight"><x-rupiah :value="$t->harga_per_hari" /></span>
                            <span @class(['text-sm', 'text-brand-200' => $unggulan, 'text-slate-500' => ! $unggulan])>/hari</span>
                        </p>
                        <p @class(['mt-2 text-sm', 'text-brand-100' => $unggulan, 'text-slate-500' => ! $unggulan])>Maksimal {{ rtrim(rtrim(number_format($t->maks_berat, 1, ',', '.'), '0'), ',') }} kg per barang</p>
                        <ul class="mt-8 space-y-3 text-sm">
                            @foreach (['Foto kondisi saat masuk', 'Kode QR pengambilan', 'Bisa diperpanjang', 'Bisa dijemput'] as $f)
                                <li class="flex items-center gap-2.5">
                                    <span @class(['grid size-5 place-items-center rounded-full', 'bg-white/20' => $unggulan, 'bg-brand-100 text-brand-600' => ! $unggulan])><x-icon name="check" class="size-3" /></span>{{ $f }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('register') }}" @class([
                            'mt-8 flex w-full items-center justify-center rounded-xl py-3 text-sm font-bold transition',
                            'bg-white text-brand-700 hover:bg-brand-50' => $unggulan,
                            'bg-slate-900 text-white hover:bg-slate-800' => ! $unggulan,
                        ])>Pilih {{ $t->ukuran }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TESTIMONI --}}
    <section class="bg-gradient-to-b from-white to-brand-50/50 py-24">
        <div class="mx-auto max-w-7xl px-6">
            <h2 class="text-center text-4xl font-extrabold tracking-tight text-slate-900">Kata mereka</h2>
            <div class="mt-14 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Nabila Putri', 'Teknik Sipil 2022', 'Mudik 2 bulan jadi tenang. Kasur dan lemari plastik aman, pas balik tinggal scan QR. Cepet banget.'],
                    ['Dimas Aditya', 'Informatika 2021', 'Pindah kos di tengah semester, barang dijemput petugas. Nggak perlu sewa pick-up sendiri.'],
                    ['Salsabila', 'Farmasi 2023', 'Suka karena ada foto kondisi barang. Jadi yakin barang nggak bakal rusak atau tertukar.'],
                ] as [$nama, $prodi, $teks])
                    <figure class="card relative">
                        <x-icon name="quote" class="absolute top-6 right-6 size-8 text-brand-100" />
                        <div class="flex text-amber-400">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="size-4 fill-current" />@endfor</div>
                        <blockquote class="mt-4 leading-relaxed text-slate-700">“{{ $teks }}”</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3">
                            <x-avatar :nama="$nama" size="size-10 text-sm" />
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $nama }}</p>
                                <p class="text-xs text-slate-500">{{ $prodi }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="scroll-mt-20 py-24">
        <div class="mx-auto max-w-3xl px-6">
            <h2 class="text-center text-4xl font-extrabold tracking-tight text-slate-900">Pertanyaan umum</h2>
            <div class="mt-12 space-y-3" x-data="{ buka: 0 }">
                @foreach ([
                    ['Barang apa saja yang bisa dititipkan?', 'Barang kebutuhan kos seperti koper, kardus buku, elektronik kecil, kasur lipat, lemari plastik, hingga kulkas mini. Barang mudah busuk, hewan, dan barang terlarang tidak diterima.'],
                    ['Bagaimana biaya dihitung?', 'Setiap barang masuk ke tarif sesuai ukuran dan beratnya, lalu dikalikan jumlah hari titip. Jika memilih dijemput, ada ongkos per km.'],
                    ['Kalau saya terlambat mengambil?', 'Keterlambatan dikenai denda per hari. Kamu juga bisa memperpanjang titipan sebelum jatuh tempo langsung dari aplikasi.'],
                    ['Apakah bisa dibatalkan?', 'Bisa, selama barang belum diterima petugas gudang. Setelah barang disimpan, titipan tidak dapat dibatalkan.'],
                    ['Kenapa harus verifikasi identitas?', 'Supaya hanya mahasiswa asli yang bisa menitip dan barang tidak disalahgunakan. Foto identitas disimpan privat dan hanya dilihat admin.'],
                ] as $i => [$tanya, $jawab])
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white transition" :class="buka === {{ $i }} && 'border-brand-200 shadow-lg shadow-brand-900/5'">
                        <button @click="buka = buka === {{ $i }} ? null : {{ $i }}" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-bold text-slate-900">
                            {{ $tanya }}
                            <x-icon name="chevron-down" class="size-5 shrink-0 text-slate-400 transition" x-bind:class="buka === {{ $i }} && 'rotate-180 text-brand-600'" />
                        </button>
                        <div x-show="buka === {{ $i }}" x-transition.opacity x-cloak class="px-6 pb-5 text-slate-600">{{ $jawab }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="px-6 pb-24">
        <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-brand-gradient px-8 py-16 text-center text-white sm:px-16">
            <div class="absolute inset-0 bg-grid opacity-20 invert"></div>
            <div class="animate-blob absolute -top-20 -left-20 size-80 rounded-full bg-pink-500/40 blur-3xl"></div>
            <div class="relative">
                <h2 class="text-4xl font-extrabold tracking-tight sm:text-5xl">Siap pulang kampung tanpa repot?</h2>
                <p class="mx-auto mt-4 max-w-xl text-lg text-brand-100">Daftar gratis dalam 1 menit. Titip barang pertamamu hari ini.</p>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="mt-10 inline-flex items-center gap-2 rounded-xl bg-white px-7 py-4 text-base font-bold text-brand-700 shadow-xl transition hover:-translate-y-0.5 hover:bg-brand-50">
                    Buat akun gratis <x-icon name="arrow-right" class="size-5" />
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-slate-100">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 px-6 py-10 md:flex-row">
            <x-logo />
            <p class="text-sm text-slate-500">© {{ date('Y') }} UniTip · Sistem Penitipan Barang Mahasiswa</p>
            <div class="flex gap-6 text-sm font-semibold text-slate-500">
                <a href="#tarif" class="hover:text-brand-600">Tarif</a>
                <a href="#faq" class="hover:text-brand-600">FAQ</a>
                <a href="{{ route('login') }}" class="hover:text-brand-600">Masuk</a>
            </div>
        </div>
    </footer>
</body>
</html>
