<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\TransaksiService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Data contoh realistis untuk demo: pelanggan, barang, dan transaksi
 * di semua status, dibuat lewat TransaksiService agar biaya dan denda konsisten.
 */
class DemoSeeder extends Seeder
{
    private TransaksiService $service;

    private User $admin;

    /** @var array<int, array{0: string, 1: float, 2: string, 3: string}> */
    private array $katalog = [
        ['Koper hitam 24 inch', 8, 'sedang', 'Berisi pakaian dan sepatu.'],
        ['Kardus buku kuliah', 12, 'sedang', 'Buku semester 1-4, tolong jangan ditumpuk.'],
        ['Kipas angin berdiri', 4, 'kecil', 'Merek Cosmos, masih berfungsi.'],
        ['Rice cooker', 3, 'kecil', 'Lengkap dengan kabel dan centong.'],
        ['Monitor 24 inch', 5, 'kecil', 'Dalam kardus asli.'],
        ['Dispenser air', 7, 'sedang', null],
        ['Gitar akustik', 3, 'kecil', 'Dalam softcase.'],
        ['Lemari plastik 4 susun', 9, 'sedang', 'Kosong, sudah dibersihkan.'],
        ['Kasur lipat', 14, 'sedang', 'Dibungkus plastik.'],
        ['Sepeda lipat', 13, 'sedang', null],
        ['Printer Epson L3110', 4, 'kecil', null],
        ['Kulkas mini', 22, 'besar', 'Satu pintu, sudah dikosongkan.'],
        ['Meja belajar lipat', 6, 'sedang', null],
        ['Box kontainer barang kos', 18, 'besar', 'Peralatan dapur dan alat mandi.'],
        ['Speaker aktif', 5, 'kecil', null],
        ['Rak sepatu besi', 6, 'sedang', null],
    ];

    public function run(TransaksiService $service): void
    {
        $this->service = $service;
        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->admin->update(['nama' => 'Admin UniTip']);

        $pelanggan = $this->buatPelanggan();
        $utama = User::where('username', 'pelanggan')->firstOrFail();
        $utama->update(['nama' => 'Rizky Pratama', 'alamat' => 'Jl. Kaliurang Km 5, Sleman']);

        // Akun demo utama: punya titipan di beberapa status.
        $this->skenario($utama, 'selesai', 24, 6);
        $this->skenario($utama, 'disimpan', 5, 9, jemput: 3.5);
        $this->skenario($utama, 'menunggu_barang', 1, 14);

        $rencana = [
            ['selesai', 20, 7], ['selesai', 18, 5], ['selesai', 15, 4], ['selesai', 13, 6],
            ['selesai', 11, 3], ['selesai', 9, 5], ['selesai', 6, 2], ['selesai', 4, 2],
            ['disimpan', 12, 20], ['disimpan', 8, 6], ['disimpan', 10, 7], ['disimpan', 3, 10],
            ['menunggu_barang', 2, 8], ['menunggu_pembayaran', 0, 5], ['menunggu_pembayaran', 1, 7],
            ['bayar_pending', 1, 4], ['dibatalkan', 7, 5],
        ];

        foreach ($rencana as $i => [$jenis, $mulai, $lama]) {
            $this->skenario($pelanggan[$i % count($pelanggan)], $jenis, $mulai, $lama, jemput: $i % 3 === 0 ? 2 + $i % 4 : null);
        }

        // Satu perpanjangan menunggu konfirmasi admin.
        $this->ajukanPerpanjangan(Transaksi::where('status', 'DISIMPAN')->where('user_id', '!=', $utama->id_user)->firstOrFail(), 3);

        Carbon::setTestNow();
    }

    /**
     * @return array<int, User>
     */
    private function buatPelanggan(): array
    {
        $data = [
            ['nabila', 'Nabila Putri Ramadhani', 'Jl. Gejayan No. 12, Yogyakarta', 'disetujui'],
            ['dimas', 'Dimas Aditya Nugroho', 'Jl. Seturan Raya 8, Sleman', 'disetujui'],
            ['salsa', 'Salsabila Azzahra', 'Jl. Babarsari 21, Sleman', 'disetujui'],
            ['fajar', 'Fajar Maulana', 'Jl. Colombo 3, Yogyakarta', 'disetujui'],
            ['anisa', 'Anisa Rahmawati', 'Jl. Affandi 45, Sleman', 'disetujui'],
            ['bagas', 'Bagas Wicaksono', 'Jl. Monjali 17, Sleman', 'disetujui'],
            ['citra', 'Citra Lestari', 'Jl. Pogung Baru 9, Sleman', 'menunggu'],
            ['yoga', 'Yoga Firmansyah', 'Jl. Demangan Baru 2, Yogyakarta', 'menunggu'],
            ['laras', 'Larasati Dewi', 'Jl. Kledokan 5, Sleman', 'ditolak'],
            ['hendra', 'Hendra Saputra', 'Jl. Nologaten 30, Sleman', 'belum_upload'],
        ];

        $hasil = [];
        foreach ($data as $i => [$username, $nama, $alamat, $status]) {
            $user = User::create([
                'username' => $username,
                'password' => Hash::make('password'),
                'nama' => $nama,
                'alamat' => $alamat,
                'no_hp' => '08'.(1200000000 + $i * 73519087),
                'role' => 'pelanggan',
                'status_verifikasi' => $status,
                'foto_identitas' => $status === 'belum_upload' ? null : $this->simpanGambar('identitas', $this->svgKtp($nama)),
            ]);

            if ($status === 'disetujui') {
                $hasil[] = $user;
            }
        }

        return $hasil;
    }

    /**
     * Buat satu transaksi pada tanggal lampau lalu jalankan alurnya sampai status yang diminta.
     */
    private function skenario(User $user, string $akhir, int $mulaiHariLalu, int $lamaHari, ?float $jemput = null): void
    {
        Carbon::setTestNow();
        $mulai = now()->startOfDay()->subDays($mulaiHariLalu)->setTime(9 + $mulaiHariLalu % 8, 15 * ($mulaiHariLalu % 4));
        if ($mulai->isFuture()) {
            $mulai = now()->subHour();
        }
        $this->waktu($mulai);

        $barang = collect(range(1, 1 + $mulaiHariLalu % 2))->map(fn () => $this->barangBaru($user));

        $transaksi = $this->service->ajukan(
            $user,
            $barang,
            $jemput ? 'jemput' : 'antar',
            $jemput,
            $mulai->copy()->addDays($lamaHari),
        );

        if ($akhir === 'menunggu_pembayaran') {
            return;
        }

        if ($akhir === 'dibatalkan') {
            $this->waktu($mulai->copy()->addHours(5));
            $this->service->batalkan($transaksi);

            return;
        }

        $this->waktu($mulai->copy()->addMinutes(40));
        $pembayaran = $this->service->bayar($transaksi, 'titip', $this->metode($mulaiHariLalu), $this->bukti($transaksi->total_biaya));

        if ($akhir === 'bayar_pending') {
            return;
        }

        $this->waktu($mulai->copy()->addHours(2));
        $this->service->konfirmasiPembayaran($pembayaran, $this->admin);

        if ($akhir === 'menunggu_barang') {
            return;
        }

        $this->waktu($mulai->copy()->addHours(6));
        $this->service->terimaBarang($transaksi->fresh('detail'), $this->admin);

        if ($akhir === 'disimpan') {
            return;
        }

        $this->waktu($mulai->copy()->addDays($lamaHari)->setTime(15, 30));
        $this->service->prosesPengambilan($transaksi->fresh()->kode_qr, $this->admin);
    }

    private function ajukanPerpanjangan(Transaksi $transaksi, int $hari): Pembayaran
    {
        Carbon::setTestNow();
        $this->waktu(now()->subHours(3));
        $jumlah = $transaksi->load('detail.tarif')->hargaHarian() * $hari;

        return $this->service->perpanjang($transaksi, $hari, 'qris', $this->bukti($jumlah));
    }

    private function barangBaru(User $user): Barang
    {
        static $i = 0;
        [$nama, $berat, $ukuran, $deskripsi] = $this->katalog[$i++ % count($this->katalog)];

        return Barang::create([
            'user_id' => $user->id_user,
            'nama_barang' => $nama,
            'berat' => $berat,
            'ukuran' => $ukuran,
            'deskripsi' => $deskripsi,
        ]);
    }

    private function waktu(Carbon $waktu): void
    {
        Carbon::setTestNow($waktu);
    }

    private function metode(int $n): string
    {
        return ['transfer', 'qris', 'tunai'][$n % 3];
    }

    private function bukti(float|string $jumlah): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'bukti').'.svg';
        file_put_contents($path, $this->svgBukti((float) $jumlah));

        return new UploadedFile($path, 'bukti.svg', 'image/svg+xml', null, true);
    }

    private function simpanGambar(string $folder, string $svg): string
    {
        $path = $folder.'/demo-'.uniqid().'.svg';
        Storage::disk('local')->put($path, $svg);

        return $path;
    }

    private function svgKtp(string $nama): string
    {
        $nama = htmlspecialchars(strtoupper($nama));

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="400" viewBox="0 0 640 400">
  <defs><linearGradient id="g" x1="0" x2="1"><stop offset="0" stop-color="#1e3a8a"/><stop offset="1" stop-color="#0ea5e9"/></linearGradient></defs>
  <rect width="640" height="400" rx="28" fill="url(#g)"/>
  <text x="40" y="70" font-family="Arial" font-size="28" font-weight="bold" fill="#fff">KARTU TANDA MAHASISWA</text>
  <text x="40" y="104" font-family="Arial" font-size="18" fill="#bae6fd">CONTOH DATA DEMO</text>
  <rect x="40" y="140" width="150" height="190" rx="12" fill="#e0f2fe"/>
  <circle cx="115" cy="210" r="40" fill="#7dd3fc"/><rect x="65" y="262" width="100" height="50" rx="25" fill="#7dd3fc"/>
  <text x="220" y="180" font-family="Arial" font-size="16" fill="#bae6fd">NAMA</text>
  <text x="220" y="210" font-family="Arial" font-size="24" font-weight="bold" fill="#fff">{$nama}</text>
  <text x="220" y="260" font-family="Arial" font-size="16" fill="#bae6fd">PROGRAM STUDI</text>
  <text x="220" y="290" font-family="Arial" font-size="22" fill="#fff">S1 INFORMATIKA</text>
</svg>
SVG;
    }

    private function svgBukti(float $jumlah): string
    {
        $rp = 'Rp '.number_format($jumlah, 0, ',', '.');
        $tanggal = now()->translatedFormat('d M Y H:i');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="420" height="560" viewBox="0 0 420 560">
  <rect width="420" height="560" fill="#f8fafc"/>
  <rect x="20" y="20" width="380" height="520" rx="20" fill="#fff" stroke="#e2e8f0"/>
  <circle cx="210" cy="110" r="44" fill="#dcfce7"/>
  <path d="M188 110l15 15 30-30" stroke="#16a34a" stroke-width="8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
  <text x="210" y="200" text-anchor="middle" font-family="Arial" font-size="22" font-weight="bold" fill="#0f172a">Transfer Berhasil</text>
  <text x="210" y="230" text-anchor="middle" font-family="Arial" font-size="14" fill="#64748b">{$tanggal}</text>
  <text x="210" y="300" text-anchor="middle" font-family="Arial" font-size="34" font-weight="bold" fill="#0f172a">{$rp}</text>
  <text x="210" y="360" text-anchor="middle" font-family="Arial" font-size="14" fill="#64748b">Penerima: UniTip Penitipan Barang</text>
  <text x="210" y="500" text-anchor="middle" font-family="Arial" font-size="12" fill="#94a3b8">Contoh bukti bayar (data demo)</text>
</svg>
SVG;
    }
}
