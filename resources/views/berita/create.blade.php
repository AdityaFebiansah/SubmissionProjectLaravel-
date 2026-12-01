
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
</head>
<body>

    <h2>Form Tambah Berita</h2>

    <form action="{{ url('/berita') }}" method="POST">

        @csrf

        <label>Judul Berita</label><br>
        <input type="text"
               name="judul_berita"
               value="{{ old('judul_berita') }}">

        @error('judul_berita')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Isi Berita</label><br>
        <textarea name="isi_berita"
                  rows="15"
                  cols="80">{{ old('isi_berita') }}</textarea>

        @error('isi_berita')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Kategori Berita</label><br>

        <select name="kategori_berita">
            <option value="">-- Pilih Kategori --</option>

            @foreach ($kategori as $item)
                <option value="{{ $item }}"
                    {{ old('kategori_berita') == $item ? 'selected' : '' }}>
                    {{ $item }}
                </option>
            @endforeach

        </select>

        @error('kategori_berita')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan Berita</button>

        <a href="{{ url('/berita') }}">Kembali</a>

    </form>

</body>
</html>
