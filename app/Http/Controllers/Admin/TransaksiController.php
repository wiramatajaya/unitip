<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusTransaksi;
use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Services\TransaksiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function __construct(private TransaksiService $service) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $cari = trim((string) $request->query('cari'));

        return view('admin.transaksi.index', [
            'transaksi' => Transaksi::with('pelanggan', 'detail.barang')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q
                    ->where('kode_qr', 'like', "%{$cari}%")
                    ->orWhere('id_transaksi', ltrim($cari, '#'))
                    ->orWhereHas('pelanggan', fn ($q) => $q->where('nama', 'like', "%{$cari}%"))))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
            'cari' => $cari,
            'daftarStatus' => StatusTransaksi::cases(),
        ]);
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load('pelanggan', 'petugas', 'detail.barang', 'detail.tarif', 'pembayaran');

        return view('admin.transaksi.show', [
            'transaksi' => $transaksi,
            'dendaBerjalan' => $this->service->hitungDenda($transaksi),
        ]);
    }

    public function terima(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $request->validate([
            'foto_kondisi' => ['nullable', 'array'],
            'foto_kondisi.*' => ['image', 'max:2048'],
        ]);

        $transaksi->load('detail');
        $fotoKondisi = collect($request->file('foto_kondisi', []))
            ->only($transaksi->detail->pluck('id_detail')->all())
            ->all();

        $this->service->terimaBarang($transaksi, $request->user(), $fotoKondisi);

        return back()->with('success', 'Barang diterima dan disimpan.');
    }

    public function pengambilan(): View
    {
        return view('admin.transaksi.pengambilan');
    }

    public function prosesPengambilan(Request $request): RedirectResponse
    {
        // Kode QR selalu huruf besar; terima juga ketikan huruf kecil atau berspasi.
        $request->merge(['kode_qr' => strtoupper(preg_replace('/\s+/', '', (string) $request->input('kode_qr')))]);

        $data = $request->validate([
            'kode_qr' => ['required', 'string', 'max:50', Rule::exists('transaksi', 'kode_qr')],
        ], ['kode_qr.exists' => 'Kode QR tidak ditemukan.']);

        $transaksi = $this->service->prosesPengambilan($data['kode_qr'], $request->user());

        return redirect()->route('admin.transaksi.show', $transaksi)
            ->with('success', 'Barang berhasil diambil. Transaksi selesai.');
    }
}
