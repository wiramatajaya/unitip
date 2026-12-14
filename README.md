# UniTip – Sistem Penitipan Barang Mahasiswa

UniTip adalah aplikasi web untuk menitipkan barang mahasiswa. Pelanggan mengajukan titipan, membayar biaya penyimpanan, lalu mengambil barang dengan kode QR. Admin memverifikasi pengguna, menerima barang, mengonfirmasi pembayaran, dan memproses pengambilan.

## Spesifikasi Kebutuhan

### Aktor

| Aktor | Deskripsi |
|-------|-----------|
| Pelanggan | Mahasiswa yang menitipkan barang. Harus terverifikasi lewat foto identitas (KTP/KTM) sebelum mengajukan titipan. |
| Admin | Petugas yang memverifikasi pelanggan, menerima barang, mengonfirmasi pembayaran, memproses pengambilan, dan mengelola tarif. |

### Kebutuhan Fungsional

#### Umum (semua pengguna)

- **F-01** Pengguna dapat login dengan username dan password.
- **F-02** Pengguna dapat logout.
- **F-03** Pengguna dapat memperbarui profil (nama, alamat, nomor HP, password).

#### Pelanggan

- **F-04** Pelanggan dapat mendaftar akun baru (username, password, nama, alamat, nomor HP).
- **F-05** Pelanggan dapat mengunggah foto identitas (KTP/KTM) untuk verifikasi akun.
- **F-06** Pelanggan dapat menambah, mengubah, dan menghapus data barang miliknya (nama, berat, ukuran, deskripsi, gambar).
- **F-07** Pelanggan terverifikasi dapat mengajukan titipan berisi satu atau lebih barang, memilih metode serah (antar/jemput), dan menentukan tanggal rencana ambil.
- **F-08** Sistem menghitung biaya titipan otomatis dari tarif sesuai ukuran/berat barang dan lama penitipan. Metode jemput memperhitungkan jarak.
- **F-09** Pelanggan dapat membayar titipan dan mengunggah bukti bayar.
- **F-10** Pelanggan dapat memperpanjang masa titipan. Perpanjangan membuat tagihan pembayaran baru.
- **F-11** Pelanggan dapat membatalkan titipan selama barang belum diterima admin.
- **F-12** Pelanggan dapat melihat daftar dan status transaksinya, termasuk kode QR pengambilan.

#### Admin

- **F-13** Admin dapat menyetujui atau menolak verifikasi pelanggan berdasarkan foto identitas.
- **F-14** Admin dapat mengonfirmasi atau menolak pembayaran.
- **F-15** Admin dapat menerima barang titipan dan mencatat foto kondisi barang saat masuk.
- **F-16** Admin dapat memproses pengambilan barang dengan memindai kode QR.
- **F-17** Sistem menghitung denda otomatis jika barang diambil melewati tanggal rencana ambil. Denda dibayar sebelum barang diserahkan.
- **F-18** Admin dapat mengelola tarif (ukuran, berat maksimum, harga per hari).

### Alur Status

**Status transaksi** (`StatusTransaksi`):

```
MENUNGGU_PEMBAYARAN -> MENUNGGU_BARANG -> DISIMPAN -> SELESAI
        |                     |
        +---------------------+--> DIBATALKAN
```

**Status pembayaran** (`StatusPembayaran`): `PENDING`, `LUNAS`, `GAGAL`.

**Jenis pembayaran**: `titip`, `perpanjangan`, `denda`.

### Aturan Bisnis

- **B-01** Username unik. Password disimpan sebagai hash.
- **B-02** Hanya pelanggan dengan status verifikasi disetujui yang dapat mengajukan titipan.
- **B-03** Satu transaksi berisi minimal satu barang (detail transaksi).
- **B-04** Harga tiap barang = harga per hari tarif x jumlah hari titip.
- **B-05** Kode QR unik untuk setiap transaksi.
- **B-06** Satu transaksi dapat memiliki banyak pembayaran (titip, perpanjangan, denda).
- **B-07** Transaksi yang sudah berstatus `DISIMPAN` tidak dapat dibatalkan.

### Kebutuhan Non-Fungsional

- **NF-01 Keamanan**: autentikasi wajib, otorisasi berbasis role (pelanggan/admin), password di-hash, akses API memakai API key.
- **NF-02 Penyimpanan file**: foto identitas, gambar barang, foto kondisi, dan bukti bayar disimpan di storage, bukan di database. Foto identitas tidak dapat diakses publik.
- **NF-03 Validasi**: semua input divalidasi di sisi server, termasuk tipe dan ukuran file unggahan.
- **NF-04 Usability**: antarmuka responsif untuk desktop dan ponsel.
- **NF-05 Integritas data**: relasi tabel memakai foreign key. Perubahan status dan pembayaran dijalankan dalam transaksi database.

### Teknologi

- PHP 8.x, Laravel 13
- MySQL (XAMPP)
- Vite untuk aset frontend

## Class Diagram

![Class Diagram Web Titip Barang](./class_diagram_web_titip_barang.png)

## Entity Relationship Diagram (ERD)

![ERD Web Titip Barang](./erd_web_titip_barang.png)
