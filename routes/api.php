<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\adminOrderController;
use App\Http\Controllers\Admin\categoryController;
use App\Http\Controllers\Admin\couponController;
use App\Http\Controllers\Admin\customerController;
use App\Http\Controllers\Admin\productController;
use App\Http\Controllers\Admin\SalesForecastController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\AuthGoogle\authgoogleController;
use App\Http\Controllers\User\landingController;
use App\Http\Controllers\Admin\dasboardController;
use App\Http\Controllers\User\cartController;
use App\Http\Controllers\User\orderController;
use App\Http\Controllers\User\shopController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\Admin\RFMController;
use App\Http\Controllers\User\profileController;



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



// 5 محاولات بالدقيقة، وبعدها بيستنى لحد ما تخلص الدقيقة (429 + Retry-After بالثواني)
Route::post('/login', [authController::class, 'sccesslogin'])->middleware('throttle:5,1');
Route::post('/register', [authController::class, 'sccessregister'])->middleware('throttle:5,1');
Route::post('/logout', [authController::class, 'logout'])->name('api.logout')->middleware('auth:sanctum');

// // google Auth   
Route::get('/auth/google', [authgoogleController::class, 'redirect'])->middleware('web');
Route::get('/auth/google/callback', [authgoogleController::class, 'callback'])->middleware('web');


// Admin
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // analyze
    Route::post('/rfm/analyze', [RFMController::class, 'analyze']);
    Route::get('/rfm', [RFMController::class, 'index']);

    //dashboard
    Route::get('dashboard', [dasboardController::class, 'index']);

    //products
    // Route::resource("products", productController::class);
    Route::get('product/',[productController::class,'index']);
    Route::get('product/create',[productController::class,'create']);
    Route::post('product/store',[productController::class,'store']);
    Route::get('product/edit/{id}',[productController::class,'edit']);
    Route::put('product/update/{id}',[productController::class,'update']);
    Route::delete('product/delete/{id}',[productController::class,'destroy']);
    Route::get('product/{id}',[productController::class,'show'])->whereNumber('id');

    //categories
    Route::get('category',[categoryController::class,'index']);
    Route::get('category/create',[categoryController::class,'create']);
    Route::post('category/store',[categoryController::class,'store']);
    Route::get('category/edit/{id}',[categoryController::class,'edit']);
    Route::put('category/update/{id}',[categoryController::class,'update']);
    Route::delete('category/delete/{id}',[categoryController::class,'destroy']);

    //coupons
    Route::get('coupon',[couponController::class,'index']);
    Route::get('coupon/create',[couponController::class,'create']);
    Route::post('coupon/store',[couponController::class,'store']);
    Route::get('coupon/edit/{id}',[couponController::class,'edit']);
    Route::put('coupon/update/{id}',[couponController::class,'update']);
    Route::delete('coupon/delete/{id}',[couponController::class,'destroy']);

    //customers
    Route::get('customer',[customerController::class,'index']);
    Route::get('customer/{id}',[customerController::class,'show'])->whereNumber('id');

    //orders
    Route::get('order',[adminOrderController::class,'index']);
    Route::get('order/{id}',[adminOrderController::class,'show'])->whereNumber('id');
    Route::put('order/{id}/status',[adminOrderController::class,'updateStatus'])->whereNumber('id');
    Route::get('order/{id}/invoice',[adminOrderController::class,'invoice'])->whereNumber('id');

    //sales forecast
    Route::get('sales-forecast',[SalesForecastController::class,'index']);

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

    // profile
    Route::get('profile', [profileController::class, 'show'])->name('profile.show');
    Route::put('profile', [profileController::class, 'update'])->name('profile.update')->middleware('auth');
    Route::put('profile/password', [profileController::class, 'updatePassword'])->name('profile.password.update')->middleware('auth');
});
// landing page
Route::get('/landing', [landingController::class, 'landing'])->name('landingcd');
// shop (مفتوحة للكل، بدون تسجيل دخول)
Route::get('/shop', [shopController::class, 'index'])->name('api.shop');
// تفاصيل المنتج (مفتوحة للكل، وإذا مسجل بتنحسب مشاهدة)
Route::get('/product/{id}', [UserProductController::class, 'show'])->name('api.product.show');
