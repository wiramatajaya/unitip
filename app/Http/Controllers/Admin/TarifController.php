<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TarifController extends Controller
{
    public function index(): View
    {
        return view('admin.tarif.index', [
            'tarif' => Tarif::orderBy('ukuran')->orderBy('maks_berat')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tarif.form', ['tarif' => new Tarif]);
    }

    public function store(Request $request): RedirectResponse
    {
        Tarif::create($this->validasi($request));

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif ditambahkan.');
    }

    public function edit(Tarif $tarif): View
    {
        return view('admin.tarif.form', ['tarif' => $tarif]);
    }

    public function update(Request $request, Tarif $tarif): RedirectResponse
    {
        $tarif->update($this->validasi($request));

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif diperbarui.');
    }

    public function destroy(Tarif $tarif): RedirectResponse
    {
        if ($tarif->detailTransaksi()->exists()) {
            return back()->with('error', 'Tarif yang sudah dipakai transaksi tidak dapat dihapus.');
        }

        $tarif->delete();

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'ukuran' => ['required', 'string', 'alpha_dash', 'max:50'],
            'maks_berat' => ['required', 'numeric', 'min:0.1'],
            'harga_per_hari' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
