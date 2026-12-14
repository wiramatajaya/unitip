@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : $status;
    $label = is_object($status) && method_exists($status, 'label') ? $status->label() : match ($value) {
        'belum_upload' => 'Belum upload',
        'menunggu' => 'Menunggu review',
        'disetujui' => 'Terverifikasi',
        'ditolak' => 'Ditolak',
        default => ucfirst(str_replace('_', ' ', strtolower((string) $value))),
    };
    $warna = match ($value) {
        'MENUNGGU_PEMBAYARAN', 'PENDING', 'menunggu' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'MENUNGGU_BARANG' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'DISIMPAN' => 'bg-brand-50 text-brand-700 ring-brand-600/20',
        'SELESAI', 'LUNAS', 'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'DIBATALKAN', 'GAGAL', 'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
    };
    $titik = match ($value) {
        'MENUNGGU_PEMBAYARAN', 'PENDING', 'menunggu' => 'bg-amber-500 animate-pulse',
        'MENUNGGU_BARANG' => 'bg-sky-500 animate-pulse',
        'DISIMPAN' => 'bg-brand-500',
        'SELESAI', 'LUNAS', 'disetujui' => 'bg-emerald-500',
        'DIBATALKAN', 'GAGAL', 'ditolak' => 'bg-rose-500',
        default => 'bg-slate-400',
    };
@endphp
<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap ring-1 ring-inset', $warna]) }}>
    <span class="size-1.5 rounded-full {{ $titik }}"></span>{{ $label }}
</span>
