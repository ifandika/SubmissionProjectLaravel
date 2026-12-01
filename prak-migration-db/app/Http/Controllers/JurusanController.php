<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:jurusans,code',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|string|max:20',
            'akreditasi' => 'required|string',
            'keterangan' => 'required|string',
        ]);
        Jurusan::create([
            'code' => $request->code,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.show', compact('jurusan'));
    }

    /**
     * Fungsi untuk edit data
     * @param mixed $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    /**
     * Fungsi untuk update
     * @param Request $request
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $request->validate([
            'code' => 'required|string|max:20|unique:jurusans,code,'.$id,
            'nama' => 'required|string|max:200',
            'jenjang' => 'required|string|max:20',
            'akreditasi' => 'required|string',
            'keterangan' => 'required|string',
        ]);
        $jurusan->update([
            'code' => $request->code,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil diubah.');
    }
}