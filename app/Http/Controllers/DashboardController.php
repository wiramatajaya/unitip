<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTransaksi;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('admin.dashboard', [
                'menungguVerifikasi' => User::where('role', 'pelanggan')->where('status_verifikasi', 'menunggu')->count(),
                'pembayaranPending' => Pembayaran::where('status', StatusPembayaran::Pending)->count(),
                'menungguBarang' => Transaksi::where('status', StatusTransaksi::MenungguBarang)->count(),
                'disimpan' => Transaksi::where('status', StatusTransaksi::Disimpan)->count(),
            ]);
        }

        return view('dashboard', [
            'transaksiAktif' => $user->transaksi()
                ->whereNotIn('status', [StatusTransaksi::Selesai, StatusTransaksi::Dibatalkan])
                ->latest()
                ->get(),
            'jumlahBarang' => $user->barang()->count(),
        ]);
    }
}
