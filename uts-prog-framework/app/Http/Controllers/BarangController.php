<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }
    
    public function create()
    {
        return view('barang.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string',
            'nama_barang' => 'required|string',
            'kategori_barang' => 'required|string',
            'status' => 'required|string',
        ]);
        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori_barang' => $request->kategori_barang,
            'status' => $request->status,
        ]);
        return redirect()->route('barang.index')->with('success', 'Data Barang berhasil ditambahkan.');
    }
}
