@props(['title' => null, 'judul' => null, 'sub' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen bg-sand font-sans text-slate-800">
    <x-flash />
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-brand-950 lg:block">
            <img src="{{ asset('images/pindahan.jpg') }}" alt="" class="animate-ken-burns absolute inset-0 size-full object-cover object-[30%_center]">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/70 to-brand-950/30"></div>

            <div class="relative flex h-full flex-col justify-between p-12 text-white">
                <x-logo light />

                <div>
                    <div class="animate-float mb-10 w-80 rounded-3xl border border-white/15 bg-white/10 p-5 shadow-2xl backdrop-blur-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold tracking-widest text-white/60 uppercase">Titipan #1024</span>
                            <span class="rounded-full bg-emerald-400/20 px-2 py-0.5 text-[11px] font-bold text-emerald-300">● Disimpan</span>
                        </div>
                        <p class="mt-3 font-display text-lg font-semibold">Koper & kardus buku</p>
                        <p class="text-sm text-white/60">Ambil 12 Jan · sisa 9 hari</p>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10"><div class="h-full w-3/4 rounded-full bg-gradient-to-r from-sun to-amber-200"></div></div>
                    </div>
                    <h2 class="max-w-md text-5xl leading-tight font-bold">Barang kos aman, <span class="text-gradient">liburan tenang.</span></h2>
                    <ul class="mt-8 space-y-4 text-white/75">
                        @foreach (['Gudang aman dengan foto kondisi barang saat masuk', 'Dijemput petugas ke kosmu, atau antar sendiri', 'Ambil kapan saja cukup tunjukkan kode QR'] as $poin)
                            <li class="flex items-center gap-3"><span class="grid size-6 place-items-center rounded-full bg-sun text-brand-950"><x-icon name="check" class="size-3.5" /></span>{{ $poin }}</li>
                        @endforeach
                    </ul>
                </div>

                <p class="text-sm text-white/40">© {{ date('Y') }} UniTip · Penitipan Barang Mahasiswa</p>
            </div>
        </div>

        <div class="flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="animate-fade-up w-full max-w-md">
                <div class="mb-10 lg:hidden"><x-logo /></div>
                @if ($judul)
                    <h1 class="text-4xl font-bold tracking-tight text-slate-900">{{ $judul }}</h1>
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
