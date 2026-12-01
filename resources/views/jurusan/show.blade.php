<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>
<body>
    <h1>Detail Jurusan</h1>
    <p><strong>Kode:</strong> {{ $jurusan->kode }}</p>
    <p><strong>Nama:</strong> {{ $jurusan->nama }}</p>
    <p><strong>Jenjang:</strong> {{ $jurusan->jenjang }}</p>
    <p><strong>Akreditasi:</strong> {{ $jurusan->akreditasi }}</p>
    <p><strong>Keterangan:</strong> {{ $jurusan->keterangan }}</p>
    <p><strong>Waktu Pembuatan:</strong> {{ $jurusan->created_at->format('d-m-Y H:i') }}</p>
</body>
</html>