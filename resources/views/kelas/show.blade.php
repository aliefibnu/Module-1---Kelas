<!DOCTYPE html>
<html>

  <head>
    <title>Detail Kelas</title>
  </head>

  <body>
    <h1>Detail Kelas</h1>

    <table border="1">
      <tr>
        <th>ID</th>
        <td>{{ $kelas->id }}</td>
      </tr>
      <tr>
        <th>Nama Kelas</th>
        <td>{{ $kelas->namaKelas }}</td>
      </tr>
      <tr>
        <th>Wali Kelas</th>
        <td>{{ $kelas->waliKelas }}</td>
      </tr>
      <tr>
        <th>Ketua Kelas</th>
        <td>{{ $kelas->ketuaKelas }}</td>
      </tr>
      <tr>
        <th>Jumlah Kursi</th>
        <td>{{ $kelas->kursi }}</td>
      </tr>
      <tr>
        <th>Jumlah Meja</th>
        <td>{{ $kelas->meja }}</td>
      </tr>
      <tr>
        <th>Gambar Kelas</th>
        <td>{{ $kelas->gambarKelas }}</td>
      </tr>
      <tr>
        <th>Dibuat</th>
        <td>{{ $kelas->created_at }}</td>
      </tr>
      <tr>
        <th>Diupdate</th>
        <td>{{ $kelas->updated_at }}</td>
      </tr>
    </table>

    <p>
      <a href="{{ route('kelas.edit', $kelas->id) }}">Edit</a> |
      <a href="{{ route('kelas.index') }}">Kembali</a>
    </p>
  </body>

</html>
