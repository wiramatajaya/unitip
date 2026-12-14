<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'regex:/^[0-9+]{9,20}$/'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Pelanggan mengunggah foto identitas untuk verifikasi (F-05).
     */
    public function uploadIdentitas(Request $request): RedirectResponse
    {
        $request->validate([
            'foto_identitas' => ['required', 'image', 'max:2048'],
        ]);

        $user = $request->user();
        abort_if($user->isAdmin(), 403);

        if ($user->status_verifikasi === 'disetujui') {
            return back()->with('error', 'Akun Anda sudah terverifikasi.');
        }

        if ($user->foto_identitas) {
            Storage::disk('local')->delete($user->foto_identitas);
        }

        $user->update([
            'foto_identitas' => $request->file('foto_identitas')->store('identitas', 'local'),
            'status_verifikasi' => 'menunggu',
        ]);

        return back()->with('success', 'Foto identitas terkirim. Tunggu verifikasi admin.');
    }
}
