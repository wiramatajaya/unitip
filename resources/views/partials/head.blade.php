<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="UniTip — layanan penitipan barang mahasiswa. Aman, terjangkau, bisa dijemput, ambil cukup dengan kode QR.">
<meta name="theme-color" content="#6522f2">
<title>{{ isset($title) ? $title.' · UniTip' : 'UniTip — Penitipan Barang Mahasiswa' }}</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%236522f2'/%3E%3Cpath d='M19 8.5 12 5 5 8.5v7l7 3.5 7-3.5z' fill='none' stroke='white' stroke-width='1.8' stroke-linejoin='round'/%3E%3C/svg%3E">
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
