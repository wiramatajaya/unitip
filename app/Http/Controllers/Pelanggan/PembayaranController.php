<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct(private TransaksiService $service) {}

    public function store(Request $request, Transaksi $transaksi): RedirectResponse
    {
        abort_unless($transaksi->user_id === $request->user()->id_user, 403);

        $data = $request->validate([
            'jenis' => ['required', 'in:titip,denda'],
            'metode' => ['required', 'in:'.implode(',', config('unitip.metode_pembayaran'))],
            'bukti_bayar' => ['required', 'image', 'max:2048'],
        ]);

        $this->service->bayar($transaksi, $data['jenis'], $data['metode'], $request->file('bukti_bayar'));

        return back()->with('success', 'Bukti pembayaran terkirim. Tunggu konfirmasi admin.');
    }
}
