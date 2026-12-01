
<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
</head>
<body>

    <h2>Daftar Data Berita</h2>

    @if (session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">

        <thead>
            <tr bgcolor="87DAFF">
                <th>No</th>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Kategori Berita</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($berita as $item)
                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->judul_berita }}</td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($item->isi_berita, 100) }}
                    </td>

                    <td>{{ $item->kategori_berita }}</td>

                    <td>
                        {{ $item->created_at->format('d-m-Y') }}
                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>
    <br><br>
     <a href="{{ url('/berita/create') }}">
        <button>Tambah Berita</button>
    </a>


</body>
</html>
