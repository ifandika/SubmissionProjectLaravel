<h1>Daftar Matakuliah</h1>
<table border="1" cellpadding="6">
  <tr>
    <th>Kode Matakuliah</th>
    <th>Nama Matakuliah</th>
    <th>SKS</th>
    <th>Tanggal Dibuat (created_at)</th>
    <th>Tanggal Diperbarui (updated_at)</th>
  </tr>
  <tr>
    <td>{{ $matakuliah->kode_matakuliah }}</td>
    <td>{{ $matakuliah->nama_matakuliah }}</td>
    <td>{{ $matakuliah->sks }}</td>
    <td>{{ $matakuliah->created_at->format('d-m-Y H:i') }}</td>
    <td>{{ $matakuliah->updated_at->format('d-m-Y H:i') }}</td>
  </tr>
</table>