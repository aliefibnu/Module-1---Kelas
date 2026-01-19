<!DOCTYPE html>
<html>

  <head>
    <title>Daftar Kelas</title>
  </head>

  <body>
    <h1>Daftar Kelas</h1>

    @if (session('success'))
      <p><strong>{{ session('success') }}</strong></p>
    @endif

    <a href="{{ route('kelas.create') }}">Tambah Kelas Baru</a>

    <table border="1">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Kelas</th>
          <th>Wali Kelas</th>
          <th>Ketua Kelas</th>
          <th>Kursi</th>
          <th>Meja</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($kelas as $item)
          <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->namaKelas }}</td>
            <td>{{ $item->waliKelas }}</td>
            <td>{{ $item->ketuaKelas }}</td>
            <td>{{ $item->kursi }}</td>
            <td>{{ $item->meja }}</td>
            <td>
              <a href="{{ route('kelas.show', $item->id) }}">Lihat</a> |
              <a href="{{ route('kelas.edit', $item->id) }}">Edit</a> |
              <form action="{{ route('kelas.destroy', $item->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">Tidak ada data kelas</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </body>

</html>
