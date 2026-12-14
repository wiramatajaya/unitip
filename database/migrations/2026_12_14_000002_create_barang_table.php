<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->foreignId('user_id')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->string('nama_barang');
            $table->float('berat');
            $table->string('ukuran', 50);
            $table->text('deskripsi')->nullable();
            $table->string('gambar_barang')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
