<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Models\Destinasi;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\DestinasiAdminController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;

Route::get('/', fn () => redirect('/destinasi'));

Route::get('/destinasi', function () {
    $d = Destinasi::with('fasilitas', 'jenisTikets')->first();
    $ulasans = $d->ulasans()->where('status', 'disetujui')->latest()->get();
    return view('destinasi', compact('d', 'ulasans'));
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::post('/ulasan', [UlasanController::class, 'store'])->middleware('throttle:5,1');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/kunjungan', [KunjunganController::class, 'index']);
    Route::get('/kunjungan/create', [KunjunganController::class, 'create']);
    Route::post('/kunjungan', [KunjunganController::class, 'store']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Kunjungan (khusus admin)
    Route::get('/kunjungan/{kunjungan}/edit', [KunjunganController::class, 'edit']);
    Route::put('/kunjungan/{kunjungan}', [KunjunganController::class, 'update']);
    Route::delete('/kunjungan/{kunjungan}', [KunjunganController::class, 'destroy']);

    Route::get('/admin/destinasi', [DestinasiAdminController::class, 'edit']);
    Route::put('/admin/destinasi', [DestinasiAdminController::class, 'update']);
    Route::post('/admin/fasilitas', [DestinasiAdminController::class, 'storeFasilitas']);
    Route::delete('/admin/fasilitas/{fasilitas}', [DestinasiAdminController::class, 'destroyFasilitas']);
    Route::post('/admin/tiket', [DestinasiAdminController::class, 'storeTiket']);
    Route::put('/admin/tiket/{tiket}', [DestinasiAdminController::class, 'updateTiket']);
    Route::delete('/admin/tiket/{tiket}', [DestinasiAdminController::class, 'destroyTiket']);
    Route::get('/admin/ulasan', [UlasanController::class, 'index']);
    Route::put('/admin/ulasan/{ulasan}', [UlasanController::class, 'ubahStatus']);
    Route::delete('/admin/ulasan/{ulasan}', [UlasanController::class, 'destroy']);
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf']);
    Route::get('/laporan/excel', [LaporanController::class, 'excel']);
    Route::get('/admin/pengguna', [PenggunaController::class, 'index']);
    Route::get('/admin/pengguna/create', [PenggunaController::class, 'create']);
    Route::post('/admin/pengguna', [PenggunaController::class, 'store']);
    Route::get('/admin/pengguna/{pengguna}/edit', [PenggunaController::class, 'edit']);
    Route::put('/admin/pengguna/{pengguna}', [PenggunaController::class, 'update']);
    Route::delete('/admin/pengguna/{pengguna}', [PenggunaController::class, 'destroy']);
});