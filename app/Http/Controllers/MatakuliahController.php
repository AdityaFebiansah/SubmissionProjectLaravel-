<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliah = Matakuliah::all();

        return view('matakuliah.index', compact('matakuliah'));
    }
  
    public function create()
    {
        return view('matakuliah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_matakuliah' => 'required|string|max:20|unique:matakuliahs,kode_matakuliah',
            'nama_matakuliah' => 'required|string|max:100',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        Matakuliah::create($data);

        return redirect('/matakuliah')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

 
    public function show(int $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        return view('matakuliah.show', compact('matakuliah'));
    }
}
