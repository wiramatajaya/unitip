<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerifikasiController extends Controller
{
    public function index(): View
    {
        return view('admin.verifikasi.index', [
            'pelanggan' => User::where('role', 'pelanggan')
                ->orderByRaw("CASE status_verifikasi WHEN 'menunggu' THEN 0 ELSE 1 END")
                ->latest()
                ->paginate(15),
        ]);
    }

    /**
     * Admin menyetujui atau menolak verifikasi pelanggan (F-13).
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 404);

        $data = $request->validate(['disetujui' => ['required', 'boolean']]);

        if ($user->status_verifikasi !== 'menunggu') {
            return back()->with('error', 'Pelanggan ini tidak sedang menunggu verifikasi.');
        }

        $user->update(['status_verifikasi' => $data['disetujui'] ? 'disetujui' : 'ditolak']);

        return back()->with('success', "Verifikasi {$user->nama} ".($data['disetujui'] ? 'disetujui.' : 'ditolak.'));
    }

    public function foto(User $user): StreamedResponse
    {
        abort_unless($user->foto_identitas && Storage::disk('local')->exists($user->foto_identitas), 404);

        return Storage::disk('local')->response($user->foto_identitas);
    }
}
