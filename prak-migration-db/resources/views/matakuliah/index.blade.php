<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Matakuliah</title>
</head>

<body>
  <h1>Data Matakuliah</h1>
  @if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
  @endif
  <a href="{{ route('matakuliah.create') }}">Tambah Matakuliah</a>
  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>Nomor</th>
        <th>Kode Matakuliah</th>
        <th>Nama Matakuliah</th>
        <th>Jumlah SKS</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($matakuliah as $mk)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $mk->kode_matakuliah }}</td>
          <td>{{ $mk->nama_matakuliah }}</td>
          <td>{{ $mk->sks }}</td>
          <td><a href="{{ url("/matakuliah/" . $mk->id) }}">Lihat Detail</a></td>
        </tr>
      @empty
        <tr>
          <td colspan="3">Belum ada data matakuliah.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</body>

</html>