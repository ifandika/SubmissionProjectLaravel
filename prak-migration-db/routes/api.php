<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

Route::prefix('peminjaman')->group(function () {
    Route::get('/inner',  [PeminjamanController::class, 'innerJson']);
    Route::get('/left',   [PeminjamanController::class, 'leftJson']);
    Route::get('/right',  [PeminjamanController::class, 'rightJson']);
    Route::get('/aktif',  [PeminjamanController::class, 'aktifJson']);
    Route::get('/jumlah', [PeminjamanController::class, 'jumlahJson']);
});