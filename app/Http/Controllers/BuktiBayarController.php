<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BuktiBayarController extends Controller
{
    /**
     * Tampilkan bukti bayar dari storage privat untuk admin atau pemilik transaksi.
     */
    public function __invoke(Request $request, Pembayaran $pembayaran): StreamedResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $pembayaran->transaksi->user_id === $user->id_user, 403);
        abort_unless($pembayaran->bukti_bayar && Storage::disk('local')->exists($pembayaran->bukti_bayar), 404);

        return Storage::disk('local')->response($pembayaran->bukti_bayar);
    }
}
