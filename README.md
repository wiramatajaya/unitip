# UniTip – Sistem Penitipan Barang Mahasiswa

UniTip adalah aplikasi web untuk menitipkan barang mahasiswa. Pelanggan mengajukan titipan, membayar biaya penyimpanan, lalu mengambil barang dengan kode QR. Admin memverifikasi pengguna, menerima barang, mengonfirmasi pembayaran, dan memproses pengambilan.

**Daftar isi:** [Fitur](#fitur) · [Alur Sistem](#alur-sistem) · [Teknologi](#teknologi) · [Library](#library-yang-digunakan) · [Instalasi](#instalasi) · [Spesifikasi Kebutuhan](#spesifikasi-kebutuhan) · [Diagram](#class-diagram)

## Fitur

### Halaman publik

- Halaman depan: hero foto, cara kerja, keunggulan, tarif yang diambil langsung dari database, testimoni, FAQ.
- QR di halaman depan bisa dipindai HP untuk langsung membuka halaman daftar.
- Daftar akun dan login dengan username.
- Halaman error 403, 404, 419, dan 500 yang sudah didesain.

### Pelanggan

| Fitur | Keterangan |
|-------|-----------|
| Dashboard | Sapaan, jumlah titipan aktif, barang terdaftar, titipan selesai, total pembayaran, dan progres tiap titipan aktif. |
| Verifikasi identitas | Unggah foto KTM/KTP. Titipan baru bisa diajukan setelah disetujui admin. |
| Barang Saya | Tambah, ubah, hapus barang (nama, berat, ukuran, deskripsi, foto) dengan pratinjau foto. |
| Ajukan titipan | Pilih barang, antar sendiri atau dijemput (ongkos per km), pilih tanggal ambil. Estimasi biaya tampil langsung saat memilih. |
| Pembayaran | Transfer, QRIS, atau tunai, dengan unggah bukti bayar. |
| Detail titipan | Status bertahap (diajukan, dibayar, disimpan, diambil), hitungan sisa hari, riwayat pembayaran, dan kode QR pengambilan yang bisa diunduh. |
| Perpanjang | Tambah hari titip langsung dari aplikasi, otomatis membuat tagihan baru. |
| Batal | Bisa selama barang belum diterima gudang. |
| Denda | Jika terlambat, tagihan denda muncul dan harus dibayar sebelum barang diambil. |
| Titipan Saya | Riwayat titipan dengan filter Aktif, Selesai, Dibatalkan. |

### Admin

| Fitur | Keterangan |
|-------|-----------|
| Dashboard | Kartu tugas yang menunggu (pembayaran, verifikasi, barang masuk), grafik pendapatan 7/14/30 hari, grafik status transaksi, daftar terlambat, aktivitas terbaru. Semua kartu dan baris bisa diklik. |
| Pengambilan | Scan QR pakai kamera, scanner USB, atau ketik kode. Denda dicek otomatis sebelum barang diserahkan. |
| Barang Titipan | Inventaris barang pelanggan: di gudang, akan masuk, sudah diambil. Cari barang/pemilik, total berat di gudang, detail barang dengan foto kondisi, riwayat titipan, dan tombol WhatsApp ke pemilik. |
| Transaksi | Daftar semua titipan dengan pencarian (nama, nomor, kode QR) dan filter status. Detail transaksi untuk menerima barang sambil memotret kondisinya. |
| Pembayaran | Cek bukti bayar, konfirmasi atau tolak. |
| Verifikasi | Lihat foto identitas, setujui atau tolak pelanggan. |
| Tarif | Kelola ukuran, berat maksimal, dan harga per hari dengan pratinjau harga. |

## Alur Sistem

### Alur utama penitipan

```mermaid
flowchart TD
    A[Pelanggan daftar akun] --> B[Unggah foto KTM/KTP]
    B --> C{Admin verifikasi}
    C -- Ditolak --> B
    C -- Disetujui --> D[Tambah data barang]
    D --> E[Ajukan titipan<br/>pilih barang, antar/jemput, tanggal ambil]
    E --> F[Sistem hitung biaya<br/>tarif x hari + ongkos jemput]
    F --> G[Pelanggan bayar + unggah bukti]
    G --> H{Admin cek pembayaran}
    H -- Ditolak --> G
    H -- Dikonfirmasi --> I[Kode QR terbit<br/>status MENUNGGU_BARANG]
    I --> J[Barang diantar / dijemput]
    J --> K[Admin terima barang + foto kondisi<br/>status DISIMPAN]
    K --> L[Pelanggan datang, tunjukkan QR]
    L --> M[Admin scan QR]
    M --> N{Terlambat?}
    N -- Ya --> O[Pelanggan bayar denda] --> H2{Admin konfirmasi denda} --> M
    N -- Tidak --> P[Barang diserahkan<br/>status SELESAI]
```

### Langkah demi langkah

1. **Daftar dan verifikasi.** Pelanggan membuat akun, lalu mengunggah foto KTM/KTP di menu Profil. Admin melihat foto di menu Verifikasi dan menyetujui atau menolak.
2. **Daftarkan barang.** Pelanggan mengisi data barang di menu Barang Saya. Satu barang bisa dititipkan berkali-kali.
3. **Ajukan titipan.** Pelanggan memilih barang, cara serah (antar sendiri gratis, dijemput dihitung per km), dan tanggal ambil. Setiap barang otomatis masuk ke tarif dengan ukuran yang sama dan batas berat terkecil yang masih muat. Status: `MENUNGGU_PEMBAYARAN`.
4. **Bayar.** Pelanggan memilih metode bayar dan mengunggah bukti. Admin mengonfirmasi di menu Pembayaran. Setelah lunas, sistem membuat kode QR unik (`UTP-` + 10 karakter). Status: `MENUNGGU_BARANG`.
5. **Barang masuk gudang.** Admin membuka detail transaksi, memotret kondisi tiap barang, lalu menekan Terima. Status: `DISIMPAN`.
6. **Selama disimpan.** Pelanggan bisa memantau sisa hari dan memperpanjang titipan (membuat tagihan perpanjangan).
7. **Pengambilan.** Pelanggan menunjukkan QR. Admin memindainya di menu Pengambilan. Jika lewat tanggal rencana ambil, sistem menolak dan menghitung denda (`hari terlambat x harga harian x 1,5`). Setelah denda lunas, scan ulang. Status: `SELESAI`.
8. **Batal.** Pelanggan bisa membatalkan selama status masih `MENUNGGU_PEMBAYARAN` atau `MENUNGGU_BARANG`.

### Rumus biaya

| Komponen | Rumus |
|----------|-------|
| Biaya titip | jumlah (harga per hari tarif tiap barang) x lama hari |
| Ongkos jemput | jarak (km) x `UNITIP_ONGKOS_JEMPUT_PER_KM` (default Rp 2.000) |
| Perpanjangan | harga harian semua barang x hari tambahan |
| Denda | hari terlambat x harga harian semua barang x `UNITIP_FAKTOR_DENDA` (default 1,5) |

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

## Teknologi

| Lapisan | Teknologi |
|---------|-----------|
| Bahasa | PHP 8.3+ (diuji di PHP 8.5), JavaScript (ES module) |
| Framework backend | Laravel 13 |
| Database | SQLite (bawaan). MySQL/MariaDB dari XAMPP juga bisa dipakai lewat `.env`. |
| Tampilan | Blade (komponen anonim) |
| CSS | Tailwind CSS 4 |
| Interaktivitas | Alpine.js |
| Build aset | Vite 8 + `laravel-vite-plugin` |
| Font | Plus Jakarta Sans (teks) dan Outfit (judul) dari Bunny Fonts |
| Penyimpanan file | Laravel Storage: disk `public` untuk foto barang dan foto kondisi, disk `local` (privat) untuk foto identitas dan bukti bayar |
| Testing | PHPUnit 12 (feature test alur lengkap) |
| Bahasa antarmuka | Indonesia (`APP_LOCALE=id`): pesan validasi, tanggal, dan paginasi |

### Arsitektur singkat

- **Controller** (`app/Http/Controllers`) dipisah per peran: `Auth`, `Pelanggan`, `Admin`.
- **Logika bisnis** terpusat di `app/Services/TransaksiService.php`: pengajuan, hitung biaya, pembayaran, konfirmasi, terima barang, perpanjangan, denda, pengambilan, pembatalan, dan pembuatan kode QR. Perubahan status dijalankan dalam transaksi database.
- **Enum** status: `app/Enums/StatusTransaksi.php` dan `app/Enums/StatusPembayaran.php`.
- **Middleware** `role` (pembatasan admin/pelanggan) dan `terverifikasi` (wajib verifikasi sebelum mengajukan titipan).
- **Konfigurasi bisnis** di `config/unitip.php`.

## Library yang Digunakan

### Backend (Composer)

| Library | Kegunaan |
|---------|----------|
| `laravel/framework` | Framework utama: routing, Eloquent ORM, validasi, autentikasi, storage |
| `laravel/tinker` | Konsol interaktif untuk mencoba query |
| `phpunit/phpunit` | Menjalankan test otomatis |
| `fakerphp/faker` | Data palsu untuk factory dan test |
| `mockery/mockery` | Mocking di test |
| `laravel/pint` | Merapikan gaya kode PHP |
| `laravel/pail` | Melihat log aplikasi secara langsung |
| `nunomaduro/collision` | Tampilan error yang jelas di terminal |

### Frontend (npm)

| Library | Kegunaan |
|---------|----------|
| `tailwindcss` + `@tailwindcss/vite` | Styling seluruh halaman |
| `alpinejs` | Interaksi ringan: menu, dropdown, estimasi biaya langsung, lightbox foto, scanner |
| `chart.js` | Grafik batang pendapatan dan grafik lingkaran status di dashboard admin |
| `qrcode` | Membuat gambar kode QR pengambilan dan tombol unduh QR |
| `html5-qrcode` | Scan QR lewat kamera di halaman Pengambilan (dimuat hanya saat dipakai) |
| `vite` + `laravel-vite-plugin` | Build dan hot reload aset, termasuk pemuatan font |

### Aset

Foto di `public/images` berasal dari [Unsplash](https://unsplash.com) (lisensi Unsplash, bebas dipakai). Logo dan ikon dibuat sendiri dalam bentuk SVG.

## Instalasi

Prasyarat: PHP 8.3+, Composer, Node.js 20+.

```bash
git clone https://github.com/wiramatajaya/unitip.git
cd unitip
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Seeder membuat satu akun admin dan tiga tarif awal:

| Username | Password | Role |
|----------|----------|------|
| `admin` | `password` | Admin |

Ganti password admin setelah login pertama. Akun pelanggan dibuat lewat halaman Daftar.

Untuk pengembangan, jalankan `npm run dev` agar perubahan tampilan langsung terlihat.

**Memakai MySQL (XAMPP):** buat database `unitip`, lalu ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unitip
DB_USERNAME=root
DB_PASSWORD=
```

**Scan QR pakai kamera** hanya bisa di `localhost` atau situs HTTPS (aturan browser). Scanner barcode USB bisa dipakai di mana saja.

### Menjalankan test

```bash
php artisan test
```

### Konfigurasi bisnis (`.env`)

| Variabel | Default | Keterangan |
|----------|---------|------------|
| `UNITIP_ONGKOS_JEMPUT_PER_KM` | `2000` | Ongkos jemput per km |
| `UNITIP_FAKTOR_DENDA` | `1.5` | Pengali harga harian untuk denda |

## Tim

| Nama | Bagian |
|------|--------|
| Aqill | Database: migration, model, seeder |
| Wira | Backend: controller, routing, logika bisnis, test |
| Rafli | Frontend: tampilan, desain, interaksi |

## Class Diagram

![Class Diagram Web Titip Barang](./class_diagram_web_titip_barang.png)

## Entity Relationship Diagram (ERD)

![ERD Web Titip Barang](./erd_web_titip_barang.png)
