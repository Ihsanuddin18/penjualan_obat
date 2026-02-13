<form action="{{ route('penjualan.store') }}" method="POST">
    @csrf

    <label>Pilih Obat</label>
    <select name="KdObat" required>
        <option value="">-- pilih obat --</option>
        @foreach($obat as $o)
            <option value="{{ $o->KdObat }}">
                {{ $o->NmObat }} (stok: {{ $o->Stok }})
            </option>
        @endforeach
    </select>

    <label>Jumlah</label>
    <input type="number" name="Jumlah" required>

    <button type="submit">Simpan Penjualan</button>
</form>
