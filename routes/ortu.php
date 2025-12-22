<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ortu\AuthController;
use App\Http\Controllers\Ortu\DashboardController;
use App\Http\Controllers\Ortu\RiwayatController;
use App\Http\Controllers\Ortu\TopupController;
use App\Http\Controllers\Ortu\ProfilController;
use App\Http\Controllers\Ortu\TransactionController;
use App\Http\Controllers\Ortu\FavoritController;
use App\Http\Controllers\Ortu\TagihanPaymentController;
use App\Http\Controllers\Ortu\PelanggaranController;
use App\Http\Controllers\Ortu\AbsensiController;

Route::name('ortu.')->group(function () {

    Route::get('/', function () {
        return auth('ortu')->check()
            ? redirect()->route('ortu.dashboard')
            : redirect()->route('ortu.login');
    });

    // AUTH
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // PROTECTED
    Route::middleware('auth:ortu')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        // Daftar tagihan milik anak-anak wali ini
        Route::get('/tagihan', [TagihanPaymentController::class, 'index'])->name('tagihan.index');

        // Detail & opsi bayar satu tagihan
        Route::get('/tagihan/{tagihan}', [TagihanPaymentController::class, 'show'])->name('tagihan.show');

        // Tampilkan channel Tripay (opsional, atau langsung pilih)
        Route::get('/tagihan/{tagihan}/channels', [TagihanPaymentController::class, 'channels'])->name('tagihan.channels');

        // Buat transaksi Tripay dan redirect
        Route::post('/tagihan/{tagihan}/pay', [TagihanPaymentController::class, 'pay'])->name('tagihan.pay');

        // Halaman return setelah bayar (opsional)
        Route::get('/tagihan/return/{payment}', [TagihanPaymentController::class, 'return'])->name('tagihan.return');
        Route::get('/tagihan/{tagihan}/transfer', [TagihanPaymentController::class, 'transferForm'])->name('tagihan.transfer');
        Route::post('/tagihan/{tagihan}/transfer', [TagihanPaymentController::class, 'transferSubmit'])->name('tagihan.transfer.submit');
        Route::get('/tagihan/{tagihan}/manual', [TagihanPaymentController::class, 'manual'])->name('tagihan.manual');
        Route::post('/tagihan/{tagihan}/manual', [TagihanPaymentController::class, 'transferSubmit'])->name('tagihan.transfer.submit');

        Route::get('/riwayat-pembayaran', [TagihanPaymentController::class, 'history'])
            ->name('tagihan.history');
        Route::get('/tagihan/{pembayaran}/cetak', [TagihanPaymentController::class, 'cetakKwitansi'])
            ->name('tagihan.cetak')
            ->middleware('auth:ortu');
        Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi');
        // Riwayat
        Route::prefix('riwayat')->group(function () {
            Route::get('/', [RiwayatController::class, 'index'])->name('riwayat');
            Route::get('/{id}', [TransactionController::class, 'show'])->name('riwayat.detail');
        });

        // Favorit
        Route::get('/favorit', [FavoritController::class, 'index'])->name('favorit');
        /**
         * PERIZINAN SISWA (Wali mengajukan izin)
         */
        Route::prefix('izin')->name('izin.')->group(function () {

            // List semua pengajuan
            Route::get('/', [\App\Http\Controllers\Ortu\IzinController::class, 'index'])
                ->name('index');

            // Form pengajuan
            Route::get('/create', [\App\Http\Controllers\Ortu\IzinController::class, 'create'])
                ->name('create');

            // Submit pengajuan
            Route::post('/store', [\App\Http\Controllers\Ortu\IzinController::class, 'store'])
                ->name('store');

            // Detail (opsional, nanti untuk lihat timeline/log)
            Route::get('/{izin}', [\App\Http\Controllers\Ortu\IzinController::class, 'show'])
                ->name('show')
                ->whereNumber('izin');
        });


        Route::get('/pelanggaran', [PelanggaranController::class, 'index'])
            ->name('pelanggaran.index');
        Route::prefix('prestasi')->name('prestasi.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Ortu\PrestasiController::class, 'index'])->name('index');
        });
        Route::prefix('topup')->group(function () {
            Route::get('/', [TopupController::class, 'index'])->name('topup');
            Route::post('/', [TopupController::class, 'store'])->name('topup.store');

            // ✅ GANTI ke Tripay
            Route::get('/channels', [TopupController::class, 'getTripayChannels'])->name('topup.tripay.channels');

            Route::get('/history', [TopupController::class, 'history'])->name('topup.history');
            Route::get('/return/{deposit}', [TopupController::class, 'return'])->name('topup.return');

            // ✅ GANTI ke Tripay
            Route::post('/pay/{deposit}', [TopupController::class, 'payTripay'])->name('topup.pay');
        });

        // Profil
        Route::prefix('profil')->group(function () {
            Route::get('/', [ProfilController::class, 'index'])->name('profil');
            Route::post('/update', [ProfilController::class, 'update'])->name('profil.update');
        });
    });
});
