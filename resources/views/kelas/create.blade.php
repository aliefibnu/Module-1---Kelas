<!DOCTYPE html>
<html>

  <head>
    <title>Tambah Kelas</title>
  </head>

  <body>
    <h1>Tambah Kelas Baru</h1>

    @if ($errors->any())
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form action="{{ route('kelas.store') }}" method="POST">
      @csrf

      <p>
        <label>Nama Kelas:</label><br>
        <input type="text" name="namaKelas" value="{{ old('namaKelas') }}">
      </p>

      <p>
        <label>Wali Kelas:</label><br>
        <input type="text" name="waliKelas" value="{{ old('waliKelas') }}">
      </p>

      <p>
        <label>Ketua Kelas:</label><br>
        <input type="text" name="ketuaKelas" value="{{ old('ketuaKelas') }}">
      </p>

      <p>
        <label>Jumlah Kursi:</label><br>
        <input type="number" name="kursi" value="{{ old('kursi') }}">
      </p>

      <p>
        <label>Jumlah Meja:</label><br>
        <input type="number" name="meja" value="{{ old('meja') }}">
      </p>

      <p>
        <label>Gambar Kelas:</label><br>
        <input type="text" name="gambarKelas" value="{{ old('gambarKelas') }}">
      </p>

      <p>
        <button type="submit">Simpan</button>
        <a href="{{ route('kelas.index') }}">Kembali</a>
      </p>
    </form>
  </body>

</html>
