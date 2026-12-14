@props(['title' => null, 'judul' => null, 'sub' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen bg-white font-sans text-slate-800">
    <x-flash />
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-slate-950 lg:block">
            <div class="absolute inset-0 bg-grid opacity-[0.15] invert"></div>
            <div class="animate-blob absolute -top-32 -left-20 size-[28rem] rounded-full bg-brand-600/50 blur-3xl"></div>
            <div class="animate-blob absolute right-0 bottom-0 size-[22rem] rounded-full bg-pink-500/30 blur-3xl [animation-delay:-5s]"></div>

            <div class="relative flex h-full flex-col justify-between p-12 text-white">
                <x-logo light />

                <div>
                    <div class="animate-float mb-10 w-80 rounded-3xl border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-brand-200">Titipan #1024</span>
                            <span class="rounded-full bg-emerald-400/20 px-2 py-0.5 text-[11px] font-bold text-emerald-300">● Disimpan</span>
                        </div>
                        <p class="mt-3 text-lg font-bold">Koper & kardus buku</p>
                        <p class="text-sm text-slate-300">Ambil 12 Jan · sisa 9 hari</p>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10"><div class="h-full w-3/4 rounded-full bg-gradient-to-r from-brand-400 to-pink-400"></div></div>
                    </div>
                    <h2 class="max-w-md text-4xl leading-tight font-extrabold">Barang kos aman, <span class="text-gradient">liburan tenang.</span></h2>
                    <ul class="mt-8 space-y-4 text-slate-300">
                        @foreach (['Gudang aman dengan foto kondisi barang saat masuk', 'Dijemput petugas ke kosmu, atau antar sendiri', 'Ambil kapan saja cukup tunjukkan kode QR'] as $poin)
                            <li class="flex items-center gap-3"><span class="grid size-6 place-items-center rounded-full bg-brand-500/30 text-brand-200"><x-icon name="check" class="size-3.5" /></span>{{ $poin }}</li>
                        @endforeach
                    </ul>
                </div>

                <p class="text-sm text-slate-500">© {{ date('Y') }} UniTip · Penitipan Barang Mahasiswa</p>
            </div>
        </div>

        <div class="flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="animate-fade-up w-full max-w-md">
                <div class="mb-10 lg:hidden"><x-logo /></div>
                @if ($judul)
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $judul }}</h1>
                @endif
                @if ($sub)
                    <p class="mt-2 text-slate-500">{{ $sub }}</p>
                @endif
                <div class="mt-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
