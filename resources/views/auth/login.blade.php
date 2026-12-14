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

    @if (app()->environment('local'))
        <div class="mt-8 rounded-2xl border border-dashed border-brand-200 bg-brand-50/50 p-4 text-sm">
            <p class="mb-2 flex items-center gap-2 font-bold text-brand-800"><x-icon name="sparkles" class="size-4" /> Akun demo</p>
            <div class="grid grid-cols-2 gap-2 text-xs">
                @foreach (['admin' => 'Admin', 'pelanggan' => 'Pelanggan'] as $u => $role)
                    <button type="button" class="rounded-xl bg-white p-2.5 text-left ring-1 ring-brand-100 transition hover:ring-brand-300"
                            onclick="document.getElementById('username').value='{{ $u }}';document.getElementById('password').value='password'">
                        <span class="block font-bold text-slate-900">{{ $role }}</span>
                        <span class="text-slate-500">{{ $u }} / password</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <p class="mt-8 text-center text-sm text-slate-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-brand-600 hover:underline">Daftar gratis</a>
    </p>
</x-layouts.guest>
