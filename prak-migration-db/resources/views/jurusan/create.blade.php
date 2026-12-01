<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Jurusan</title>
</head>

<body>
  <h1>Tambah Data Jurusan</h1>
  <form action="{{ route('jurusan.store') }}" method="POST">
    @csrf
    <div>
      <label>Kode Jurusan</label>
      <input type="text" name="code" value="{{ old('code') }}">
      @error('code')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label>Nama Jurusan</label>
      <input type="text" name="nama" value="{{ old('nama') }}">
      @error('nama')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="jenjang">Jenjang:</label>
      <select id="jenjang" name="jenjang">
        <option value="S1">S1</option>
        <option value="S2">S2</option>
        <option value="S3">S3</option>
      </select>
      @error('jenjang')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="akreditasi">Akreditasi:</label>
      <select id="akreditasi" name="akreditasi">
        <option value="Unggul">Unggul</option>
        <option value="Akreditasi">Akreditasi</option>
      </select>
      @error('akreditasi')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>
    
    <div>
      <label>Keterangan</label>
      <input type="text" name="keterangan" value="{{ old('keterangan') }}">
      @error('keterangan')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>
    
    <button type="submit">Simpan</button>
    <a href="{{ route('jurusan.index') }}">Kembali</a>
  </form>
</body>
</html>