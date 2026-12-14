<?php

namespace App\Enums;

enum StatusTransaksi: string
{
    case MenungguPembayaran = 'MENUNGGU_PEMBAYARAN';
    case MenungguBarang = 'MENUNGGU_BARANG';
    case Disimpan = 'DISIMPAN';
    case Selesai = 'SELESAI';
    case Dibatalkan = 'DIBATALKAN';

    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::MenungguBarang => 'Menunggu Barang',
            self::Disimpan => 'Disimpan',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /**
     * Transaksi hanya dapat dibatalkan sebelum barang diterima admin.
     */
    public function bisaDibatalkan(): bool
    {
        return in_array($this, [self::MenungguPembayaran, self::MenungguBarang], true);
    }
}
