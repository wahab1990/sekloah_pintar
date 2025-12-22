<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CanteenAuthController;
use App\Http\Controllers\CanteenTransactionController;
use App\Http\Controllers\KantinDashboardController;
use App\Http\Controllers\CanteenReportController;
use App\Http\Controllers\CanteenStaffController;
use App\Http\Controllers\CanteenProductController;

Route::get('/', function () {
    // Jika sudah login, langsung ke dashboard
    if (auth('kantin')->check()) {
        return redirect()->route('kantin.dashboard');
    }

    // Jika belum login, arahkan ke halaman login
    return redirect()->route('kantin.login');
});
/*
|--------------------------------------------------------------------------
| AUTH (Login & Logout)
|--------------------------------------------------------------------------
*/
Route::get('login', [CanteenAuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [CanteenAuthController::class, 'login'])->name('login.post');
Route::post('logout', [CanteenAuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD & FITUR KANTIN (Hanya untuk Staf Kantin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:kantin')->group(function () {

    // Dashboard
    Route::get('dashboard', [KantinDashboardController::class, 'index'])->name('dashboard');

    Route::get('/staff', [CanteenStaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [CanteenStaffController::class, 'create'])->name('staff.create');
    Route::post('/staff/store', [CanteenStaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{id}/edit', [CanteenStaffController::class, 'edit'])->name('staff.edit');
    Route::post('/staff/{id}/update', [CanteenStaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{id}', [CanteenStaffController::class, 'destroy'])->name('staff.destroy');
    
    Route::get('/barang', [CanteenProductController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [CanteenProductController::class, 'create'])->name('barang.create');
    Route::post('/barang/store', [CanteenProductController::class, 'store'])->name('barang.store');

    Route::get('/barang/{id}/edit', [CanteenProductController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/{id}/update', [CanteenProductController::class, 'update'])->name('barang.update');

    Route::delete('/barang/{id}', [CanteenProductController::class, 'destroy'])->name('barang.destroy');
    // ===========================
    // Transaksi
    // ===========================
    Route::get('transaksi', [CanteenTransactionController::class, 'index'])->name('transaksi.index');
    Route::post('transaksi', [CanteenTransactionController::class, 'store'])->name('transaksi.store');
    Route::get('transaksi/pin', [CanteenTransactionController::class, 'pin'])->name('transaksi.pin');
    Route::post('transaksi/confirm', [CanteenTransactionController::class, 'confirm'])->name('transaksi.confirm');

    // Urutan penting → nota & print
    Route::get('transaksi/nota/{id}', [CanteenTransactionController::class, 'nota'])->name('transaksi.nota');
    Route::get('transaksi/{id}/print', [CanteenTransactionController::class, 'print'])->name('transaksi.print');
    Route::get('transaksi/{id}', [CanteenTransactionController::class, 'show'])->name('transaksi.show');

    // ===========================
    // Riwayat & Laporan
    // ===========================
    Route::get('riwayat', [CanteenTransactionController::class, 'history'])->name('transaksi.history');
    Route::get('laporan', [CanteenTransactionController::class, 'report'])->name('transaksi.report');
    Route::get('laporan/export-pdf', [CanteenReportController::class, 'exportPdf'])->name('transaksi.report.pdf');
    Route::get('laporan/export-excel', [CanteenReportController::class, 'exportExcel'])->name('transaksi.report.excel');
});
