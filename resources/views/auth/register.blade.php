<x-layouts.guest title="Daftar">
    <h2 class="mb-4 text-xl font-semibold">Daftar Akun Pelanggan</h2>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label" for="username">Username</label>
            <input class="input" id="username" name="username" value="{{ old('username') }}" required>
        </div>
        <div>
            <label class="label" for="nama">Nama lengkap</label>
            <input class="input" id="nama" name="nama" value="{{ old('nama') }}" required>
        </div>
        <div>
            <label class="label" for="alamat">Alamat</label>
            <input class="input" id="alamat" name="alamat" value="{{ old('alamat') }}" required>
        </div>
        <div>
            <label class="label" for="no_hp">Nomor HP</label>
            <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label" for="password">Password</label>
                <input class="input" id="password" type="password" name="password" required>
            </div>
            <div>
                <label class="label" for="password_confirmation">Ulangi password</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
        </div>
        <button class="btn-primary w-full">Daftar</button>
    </form>
    <p class="mt-4 text-center text-sm text-slate-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline">Masuk</a>
    </p>
</x-layouts.guest>
