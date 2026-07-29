<?php

use App\Http\Controllers\Admin\dasboardController;
use App\Http\Controllers\Admin\productController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\AuthGoogle\authgoogleController;
use App\Http\Controllers\User\landingController;
use App\Http\Controllers\User\orderController;
use App\Http\Controllers\User\UserProductController;
use App\Http\Controllers\User\cartController;
use App\Http\Controllers\User\shopController;


use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Mailer\Transport\RoundRobinTransport;

Route::get('/', function () {
    return view('welcome');
});
Route::get('login',[ authController::class,'login' ])->name('login');
Route::post('login',[ authController::class,'sccesslogin' ])->name('successlogin');
Route::get('register',[ authController::class,'register' ])->name('register');
Route::post('register',[ authController::class,'sccessregister' ])->name('successregister');
Route::post('logout',[ authController::class,'logout' ])->name('logout');
/// Auth Google
Route::get('auth/google', [authgoogleController::class, 'redirect'])->name('auth.google');
Route::get('auth/google/callback', [authgoogleController::class, 'callback'])->name('auth.google.callback');
// landing page
Route::get('UrbanFit', [landingController::class, 'landing'])->name('landing');
// shop
Route::get('shop', [shopController::class, 'index'])->name('shop');
// admin
Route::get('dashboard', [dasboardController::class, 'index'])->name('admin.dashboard')->middleware('auth');
Route::get('/index',[productController::class,'index'])->name('index.product');
Route::get('create/product',[productController::class,'create'])->name('admin.product.create');
Route::post('store/product',[productController::class,'store'])->name('admin.product.store');
Route::get('edit/{id}/product',[productController::class,'edit'])->name('admin.product.edit');
Route::put('update/{id}/product',[productController::class,'update'])->name('admin.product.update');
// user
//
Route::get('user/{id}/show', [UserProductController::class, 'show'])->name('Product.show.user');
Route::get('user/{id}/edit', [UserProductController::class, 'edit'])->name('Product.edit.user');
Route::put('user/{id}/update', [UserProductController::class, 'update'])->name('Caer.product.update.user');
// cart Route

Route::post('/cart/{id}/add', [cartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{id}/remove', [cartController::class, 'remove'])->name('cart.remove');
Route::get('cart/clear', [cartController::class, 'clear'])->name('cart.clear');
Route::get('/cart', [cartController::class, 'index'])->name('cart.index');
Route::post('/applyCoupon', [cartController::class, 'apply'])->name('cart.applyCoupon');
// order
//Route::get('/order', [orderController::class, 'index'])->name('order.index');
//Route::post('/order/store', [orderController::class, 'store'])->name('order.store');
//Route::get('/order/{id}', [orderController::class, 'show'])->name('order.show');
//Route::get('/order/{id}/edit', [orderController::class, 'edit'])->name('order.edit');
//Route::put('/order/{id}', [orderController::class, 'update'])->name('order.update');
//Route::delete('/order/{id}/destroy', [orderController::class, 'destroy'])->name('order.destroy');
Route::resource('order', orderController::class);

