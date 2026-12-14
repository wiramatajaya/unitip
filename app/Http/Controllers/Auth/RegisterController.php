<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'alpha_dash', 'max:50', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'regex:/^[0-9+]{9,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($data + [
            'role' => 'pelanggan',
            'status_verifikasi' => 'belum_upload',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('profil.edit')
            ->with('success', 'Akun berhasil dibuat. Unggah foto identitas agar akun dapat diverifikasi.');
    }
}
