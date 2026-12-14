@props(['title' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800" x-data="{ sidebar: false }">
    @php
        $user = auth()->user();
        $menu = $user->isAdmin()
            ? [
                'Ringkasan' => [
                    ['dashboard', 'Dashboard', 'home', 'dashboard'],
                ],
                'Operasional' => [
                    ['admin.pengambilan', 'Pengambilan', 'scan', 'admin.pengambilan*'],
                    ['admin.transaksi.index', 'Transaksi', 'receipt', 'admin.transaksi.*'],
                    ['admin.pembayaran.index', 'Pembayaran', 'wallet', 'admin.pembayaran.*'],
                    ['admin.verifikasi.index', 'Verifikasi', 'shield-check', 'admin.verifikasi.*'],
                ],
                'Pengaturan' => [
                    ['admin.tarif.index', 'Tarif', 'tag', 'admin.tarif.*'],
                    ['profil.edit', 'Profil', 'user', 'profil.*'],
                ],
            ]
            : [
                'Menu' => [
                    ['dashboard', 'Dashboard', 'home', 'dashboard'],
                    ['transaksi.index', 'Titipan Saya', 'receipt', 'transaksi.*'],
                    ['barang.index', 'Barang Saya', 'box', 'barang.*'],
                ],
                'Akun' => [
                    ['profil.edit', 'Profil & Verifikasi', 'user', 'profil.*'],
                ],
            ];
        $badge = $user->isAdmin()
            ? [
                'admin.pembayaran.index' => \App\Models\Pembayaran::where('status', 'PENDING')->count(),
                'admin.verifikasi.index' => \App\Models\User::where('status_verifikasi', 'menunggu')->count(),
            ]
            : [];
    @endphp

    {{-- overlay mobile --}}
    <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col overflow-hidden bg-slate-950 text-slate-300 transition-transform duration-300 lg:translate-x-0">
        <div class="pointer-events-none absolute -top-24 -left-24 size-72 rounded-full bg-brand-600/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 size-60 rounded-full bg-pink-500/10 blur-3xl"></div>

        <div class="relative flex h-20 items-center justify-between px-6">
            <x-logo light />
            <button @click="sidebar = false" class="text-slate-400 lg:hidden"><x-icon name="x" /></button>
        </div>

        <nav class="relative flex-1 space-y-7 overflow-y-auto px-4 py-4">
            @foreach ($menu as $grup => $items)
                <div>
                    <p class="mb-2 px-3 text-[11px] font-bold tracking-widest text-slate-500 uppercase">{{ $grup }}</p>
                    <div class="space-y-1">
                        @foreach ($items as [$route, $label, $icon, $pola])
                            @php $aktif = request()->routeIs($pola); @endphp
                            <a href="{{ route($route) }}" @class([
                                'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                                'bg-white/10 text-white shadow-inner' => $aktif,
                                'text-slate-400 hover:bg-white/5 hover:text-white' => ! $aktif,
                            ])>
                                @if ($aktif)
                                    <span class="absolute top-2 bottom-2 -left-4 w-1 rounded-r-full bg-brand-400"></span>
                                @endif
                                <x-icon :name="$icon" :class="$aktif ? 'size-5 text-brand-300' : 'size-5'" />
                                <span class="flex-1">{{ $label }}</span>
                                @if (($badge[$route] ?? 0) > 0)
                                    <span class="grid h-5 min-w-5 place-items-center rounded-full bg-amber-400 px-1.5 text-[11px] font-bold text-slate-900">{{ $badge[$route] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        @unless ($user->isAdmin())
            <div class="relative m-4 overflow-hidden rounded-2xl bg-brand-gradient p-5 text-white">
                <div class="absolute -top-6 -right-6 size-24 rounded-full bg-white/10"></div>
                <x-icon name="sparkles" class="mb-3 size-6 text-amber-300" />
                <p class="text-sm font-bold">Mau mudik atau KKN?</p>
                <p class="mt-1 text-xs text-brand-100">Titipkan barang kosmu, kami jaga sampai kamu kembali.</p>
                <a href="{{ route('transaksi.create') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-1.5 text-xs font-bold text-brand-700 transition hover:bg-brand-50">
                    Titip sekarang <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </div>
        @endunless

        <div class="relative border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <x-avatar :nama="$user->nama" />
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->nama }}</p>
                    <p class="truncate text-xs text-slate-500">{{ '@'.$user->username }} · {{ ucfirst($user->role) }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button title="Keluar" class="grid size-9 place-items-center rounded-lg text-slate-400 transition hover:bg-white/10 hover:text-white">
                        <x-icon name="logout" class="size-5" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-slate-200/70 bg-white/80 px-4 backdrop-blur-xl sm:px-8">
            <button @click="sidebar = true" class="btn-ghost -ml-2 px-2 lg:hidden"><x-icon name="menu" /></button>
            <div class="hidden text-sm text-slate-500 sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <div class="ml-auto flex items-center gap-2">
                @if ($user->isAdmin())
                    <a href="{{ route('admin.pengambilan') }}" class="btn-primary btn-sm hidden sm:inline-flex"><x-icon name="scan" class="size-4" /> Scan pengambilan</a>
                @else
                    <a href="{{ route('transaksi.create') }}" class="btn-primary btn-sm hidden sm:inline-flex"><x-icon name="plus" class="size-4" /> Titip barang</a>
                @endif
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 rounded-full p-1 pr-2 transition hover:bg-slate-100">
                        <x-avatar :nama="$user->nama" size="size-8 text-xs" />
                        <x-icon name="chevron-down" class="size-4 text-slate-400" />
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right
                         class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xl shadow-slate-900/10">
                        <div class="px-3 py-2.5">
                            <p class="text-sm font-semibold text-slate-900">{{ $user->nama }}</p>
                            <p class="text-xs text-slate-500">{{ '@'.$user->username }}</p>
                        </div>
                        <div class="my-1 h-px bg-slate-100"></div>
                        <a href="{{ route('profil.edit') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50"><x-icon name="user" class="size-4" /> Profil</a>
                        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-slate-700 hover:bg-slate-50"><x-icon name="home" class="size-4" /> Halaman depan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm text-rose-600 hover:bg-rose-50"><x-icon name="logout" class="size-4" /> Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:py-10">
            <x-flash />
            <div class="animate-fade-up">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
