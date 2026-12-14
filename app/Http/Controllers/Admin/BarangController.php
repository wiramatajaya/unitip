<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTransaksi;
use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    /** Status titipan terakhir untuk tiap tab. */
    private const TAB = [
        'gudang' => [StatusTransaksi::Disimpan],
        'masuk' => [StatusTransaksi::MenungguPembayaran, StatusTransaksi::MenungguBarang],
        'diambil' => [StatusTransaksi::Selesai],
    ];

    public function index(Request $request): View
    {
        $tab = array_key_exists($request->query('tab'), self::TAB) || $request->query('tab') === 'semua'
            ? $request->query('tab')
            : 'gudang';
        $cari = trim((string) $request->query('cari'));

        $barang = Barang::with(['pemilik', 'titipanTerakhir.transaksi', 'titipanTerakhir.tarif'])
            ->when($tab !== 'semua', fn ($q) => $q->statusTitipan(self::TAB[$tab]))
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('nama_barang', 'like', "%{$cari}%")
                ->orWhereHas('pemilik', fn ($q) => $q
                    ->where('nama', 'like', "%{$cari}%")
                    ->orWhere('username', 'like', "%{$cari}%"))))
            ->latest('id_barang')
            ->paginate(12)
            ->withQueryString();

        $diGudang = Barang::statusTitipan(self::TAB['gudang']);

        return view('admin.barang.index', [
            'barang' => $barang,
            'tab' => $tab,
            'cari' => $cari,
            'jumlah' => [
                'gudang' => (clone $diGudang)->count(),
                'masuk' => Barang::statusTitipan(self::TAB['masuk'])->count(),
                'diambil' => Barang::statusTitipan(self::TAB['diambil'])->count(),
                'semua' => Barang::count(),
            ],
            'beratGudang' => (float) (clone $diGudang)->sum('berat'),
            'terlambat' => Transaksi::where('status', StatusTransaksi::Disimpan)
                ->whereDate('tgl_rencana_ambil', '<', today())
                ->count(),
        ]);
    }

    public function show(Barang $barang): View
    {
        $barang->load([
            'pemilik',
            'detailTransaksi' => fn ($q) => $q->latest('id_detail'),
            'detailTransaksi.transaksi.petugas',
            'detailTransaksi.tarif',
        ]);

        return view('admin.barang.show', [
            'barang' => $barang,
            'aktif' => $barang->detailTransaksi->first(fn ($d) => ! in_array($d->transaksi->status, [StatusTransaksi::Selesai, StatusTransaksi::Dibatalkan], true)),
        ]);
    }
}
