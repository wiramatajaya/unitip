<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembayaran;
use App\Enums\StatusTransaksi;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return $user->isAdmin() ? $this->admin($request) : $this->pelanggan($user);
    }

    private function admin(Request $request): View
    {
        $rentang = in_array((int) $request->query('rentang'), [7, 14, 30], true) ? (int) $request->query('rentang') : 14;
        $hari = collect(range($rentang - 1, 0))->map(fn (int $i) => now()->subDays($i)->startOfDay());

        $pendapatanHarian = Pembayaran::lunas()
            ->where('waktu_bayar', '>=', $hari->first())
            ->get(['jumlah', 'waktu_bayar'])
            ->groupBy(fn (Pembayaran $p) => $p->waktu_bayar->toDateString())
            ->map(fn ($grup) => (float) $grup->sum('jumlah'));

        $statusTransaksi = Transaksi::query()
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $bulanIni = Pembayaran::lunas()->where('waktu_bayar', '>=', now()->startOfMonth())->sum('jumlah');
        $bulanLalu = Pembayaran::lunas()
            ->whereBetween('waktu_bayar', [now()->subMonthNoOverflow()->startOfMonth(), now()->startOfMonth()])
            ->sum('jumlah');

        return view('admin.dashboard', [
            'menungguVerifikasi' => User::where('role', 'pelanggan')->where('status_verifikasi', 'menunggu')->count(),
            'pembayaranPending' => Pembayaran::where('status', StatusPembayaran::Pending)->count(),
            'menungguBarang' => Transaksi::where('status', StatusTransaksi::MenungguBarang)->count(),
            'disimpan' => Transaksi::where('status', StatusTransaksi::Disimpan)->count(),
            'pendapatanBulanIni' => (float) $bulanIni,
            'pendapatanBulanLalu' => (float) $bulanLalu,
            'totalPelanggan' => User::where('role', 'pelanggan')->count(),
            'rentang' => $rentang,
            'pendapatanRentang' => (float) $pendapatanHarian->sum(),
            'barangDiGudang' => \App\Models\Barang::statusTitipan([StatusTransaksi::Disimpan])->count(),
            'grafikPendapatan' => [
                'label' => $hari->map(fn (Carbon $d) => $d->translatedFormat('d M'))->values(),
                'data' => $hari->map(fn (Carbon $d) => $pendapatanHarian[$d->toDateString()] ?? 0)->values(),
            ],
            'grafikStatus' => collect(StatusTransaksi::cases())->mapWithKeys(fn (StatusTransaksi $s) => [
                $s->value => ['label' => $s->label(), 'jumlah' => (int) ($statusTransaksi[$s->value] ?? 0)],
            ]),
            'pembayaranTerbaru' => Pembayaran::with('transaksi.pelanggan')
                ->where('status', StatusPembayaran::Pending)
                ->latest('waktu_bayar')
                ->take(5)
                ->get(),
            'terlambat' => Transaksi::with('pelanggan')
                ->where('status', StatusTransaksi::Disimpan)
                ->whereDate('tgl_rencana_ambil', '<', now()->toDateString())
                ->orderBy('tgl_rencana_ambil')
                ->take(5)
                ->get(),
            'aktivitas' => Transaksi::with('pelanggan')->latest('updated_at')->take(6)->get(),
        ]);
    }

    private function pelanggan(User $user): View
    {
        return view('dashboard', [
            'transaksiAktif' => $user->transaksi()->aktif()->with('detail.barang', 'pembayaran')->latest()->get(),
            'jumlahBarang' => $user->barang()->count(),
            'jumlahSelesai' => $user->transaksi()->where('status', StatusTransaksi::Selesai)->count(),
            'totalPengeluaran' => (float) Pembayaran::lunas()
                ->whereHas('transaksi', fn ($q) => $q->where('user_id', $user->id_user))
                ->sum('jumlah'),
        ]);
    }
}
