<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('user_id')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->enum('metode_serah', ['antar', 'jemput']);
            $table->float('jarak')->nullable();
            $table->dateTime('waktu_titip');
            $table->date('tgl_rencana_ambil');
            $table->dateTime('waktu_masuk')->nullable();
            $table->dateTime('waktu_keluar')->nullable();
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->decimal('denda', 12, 2)->default(0);
            $table->string('kode_qr')->nullable()->unique();
            $table->enum('status', [
                'MENUNGGU_PEMBAYARAN',
                'MENUNGGU_BARANG',
                'DISIMPAN',
                'SELESAI',
                'DIBATALKAN',
            ])->default('MENUNGGU_PEMBAYARAN');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
