<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'UniTip' }} · UniTip</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800">
    @php
        $user = auth()->user();
        $menu = $user->isAdmin()
            ? [
                'dashboard' => 'Dashboard',
                'admin.verifikasi.index' => 'Verifikasi',
                'admin.pembayaran.index' => 'Pembayaran',
                'admin.transaksi.index' => 'Transaksi',
                'admin.pengambilan' => 'Pengambilan',
                'admin.tarif.index' => 'Tarif',
            ]
            : [
                'dashboard' => 'Dashboard',
                'barang.index' => 'Barang Saya',
                'transaksi.index' => 'Titipan',
                'profil.edit' => 'Profil',
            ];
    @endphp

    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
            <a href="{{ route('dashboard') }}" class="text-lg font-bold text-indigo-600">UniTip</a>
            <div class="flex flex-1 flex-wrap gap-1">
                @foreach ($menu as $route => $label)
                    <a href="{{ route($route) }}"
                       @class([
                           'rounded-md px-3 py-1.5 text-sm font-medium',
                           'bg-indigo-50 text-indigo-700' => request()->routeIs(str_replace('.index', '', $route).'*'),
                           'text-slate-600 hover:bg-slate-100' => ! request()->routeIs(str_replace('.index', '', $route).'*'),
                       ])>{{ $label }}</a>
                @endforeach
            </div>
            <div class="flex items-center gap-3 text-sm">
                <span class="text-slate-500">{{ $user->nama }} <span class="text-xs">({{ $user->role }})</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-secondary py-1.5">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-8">
        <x-flash />
        {{ $slot }}
    </main>
</body>
</html>
