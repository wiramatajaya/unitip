<x-layouts.app title="Verifikasi Pelanggan">
    @php
        $menunggu = $pelanggan->getCollection()->where('status_verifikasi', 'menunggu');
        $lainnya = $pelanggan->getCollection()->where('status_verifikasi', '!=', 'menunggu');
    @endphp

    <x-page-header judul="Verifikasi pelanggan" sub="Periksa foto KTM/KTP sebelum pelanggan dapat menitip barang." />

    <div x-data="{ foto: null, nama: '' }">
        @if ($menunggu->isNotEmpty())
            <h2 class="mb-4 flex items-center gap-2 text-sm font-bold tracking-wider text-slate-500 uppercase">
                <span class="size-2 animate-pulse rounded-full bg-amber-500"></span> Perlu ditinjau ({{ $menunggu->count() }})
            </h2>
            <div class="mb-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($menunggu as $p)
                    <div class="card overflow-hidden p-0">
                        <button type="button" @click="foto = '{{ route('admin.verifikasi.foto', $p) }}'; nama = @js($p->nama)"
                                class="group relative block aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            <img src="{{ route('admin.verifikasi.foto', $p) }}" alt="Identitas {{ $p->nama }}" class="size-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute inset-0 grid place-items-center bg-slate-900/0 opacity-0 transition group-hover:bg-slate-900/40 group-hover:opacity-100">
                                <span class="flex items-center gap-2 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-slate-900"><x-icon name="eye" class="size-4" /> Perbesar</span>
                            </span>
                        </button>
                        <div class="p-5">
                            <div class="flex items-center gap-3">
                                <x-avatar :nama="$p->nama" />
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-slate-900">{{ $p->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ '@'.$p->username }} · daftar {{ $p->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="mt-4 space-y-1.5 text-sm text-slate-600">
                                <p class="flex items-center gap-2"><x-icon name="map-pin" class="size-4 text-slate-400" /> {{ $p->alamat }}</p>
                                <p class="flex items-center gap-2"><x-icon name="phone" class="size-4 text-slate-400" /> {{ $p->no_hp }}</p>
                            </div>
                            <div class="mt-5 grid grid-cols-2 gap-2">
                                <form method="POST" action="{{ route('admin.verifikasi.update', $p) }}" onsubmit="return confirm('Tolak verifikasi {{ $p->nama }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="disetujui" value="0">
                                    <button class="btn-secondary w-full text-rose-600 hover:border-rose-200 hover:bg-rose-50"><x-icon name="x" class="size-4" /> Tolak</button>
                                </form>
                                <form method="POST" action="{{ route('admin.verifikasi.update', $p) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="disetujui" value="1">
                                    <button class="btn-success w-full"><x-icon name="check" class="size-4" /> Setujui</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty icon="shield-check" judul="Tidak ada antrean verifikasi" teks="Semua pelanggan yang mengunggah identitas sudah ditinjau." class="mb-10" />
        @endif

        <h2 class="mb-4 text-sm font-bold tracking-wider text-slate-500 uppercase">Semua pelanggan</h2>
        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Identitas</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($lainnya as $p)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-avatar :nama="$p->nama" />
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $p->nama }}</p>
                                            <p class="text-xs text-slate-500">{{ '@'.$p->username }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-slate-600">
                                    <p>{{ $p->no_hp }}</p>
                                    <p class="max-w-xs truncate text-xs text-slate-400">{{ $p->alamat }}</p>
                                </td>
                                <td>
                                    @if ($p->foto_identitas)
                                        <button type="button" @click="foto = '{{ route('admin.verifikasi.foto', $p) }}'; nama = @js($p->nama)" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-600 hover:underline">
                                            <x-icon name="id-card" class="size-4" /> Lihat
                                        </button>
                                    @else
                                        <span class="text-sm text-slate-400">Belum ada</span>
                                    @endif
                                </td>
                                <td><x-status-badge :status="$p->status_verifikasi" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-10 text-center text-slate-500">Belum ada pelanggan lain.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $pelanggan->links() }}</div>

        {{-- lightbox --}}
        <div x-show="foto" x-cloak x-transition.opacity @keydown.escape.window="foto = null" @click="foto = null"
             class="fixed inset-0 z-[70] grid place-items-center bg-slate-950/80 p-6 backdrop-blur-sm">
            <div @click.stop class="w-full max-w-3xl">
                <div class="mb-3 flex items-center justify-between text-white">
                    <p class="font-bold" x-text="'Identitas · ' + nama"></p>
                    <button @click="foto = null" class="grid size-9 place-items-center rounded-full bg-white/10 hover:bg-white/20"><x-icon name="x" class="size-5" /></button>
                </div>
                <img :src="foto" class="w-full rounded-2xl bg-white shadow-2xl" alt="">
            </div>
        </div>
    </div>
</x-layouts.app>
