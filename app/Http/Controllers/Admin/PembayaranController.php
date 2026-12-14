<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPembayaran;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Services\TransaksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function __construct(private TransaksiService $service) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', StatusPembayaran::Pending->value);

        return view('admin.pembayaran.index', [
            'pembayaran' => Pembayaran::with('transaksi.pelanggan')
                ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function konfirmasi(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $this->service->konfirmasiPembayaran($pembayaran, $request->user());

        return back()->with('success', 'Pembayaran dikonfirmasi.');
    }

    public function tolak(Pembayaran $pembayaran): RedirectResponse
    {
        $this->service->tolakPembayaran($pembayaran);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
