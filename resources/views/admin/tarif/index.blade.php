<x-layouts.app title="Tarif">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Tarif</h1>
        <a href="{{ route('admin.tarif.create') }}" class="btn-primary">Tambah tarif</a>
    </div>

    <div class="card overflow-x-auto p-0">
        <table class="table">
            <thead><tr><th>Ukuran</th><th>Maks. berat</th><th>Harga per hari</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($tarif as $t)
                    <tr>
                        <td>{{ ucfirst($t->ukuran) }}</td>
                        <td>{{ $t->maks_berat }} kg</td>
                        <td><x-rupiah :value="$t->harga_per_hari" /></td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.tarif.edit', $t) }}" class="btn-secondary px-3 py-1">Ubah</a>
                                <form method="POST" action="{{ route('admin.tarif.destroy', $t) }}" onsubmit="return confirm('Hapus tarif ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn-danger px-3 py-1">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-6 text-center text-slate-500">Belum ada tarif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
