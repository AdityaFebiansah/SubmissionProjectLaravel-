<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\JsonResponse;

class PeminjamanController extends Controller
{
    public function inner()
    {
        // 1. inner join
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return view('join.inner', compact('data'));
    }

    public function left()
    {
        // 2. left join
        $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')
            ->get();

        return view('join.left', compact('data'));
    }

    public function relasi()
    {
        // 3. eager loading
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    public function aktif()
    {
        // 4. has()
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    public function jumlah()
    {
        // 5. withCount()
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    //Json API
    
    public function apiInner(): JsonResponse
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json([
            'status' => 'success',
            'metode' => 'Inner Join',
            'data'   => $data,
        ]);
    }

    public function apiLeft(): JsonResponse
    {
        $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json([
            'status' => 'success',
            'metode' => 'Left Join',
            'data'   => $data,
        ]);
    }

    public function apiRight(): JsonResponse
    {
        $data = Peminjaman::rightJoin('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json([
            'status' => 'success',
            'metode' => 'Right Join',
            'data'   => $data,
        ]);
    }

    public function apiAktif(): JsonResponse
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json([
            'status' => 'success',
            'metode' => 'Filter Relasi has()',
            'data'   => $data,
        ]);
    }

    public function apiJumlah(): JsonResponse
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json([
            'status' => 'success',
            'metode' => 'Hitung Relasi withCount()',
            'data'   => $data,
        ]);
    }
}