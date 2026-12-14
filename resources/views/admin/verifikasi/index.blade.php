<x-layouts.app title="Verifikasi Pelanggan">
    <h1 class="mb-6 text-2xl font-bold">Verifikasi Pelanggan</h1>

    <div class="card overflow-x-auto p-0">
        <table class="table">
            <thead><tr><th>Nama</th><th>Username</th><th>No. HP</th><th>Identitas</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($pelanggan as $p)
                    <tr>
                        <td>{{ $p->nama }}<div class="text-xs text-slate-500">{{ $p->alamat }}</div></td>
                        <td>{{ $p->username }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>
                            @if ($p->foto_identitas)
                                <a href="{{ route('admin.verifikasi.foto', $p) }}" target="_blank" class="text-indigo-600 hover:underline">Lihat foto</a>
                            @else
                                <span class="text-slate-400">Belum ada</span>
                            @endif
                        </td>
                        <td><x-status-badge :status="$p->status_verifikasi" /></td>
                        <td>
                            @if ($p->status_verifikasi === 'menunggu')
                                <div class="flex gap-2">
                                    @foreach ([1 => ['Setujui', 'btn-success'], 0 => ['Tolak', 'btn-danger']] as $nilai => [$label, $kelas])
                                        <form method="POST" action="{{ route('admin.verifikasi.update', $p) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="disetujui" value="{{ $nilai }}">
                                            <button class="{{ $kelas }} px-3 py-1">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-slate-500">Belum ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $pelanggan->links() }}</div>
</x-layouts.app>
