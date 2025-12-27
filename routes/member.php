<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Member\AuthController;
use App\Http\Controllers\Member\OtpController;
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Member\OrderController;
use App\Http\Controllers\Member\InvoiceController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\CartController;
use App\Http\Controllers\Member\ProductController;
use App\Http\Controllers\Member\CheckoutController;
use App\Http\Controllers\Member\PaymentController;
use App\Http\Controllers\Member\SupportController;


Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login/email', [AuthController::class, 'loginEmail'])
    ->name('login.email');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

/*
|--------------------------------------------------------------------------
| OTP WHATSAPP LOGIN
|--------------------------------------------------------------------------
*/

// OTP
Route::post('/otp/request', [OtpController::class, 'requestOtp'])
    ->name('otp.request');

Route::get('/otp', [OtpController::class, 'showVerify'])
    ->name('otp.form');

Route::post('/otp/verify', [OtpController::class, 'verifyOtp'])
    ->name('otp.verify');

/*
|--------------------------------------------------------------------------
| MEMBER AREA (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware('pelanggan.auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // PESANAN
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders');

    Route::get('/orders/{id}', [OrderController::class, 'show'])
        ->name('orders.show');

    // INVOICE
    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->name('invoices');

    Route::get('/invoices/{id}', [InvoiceController::class, 'show'])
        ->name('invoices.show');



    Route::get('/invoice/{id}/pay', [PaymentController::class, 'pay'])
        ->name('invoice.pay');

    // PROFIL
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart');

    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

    Route::post('/cart/add/{paket}', [CartController::class, 'add'])
        ->name('member.cart.add');

    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    Route::post('/checkout', [CheckoutController::class, 'process'])
        ->name('checkout');

    Route::get('/products', [ProductController::class, 'index'])
        ->name('products');

    Route::get('/products/{id}', [ProductController::class, 'show'])
        ->name('products.show');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->name('orders.destroy');

    Route::post(
        '/orders/{order}/cancel',
        [OrderController::class, 'cancel']
    )->name('orders.cancel');

    Route::post('/profile/account', [ProfileController::class, 'updateAccount'])
    ->name('profile.account.update');

        /*
    |--------------------------------------------------------------------------
    | SUPPORT TICKET
    |--------------------------------------------------------------------------
    */

    Route::get('/support', [SupportController::class, 'index'])
        ->name('support.index');

    Route::get('/support/create', [SupportController::class, 'create'])
        ->name('support.create');

    Route::post('/support', [SupportController::class, 'store'])
        ->name('support.store');

    Route::get('/support/{tiket}', [SupportController::class, 'show'])
        ->name('support.show');

    Route::post('/support/{tiket}/reply', [SupportController::class, 'reply'])
        ->name('support.reply');

    Route::post('/support/{tiket}/close', [SupportController::class, 'close'])
        ->name('support.close');


});
