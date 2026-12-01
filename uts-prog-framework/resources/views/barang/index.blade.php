<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
</head>

<body>
  <h1>Data Barang</h1>
  @if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
  @endif
  <a href="{{ route('barang.create') }}">Tambah Barang</a>
  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>Nomor</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Kategori Barang</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($barangs as $b)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $b->kode_barang }}</td>
          <td>{{ $b->nama_barang }}</td>
          <td>{{ $b->kategori_barang }}</td>
          @if ($b->status === 'aktif')
            <td><span style="background-color: green; color: white;">{{ $b->status }}</span></td>
          @else
            <td><span style="background-color: red; color: white;">{{ $b->status }}</span></td>
          @endif
        </tr>
      @empty
        <tr>
          <td colspan="3">Belum ada data barang.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</body>

</html>