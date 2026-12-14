<div>
    <label class="label">Metode pembayaran</label>
    <select class="input" name="metode" required>
        @foreach ($metodePembayaran as $m)
            <option value="{{ $m }}">{{ strtoupper($m) }}</option>
        @endforeach
    </select>
</div>
<div>
    <label class="label">Bukti bayar (gambar, maks. 2 MB)</label>
    <input class="input" type="file" name="bukti_bayar" accept="image/*" required>
</div>
