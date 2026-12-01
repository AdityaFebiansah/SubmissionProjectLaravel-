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
            'kode' => 'required|string|max:20|unique:jurusans,kode',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|string|max:20',
            'akreditasi' => 'required|string|max:20',
            'keterangan' => 'nullable|string', 
        ]);
        Jurusan::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan
        ]);
        return redirect()->route('jurusan.index')
            ->with('success', 'Data Jurusan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $request->validate([
            'kode' => 'required|string|max:20|unique:jurusans,kode,' . $id,
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|string|max:20',
            'akreditasi' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
        ]);
        $jurusan->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('jurusan.index')
            ->with(
                'success',
                'Data jurusan berhasil diubah.'
            );
    }

    public function show(int $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.show', compact('jurusan'));
    }
}
