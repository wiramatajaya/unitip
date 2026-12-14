<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'UniTip' }} · UniTip</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-50 to-slate-100 px-4 py-10 font-sans text-slate-800">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-indigo-600">UniTip</h1>
            <p class="text-sm text-slate-500">Sistem Penitipan Barang Mahasiswa</p>
        </div>
        <div class="card">
            <x-flash />
            {{ $slot }}
        </div>
    </div>
</body>
</html>
