<?php

namespace App\Http\Controllers\Pelanggan;

use App\Enums\StatusTransaksi;
use App\Http\Controllers\Controller;
use App\Models\Tarif;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function __construct(private TransaksiService $service) {}

    public function index(Request $request): View
    {
        $filter = in_array($request->query('status'), ['aktif', 'selesai', 'dibatalkan'], true) ? $request->query('status') : null;

        return view('transaksi.index', [
            'transaksi' => $request->user()->transaksi()->with('detail.barang')
                ->when($filter === 'aktif', fn ($q) => $q->aktif())
                ->when($filter === 'selesai', fn ($q) => $q->where('status', StatusTransaksi::Selesai))
                ->when($filter === 'dibatalkan', fn ($q) => $q->where('status', StatusTransaksi::Dibatalkan))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filter' => $filter,
        ]);
    }

    public function create(Request $request): View
    {
        $barang = $request->user()->barang()->latest()->get()
            ->reject(fn ($b) => $b->sedangDititipkan());

        return view('transaksi.create', [
            'barang' => $barang,
            'tarif' => Tarif::orderBy('maks_berat')->get(['id_tarif', 'ukuran', 'maks_berat', 'harga_per_hari']),
            'ongkosJemput' => config('unitip.ongkos_jemput_per_km'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'barang' => ['required', 'array', 'min:1'],
            'barang.*' => ['integer'],
            'metode_serah' => ['required', 'in:antar,jemput'],
            'jarak' => ['required_if:metode_serah,jemput', 'nullable', 'numeric', 'min:0', 'max:100'],
            'tgl_rencana_ambil' => ['required', 'date', 'after:today'],
        ]);

        $barang = $request->user()->barang()->whereIn('id_barang', $data['barang'])->get();

        $transaksi = $this->service->ajukan(
            $request->user(),
            $barang,
            $data['metode_serah'],
            isset($data['jarak']) ? (float) $data['jarak'] : null,
            Carbon::parse($data['tgl_rencana_ambil']),
        );

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Titipan berhasil diajukan. Silakan lakukan pembayaran.');
    }

    public function show(Request $request, Transaksi $transaksi): View
    {
        $this->pastikanPemilik($request, $transaksi);
        $transaksi->load('detail.barang', 'detail.tarif', 'pembayaran', 'petugas');

        return view('transaksi.show', [
            'transaksi' => $transaksi,
            'dendaBerjalan' => $this->service->hitungDenda($transaksi),
            'metodePembayaran' => config('unitip.metode_pembayaran'),
        ]);
    }

    public function batal(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $this->pastikanPemilik($request, $transaksi);
        $this->service->batalkan($transaksi);

        return back()->with('success', 'Titipan dibatalkan.');
    }

    public function perpanjang(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $this->pastikanPemilik($request, $transaksi);

        $data = $request->validate([
            'hari' => ['required', 'integer', 'min:1', 'max:90'],
            'metode' => ['required', 'in:'.implode(',', config('unitip.metode_pembayaran'))],
            'bukti_bayar' => ['required', 'image', 'max:2048'],
        ]);

        $this->service->perpanjang($transaksi, (int) $data['hari'], $data['metode'], $request->file('bukti_bayar'));

        return back()->with('success', 'Pengajuan perpanjangan terkirim. Tunggu konfirmasi admin.');
    }

    private function pastikanPemilik(Request $request, Transaksi $transaksi): void
    {
        abort_unless($transaksi->user_id === $request->user()->id_user, 403);
    }
}
