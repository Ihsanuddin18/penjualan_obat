<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
class ObatController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->search;

        $obat = Obat::when($keyword, function ($query) use ($keyword) {
            return $query->where('NmObat', 'like', "%$keyword%");
        })->get();

        return view('obat.index', compact('obat'));
    }

    public function show($id)
    {
        $obat = Obat::findOrFail($id);
        return view('obat.show', compact('obat'));
    }
}