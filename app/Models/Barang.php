<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nama_barang', 'berat', 'ukuran', 'deskripsi', 'gambar_barang'])]
class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    protected function casts(): array
    {
        return [
            'berat' => 'float',
        ];
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_barang', 'id_barang');
    }

    /**
     * Barang sedang berada dalam transaksi yang belum selesai atau dibatalkan.
     */
    public function sedangDititipkan(): bool
    {
        return $this->detailTransaksi()
            ->whereHas('transaksi', fn ($q) => $q->whereNotIn('status', ['SELESAI', 'DIBATALKAN']))
            ->exists();
    }
}
