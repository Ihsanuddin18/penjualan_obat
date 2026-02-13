<h2>Data Obat</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Cari Obat...">
    <button type="submit">Cari</button>
</form>

@if(auth()->user()->role == 'admin')
    <a href="{{ route('penjualan.create') }}">Tambah Penjualan</a>
    <a href="{{ route('laporan') }}">Laporan</a>
@endif

<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit">Logout</button>
</form>

<table border="1" width="100%">
<tr>
    <th>Kode</th>
    <th>Nama</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Detail</th>
</tr>

@foreach($obat as $o)
<tr>
    <td>{{ $o->KdObat }}</td>
    <td>{{ $o->NmObat }}</td>
    <td>{{ $o->HargaJual }}</td>
    <td>{{ $o->Stok }}</td>
    <td>
        <a href="{{ route('obat.show', $o->KdObat) }}">Detail</a>
    </td>
</tr>
@endforeach
</table>
