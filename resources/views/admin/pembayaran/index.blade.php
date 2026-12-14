<x-layouts.app title="Pembayaran">
    <x-page-header judul="Pembayaran" sub="Cocokkan bukti bayar dengan mutasi rekening sebelum konfirmasi." />

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach (['PENDING' => ['Menunggu', 'clock'], 'LUNAS' => ['Lunas', 'check-circle'], 'GAGAL' => ['Ditolak', 'x-circle'], 'semua' => ['Semua', 'filter']] as $nilai => [$label, $ikon])
            <a href="{{ route('admin.pembayaran.index', ['status' => $nilai]) }}" class="{{ $status === $nilai ? 'chip-active' : 'chip-idle' }}">
                <x-icon :name="$ikon" class="size-3.5" /> {{ $label }}
            </a>
        @endforeach
    </div>

    <div x-data="{ bukti: null, info: '' }">
        @if ($pembayaran->isEmpty())
            <x-empty icon="wallet" judul="Tidak ada pembayaran" teks="Belum ada pembayaran dengan status ini." />
        @else
            <div class="card overflow-hidden p-0">
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead><tr><th>Pelanggan</th><th>Jenis</th><th>Jumlah</th><th>Bukti</th><th>Waktu</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($pembayaran as $p)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <x-avatar :nama="$p->transaksi->pelanggan->nama" />
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $p->transaksi->pelanggan->nama }}</p>
                                                <a href="{{ route('admin.transaksi.show', $p->transaksi) }}" class="text-xs font-semibold text-brand-600 hover:underline">Titipan #{{ $p->id_transaksi }}</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="font-semibold text-slate-700 capitalize">{{ $p->jenis }}</p>
                                        <p class="text-xs text-slate-500 uppercase">{{ $p->metode }}</p>
                                    </td>
                                    <td class="font-bold text-slate-900"><x-rupiah :value="$p->jumlah" /></td>
                                    <td>
                                        <button type="button" @click="bukti = '{{ route('pembayaran.bukti', $p) }}'; info = @js($p->transaksi->pelanggan->nama.' · Rp '.number_format($p->jumlah, 0, ',', '.'))"
                                                class="group relative block size-12 overflow-hidden rounded-lg ring-1 ring-slate-200">
                                            <img src="{{ route('pembayaran.bukti', $p) }}" class="size-full object-cover" alt="" loading="lazy">
                                            <span class="absolute inset-0 grid place-items-center bg-slate-900/50 text-white opacity-0 transition group-hover:opacity-100"><x-icon name="eye" class="size-4" /></span>
                                        </button>
                                    </td>
                                    <td class="text-slate-600">
                                        <p>{{ $p->waktu_bayar?->translatedFormat('d M Y') }}</p>
                                        <p class="text-xs text-slate-400">{{ $p->waktu_bayar?->format('H:i') }}</p>
                                    </td>
                                    <td><x-status-badge :status="$p->status" /></td>
                                    <td>
                                        @if ($p->status->value === 'PENDING')
                                            <div class="flex justify-end gap-2">
                                                <form method="POST" action="{{ route('admin.pembayaran.tolak', $p) }}" onsubmit="return confirm('Tolak pembayaran ini?')">
                                                    @csrf
                                                    <button class="btn-secondary btn-sm text-rose-600 hover:bg-rose-50" title="Tolak"><x-icon name="x" class="size-3.5" /></button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $p) }}">
                                                    @csrf
                                                    <button class="btn-success btn-sm"><x-icon name="check" class="size-3.5" /> Konfirmasi</button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">{{ $pembayaran->links() }}</div>
        @endif

        <div x-show="bukti" x-cloak x-transition.opacity @keydown.escape.window="bukti = null" @click="bukti = null"
             class="fixed inset-0 z-[70] grid place-items-center bg-slate-950/80 p-6 backdrop-blur-sm">
            <div @click.stop class="w-full max-w-md">
                <div class="mb-3 flex items-center justify-between text-white">
                    <p class="font-bold" x-text="info"></p>
                    <button @click="bukti = null" class="grid size-9 place-items-center rounded-full bg-white/10 hover:bg-white/20"><x-icon name="x" class="size-5" /></button>
                </div>
                <img :src="bukti" class="max-h-[80vh] w-full rounded-2xl bg-white object-contain shadow-2xl" alt="">
            </div>
        </div>
    </div>
</x-layouts.app>
