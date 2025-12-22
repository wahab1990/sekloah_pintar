<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PPDB\AuthPpdbController;
use App\Http\Controllers\PPDB\PpdbDashboardController;
use App\Http\Controllers\PPDB\SiswaPpdbController;

Route::get('/', function () {
    if (auth('ppdb')->check()) {
        return redirect()->route('ppdb.dashboard');
    }
    return redirect()->route('ppdb.login');
})->name('ppdb.index');

/* Guest only */
Route::middleware('guest:ppdb')->group(function () {
    Route::get('/login', [AuthPpdbController::class, 'showLoginForm'])
        ->name('ppdb.login');

    Route::post('/login/request-otp', [AuthPpdbController::class, 'requestOtp'])
        ->middleware('throttle:3,1')
        ->name('ppdb.request-otp');

    Route::get('/verify-otp', [AuthPpdbController::class, 'showOtpForm'])
        ->name('ppdb.verify-otp-form');

    Route::post('/verify-otp', [AuthPpdbController::class, 'verifyOtp'])
        ->name('ppdb.verify-otp');
});

/* Login required */
Route::middleware('auth:ppdb')->group(function () {
    Route::get('/dashboard', [PpdbDashboardController::class, 'index'])
        ->name('ppdb.dashboard');

    Route::post('/logout', [AuthPpdbController::class, 'logout'])
        ->name('ppdb.logout');

    Route::get('/profil', [\App\Http\Controllers\PPDB\WaliProfilController::class, 'index'])->name('ppdb.profil');
    Route::post('/profil', [\App\Http\Controllers\PPDB\WaliProfilController::class, 'update'])->name('ppdb.profil.update');

    Route::get('/siswa', [SiswaPpdbController::class, 'index'])
        ->name('siswa.index');

    Route::resource('/siswa', SiswaPpdbController::class)
        ->except(['index']);

    Route::get('/siswa/create', [SiswaPpdbController::class, 'create'])
        ->name('ppdb.siswa.create');

    Route::post('/siswa', [SiswaPpdbController::class, 'store'])
        ->name('ppdb.siswa.store');

    Route::get('/siswa/{id}', [SiswaPpdbController::class, 'show'])
        ->name('ppdb.siswa.show');

    Route::get('/siswa/{id}/edit', [SiswaPpdbController::class, 'edit'])
        ->name('ppdb.siswa.edit');

    Route::put('/siswa/{id}', [SiswaPpdbController::class, 'update'])
        ->name('ppdb.siswa.update');

    Route::delete('/siswa/{id}', [SiswaPpdbController::class, 'destroy'])
        ->name('ppdb.siswa.destroy');
 Route::get('/keuangan', [PpdbKeuanganController::class, 'index'])
        ->name('ppdb.keuangan');

    Route::post('/keuangan/{tagihan}/bayar', [PpdbKeuanganController::class, 'bayar'])
        ->name('ppdb.keuangan.bayar');

    // DETAIL (opsional)
    Route::get('/siswa/{id}', function ($id) {
        return "Detail siswa PPDB ID: ".$id;
    })->name('ppdb.show');
        
});
