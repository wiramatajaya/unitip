<x-layouts.guest title="Daftar" judul="Buat akun UniTip" sub="Gratis. Setelah daftar, unggah KTM/KTP untuk verifikasi.">
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="nama">Nama lengkap</label>
                <input class="input" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama sesuai KTM" required>
                @error('nama')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="username">Username</label>
                <input class="input" id="username" name="username" value="{{ old('username') }}" placeholder="tanpa spasi" required>
                @error('username')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="label" for="alamat">Alamat kos</label>
            <div class="relative">
                <x-icon name="map-pin" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                <input class="input pl-10" id="alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. ..." required>
            </div>
            @error('alamat')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="no_hp">Nomor WhatsApp</label>
            <div class="relative">
                <x-icon name="phone" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                <input class="input pl-10" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
            </div>
            @error('no_hp')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="label" for="password">Password</label>
                <input class="input" id="password" type="password" name="password" placeholder="Min. 8 karakter" required>
                @error('password')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password_confirmation">Ulangi password</label>
                <input class="input" id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
        </div>
        <button class="btn-primary w-full py-3">Daftar sekarang <x-icon name="arrow-right" class="size-4" /></button>
    </form>
    <p class="mt-8 text-center text-sm text-slate-500">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:underline">Masuk</a>
    </p>
</x-layouts.guest>
