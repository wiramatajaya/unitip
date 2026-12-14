<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case Pending = 'PENDING';
    case Lunas = 'LUNAS';
    case Gagal = 'GAGAL';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Lunas => 'Lunas',
            self::Gagal => 'Gagal',
        };
    }
}
