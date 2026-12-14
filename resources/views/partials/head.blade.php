<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="UniTip — layanan penitipan barang mahasiswa. Aman, terjangkau, bisa dijemput, ambil cukup dengan kode QR.">
<meta name="theme-color" content="#0c1a4b">
<title>{{ isset($title) ? $title.' · UniTip' : 'UniTip — Penitipan Barang Mahasiswa' }}</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-mark.svg') }}">
@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
