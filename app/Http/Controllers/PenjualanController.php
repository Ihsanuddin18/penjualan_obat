<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Obat;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PenjualanController extends Controller
{
    public function create()
    {
        $obat = Obat::all();
        return view('penjualan.create', compact('obat'));
    }

    public function store(Request $request)
    {
        // VALIDASI FORM
        $request->validate([
            'KdObat' => 'required',
            'Jumlah' => 'required|numeric|min:1'
        ]);

        $nota = 'N' . time();

        Penjualan::create([
            'Nota' => $nota,
            'TglNota' => Carbon::now(),
            'KdPelanggan' => 'PL001',
            'Diskon' => 0
        ]);

        PenjualanDetail::create([
            'Nota' => $nota,
            'KdObat' => $request->KdObat,
            'Jumlah' => $request->Jumlah
        ]);

        // Kurangi stok
        $obat = Obat::find($request->KdObat);
        $obat->Stok -= $request->Jumlah;
        $obat->save();

        return redirect('/dashboard');
    }

    public function laporan()
    {
        $penjualan = Penjualan::orderBy('TglNota', 'desc')->get();

        return view('penjualan.laporan', compact('penjualan'));
    }

    public function exportPdf($nota)
    {
        $penjualan = Penjualan::where('Nota', $nota)->firstOrFail();

        $detail = PenjualanDetail::where('Nota', $nota)
            ->join('tabel_obat', 'penjualan_detail.KdObat', '=', 'tabel_obat.KdObat')
            ->select(
                'penjualan_detail.KdObat',
                'tabel_obat.NmObat',
                'penjualan_detail.Jumlah',
                'tabel_obat.HargaJual'
            )
            ->get();

        $pdf = Pdf::loadView('penjualan.struk', compact('penjualan', 'detail'));

        return $pdf->download('struk-'.$nota.'.pdf');
    }
}
