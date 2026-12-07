<?php

use App\Http\Controllers\Admin\adminOrderController;
use App\Http\Controllers\Admin\categoryController;
use App\Http\Controllers\Admin\couponController;
use App\Http\Controllers\Admin\customerController;
use App\Http\Controllers\Admin\dasboardController;
use App\Http\Controllers\Admin\productController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\AuthGoogle\authgoogleController;
use App\Http\Controllers\User\landingController;
use App\Http\Controllers\User\orderController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\User\cartController;
use App\Http\Controllers\User\shopController;
use App\Http\Controllers\User\profileController;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Mailer\Transport\RoundRobinTransport;

/// Auth Google
// landing page
Route::get('/landing', [landingController::class, 'landing'])->name('landing');
// shop
Route::get('shop', [shopController::class, 'index'])->name('shop');
// admin
Route::get('dashboard', [dasboardController::class, 'index'])->name('admin.dashboard')->middleware(['auth','admin']);


// admin order
Route::resource('AdminOrders', adminOrderController::class)->only(['index', 'show'])->middleware(['auth','admin']);
Route::put('AdminOrders/{id}/status', [adminOrderController::class, 'updateStatus'])->name('AdminOrders.updateStatus')->middleware(['auth','admin']);
Route::get('AdminOrders/{id}/invoice', [adminOrderController::class, 'invoice'])->name('AdminOrders.invoice')->middleware(['auth','admin']);


// admin product
Route::resource("products", productController::class)->middleware(['auth','admin']);
// Route::get('/index',[productController::class,'index'])->name('index.product')->middleware('auth','admin');
// Route::get('create/product',[productController::class,'create'])->name('admin.product.create')->middleware('auth','admin');
// Route::post('store/product',[productController::class,'store'])->name('admin.product.store')->middleware('auth','admin');
// Route::get('edit/{id}/product',[productController::class,'edit'])->name('admin.product.edit')->middleware('auth','admin');
// Route::put('update/{id}/product',[productController::class,'update'])->name('admin.product.update')->middleware('auth','admin');

// admin category
Route::resource("categories", categoryController::class)->except(['show'])->middleware(['auth','admin']);

// admin coupon
Route::resource("coupons", couponController::class)->except(['show'])->middleware(['auth','admin']);

// admin customers
Route::resource("customers", customerController::class)->only(['index', 'show'])->middleware(['auth','admin']);

// // user
//
Route::get('user/{id}/show', [UserProductController::class, 'show'])->name('Product.show.user');
Route::get('user/{id}/edit', [UserProductController::class, 'edit'])->name('Product.edit.user')->middleware('auth');
Route::put('user/{id}/update', [UserProductController::class, 'update'])->name('Caer.product.update.user')->middleware('auth');
// profile
Route::get('profile', [profileController::class, 'edit'])->name('profile.edit')->middleware('auth');
Route::put('profile', [profileController::class, 'update'])->name('profile.update')->middleware('auth');
Route::put('profile/password', [profileController::class, 'updatePassword'])->name('profile.password.update')->middleware('auth');

// cart Route
// order
Route::resource('order', orderController::class)->middleware('auth');

