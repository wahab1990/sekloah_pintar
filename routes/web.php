<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\MidtransCallbackController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberAuthController;
use App\Http\Controllers\MemberAreaController;
use App\Http\Controllers\PendaftaranAplikasiController;
use App\Http\Controllers\Member\ApplicationStatusController;
use App\Http\Controllers\MemberRegisterController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\PwaController;

Route::get('/manifest.json', [PwaController::class, 'manifest'])
    ->name('pwa.manifest');

Route::post('/payment/midtrans/callback',
    [PaymentCallbackController::class, 'handle']);


Route::get('/member/checkout/{produk}', [CheckoutController::class, 'show'])
    ->name('checkout.show');

Route::post('/checkout/{produk}/process', [CheckoutController::class, 'process'])
    ->name('checkout.process');

Route::get('/invoice/{invoice}', [InvoiceController::class, 'show'])
    ->name('invoice.show');

Route::get('/member/register', [MemberRegisterController::class, 'create'])
    ->name('member.register');

Route::post('/member/register/send-otp', [MemberRegisterController::class, 'sendOtp'])
    ->name('member.register.sendOtp');

Route::post('/member/register/verify-otp', [MemberRegisterController::class, 'verifyOtp'])
    ->name('member.register.verifyOtp');


Route::middleware(['web'])->group(function () {

    Route::prefix('member')->group(function () {

        Route::get('/aplikasi', [ApplicationStatusController::class, 'index'])
            ->name('member.applications');

    });

});


// Route::get('/member/register', [MemberRegisterController::class, 'showForm'])
//     ->name('member.register');

// Route::post('/member/register', [MemberRegisterController::class, 'sendOtp'])
//     ->name('member.register.sendOtp');

// Route::get('/member/register/verify', [MemberRegisterController::class, 'showVerify'])
//     ->name('member.register.verify');

// Route::post('/member/register/verify', [MemberRegisterController::class, 'verifyOtp'])
//     ->name('member.register.verify.post');

// Route::get('/daftar-aplikasi', [PendaftaranAplikasiController::class, 'create'])
//     ->name('app.register');

// Route::post('/daftar-aplikasi', [PendaftaranAplikasiController::class, 'store'])
//     ->name('app.register.store');

Route::get('/', function () {
    return view('frontpage.index');
});


Route::get('/', [FrontController::class, 'home']);
// Route::get('/invoice/{invoice}', [FrontController::class, 'invoice']);

Route::post('/midtrans/callback', [MidtransCallbackController::class, 'handle']);

Route::get('/delivery/{invoice}/{berkas}', [DeliveryController::class, 'download'])
    ->name('delivery.download')
    ->middleware('signed');
