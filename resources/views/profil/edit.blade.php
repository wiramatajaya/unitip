<x-layouts.app title="Profil">
    @php
        $status = $user->status_verifikasi;
        $langkah = ['belum_upload' => 0, 'menunggu' => 1, 'ditolak' => 1, 'disetujui' => 2][$status] ?? 0;
    @endphp

    <div class="relative mb-8 overflow-hidden rounded-3xl border border-slate-200 bg-white">
        <div class="h-32 bg-brand-gradient"><div class="h-full bg-grid opacity-20 invert"></div></div>
        <div class="flex flex-wrap items-end gap-5 px-8 pb-6">
            <x-avatar :nama="$user->nama" size="-mt-12 size-24 text-3xl ring-4" />
            <div class="min-w-0 flex-1 pb-1">
                <h1 class="text-2xl font-extrabold text-slate-900">{{ $user->nama }}</h1>
                <p class="text-sm text-slate-500">{{ '@'.$user->username }} · bergabung {{ $user->created_at->translatedFormat('F Y') }}</p>
            </div>
            @unless ($user->isAdmin())
                <x-status-badge :status="$status" class="mb-1 text-sm" />
            @endunless
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="card lg:col-span-3">
            <h2 class="text-lg font-extrabold text-slate-900">Data diri</h2>
            <p class="mb-6 text-sm text-slate-500">Pastikan alamat dan nomor HP aktif untuk penjemputan.</p>
            <form method="POST" action="{{ route('profil.update') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label" for="nama">Nama lengkap</label>
                        <input class="input" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required>
                    </div>
                    <div>
                        <label class="label">Username</label>
                        <input class="input" value="{{ $user->username }}" disabled>
                    </div>
                </div>
                <div>
                    <label class="label" for="alamat">Alamat</label>
                    <input class="input" id="alamat" name="alamat" value="{{ old('alamat', $user->alamat) }}" required>
                </div>
                <div>
                    <label class="label" for="no_hp">Nomor HP</label>
                    <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required>
                </div>
                <div class="rounded-2xl bg-slate-50 p-5">
                    <p class="mb-4 flex items-center gap-2 text-sm font-bold text-slate-700"><x-icon name="lock" class="size-4" /> Ganti password <span class="font-normal text-slate-400">(opsional)</span></p>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <input class="input" type="password" name="password" placeholder="Password baru">
                        <input class="input" type="password" name="password_confirmation" placeholder="Ulangi password baru">
                    </div>
                </div>
                <button class="btn-primary"><x-icon name="check" class="size-4" /> Simpan perubahan</button>
            </form>
        </div>

        @unless ($user->isAdmin())
            <div class="card lg:col-span-2">
                <h2 class="text-lg font-extrabold text-slate-900">Verifikasi identitas</h2>
                <p class="mb-6 text-sm text-slate-500">Wajib sebelum mengajukan titipan.</p>

                <ol class="mb-6 space-y-4">
                    @foreach (['Unggah KTM / KTP', 'Ditinjau admin', 'Akun terverifikasi'] as $i => $teks)
                        <li class="flex items-center gap-3">
                            <span @class([
                                'grid size-8 place-items-center rounded-full text-xs font-bold',
                                'bg-emerald-500 text-white' => $i < $langkah || $langkah === 2,
                                'bg-brand-600 text-white ring-4 ring-brand-100' => $i === $langkah && $langkah < 2 && $status !== 'ditolak',
                                'bg-rose-500 text-white ring-4 ring-rose-100' => $i === $langkah && $status === 'ditolak',
                                'bg-slate-100 text-slate-400' => $i > $langkah,
                            ])>
                                @if ($i < $langkah || $langkah === 2) <x-icon name="check" class="size-4" /> @elseif ($status === 'ditolak' && $i === $langkah) <x-icon name="x" class="size-4" /> @else {{ $i + 1 }} @endif
                            </span>
                            <span @class(['text-sm font-semibold', 'text-slate-900' => $i <= $langkah, 'text-slate-400' => $i > $langkah])>
                                {{ $status === 'ditolak' && $i === 1 ? 'Ditolak, unggah ulang' : $teks }}
                            </span>
                        </li>
                    @endforeach
                </ol>

                @if ($status === 'disetujui')
                    <div class="flex items-center gap-3 rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-800">
                        <x-icon name="shield-check" class="size-8 text-emerald-500" />
                        Akunmu sudah terverifikasi. Kamu bisa mengajukan titipan kapan saja.
                    </div>
                @else
                    <form method="POST" action="{{ route('profil.identitas') }}" enctype="multipart/form-data" x-data="{ preview: null }">
                        @csrf
                        <label class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-6 text-center transition hover:border-brand-300 hover:bg-brand-50/40">
                            <template x-if="preview"><img :src="preview" class="mb-3 max-h-40 rounded-xl object-contain shadow"></template>
                            <template x-if="!preview">
                                <span class="mb-3 grid size-12 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-100 transition group-hover:scale-110"><x-icon name="upload" /></span>
                            </template>
                            <span class="text-sm font-bold text-slate-700">Klik untuk pilih foto</span>
                            <span class="text-xs text-slate-500">JPG/PNG, maksimal 2 MB</span>
                            <input type="file" name="foto_identitas" accept="image/*" class="sr-only" required
                                   @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                        </label>
                        <p class="mt-3 flex items-center gap-1.5 text-xs text-slate-500"><x-icon name="lock" class="size-3.5" /> Disimpan privat, hanya admin yang dapat melihat.</p>
                        <button class="btn-primary mt-4 w-full"><x-icon name="upload" class="size-4" /> {{ $status === 'belum_upload' ? 'Kirim untuk verifikasi' : 'Kirim ulang' }}</button>
                    </form>
                @endif
            </div>
        @endunless
    </div>
</x-layouts.app>
