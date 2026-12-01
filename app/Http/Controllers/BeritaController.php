<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::all();
        return view('berita.index', compact('berita'));
    }

    public function create()
    {
         $kategori = [
            'Politik',
            'Ekonomi',
            'Olahraga',
            'Teknologi',
            'Pendidikan'
        ];
        return view('berita.create',compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required',
            'isi_berita' => 'required',
            'kategori_berita' => 'required',
        ]);

        Berita::create([
            'judul_berita' => $request->judul_berita,
            'isi_berita' => $request->isi_berita,
            'kategori_berita' => $request->kategori_berita
        ]);

        return redirect('/berita')->with('success', 'Berita berhasil ditambahkan.');
    }
}
