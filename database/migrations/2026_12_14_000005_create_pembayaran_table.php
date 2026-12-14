<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_transaksi')->constrained('transaksi', 'id_transaksi')->cascadeOnDelete();
            $table->enum('jenis', ['titip', 'perpanjangan', 'denda']);
            $table->string('metode', 50);
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['PENDING', 'LUNAS', 'GAGAL'])->default('PENDING');
            $table->dateTime('waktu_bayar')->nullable();
            $table->string('bukti_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
