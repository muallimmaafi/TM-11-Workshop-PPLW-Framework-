<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use Illuminate\Http\Request;

class TokoController extends Controller
{

    public function kunjungan()
    {
        return view('kunjungan_toko.index');
    }

    public function getToko($barcode)
    {
        $toko = Toko::where('barcode', $barcode)->first();

        return response()->json($toko);
    }

    public function index()
    {
        $toko = Toko::all();

        return view('toko.index', compact('toko'));
    }
    
    public function create()
    {
        return view('toko.create');
    }

    public function store(Request $request)
    {
        Toko::create([
            'barcode' => $request->barcode,
            'nama_toko' => $request->nama_toko,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'accuracy' => $request->accuracy
        ]);

        return redirect()->route('toko.index');
    }
}
