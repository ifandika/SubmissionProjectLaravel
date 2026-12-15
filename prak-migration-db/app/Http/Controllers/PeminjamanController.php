<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
  public function inner()
  {
    $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
      ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
      ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')->get();
    return view('join.inner', compact('data'));
  }

  public function left()
  {
    $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
      ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')->get();
    return view('join.left', compact('data'));
  }

  public function relasi()
  {
    $data = Peminjaman::with(['anggota', 'buku'])->get();
    return view('join.relasi', compact('data'));
  }

  public function aktif()
  {
    $data = Anggota::has('peminjaman')->get();
    return view('join.aktif', compact('data'));
  }

  public function jumlah()
  {
    $data = Anggota::withCount('peminjaman')->get();
    return view('join.jumlah', compact('data'));
  }

  // INNER JOIN
  public function innerJson()
  {
    $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
      ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
      ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
      ->get();
    return response()->json(['status' => true, 'tipe' => 'inner join', 'data' => $data]);
  }

  // LEFT JOIN
  public function leftJson()
  {
    $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
      ->select('anggotas.nama', 'peminjamen.tanggal_pinjam')
      ->get();
    return response()->json(['status' => true, 'tipe' => 'left join', 'data' => $data]);
  }

  // RIGHT JOIN
  public function rightJson()
  {
    $data = Peminjaman::rightJoin('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
      ->select('bukus.judul', 'peminjamen.tanggal_pinjam')
      ->get();
    return response()->json(['status' => true, 'tipe' => 'right join', 'data' => $data]);
  }

  // AKTIF
  public function aktifJson()
  {
    $data = Anggota::has('peminjaman')->get();
    return response()->json(['status' => true, 'tipe' => 'aktif', 'data' => $data]);
  }

  // JUMLAH
  public function jumlahJson()
  {
    $data = Anggota::withCount('peminjaman')->get();
    return response()->json(['status' => true, 'tipe' => 'jumlah', 'data' => $data]);
  }
}
