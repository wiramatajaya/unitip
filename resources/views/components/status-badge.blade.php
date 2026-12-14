@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : $status;
    $label = method_exists($status, 'label') ? $status->label() : ucfirst(str_replace('_', ' ', strtolower($value)));
    $warna = match ($value) {
        'MENUNGGU_PEMBAYARAN', 'PENDING', 'menunggu' => 'bg-amber-100 text-amber-800',
        'MENUNGGU_BARANG' => 'bg-sky-100 text-sky-800',
        'DISIMPAN' => 'bg-indigo-100 text-indigo-800',
        'SELESAI', 'LUNAS', 'disetujui' => 'bg-emerald-100 text-emerald-800',
        'DIBATALKAN', 'GAGAL', 'ditolak' => 'bg-rose-100 text-rose-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp
<span {{ $attributes->class(['inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold', $warna]) }}>{{ $label }}</span>
