<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siswa\AuthController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\ProfileController;
use App\Http\Controllers\Siswa\StudentTransactionController;
use App\Http\Controllers\Siswa\StudentDepositController;
use App\Http\Controllers\Siswa\AnnouncementController;

/*
|--------------------------------------------------------------------------
| Redirect root /siswa → /siswa/login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    // Jika sudah login, langsung ke dashboard
    if (auth('siswa')->check()) {
        return redirect()->route('siswa.dashboard');
    }

    // Jika belum login, arahkan ke halaman login
    return redirect()->route('siswa.login');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Login / Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Public Pages (Tanpa login)
|--------------------------------------------------------------------------
*/
Route::prefix('announcements')->name('announcements.')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index'])->name('index');
    Route::get('/{id}', [AnnouncementController::class, 'show'])->name('show');
});

Route::prefix('deposits')->name('deposits.')->group(function () {
    Route::get('/', [StudentDepositController::class, 'index'])->name('index');
    Route::get('/{id}', [StudentDepositController::class, 'show'])->name('show');
});

Route::get('/transactions', [StudentTransactionController::class, 'index'])
    ->name('transactions.index');
Route::get('/transactions/{id}', [StudentTransactionController::class, 'show'])
    ->name('transactions.show');
Route::get('/transactions/{id}/invoice', [StudentTransactionController::class, 'invoice'])
    ->name('transactions.invoice');
Route::get('/transactions/{id}/pdf', [StudentTransactionController::class, 'pdf'])
    ->name('transactions.pdf');
Route::get('/transactions/{id}/struk', [StudentTransactionController::class, 'struk'])
    ->name('transactions.struk');

    // QR Code
Route::get('/qrcode', [\App\Http\Controllers\Siswa\QrCodeController::class, 'index'])
    ->name('qrcode');

/*
|--------------------------------------------------------------------------
| Protected Pages (Hanya untuk siswa login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:siswa')->group(function () {
    // Dashboard siswa
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil siswa
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
});
