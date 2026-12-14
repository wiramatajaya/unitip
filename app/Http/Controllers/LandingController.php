<?php

namespace App\Http\Controllers;

use App\Enums\StatusTransaksi;
use App\Models\DetailTransaksi;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing', [
            'tarif' => Tarif::orderBy('harga_per_hari')->get(),
            'statistik' => [
                'pelanggan' => User::where('role', 'pelanggan')->count(),
                'barang' => DetailTransaksi::count(),
                'selesai' => Transaksi::where('status', StatusTransaksi::Selesai)->count(),
            ],
            'ongkosJemput' => config('unitip.ongkos_jemput_per_km'),
        ]);
    }
}
