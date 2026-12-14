<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $judul])
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-hidden bg-sand px-6 font-sans text-slate-800">
    <div class="absolute inset-0 bg-grid [mask-image:radial-gradient(ellipse_at_center,black_20%,transparent_70%)]"></div>
    <div class="animate-blob absolute top-1/4 left-1/3 size-96 rounded-full bg-brand-200/50 blur-3xl"></div>
    <div class="relative text-center">
        <p class="text-gradient-brand font-display text-[8rem] leading-none font-extrabold tracking-tighter sm:text-[11rem]">{{ $kode }}</p>
        <h1 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $judul }}</h1>
        <p class="mx-auto mt-3 max-w-md text-slate-500">{{ $pesan }}</p>
        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ url()->previous() }}" class="btn-secondary"><x-icon name="arrow-left" class="size-4" /> Kembali</a>
            <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" class="btn-primary"><x-icon name="home" class="size-4" /> Beranda</a>
        </div>
    </div>
</body>
</html>
