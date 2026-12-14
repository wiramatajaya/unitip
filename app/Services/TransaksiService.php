<?php

namespace App\Services;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTransaksi;
use App\Models\Barang;
use App\Models\Pembayaran;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    /**
     * Pilih tarif termurah yang cocok dengan ukuran dan berat barang.
     */
    public function pilihTarif(Barang $barang): Tarif
    {
        $tarif = Tarif::where('ukuran', $barang->ukuran)
            ->where('maks_berat', '>=', $barang->berat)
            ->orderBy('maks_berat')
            ->first();

        if (! $tarif) {
            throw ValidationException::withMessages([
                'barang' => "Tidak ada tarif untuk barang \"{$barang->nama_barang}\" (ukuran {$barang->ukuran}, {$barang->berat} kg).",
            ]);
        }

        return $tarif;
    }

    /**
     * Jumlah hari titip dari hari ini sampai tanggal rencana ambil, minimal 1 hari.
     */
    public function lamaHari(Carbon $mulai, Carbon $sampai): int
    {
        return max(1, (int) $mulai->copy()->startOfDay()->diffInDays($sampai->copy()->startOfDay(), false));
    }

    public function ongkosJemput(string $metodeSerah, ?float $jarak): float
    {
        if ($metodeSerah !== 'jemput') {
            return 0;
        }

        return round((float) $jarak * config('unitip.ongkos_jemput_per_km'), 2);
    }

    /**
     * Pelanggan mengajukan titipan (F-07, F-08).
     *
     * @param  Collection<int, Barang>  $barang
     */
    public function ajukan(User $pelanggan, Collection $barang, string $metodeSerah, ?float $jarak, Carbon $tglRencanaAmbil): Transaksi
    {
        if ($barang->isEmpty()) {
            throw ValidationException::withMessages(['barang' => 'Pilih minimal satu barang.']);
        }

        foreach ($barang as $item) {
            if ($item->user_id !== $pelanggan->id_user) {
                throw ValidationException::withMessages(['barang' => 'Barang tidak valid.']);
            }

            if ($item->sedangDititipkan()) {
                throw ValidationException::withMessages(['barang' => "Barang \"{$item->nama_barang}\" sedang dititipkan."]);
            }
        }

        $hari = $this->lamaHari(now(), $tglRencanaAmbil);

        return DB::transaction(function () use ($pelanggan, $barang, $metodeSerah, $jarak, $tglRencanaAmbil, $hari) {
            $transaksi = Transaksi::create([
                'user_id' => $pelanggan->id_user,
                'metode_serah' => $metodeSerah,
                'jarak' => $metodeSerah === 'jemput' ? $jarak : null,
                'waktu_titip' => now(),
                'tgl_rencana_ambil' => $tglRencanaAmbil->toDateString(),
                'status' => StatusTransaksi::MenungguPembayaran,
            ]);

            $total = $this->ongkosJemput($metodeSerah, $jarak);

            foreach ($barang as $item) {
                $tarif = $this->pilihTarif($item);
                $harga = $tarif->hitung($hari);
                $total += $harga;

                $transaksi->detail()->create([
                    'id_barang' => $item->id_barang,
                    'id_tarif' => $tarif->id_tarif,
                    'harga' => $harga,
                ]);
            }

            $transaksi->update(['total_biaya' => $total]);

            return $transaksi;
        });
    }

    /**
     * Pelanggan membayar tagihan titip atau denda dengan bukti bayar (F-09).
     */
    public function bayar(Transaksi $transaksi, string $jenis, string $metode, UploadedFile $bukti): Pembayaran
    {
        $jumlah = match ($jenis) {
            'titip' => $this->pastikanBisaBayarTitip($transaksi),
            'denda' => $this->pastikanBisaBayarDenda($transaksi),
            default => throw ValidationException::withMessages(['jenis' => 'Jenis pembayaran tidak valid.']),
        };

        return $this->buatPembayaran($transaksi, $jenis, $metode, $jumlah, $bukti);
    }

    /**
     * Pelanggan memperpanjang titipan; menghasilkan tagihan perpanjangan (F-10).
     */
    public function perpanjang(Transaksi $transaksi, int $hari, string $metode, UploadedFile $bukti): Pembayaran
    {
        if (! in_array($transaksi->status, [StatusTransaksi::MenungguBarang, StatusTransaksi::Disimpan], true)) {
            throw ValidationException::withMessages(['hari' => 'Titipan ini tidak dapat diperpanjang.']);
        }

        $this->pastikanTidakAdaPending($transaksi);

        $transaksi->loadMissing('detail.tarif');
        $jumlah = round($transaksi->hargaHarian() * $hari, 2);

        return $this->buatPembayaran($transaksi, 'perpanjangan', $metode, $jumlah, $bukti);
    }

    /**
     * Admin mengonfirmasi pembayaran (F-14).
     */
    public function konfirmasiPembayaran(Pembayaran $pembayaran, User $admin): void
    {
        if ($pembayaran->status !== StatusPembayaran::Pending) {
            throw ValidationException::withMessages(['pembayaran' => 'Pembayaran sudah diproses.']);
        }

        DB::transaction(function () use ($pembayaran, $admin) {
            $pembayaran->update(['status' => StatusPembayaran::Lunas]);
            $transaksi = $pembayaran->transaksi()->lockForUpdate()->first();
            $transaksi->petugas_id ??= $admin->id_user;

            match ($pembayaran->jenis) {
                'titip' => $transaksi->fill([
                    'status' => StatusTransaksi::MenungguBarang,
                    'kode_qr' => $transaksi->kode_qr ?? $this->generateKodeQr(),
                ]),
                'perpanjangan' => $transaksi->fill([
                    'tgl_rencana_ambil' => $transaksi->tgl_rencana_ambil->addDays($this->hariPerpanjangan($transaksi, $pembayaran)),
                    'total_biaya' => (float) $transaksi->total_biaya + (float) $pembayaran->jumlah,
                ]),
                'denda' => null,
            };

            $transaksi->save();
        });
    }

    public function tolakPembayaran(Pembayaran $pembayaran): void
    {
        if ($pembayaran->status !== StatusPembayaran::Pending) {
            throw ValidationException::withMessages(['pembayaran' => 'Pembayaran sudah diproses.']);
        }

        $pembayaran->update(['status' => StatusPembayaran::Gagal]);
    }

    /**
     * Admin menerima barang dan mencatat foto kondisi masuk (F-15).
     *
     * @param  array<int, UploadedFile>  $fotoKondisi  key = id_detail
     */
    public function terimaBarang(Transaksi $transaksi, User $admin, array $fotoKondisi = []): void
    {
        if ($transaksi->status !== StatusTransaksi::MenungguBarang) {
            throw ValidationException::withMessages(['transaksi' => 'Barang hanya dapat diterima setelah pembayaran lunas.']);
        }

        DB::transaction(function () use ($transaksi, $admin, $fotoKondisi) {
            foreach ($transaksi->detail as $detail) {
                if (isset($fotoKondisi[$detail->id_detail])) {
                    $detail->update([
                        'foto_kondisi_masuk' => $fotoKondisi[$detail->id_detail]->store('kondisi', 'public'),
                    ]);
                }
            }

            $transaksi->update([
                'status' => StatusTransaksi::Disimpan,
                'waktu_masuk' => now(),
                'petugas_id' => $admin->id_user,
            ]);
        });
    }

    /**
     * Denda keterlambatan: hari terlambat x harga harian x faktor denda (F-17).
     */
    public function hitungDenda(Transaksi $transaksi, ?Carbon $pada = null): float
    {
        $pada ??= now();
        $terlambat = (int) $transaksi->tgl_rencana_ambil->copy()->startOfDay()->diffInDays($pada->copy()->startOfDay(), false);

        if ($terlambat <= 0) {
            return 0;
        }

        $transaksi->loadMissing('detail.tarif');

        return round($terlambat * $transaksi->hargaHarian() * config('unitip.faktor_denda'), 2);
    }

    /**
     * Admin memproses pengambilan barang lewat kode QR (F-16, F-17).
     */
    public function prosesPengambilan(string $kodeQr, User $admin): Transaksi
    {
        $transaksi = Transaksi::where('kode_qr', strtoupper(trim($kodeQr)))->first();

        if (! $transaksi || $transaksi->status !== StatusTransaksi::Disimpan) {
            throw ValidationException::withMessages(['kode_qr' => 'Kode QR tidak ditemukan atau barang tidak sedang disimpan.']);
        }

        $denda = $this->hitungDenda($transaksi);
        $dendaLunas = (float) $transaksi->pembayaran()
            ->where('jenis', 'denda')
            ->where('status', StatusPembayaran::Lunas)
            ->sum('jumlah');

        if ($denda > $dendaLunas) {
            $transaksi->update(['denda' => $denda]);

            throw ValidationException::withMessages([
                'kode_qr' => 'Pelanggan terlambat mengambil barang. Denda Rp '.number_format($denda - $dendaLunas, 0, ',', '.').' harus dibayar dulu.',
            ]);
        }

        $transaksi->update([
            'status' => StatusTransaksi::Selesai,
            'waktu_keluar' => now(),
            'petugas_id' => $admin->id_user,
        ]);

        return $transaksi;
    }

    /**
     * Pelanggan membatalkan titipan sebelum barang diterima (F-11, B-07).
     */
    public function batalkan(Transaksi $transaksi): void
    {
        if (! $transaksi->status->bisaDibatalkan()) {
            throw ValidationException::withMessages(['transaksi' => 'Titipan tidak dapat dibatalkan karena barang sudah diterima.']);
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->pembayaran()->where('status', StatusPembayaran::Pending)->update(['status' => StatusPembayaran::Gagal]);
            $transaksi->update(['status' => StatusTransaksi::Dibatalkan]);
        });
    }

    public function generateKodeQr(): string
    {
        do {
            $kode = 'UTP-'.Str::upper(Str::random(10));
        } while (Transaksi::where('kode_qr', $kode)->exists());

        return $kode;
    }

    private function pastikanBisaBayarTitip(Transaksi $transaksi): float
    {
        if ($transaksi->status !== StatusTransaksi::MenungguPembayaran) {
            throw ValidationException::withMessages(['jenis' => 'Tagihan titip sudah dibayar atau transaksi tidak aktif.']);
        }

        $this->pastikanTidakAdaPending($transaksi);

        return (float) $transaksi->total_biaya;
    }

    private function pastikanBisaBayarDenda(Transaksi $transaksi): float
    {
        if ($transaksi->status !== StatusTransaksi::Disimpan) {
            throw ValidationException::withMessages(['jenis' => 'Tidak ada denda untuk transaksi ini.']);
        }

        $this->pastikanTidakAdaPending($transaksi);

        $sisa = $this->hitungDenda($transaksi) - (float) $transaksi->pembayaran()
            ->where('jenis', 'denda')
            ->where('status', StatusPembayaran::Lunas)
            ->sum('jumlah');

        if ($sisa <= 0) {
            throw ValidationException::withMessages(['jenis' => 'Tidak ada denda yang perlu dibayar.']);
        }

        $transaksi->update(['denda' => $this->hitungDenda($transaksi)]);

        return round($sisa, 2);
    }

    private function pastikanTidakAdaPending(Transaksi $transaksi): void
    {
        if ($transaksi->pembayaran()->where('status', StatusPembayaran::Pending)->exists()) {
            throw ValidationException::withMessages(['jenis' => 'Masih ada pembayaran yang menunggu konfirmasi admin.']);
        }
    }

    private function buatPembayaran(Transaksi $transaksi, string $jenis, string $metode, float $jumlah, UploadedFile $bukti): Pembayaran
    {
        return $transaksi->pembayaran()->create([
            'jenis' => $jenis,
            'metode' => $metode,
            'jumlah' => $jumlah,
            'status' => StatusPembayaran::Pending,
            'waktu_bayar' => now(),
            'bukti_bayar' => $bukti->store('bukti-bayar', 'local'),
        ]);
    }

    private function hariPerpanjangan(Transaksi $transaksi, Pembayaran $pembayaran): int
    {
        $transaksi->loadMissing('detail.tarif');
        $harian = $transaksi->hargaHarian();

        return $harian > 0 ? (int) round((float) $pembayaran->jumlah / $harian) : 0;
    }
}
