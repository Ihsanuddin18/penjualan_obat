<h2>APLIKASI PENJUALAN OBAT</h2>
<hr>

<p>No Nota: {{ $penjualan->Nota }}</p>
<p>Tanggal: {{ $penjualan->TglNota }}</p>
<p>Pelanggan: {{ $penjualan->KdPelanggan }}</p>

<hr>

<table width="100%" border="1" cellspacing="0" cellpadding="5">
    <tr>
        <th>Kode</th>
        <th>Nama Obat</th>
        <th>Jumlah</th>
        <th>Harga Jual</th>
    </tr>

    @foreach($detail as $d)
    <tr>
        <td>{{ $d->KdObat }}</td>
        <td>{{ $d->NmObat }}</td>
        <td>{{ $d->Jumlah }}</td>
        <td>{{ $d->HargaJual }}</td>
    </tr>
    @endforeach
</table>

<hr>
<p>Terima kasih</p>
