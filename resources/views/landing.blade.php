<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-sand font-sans text-slate-800" x-data="{ menu: false, scrolled: false }" x-init="scrolled = window.scrollY > 40" @scroll.window="scrolled = window.scrollY > 40">

    {{-- ================= NAVBAR ================= --}}
    <header :class="scrolled || menu ? 'border-white/10 bg-brand-950/85 shadow-lg shadow-brand-950/30 backdrop-blur-xl' : 'border-transparent bg-transparent'" class="fixed inset-x-0 top-0 z-50 border-b transition duration-300">
        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6">
            <x-logo light />

            <div class="hidden items-center gap-8 text-sm font-semibold text-white/80 md:flex">
                <a href="#cara-kerja" class="transition hover:text-sun">Cara kerja</a>
                <a href="#keamanan" class="transition hover:text-sun">Keamanan</a>
                <a href="#tarif" class="transition hover:text-sun">Tarif</a>
                <a href="#faq" class="transition hover:text-sun">FAQ</a>
            </div>
            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-sun">Buka dashboard <x-icon name="arrow-right" class="size-4" /></a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-sun">Daftar gratis</a>
                @endauth
            </div>
            <button @click="menu = !menu" class="p-2 text-white md:hidden" aria-label="Menu"><x-icon name="menu" /></button>
        </nav>
        <div x-show="menu" x-cloak x-transition class="border-t border-white/10 px-6 py-4 md:hidden">
            <div class="flex flex-col gap-3 text-sm font-semibold text-white/80">
                <a href="#cara-kerja" @click="menu = false">Cara kerja</a>
                <a href="#keamanan" @click="menu = false">Keamanan</a>
                <a href="#tarif" @click="menu = false">Tarif</a>
                <a href="#faq" @click="menu = false">FAQ</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-sun mt-2">Buka dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost-light mt-2">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-sun">Daftar gratis</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ================= HERO foto layar penuh ================= --}}
    <section class="relative flex min-h-[94vh] items-center overflow-hidden bg-brand-950 text-white">
        <img src="{{ asset('images/pindahan.jpg') }}" alt="Mahasiswa membawa kardus dan koper" fetchpriority="high"
             class="animate-ken-burns absolute inset-0 size-full object-cover object-[center_35%]">
        <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/70 to-brand-950/5"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-transparent to-brand-950/40"></div>

        <div class="relative mx-auto grid w-full max-w-7xl items-center gap-14 px-6 pt-32 pb-16 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
                <p class="eyebrow animate-fade-up text-sun!">
                    <span class="animate-pulse-dot size-2 rounded-full bg-sun"></span>
                    Penitipan barang khusus mahasiswa
                </p>
                <h1 class="mt-5 animate-fade-up text-5xl leading-[1.04] font-bold tracking-tight [animation-delay:100ms] sm:text-6xl lg:text-7xl">
                    Titip barang kos,
                    <span class="text-gradient block pb-2">pulang tanpa beban.</span>
                </h1>
                <p class="mt-6 max-w-xl animate-fade-up text-lg leading-relaxed text-white/75 [animation-delay:200ms]">
                    Libur semester, KKN, atau pindah kos? Simpan barangmu di gudang UniTip yang aman dan terdokumentasi.
                    Kami jemput ke kos, kamu ambil kapan saja cukup dengan scan kode QR.
                </p>
                <div class="mt-10 flex animate-fade-up flex-wrap items-center gap-3 [animation-delay:300ms]">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn-sun px-7 py-4 text-base">
                        Mulai titip sekarang <x-icon name="arrow-right" class="size-5" />
                    </a>
                    <a href="#tarif" class="btn-ghost-light px-7 py-4 text-base">Lihat tarif</a>
                </div>

                <div class="mt-14 grid max-w-xl animate-fade-up grid-cols-3 gap-6 border-t border-white/15 pt-8 [animation-delay:400ms]">
                    @foreach ([
                        [$statistik['pelanggan'], 'Mahasiswa terdaftar'],
                        [$statistik['barang'], 'Barang dititipkan'],
                        [$statistik['selesai'], 'Titipan selesai'],
                    ] as [$angka, $label])
                        <div>
                            <p class="font-display text-4xl font-bold"><span data-count="{{ $angka }}">{{ $angka }}</span>@if ($angka > 0)<span class="text-sun">+</span>@endif</p>
                            <p class="mt-1 text-sm text-white/55">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- kartu titipan melayang --}}
            <div class="relative mx-auto hidden w-full max-w-sm animate-fade-up [animation-delay:350ms] lg:block">
                <div class="animate-float relative rounded-[2rem] border border-white/15 bg-white/10 p-6 shadow-2xl shadow-black/40 backdrop-blur-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold tracking-widest text-white/50 uppercase">Contoh titipan</p>
                            <p class="mt-1 font-display text-xl font-semibold">Koper & kardus buku</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/15 px-2.5 py-1 text-[11px] font-bold text-emerald-300"><span class="size-1.5 rounded-full bg-emerald-300"></span>Disimpan</span>
                    </div>
                    <div class="mt-6 flex items-center gap-5">
                        <div class="rounded-2xl bg-white p-2.5 shadow-lg">
                            <canvas data-qr="{{ route('register') }}" data-size="118"></canvas>
                        </div>
                        <div class="space-y-2.5 text-sm text-white/80">
                            <p class="flex items-center gap-2"><x-icon name="calendar" class="size-4 text-sun" /> Ambil 12 Jan</p>
                            <p class="flex items-center gap-2"><x-icon name="warehouse" class="size-4 text-sun" /> Gudang A · Rak 04</p>
                            <p class="flex items-center gap-2"><x-icon name="camera" class="size-4 text-sun" /> 2 foto kondisi</p>
                        </div>
                    </div>
                    <div class="mt-6">
                        <div class="flex justify-between text-xs text-white/60"><span>Sisa waktu titip</span><span class="font-bold text-white">9 hari</span></div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10"><div class="h-full w-3/4 rounded-full bg-gradient-to-r from-sun to-amber-200"></div></div>
                    </div>
                    <p class="mt-5 flex items-center justify-center gap-2 rounded-xl bg-white/5 px-3 py-2 text-center text-xs text-white/70"><x-icon name="scan" class="size-4 text-sun" /> Scan QR ini dengan HP untuk langsung daftar</p>
                </div>

                <div class="absolute -bottom-20 -left-12 flex items-center gap-3 rounded-2xl bg-white p-4 text-slate-800 shadow-2xl">
                    <span class="grid size-10 place-items-center rounded-xl bg-emerald-100 text-emerald-600"><x-icon name="check-circle" /></span>
                    <div>
                        <p class="text-xs text-slate-500">Pembayaran</p>
                        <p class="text-sm font-bold">Lunas · Rp 54.000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= PITA BARANG ================= --}}
    <div class="relative overflow-hidden rounded-b-[2.5rem] bg-brand-950 bg-[radial-gradient(ellipse_55%_35%_at_0%_100%,rgb(59_110_246/0.35),transparent_70%)] text-white lg:rounded-b-[4rem]">
        <div class="relative -mx-4 mt-10 -rotate-1 bg-sun py-4 text-brand-950 shadow-2xl shadow-black/30">
            <div class="animate-marquee flex w-max gap-10 font-display text-lg font-semibold whitespace-nowrap">
                @for ($r = 0; $r < 2; $r++)
                    @foreach (['Koper', 'Kardus buku', 'Kasur lipat', 'Kulkas mini', 'Rice cooker', 'Monitor', 'Kipas angin', 'Lemari plastik', 'Sepeda lipat', 'Dispenser', 'Rak buku', 'Printer'] as $item)
                        <span class="flex items-center gap-10">{{ $item }} <x-icon name="box" class="size-5 opacity-50" /></span>
                    @endforeach
                @endfor
            </div>
        </div>

        {{-- ================= CARA KERJA ================= --}}
        <section id="cara-kerja" class="scroll-mt-20 py-24 lg:py-32">
            <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 lg:grid-cols-2">
                <div class="reveal relative">
                    <img src="{{ asset('images/kardus-kos.jpg') }}" alt="Kardus barang di kamar kos" loading="lazy" class="aspect-[4/5] w-full rounded-[2rem] object-cover shadow-2xl shadow-black/40 ring-1 ring-white/10">
                    <div class="absolute -right-4 bottom-10 max-w-[15rem] rounded-2xl bg-white p-5 shadow-2xl sm:-right-10">
                        <div class="flex items-center gap-3">
                            <span class="grid size-11 place-items-center rounded-xl bg-brand-600 text-white"><x-icon name="truck" /></span>
                            <div>
                                <p class="text-xs text-slate-500">Dijemput petugas</p>
                                <p class="font-display text-lg font-semibold text-slate-900"><x-rupiah :value="$ongkosJemput" />/km</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -top-6 left-8 rounded-2xl bg-sun px-5 py-4 text-brand-950 shadow-2xl">
                        <p class="font-display text-3xl font-bold">4</p>
                        <p class="text-xs font-semibold text-brand-950/70">langkah saja</p>
                    </div>
                </div>

                <div>
                    <p class="eyebrow reveal text-sun!">Cara kerja</p>
                    <h2 class="reveal mt-3 text-4xl font-bold tracking-tight md:text-5xl">Empat langkah,<br>barang aman.</h2>
                    <p class="reveal mt-4 max-w-lg text-lg text-white/70">Semua dari ponselmu. Tidak perlu antre, tidak perlu nota kertas.</p>

                    <ol class="mt-10 space-y-3">
                        @foreach ([
                            ['id-card', 'Daftar & verifikasi', 'Buat akun lalu unggah KTM/KTP. Admin memverifikasi dalam hitungan jam.'],
                            ['box', 'Ajukan titipan', 'Pilih barang, tanggal ambil, dan antar sendiri atau minta dijemput.'],
                            ['wallet', 'Bayar & serahkan', 'Bayar via transfer/QRIS, petugas memotret kondisi barang saat masuk.'],
                            ['qr', 'Ambil pakai QR', 'Tunjukkan kode QR di gudang. Barang langsung diserahkan.'],
                        ] as $i => [$ikon, $judul, $teks])
                            <li class="reveal group flex gap-5 rounded-2xl border border-white/10 bg-white/[0.05] p-4 transition hover:border-sun/40 hover:bg-white/[0.09]" style="--delay: {{ $i * 90 }}ms">
                                <span class="relative grid size-14 shrink-0 place-items-center rounded-2xl bg-white/10 text-sun transition group-hover:bg-sun group-hover:text-brand-950">
                                    <x-icon :name="$ikon" class="size-6" />
                                    <span class="absolute -top-2 -right-2 grid size-6 place-items-center rounded-full bg-sun font-display text-xs font-bold text-brand-950">{{ $i + 1 }}</span>
                                </span>
                                <div>
                                    <h3 class="text-lg font-semibold">{{ $judul }}</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-white/65">{{ $teks }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- ================= KEAMANAN / GUDANG ================= --}}
        <section id="keamanan" class="relative scroll-mt-20 pt-8 pb-24 lg:pb-32">
            <div class="relative mx-auto max-w-7xl px-6">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <p class="eyebrow reveal text-sun!">Kenapa UniTip</p>
                        <h2 class="reveal mt-3 text-4xl font-bold tracking-tight md:text-5xl">Dibuat untuk ritme hidup mahasiswa.</h2>
                    </div>
                    <p class="reveal max-w-sm text-white/60">Gudang tertutup, setiap barang tercatat, dan semua bisa kamu pantau dari aplikasi.</p>
                </div>

                <div class="mt-14 grid auto-rows-[minmax(12rem,auto)] gap-4 md:grid-cols-4">
                    <div class="reveal group relative overflow-hidden rounded-3xl md:col-span-2 md:row-span-2">
                        <img src="{{ asset('images/gudang.jpg') }}" alt="Rak gudang penyimpanan" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105">
                        <div class="photo-shade absolute inset-0"></div>
                        <div class="relative flex h-full min-h-[24rem] flex-col justify-end p-8">
                            <span class="grid size-12 place-items-center rounded-2xl bg-sun text-brand-950"><x-icon name="shield-check" /></span>
                            <h3 class="mt-5 text-3xl font-semibold">Aman & terdokumentasi</h3>
                            <p class="mt-2 max-w-md text-white/75">Setiap barang difoto saat masuk gudang. Hanya pemilik dengan kode QR yang valid yang bisa mengambil barang.</p>
                        </div>
                    </div>
                    @foreach ([
                        ['truck', 'Antar-jemput', 'Petugas jemput ke kosmu, biaya dihitung per km.'],
                        ['zap', 'Biaya otomatis', 'Harga dihitung dari ukuran, berat, dan lama titip.'],
                        ['refresh', 'Bisa diperpanjang', 'Rencana berubah? Perpanjang langsung dari aplikasi.'],
                        ['bell', 'Status real-time', 'Pantau titipan dari diajukan sampai diambil.'],
                    ] as $i => [$ikon, $judul, $teks])
                        <div class="reveal rounded-3xl border border-white/10 bg-white/[0.04] p-7 transition hover:-translate-y-1 hover:border-sun/40 hover:bg-white/[0.07]" style="--delay: {{ $i * 80 }}ms">
                            <span class="grid size-11 place-items-center rounded-xl bg-white/10 text-sun"><x-icon :name="$ikon" /></span>
                            <h3 class="mt-5 text-xl font-semibold">{{ $judul }}</h3>
                            <p class="mt-2 text-sm text-white/60">{{ $teks }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    {{-- ================= TARIF ================= --}}
    <section id="tarif" class="scroll-mt-20 py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow reveal">Tarif</p>
                <h2 class="reveal mt-3 text-4xl font-bold tracking-tight text-slate-900 md:text-5xl">Harga per hari, tanpa biaya tersembunyi.</h2>
                <p class="reveal mt-4 text-lg text-slate-600">Biaya jemput <x-rupiah :value="$ongkosJemput" class="font-bold text-slate-900" /> per km. Antar sendiri gratis.</p>
            </div>
            <div class="mx-auto mt-16 grid max-w-5xl items-center gap-6 md:grid-cols-3">
                @foreach ($tarif as $t)
                    @php $unggulan = $loop->iteration === 2; @endphp
                    <div style="--delay: {{ $loop->index * 100 }}ms" @class([
                        'reveal relative rounded-3xl p-8',
                        'bg-brand-gradient text-white shadow-2xl shadow-brand-900/40 md:py-12' => $unggulan,
                        'card card-hover' => ! $unggulan,
                    ])>
                        @if ($unggulan)
                            <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-sun px-3 py-1 text-xs font-bold text-brand-950 shadow">Paling populer</span>
                        @endif
                        <p @class(['text-sm font-bold tracking-wider uppercase', 'text-sun' => $unggulan, 'text-brand-600' => ! $unggulan])>{{ $t->ukuran }}</p>
                        <p class="mt-4 flex items-baseline gap-1">
                            <span class="font-display text-5xl font-bold tracking-tight"><x-rupiah :value="$t->harga_per_hari" /></span>
                            <span @class(['text-sm', 'text-white/60' => $unggulan, 'text-slate-500' => ! $unggulan])>/hari</span>
                        </p>
                        <p @class(['mt-2 text-sm', 'text-white/70' => $unggulan, 'text-slate-500' => ! $unggulan])>Maksimal {{ rtrim(rtrim(number_format($t->maks_berat, 1, ',', '.'), '0'), ',') }} kg per barang</p>
                        <ul class="mt-8 space-y-3 text-sm">
                            @foreach (['Foto kondisi saat masuk', 'Kode QR pengambilan', 'Bisa diperpanjang', 'Bisa dijemput'] as $f)
                                <li class="flex items-center gap-2.5">
                                    <span @class(['grid size-5 place-items-center rounded-full', 'bg-sun text-brand-950' => $unggulan, 'bg-brand-100 text-brand-600' => ! $unggulan])><x-icon name="check" class="size-3" /></span>{{ $f }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('register') }}" @class([
                            'mt-8 flex w-full items-center justify-center rounded-xl py-3 text-sm font-bold capitalize transition',
                            'bg-sun text-brand-950 hover:bg-sun-600' => $unggulan,
                            'bg-brand-950 text-white hover:bg-brand-900' => ! $unggulan,
                        ])>Pilih {{ $t->ukuran }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= TESTIMONI ================= --}}
    <section class="bg-white py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6">
            <div class="max-w-2xl">
                <p class="eyebrow reveal">Kata mereka</p>
                <h2 class="reveal mt-3 text-4xl font-bold tracking-tight text-slate-900 md:text-5xl">Mudik tenang, balik kos tinggal scan.</h2>
            </div>
            <div class="mt-14 grid gap-6 lg:grid-cols-[1.1fr_1fr]">
                <figure class="reveal group relative min-h-[26rem] overflow-hidden rounded-3xl">
                    <img src="{{ asset('images/mahasiswa.jpg') }}" alt="Mahasiswa di ruang kelas" loading="lazy" class="absolute inset-0 size-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="photo-shade absolute inset-0"></div>
                    <div class="relative flex h-full flex-col justify-end p-8 text-white">
                        <x-icon name="quote" class="size-10 text-sun" />
                        <blockquote class="mt-4 font-display text-2xl leading-snug font-medium">“Mudik 2 bulan jadi tenang. Kasur dan lemari plastik aman, pas balik tinggal scan QR. Cepet banget.”</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3">
                            <x-avatar nama="Nabila Putri" size="size-11 text-sm" />
                            <div>
                                <p class="font-bold">Nabila Putri</p>
                                <p class="text-sm text-white/60">Teknik Sipil 2022</p>
                            </div>
                        </figcaption>
                    </div>
                </figure>
                <div class="grid gap-6">
                    @foreach ([
                        ['Dimas Aditya', 'Informatika 2021', 'Pindah kos di tengah semester, barang dijemput petugas. Nggak perlu sewa pick-up sendiri.'],
                        ['Salsabila', 'Farmasi 2023', 'Suka karena ada foto kondisi barang. Jadi yakin barang nggak bakal rusak atau tertukar.'],
                    ] as [$nama, $prodi, $teks])
                        <figure class="reveal card flex flex-col justify-between bg-sand/60" style="--delay: {{ $loop->index * 100 }}ms">
                            <div>
                                <div class="flex text-sun">@for ($i = 0; $i < 5; $i++)<x-icon name="star" class="size-4 fill-current" />@endfor</div>
                                <blockquote class="mt-4 text-lg leading-relaxed text-slate-700">“{{ $teks }}”</blockquote>
                            </div>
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
        </div>
    </section>

    {{-- ================= FAQ ================= --}}
    <section id="faq" class="scroll-mt-20 py-24 lg:py-32">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-[0.8fr_1.2fr]">
            <div>
                <p class="eyebrow reveal">FAQ</p>
                <h2 class="reveal mt-3 text-4xl font-bold tracking-tight text-slate-900 md:text-5xl">Pertanyaan umum</h2>
                <p class="reveal mt-4 text-slate-600">Belum ketemu jawabannya? Hubungi admin lewat menu bantuan setelah masuk.</p>
            </div>
            <div class="space-y-3" x-data="{ buka: 0 }">
                @foreach ([
                    ['Barang apa saja yang bisa dititipkan?', 'Barang kebutuhan kos seperti koper, kardus buku, elektronik kecil, kasur lipat, lemari plastik, hingga kulkas mini. Barang mudah busuk, hewan, dan barang terlarang tidak diterima.'],
                    ['Bagaimana biaya dihitung?', 'Setiap barang masuk ke tarif sesuai ukuran dan beratnya, lalu dikalikan jumlah hari titip. Jika memilih dijemput, ada ongkos per km.'],
                    ['Kalau saya terlambat mengambil?', 'Keterlambatan dikenai denda per hari. Kamu juga bisa memperpanjang titipan sebelum jatuh tempo langsung dari aplikasi.'],
                    ['Apakah bisa dibatalkan?', 'Bisa, selama barang belum diterima petugas gudang. Setelah barang disimpan, titipan tidak dapat dibatalkan.'],
                    ['Kenapa harus verifikasi identitas?', 'Supaya hanya mahasiswa asli yang bisa menitip dan barang tidak disalahgunakan. Foto identitas disimpan privat dan hanya dilihat admin.'],
                ] as $i => [$tanya, $jawab])
                    <div class="reveal overflow-hidden rounded-2xl border border-slate-200 bg-white transition" :class="buka === {{ $i }} && 'border-brand-200 shadow-lg shadow-brand-900/5'" style="--delay: {{ $i * 60 }}ms">
                        <button @click="buka = buka === {{ $i }} ? null : {{ $i }}" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-semibold text-slate-900">
                            {{ $tanya }}
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-100 transition" :class="buka === {{ $i }} && 'rotate-45 bg-sun text-brand-950'"><x-icon name="plus" class="size-4" /></span>
                        </button>
                        <div x-show="buka === {{ $i }}" x-transition.opacity x-cloak class="px-6 pb-5 text-slate-600">{{ $jawab }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="px-6 pb-24">
        <div class="reveal relative mx-auto max-w-7xl overflow-hidden rounded-[2.5rem] bg-brand-950 px-8 py-20 text-white sm:px-16">
            <img src="{{ asset('images/mahasiswa-kelas.jpg') }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-r from-brand-950 via-brand-950/80 to-transparent"></div>
            <div class="relative max-w-2xl">
                <h2 class="text-4xl font-bold tracking-tight sm:text-5xl">Siap pulang kampung <span class="text-gradient">tanpa repot?</span></h2>
                <p class="mt-4 max-w-xl text-lg text-white/70">Daftar gratis dalam 1 menit. Titip barang pertamamu hari ini.</p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn-sun px-7 py-4 text-base">
                        Buat akun gratis <x-icon name="arrow-right" class="size-5" />
                    </a>
                    <a href="#cara-kerja" class="btn-ghost-light px-7 py-4 text-base">Pelajari dulu</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="bg-brand-950 text-white/60">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-16 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <x-logo light />
                <p class="mt-5 max-w-sm text-sm leading-relaxed">Sistem penitipan barang untuk mahasiswa: gudang aman, antar-jemput ke kos, dan pengambilan cukup dengan kode QR.</p>
            </div>
            <div>
                <p class="text-sm font-bold text-white">Layanan</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="#cara-kerja" class="hover:text-sun">Cara kerja</a></li>
                    <li><a href="#keamanan" class="hover:text-sun">Keamanan</a></li>
                    <li><a href="#tarif" class="hover:text-sun">Tarif</a></li>
                </ul>
            </div>
            <div>
                <p class="text-sm font-bold text-white">Akun</p>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('login') }}" class="hover:text-sun">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-sun">Daftar</a></li>
                    <li><a href="#faq" class="hover:text-sun">FAQ</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <p class="mx-auto max-w-7xl px-6 py-6 text-xs">© {{ date('Y') }} UniTip · Sistem Penitipan Barang Mahasiswa</p>
        </div>
    </footer>
</body>
</html>
