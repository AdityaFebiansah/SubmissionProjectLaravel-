@extends('layouts.app')
@section('content')
    <h2>Detail Mata Kuliah</h2>
    <p>
        <strong>ID:</strong>
        {{ $matakuliah->id }}
    </p>
    <p>
        <strong>Kode Mata Kuliah:</strong>
        {{ $matakuliah->kode_matakuliah }}
    </p>
    <p>
        <strong>Nama Mata Kuliah:</strong>
        {{ $matakuliah->nama_matakuliah }}
    </p>
    <p>
        <strong>SKS:</strong>
        {{ $matakuliah->sks }}
    </p>
    <p>
        <strong>Dibuat:</strong>
        {{ $matakuliah->created_at }}
    </p>
    <p>
        <strong>Diperbarui:</strong>
        {{ $matakuliah->updated_at }}
    </p>
    <a href="/matakuliah">Kembali ke Daftar</a>
@endsection