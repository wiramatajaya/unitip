<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Tarif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        return view('barang.index', [
            'barang' => $request->user()->barang()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('barang.form', ['barang' => new Barang, 'ukuran' => $this->ukuran()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['user_id'] = $request->user()->id_user;

        if ($request->hasFile('gambar_barang')) {
            $data['gambar_barang'] = $request->file('gambar_barang')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Request $request, Barang $barang): View
    {
        $this->pastikanPemilik($request, $barang);

        return view('barang.form', ['barang' => $barang, 'ukuran' => $this->ukuran()]);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $this->pastikanPemilik($request, $barang);

        if ($barang->sedangDititipkan()) {
            return back()->with('error', 'Barang yang sedang dititipkan tidak dapat diubah.');
        }

        $data = $this->validasi($request);

        if ($request->hasFile('gambar_barang')) {
            if ($barang->gambar_barang) {
                Storage::disk('public')->delete($barang->gambar_barang);
            }
            $data['gambar_barang'] = $request->file('gambar_barang')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Request $request, Barang $barang): RedirectResponse
    {
        $this->pastikanPemilik($request, $barang);

        if ($barang->detailTransaksi()->exists()) {
            return back()->with('error', 'Barang yang pernah dititipkan tidak dapat dihapus.');
        }

        if ($barang->gambar_barang) {
            Storage::disk('public')->delete($barang->gambar_barang);
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'berat' => ['required', 'numeric', 'min:0.1', 'max:1000'],
            'ukuran' => ['required', 'string', 'in:'.implode(',', $this->ukuran())],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar_barang' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function ukuran(): array
    {
        return Tarif::query()->distinct()->orderBy('ukuran')->pluck('ukuran')->all();
    }

    private function pastikanPemilik(Request $request, Barang $barang): void
    {
        abort_unless($barang->user_id === $request->user()->id_user, 403);
    }
}
