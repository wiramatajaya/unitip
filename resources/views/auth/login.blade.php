<x-layouts.guest title="Masuk">
    <h2 class="mb-4 text-xl font-semibold">Masuk</h2>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label" for="username">Username</label>
            <input class="input" id="username" name="username" value="{{ old('username') }}" required autofocus>
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input class="input" id="password" type="password" name="password" required>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300"> Ingat saya
        </label>
        <button class="btn-primary w-full">Masuk</button>
    </form>
    <p class="mt-4 text-center text-sm text-slate-500">
        Belum punya akun? <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:underline">Daftar</a>
    </p>
</x-layouts.guest>
