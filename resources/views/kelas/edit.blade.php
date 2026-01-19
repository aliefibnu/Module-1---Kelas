<!DOCTYPE html>
<html>

  <head>
    <title>Edit Kelas</title>
  </head>

  <body>
    <h1>Edit Kelas</h1>

    @if ($errors->any())
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
      @csrf
      @method('PUT')

      <p>
        <label>Nama Kelas:</label><br>
        <input type="text" name="namaKelas" value="{{ old('namaKelas', $kelas->namaKelas) }}">
      </p>

      <p>
        <label>Wali Kelas:</label><br>
        <input type="text" name="waliKelas" value="{{ old('waliKelas', $kelas->waliKelas) }}">
      </p>

      <p>
        <label>Ketua Kelas:</label><br>
        <input type="text" name="ketuaKelas" value="{{ old('ketuaKelas', $kelas->ketuaKelas) }}">
      </p>

      <p>
        <label>Jumlah Kursi:</label><br>
        <input type="number" name="kursi" value="{{ old('kursi', $kelas->kursi) }}">
      </p>

      <p>
        <label>Jumlah Meja:</label><br>
        <input type="number" name="meja" value="{{ old('meja', $kelas->meja) }}">
      </p>

      <p>
        <label>Gambar Kelas:</label><br>
        <input type="text" name="gambarKelas" value="{{ old('gambarKelas', $kelas->gambarKelas) }}">
      </p>

      <p>
        <button type="submit">Update</button>
        <a href="{{ route('kelas.index') }}">Kembali</a>
      </p>
    </form>
  </body>

</html>
