<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['ukuran', 'maks_berat', 'harga_per_hari'])]
class Tarif extends Model
{
    protected $table = 'tarif';

    protected $primaryKey = 'id_tarif';

    protected function casts(): array
    {
        return [
            'maks_berat' => 'float',
            'harga_per_hari' => 'decimal:2',
        ];
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_tarif', 'id_tarif');
    }

    /**
     * Hitung biaya penitipan untuk sejumlah hari.
     */
    public function hitung(int $hari): float
    {
        return round((float) $this->harga_per_hari * max(1, $hari), 2);
    }
}
