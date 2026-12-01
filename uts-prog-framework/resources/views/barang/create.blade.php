<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Barang</title>
</head>

<body>
  <h1>Tambah Data Barang</h1>
  <form action="{{ route('barang.store') }}" method="POST">
    @csrf
    <div>
      <label>Kode Barang</label>
      <input type="text" name="kode_barang" value="{{ old('kode_barang') }}">
      @error('kode_barang')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>
    <div>
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" value="{{ old('nama_barang') }}">
      @error('nama_barang')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>
    <div>
      <label for="kategori_barang">Kategori Barang:</label>
      <select id="kategori_barang" name="kategori_barang">
        <option value="fashion">Fashion</option>
        <option value="elektronik">Elektronik</option>
        <option value="makanan-minuman">Makanan & Minuman</option>
        <option value="kecantikan">Kecantikan</option>
      </select>
      @error('kategori_barang')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>
    <div>
      <label for="status">Status:</label>
      <select id="status" name="status">
        <option value="aktif">Aktif</option>
        <option value="tidak-aktif">Tidak Aktif</option>
      </select>
      @error('status')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>
    <button type="submit">Simpan</button>
    <a href="{{ route('barang.index') }}">Kembali</a>
  </form>
</body>

</html>