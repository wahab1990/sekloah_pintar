<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DuitkuCallbackController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\StudentAuthController;
use App\Http\Controllers\Api\ParentAuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TransactionController;;

Route::post('/tripay/callback', [\App\Http\Controllers\Callback\TripayCallbackController::class, 'handle']);


Route::get('/student/nis/{nis}', [StudentApiController::class, 'show'])
    ->name('api.student.show')
    ->withoutMiddleware(['throttle:api']); 
    // hilangkan throttle biar scanner barcode gak kena "Too Many Attempts"

// 🔑 Validasi PIN siswa berdasarkan NIS
Route::post('/student/nis/{nis}/validate-pin', [StudentApiController::class, 'validatePin'])
    ->name('api.student.validate-pin')
    ->withoutMiddleware(['throttle:api']);

// 🔑 Login (Student & Parent)
Route::post('/student/login', [StudentAuthController::class, 'login']);
Route::post('/parent/login', [ParentAuthController::class, 'login']);

// 🔒 Protected routes (wajib token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Student
    Route::get('/student/{id}/balance', [StudentController::class, 'balance']);
    Route::post('/student/{id}/topup', [StudentController::class, 'topup']);
    Route::get('/student/{id}/transactions', [TransactionController::class, 'history']);

    // Transactions
    Route::post('/transactions', [TransactionController::class, 'store']);
});

Route::get('/product/{kode}', function ($kode) {
    $product = \App\Models\Product::where('kode', $kode)->first();

    if (!$product) {
        return response()->json(['error' => 'Barang tidak ditemukan'], 404);
    }

    return response()->json([
        'id'    => $product->id,
        'name'  => $product->name,
        'price' => $product->price,
        'stock' => $product->stock,
        'image' => $product->image 
            ? asset('storage/'.$product->image) 
            : asset('images/default-product.png'),
    ]);
})->name('api.product.show');

// Default Laravel
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});