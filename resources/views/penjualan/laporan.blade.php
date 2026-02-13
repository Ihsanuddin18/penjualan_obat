<h2>Laporan Penjualan</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Nota</th>
        <th>Tanggal</th>
        <th>Pelanggan</th>
        <th>Aksi</th>
    </tr>

    @foreach($penjualan as $p)
    <tr>
        <td>{{ $p->Nota }}</td>
        <td>{{ $p->TglNota }}</td>
        <td>{{ $p->KdPelanggan }}</td>
        <td>
            <a href="/export-pdf/{{ $p->Nota }}">Cetak Struk</a>
        </td>
    </tr>
    @endforeach
</table>
