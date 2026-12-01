<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Ubah Jurusan</title>
</head>

<body>
  <h1>Ubah Data Jurusan</h1>
  <form action="{{ route(
  'jurusan.update',
  $jurusan->id
) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
      <label>Kode Jurusan</label>
      <input type="text" name="code" value="{{ old(
  'code',
  $jurusan->code
) }}">
      @error('code')
        <p>{{ $message }}</p>
      @enderror
    </div>
    
    <div>
      <label>Nama Jurusan</label>
      <input type="text" name="nama" value="{{ old(
  'nama',
  $jurusan->nama
) }}">
      @error('nama')
        <p>{{ $message }}</p>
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
      <input type="text" name="keterangan" value="{{ old('keterangan', $jurusan->keterangan) }}">
      @error('keterangan')
        <p style="color:red">{{ $message }}</p>
      @enderror
    </div>

    <button type="submit">
      Simpan Perubahan
    </button>
    <a href="{{ route('jurusan.index') }}">
      Batal
    </a>
  </form>
</body>

</html>