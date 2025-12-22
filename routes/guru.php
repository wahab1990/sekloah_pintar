<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Guru\AuthController;
use App\Http\Controllers\Guru\DashboardController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\WaliController;
use App\Http\Controllers\Guru\RaporController;
use App\Http\Controllers\Guru\NilaiKokurikulerController;
use App\Http\Controllers\Guru\NilaiEkstrakurikulerController;
use App\Http\Controllers\Guru\AbsensiSiswaController;
use App\Http\Controllers\Guru\AbsensiGuruController;
/*
|--------------------------------------------------------------------------
| ROUTE PORTAL GURU (NON-FILAMENT)
|--------------------------------------------------------------------------
| Semua route ini berada di prefix "guru"
| dan menggunakan middleware 'guru.auth' untuk halaman setelah login.
|--------------------------------------------------------------------------
*/

// 🔐 Autentikasi Guru
Route::get('/login', [AuthController::class, 'showLogin'])->name('guru.login');
Route::post('/login', [AuthController::class, 'login'])->name('guru.login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('guru.logout');

// 🧾 Cetak Rapor (dapat diakses tanpa harus login lagi jika dibutuhkan)
// Route::get('/rapor/{siswaId}/cetak', [RaporController::class, 'cetak'])
//     ->name('guru.rapor.cetak');

// 🏫 Halaman yang perlu login guru
Route::middleware('guru.auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('guru.dashboard');
    Route::get('/absensi', [AbsensiGuruController::class, 'index'])->name('guru.absensi');
    Route::post('/absensi/checkin', [AbsensiGuruController::class, 'checkIn'])->name('guru.absensi.checkin');
    Route::post('/absensi/checkout', [AbsensiGuruController::class, 'checkOut'])->name('guru.absensi.checkout');
    Route::get('/absensi/izin', [AbsensiGuruController::class, 'izinForm'])->name('guru.absensi.izin');
    Route::post('/absensi/izin', [AbsensiGuruController::class, 'izinStore'])->name('guru.absensi.izin.store');

    // Input Nilai
    Route::get('/nilai', [NilaiController::class, 'index'])
        ->name('guru.nilai');
    Route::post('/nilai/simpan', [NilaiController::class, 'store'])
        ->name('guru.nilai.simpan');

    // Wali Kelas
    Route::get('/wali', [WaliController::class, 'index'])
        ->name('guru.wali');
    Route::post('/wali/simpan', [WaliController::class, 'store'])
        ->name('guru.wali.simpan');
    Route::get('/nilai/kokurikuler', [NilaiKokurikulerController::class, 'index'])->name('guru.nilai.kokurikuler');
    Route::post('/nilai/kokurikuler', [NilaiKokurikulerController::class, 'store'])->name('guru.nilai.kokurikuler.store');
    Route::get('/absensi-siswa', [AbsensiSiswaController::class, 'index'])->name('guru.absensi.siswa');
    Route::post('/absensi-siswa/simpan', [AbsensiSiswaController::class, 'store'])->name('guru.absensi.siswa.simpan');
    Route::get('/nilai/ekskul', [NilaiEkstrakurikulerController::class, 'index'])->name('guru.nilai.ekskul');
    Route::post('/nilai/ekskul', [NilaiEkstrakurikulerController::class, 'store'])->name('guru.nilai.ekskul.store');
});
