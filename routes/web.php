<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BuktiBayarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Pelanggan\BarangController;
use App\Http\Controllers\Pelanggan\PembayaranController;
use App\Http\Controllers\Pelanggan\TransaksiController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/identitas', [ProfilController::class, 'uploadIdentitas'])->name('profil.identitas');
    Route::get('/pembayaran/{pembayaran}/bukti', BuktiBayarController::class)->name('pembayaran.bukti');
});

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::resource('barang', BarangController::class)->except('show')
        ->parameters(['barang' => 'barang']);

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])
        ->whereNumber('transaksi')->name('transaksi.show');
    Route::post('/transaksi/{transaksi}/batal', [TransaksiController::class, 'batal'])->name('transaksi.batal');
    Route::post('/transaksi/{transaksi}/bayar', [PembayaranController::class, 'store'])->name('transaksi.bayar');
    Route::post('/transaksi/{transaksi}/perpanjang', [TransaksiController::class, 'perpanjang'])->name('transaksi.perpanjang');

    Route::middleware('terverifikasi')->group(function () {
        Route::get('/transaksi/baru', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    });
});
