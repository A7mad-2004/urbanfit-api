<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\productController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\AuthGoogle\authgoogleController;
use App\Http\Controllers\User\landingController;
use App\Http\Controllers\Admin\dasboardController;
use App\Http\Controllers\User\cartController;
use App\Http\Controllers\User\orderController;
use App\Http\Controllers\User\shopController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\Admin\RFMController;



Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return response()->json([
            'id'    => $request->user()->id,
            'name'  => $request->user()->name,
            'email' => $request->user()->email,
            'role'  => $request->user()->role,
        ]);
    });

    // ... باقي الـ routes المحمية زي ما هي
});

// المنتجات (إضافة/تعديل/حذف) للأدمن بس، وبأسماء api.* عشان ما تتعارض مع روابط web.php
Route::resource("products", productController::class)
    ->middleware(['auth:sanctum', 'admin'])
    ->names('api.products');

Route::post('/login', [authController::class, 'sccesslogin'])->middleware('throttle:5,1140'); 
Route::post('/register', [authController::class, 'sccessregister'])->middleware('throttle:5,1140'); 
Route::post('/logout', [authController::class, 'logout'])->name('api.logout')->middleware('auth:sanctum');

// // google Auth   
Route::get('/auth/google', [authgoogleController::class, 'redirect'])->middleware('web');
Route::get('/auth/google/callback', [authgoogleController::class, 'callback'])->middleware('web');


// Admin
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::post('/rfm/analyze', [RFMController::class, 'analyze']);
    Route::get('/rfm', [RFMController::class, 'index']);
    Route::get('dashboard', [dasboardController::class, 'index']);
});
// User routes
Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/cart', [cartController::class, 'index']);
    Route::post('/applycoupon', [cartController::class, 'apply']);
    Route::post('/cart/{id}/add', [cartController::class, 'store']);
    Route::delete('/cart/{id}/remove', [cartController::class, 'remove']);
    Route::delete('/cart/clear', [cartController::class, 'clear']);
    // تعديل عنصر بالسلة ({id} = رقم عنصر السلة)
    Route::get('/cart/{id}/edit', [UserProductController::class, 'edit']);
    Route::put('/cart/{id}/update', [UserProductController::class, 'update']);

    // الطلبات
    Route::get('/orders', [orderController::class, 'index']);
    Route::post('/orders', [orderController::class, 'store']);
    Route::get('/orders/{id}', [orderController::class, 'show']);
    Route::delete('/orders/{id}', [orderController::class, 'destroy']);
});
// landing page
Route::get('/landing', [landingController::class, 'landing'])->name('landingcd');
// shop (مفتوحة للكل، بدون تسجيل دخول)
Route::get('/shop', [shopController::class, 'index'])->name('api.shop');
// تفاصيل المنتج (مفتوحة للكل، وإذا مسجل بتنحسب مشاهدة)
Route::get('/product/{id}', [UserProductController::class, 'show'])->name('api.product.show');
