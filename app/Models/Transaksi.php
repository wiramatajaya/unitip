<?php

namespace App\Models;

use App\Enums\StatusTransaksi;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'petugas_id', 'metode_serah', 'jarak', 'waktu_titip', 'tgl_rencana_ambil',
    'waktu_masuk', 'waktu_keluar', 'total_biaya', 'denda', 'kode_qr', 'status',
])]
class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    protected $attributes = [
        'status' => 'MENUNGGU_PEMBAYARAN',
        'total_biaya' => 0,
        'denda' => 0,
    ];

    protected function casts(): array
    {
        return [
            'jarak' => 'float',
            'waktu_titip' => 'datetime',
            'tgl_rencana_ambil' => 'date',
            'waktu_masuk' => 'datetime',
            'waktu_keluar' => 'datetime',
            'total_biaya' => 'decimal:2',
            'denda' => 'decimal:2',
            'status' => StatusTransaksi::class,
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id', 'id_user');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Transaksi yang belum selesai atau dibatalkan.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereNotIn('status', [StatusTransaksi::Selesai, StatusTransaksi::Dibatalkan]);
    }

    /**
     * Sisa hari sampai tanggal rencana ambil. Negatif berarti terlambat.
     */
    public function sisaHari(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->tgl_rencana_ambil->copy()->startOfDay(), false);
    }

    public function terlambat(): bool
    {
        return $this->status === StatusTransaksi::Disimpan && $this->sisaHari() < 0;
    }

    /**
     * Jumlah harga per hari seluruh barang dalam transaksi.
     */
    public function hargaHarian(): float
    {
        return (float) $this->detail->sum(fn (DetailTransaksi $d) => (float) $d->tarif->harga_per_hari);
    }
}
