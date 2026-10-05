<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\AsetBarangController;
use App\Http\Controllers\AsetKendaraanController;
use App\Http\Controllers\PerencanaanController;
use App\Http\Controllers\AsetTidakTerpakaiController;
use App\Http\Controllers\ImportKibController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BastController;
use App\Http\Controllers\MutasiPersediaanController;
use App\Http\Controllers\PersediaanController;

/*
|--------------------------------------------------------------------------
| API Routes - Sistem Inventaris Barang & Aset
|--------------------------------------------------------------------------
*/

// Modul 1: Autentikasi
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Modul 2: Kelola Akun
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/', [UserController::class, 'store']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
});


// Modul 3: Ruangan
Route::prefix('ruangan')->group(function () {
    Route::get('/', [RuanganController::class, 'index']);
    Route::post('/', [RuanganController::class, 'store']);
    Route::get('/{id}', [RuanganController::class, 'show']);
    Route::put('/{id}', [RuanganController::class, 'update']);
    Route::delete('/{id}', [RuanganController::class, 'destroy']);
});

// Modul 4: Aset Barang
Route::prefix('aset-barang')->group(function () {
    Route::get('/export/csv', [AsetBarangController::class, 'exportCsv']);
    Route::get('/', [AsetBarangController::class, 'index']);
    Route::post('/', [AsetBarangController::class, 'store']);
    Route::put('/{kode}', [AsetBarangController::class, 'update']);
    Route::delete('/{kode}', [AsetBarangController::class, 'destroy']);
});

// Modul 5: Aset Kendaraan
Route::prefix('aset-kendaraan')->group(function () {
    Route::get('/export/csv', [AsetKendaraanController::class, 'exportCsv']);
    Route::get('/', [AsetKendaraanController::class, 'index']);
    Route::post('/', [AsetKendaraanController::class, 'store']);
    Route::put('/{kode}', [AsetKendaraanController::class, 'update']);
    Route::delete('/{kode}', [AsetKendaraanController::class, 'destroy']);
});

// Modul 6: Perencanaan Pembelian
Route::prefix('perencanaan')->group(function () {
    Route::get('/', [PerencanaanController::class, 'index']);
    Route::post('/', [PerencanaanController::class, 'store']);
    Route::put('/{id}', [PerencanaanController::class, 'update']);
    Route::delete('/{id}', [PerencanaanController::class, 'destroy']);
    Route::patch('/{id}/validasi', [PerencanaanController::class, 'validasi']);
    Route::post('/{id}/import-barang', [PerencanaanController::class, 'importBarang']);
    Route::post('/{id}/import-kendaraan', [PerencanaanController::class, 'importKendaraan']);
});

// Modul 7: Aset Tidak Terpakai
Route::prefix('aset-tidak-terpakai')->group(function () {
    Route::get('/export/csv', [AsetTidakTerpakaiController::class, 'exportCsv']);
    Route::get('/', [AsetTidakTerpakaiController::class, 'index']);
    Route::post('/', [AsetTidakTerpakaiController::class, 'store']);
    Route::delete('/{id}', [AsetTidakTerpakaiController::class, 'destroy']);
});

// Modul 8: Import KIB (B) Auto-Split & Reset Data
Route::post('/import-kib', [ImportKibController::class, 'import']);
Route::delete('/reset-inventaris', [ImportKibController::class, 'resetAll']);

// Modul 9: Data Pegawai / Pemakai Aset
Route::prefix('pegawai')->group(function () {
    Route::get('/', [PegawaiController::class, 'index']);
    Route::post('/', [PegawaiController::class, 'store']);
    Route::get('/{kode}', [PegawaiController::class, 'show']);
    Route::put('/{kode}', [PegawaiController::class, 'update']);
    Route::delete('/{kode}', [PegawaiController::class, 'destroy']);
});

// Modul 10: Surat Berita Acara Serah Terima (BAST)
Route::prefix('bast')->group(function () {
    Route::get('/generate-nomor', [BastController::class, 'generateNomor']);
    Route::get('/', [BastController::class, 'index']);
    Route::post('/', [BastController::class, 'store']);
    Route::get('/{id}', [BastController::class, 'show']);
    Route::put('/{id}', [BastController::class, 'update']);
    Route::delete('/{id}', [BastController::class, 'destroy']);
});

// Modul 11: Rekap Persediaan
Route::prefix('persediaan')->group(function () {
    Route::get('/periode-list', [PersediaanController::class, 'getPeriodeList']);
    Route::get('/', [PersediaanController::class, 'index']);
    Route::post('/', [PersediaanController::class, 'store']);
    Route::post('/batch', [PersediaanController::class, 'batchStore']);
    Route::get('/{id}', [PersediaanController::class, 'show']);
    Route::put('/{id}', [PersediaanController::class, 'update']);
    Route::delete('/{id}', [PersediaanController::class, 'destroy']);
});

// Alias backward compatibility untuk mutasi-persediaan
Route::prefix('mutasi-persediaan')->group(function () {
    Route::get('/periode-list', [PersediaanController::class, 'getPeriodeList']);
    Route::get('/', [PersediaanController::class, 'index']);
    Route::post('/', [PersediaanController::class, 'store']);
    Route::post('/batch', [PersediaanController::class, 'batchStore']);
    Route::get('/{id}', [PersediaanController::class, 'show']);
    Route::put('/{id}', [PersediaanController::class, 'update']);
    Route::delete('/{id}', [PersediaanController::class, 'destroy']);
});

