<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePelangganTerverifikasi
{
    /**
     * Pelanggan wajib terverifikasi sebelum mengajukan titipan (B-02).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isTerverifikasi()) {
            return redirect()->route('profil.edit')
                ->with('error', 'Akun Anda belum terverifikasi. Unggah foto identitas dan tunggu persetujuan admin.');
        }

        return $next($request);
    }
}
