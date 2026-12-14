<x-layouts.guest title="Masuk" judul="Selamat datang kembali 👋" sub="Masuk untuk memantau dan mengelola titipanmu.">
    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ lihat: false }">
        @csrf
        <div>
            <label class="label" for="username">Username</label>
            <div class="relative">
                <x-icon name="user" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                <input class="input pl-10" id="username" name="username" value="{{ old('username') }}" placeholder="username kamu" required autofocus>
            </div>
            @error('username')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <div class="relative">
                <x-icon name="lock" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                <input class="input px-10" id="password" :type="lihat ? 'text' : 'password'" type="password" name="password" placeholder="••••••••" required>
                <button type="button" @click="lihat = !lihat" class="absolute top-1/2 right-3 -translate-y-1/2 text-slate-400 hover:text-slate-600"><x-icon name="eye" class="size-4" /></button>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500"> Ingat saya
        </label>
        <button class="btn-primary w-full py-3">Masuk <x-icon name="arrow-right" class="size-4" /></button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:underline">Daftar gratis</a>
    </p>
</x-layouts.guest>
