<x-layouts.app title="Profil">
    <h1 class="mb-6 text-2xl font-bold">Profil</h1>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card">
            <h2 class="mb-4 text-lg font-semibold">Data diri</h2>
            <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="label">Username</label>
                    <input class="input bg-slate-100" value="{{ $user->username }}" disabled>
                </div>
                <div>
                    <label class="label" for="nama">Nama lengkap</label>
                    <input class="input" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                </div>
                <div>
                    <label class="label" for="alamat">Alamat</label>
                    <input class="input" id="alamat" name="alamat" value="{{ old('alamat', $user->alamat) }}" required>
                </div>
                <div>
                    <label class="label" for="no_hp">Nomor HP</label>
                    <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="password">Password baru</label>
                        <input class="input" id="password" type="password" name="password" placeholder="Kosongkan jika tetap">
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">Ulangi password</label>
                        <input class="input" id="password_confirmation" type="password" name="password_confirmation">
                    </div>
                </div>
                <button class="btn-primary">Simpan</button>
            </form>
        </div>

        @unless ($user->isAdmin())
            <div class="card">
                <h2 class="mb-2 text-lg font-semibold">Verifikasi identitas</h2>
                <p class="mb-4 text-sm text-slate-600">
                    Status: <x-status-badge :status="$user->status_verifikasi" />
                </p>
                @if ($user->status_verifikasi === 'disetujui')
                    <p class="text-sm text-emerald-700">Akun Anda sudah terverifikasi. Anda dapat mengajukan titipan.</p>
                @else
                    @if ($user->status_verifikasi === 'ditolak')
                        <p class="mb-4 text-sm text-rose-700">Verifikasi ditolak. Unggah ulang foto KTP/KTM yang jelas.</p>
                    @elseif ($user->status_verifikasi === 'menunggu')
                        <p class="mb-4 text-sm text-amber-700">Foto identitas sedang diperiksa admin. Anda dapat mengunggah ulang jika perlu.</p>
                    @endif
                    <form method="POST" action="{{ route('profil.identitas') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="label" for="foto_identitas">Foto KTP / KTM (maks. 2 MB)</label>
                            <input class="input" id="foto_identitas" type="file" name="foto_identitas" accept="image/*" required>
                        </div>
                        <button class="btn-primary">Unggah</button>
                    </form>
                @endif
            </div>
        @endunless
    </div>
</x-layouts.app>
