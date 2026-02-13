<h2>Detail Obat</h2>

<p>Nama: {{ $obat->NmObat }}</p>
<p>Jenis: {{ $obat->Jenis }}</p>
<p>Satuan: {{ $obat->Satuan }}</p>
<p>Harga Jual: {{ $obat->HargaJual }}</p>
<p>Stok: {{ $obat->Stok }}</p>

<a href="{{ route('dashboard') }}">Kembali</a>