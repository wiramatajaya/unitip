<?php

namespace Tests\Feature;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTransaksi;
use App\Models\Barang;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\TarifSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurTitipanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');
        $this->seed(TarifSeeder::class);

        $this->admin = User::factory()->admin()->create();
        $this->pelanggan = User::factory()->create();
    }

    private function barang(array $data = []): Barang
    {
        return Barang::create($data + [
            'user_id' => $this->pelanggan->id_user,
            'nama_barang' => 'Kardus buku',
            'berat' => 4,
            'ukuran' => 'kecil',
        ]);
    }

    private function ajukan(array $data = []): Transaksi
    {
        $barang = $this->barang();

        $this->actingAs($this->pelanggan)->post(route('transaksi.store'), $data + [
            'barang' => [$barang->id_barang],
            'metode_serah' => 'antar',
            'tgl_rencana_ambil' => now()->addDays(3)->toDateString(),
        ])->assertSessionHasNoErrors();

        return Transaksi::latest('id_transaksi')->firstOrFail();
    }

    private function bayar(Transaksi $transaksi, string $jenis = 'titip'): Pembayaran
    {
        $this->actingAs($this->pelanggan)->post(route('transaksi.bayar', $transaksi), [
            'jenis' => $jenis,
            'metode' => 'transfer',
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHasNoErrors();

        return $transaksi->pembayaran()->latest('id_pembayaran')->firstOrFail();
    }

    public function test_register_lalu_login_dengan_username(): void
    {
        $this->post(route('register'), [
            'username' => 'mahasiswa1',
            'nama' => 'Mahasiswa Satu',
            'alamat' => 'Jl. Kampus 1',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('profil.edit'));

        $this->assertSame('belum_upload', User::where('username', 'mahasiswa1')->value('status_verifikasi'));

        auth()->logout();
        $this->post(route('login'), ['username' => 'mahasiswa1', 'password' => 'rahasia123'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_verifikasi_identitas_oleh_admin(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->post(route('profil.identitas'), [
            'foto_identitas' => UploadedFile::fake()->image('ktp.jpg'),
        ]);
        $this->assertSame('menunggu', $user->fresh()->status_verifikasi);

        $this->actingAs($this->admin)->patch(route('admin.verifikasi.update', $user), ['disetujui' => 1]);
        $this->assertSame('disetujui', $user->fresh()->status_verifikasi);
    }

    public function test_pelanggan_belum_terverifikasi_tidak_bisa_ajukan(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get(route('transaksi.create'))->assertRedirect(route('profil.edit'));
    }

    public function test_pelanggan_tidak_bisa_akses_halaman_admin(): void
    {
        $this->actingAs($this->pelanggan)->get(route('admin.tarif.index'))->assertForbidden();
    }

    public function test_biaya_dihitung_dari_tarif_dan_ongkos_jemput(): void
    {
        $transaksi = $this->ajukan(['metode_serah' => 'jemput', 'jarak' => 2]);

        // tarif kecil 3000/hari x 3 hari + jemput 2 km x 2000
        $this->assertEquals(9000 + 4000, (float) $transaksi->total_biaya);
        $this->assertSame(StatusTransaksi::MenungguPembayaran, $transaksi->status);
    }

    public function test_alur_lengkap_bayar_terima_ambil(): void
    {
        $transaksi = $this->ajukan();
        $pembayaran = $this->bayar($transaksi);

        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $pembayaran));
        $transaksi->refresh();
        $this->assertSame(StatusTransaksi::MenungguBarang, $transaksi->status);
        $this->assertStringStartsWith('UTP-', $transaksi->kode_qr);

        $detail = $transaksi->detail()->first();
        $this->actingAs($this->admin)->post(route('admin.transaksi.terima', $transaksi), [
            'foto_kondisi' => [$detail->id_detail => UploadedFile::fake()->image('kondisi.jpg')],
        ])->assertSessionHasNoErrors();
        $this->assertSame(StatusTransaksi::Disimpan, $transaksi->fresh()->status);
        Storage::disk('public')->assertExists($detail->fresh()->foto_kondisi_masuk);

        $this->actingAs($this->admin)->post(route('admin.pengambilan.proses'), ['kode_qr' => $transaksi->kode_qr])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusTransaksi::Selesai, $transaksi->fresh()->status);
    }

    public function test_kode_qr_huruf_kecil_dan_spasi_tetap_dikenali(): void
    {
        $transaksi = $this->ajukan();
        $pembayaran = $this->bayar($transaksi);
        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $pembayaran));
        $detail = $transaksi->detail()->first();
        $this->actingAs($this->admin)->post(route('admin.transaksi.terima', $transaksi), [
            'foto_kondisi' => [$detail->id_detail => UploadedFile::fake()->image('kondisi.jpg')],
        ]);

        $kode = '  '.strtolower($transaksi->fresh()->kode_qr).' ';
        $this->actingAs($this->admin)->post(route('admin.pengambilan.proses'), ['kode_qr' => $kode])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusTransaksi::Selesai, $transaksi->fresh()->status);
    }

    public function test_admin_bisa_melihat_barang_titipan_pelanggan(): void
    {
        $transaksi = $this->ajukan();
        $pembayaran = $this->bayar($transaksi);
        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $pembayaran));
        $detail = $transaksi->detail()->first();
        $barang = $detail->barang;

        // Sudah lunas, barang belum masuk gudang: muncul di tab "akan masuk".
        $this->actingAs($this->admin)->get(route('admin.barang.index', ['tab' => 'masuk']))
            ->assertOk()->assertSee($barang->nama_barang);
        $this->actingAs($this->admin)->get(route('admin.barang.index'))
            ->assertOk()->assertDontSee($barang->nama_barang);

        $this->actingAs($this->admin)->post(route('admin.transaksi.terima', $transaksi), [
            'foto_kondisi' => [$detail->id_detail => UploadedFile::fake()->image('kondisi.jpg')],
        ]);

        $this->actingAs($this->admin)->get(route('admin.barang.index'))
            ->assertOk()->assertSee($barang->nama_barang)->assertSee($this->pelanggan->nama);
        $this->actingAs($this->admin)->get(route('admin.barang.index', ['cari' => 'tidak-ada-barang-ini']))
            ->assertOk()->assertDontSee($barang->nama_barang);
        $this->actingAs($this->admin)->get(route('admin.barang.show', $barang))
            ->assertOk()->assertSee($barang->nama_barang)->assertSee($transaksi->fresh()->kode_qr);

        $this->actingAs($this->pelanggan)->get(route('admin.barang.index'))->assertForbidden();
    }

    public function test_terlambat_harus_bayar_denda_sebelum_ambil(): void
    {
        $transaksi = $this->ajukan();
        $pembayaran = $this->bayar($transaksi);
        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $pembayaran));
        $this->actingAs($this->admin)->post(route('admin.transaksi.terima', $transaksi));

        $this->travel(5)->days(); // terlambat 2 hari

        $this->actingAs($this->admin)->post(route('admin.pengambilan.proses'), ['kode_qr' => $transaksi->fresh()->kode_qr])
            ->assertSessionHasErrors('kode_qr');
        // 2 hari x 3000 x 1.5
        $this->assertEquals(9000, (float) $transaksi->fresh()->denda);

        $denda = $this->bayar($transaksi, 'denda');
        $this->assertEquals(9000, (float) $denda->jumlah);
        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $denda));

        $this->actingAs($this->admin)->post(route('admin.pengambilan.proses'), ['kode_qr' => $transaksi->fresh()->kode_qr])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusTransaksi::Selesai, $transaksi->fresh()->status);
    }

    public function test_perpanjangan_menambah_tanggal_ambil(): void
    {
        $transaksi = $this->ajukan();
        $pembayaran = $this->bayar($transaksi);
        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $pembayaran));
        $tglAwal = $transaksi->fresh()->tgl_rencana_ambil;

        $this->actingAs($this->pelanggan)->post(route('transaksi.perpanjang', $transaksi), [
            'hari' => 2,
            'metode' => 'qris',
            'bukti_bayar' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertSessionHasNoErrors();

        $perpanjangan = $transaksi->pembayaran()->where('jenis', 'perpanjangan')->firstOrFail();
        $this->assertEquals(6000, (float) $perpanjangan->jumlah);

        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $perpanjangan));
        $transaksi->refresh();
        $this->assertTrue($transaksi->tgl_rencana_ambil->equalTo($tglAwal->copy()->addDays(2)));
        $this->assertEquals(15000, (float) $transaksi->total_biaya);
    }

    public function test_batal_hanya_sebelum_barang_diterima(): void
    {
        $transaksi = $this->ajukan();
        $this->bayar($transaksi);

        $this->actingAs($this->pelanggan)->post(route('transaksi.batal', $transaksi));
        $this->assertSame(StatusTransaksi::Dibatalkan, $transaksi->fresh()->status);
        $this->assertSame(StatusPembayaran::Gagal, $transaksi->pembayaran()->first()->status);
    }

    public function test_barang_disimpan_tidak_bisa_dibatalkan(): void
    {
        $transaksi = $this->ajukan();
        $pembayaran = $this->bayar($transaksi);
        $this->actingAs($this->admin)->post(route('admin.pembayaran.konfirmasi', $pembayaran));
        $this->actingAs($this->admin)->post(route('admin.transaksi.terima', $transaksi));

        $this->actingAs($this->pelanggan)->post(route('transaksi.batal', $transaksi))->assertSessionHasErrors('transaksi');
        $this->assertSame(StatusTransaksi::Disimpan, $transaksi->fresh()->status);
    }

    public function test_pelanggan_lain_tidak_bisa_lihat_transaksi(): void
    {
        $transaksi = $this->ajukan();
        $lain = User::factory()->create();

        $this->actingAs($lain)->get(route('transaksi.show', $transaksi))->assertForbidden();
    }

    public function test_semua_halaman_utama_tampil(): void
    {
        $transaksi = $this->ajukan();
        $barang = $transaksi->detail()->first()->barang;

        foreach (['dashboard', 'profil.edit', 'barang.index', 'barang.create', 'transaksi.index', 'transaksi.create'] as $route) {
            $this->actingAs($this->pelanggan)->get(route($route))->assertOk();
        }
        $this->actingAs($this->pelanggan)->get(route('barang.edit', $barang))->assertOk();
        $this->actingAs($this->pelanggan)->get(route('transaksi.show', $transaksi))->assertOk();

        foreach (['dashboard', 'admin.verifikasi.index', 'admin.pembayaran.index', 'admin.transaksi.index', 'admin.pengambilan', 'admin.tarif.index', 'admin.tarif.create'] as $route) {
            $this->actingAs($this->admin)->get(route($route))->assertOk();
        }
        $this->actingAs($this->admin)->get(route('admin.transaksi.show', $transaksi))->assertOk();
    }

    public function test_filter_dashboard_dan_daftar_titipan(): void
    {
        $transaksi = $this->ajukan();

        $this->actingAs($this->admin)->get(route('dashboard', ['rentang' => 7]))
            ->assertOk()->assertViewHas('rentang', 7);
        $this->actingAs($this->admin)->get(route('dashboard', ['rentang' => 999]))
            ->assertOk()->assertViewHas('rentang', 14);

        $this->actingAs($this->pelanggan)->get(route('transaksi.index', ['status' => 'aktif']))
            ->assertOk()->assertSee('#'.$transaksi->id_transaksi);
        $this->actingAs($this->pelanggan)->get(route('transaksi.index', ['status' => 'selesai']))
            ->assertOk()->assertDontSee('#'.$transaksi->id_transaksi);
    }
}
