<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/',         [ProductController::class, 'index'])->name('products.index');

// Cart pages
Route::get('/cart',      [CartController::class, 'index'])->name('cart.index');
Route::delete('/cart',   [CartController::class, 'clear'])->name('cart.clear');

// Cart AJAX
Route::post('/cart/add',    [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Coupon
Route::post('/coupon/apply',  [CartController::class, 'applyCoupon'])->name('coupon.apply');
Route::delete('/coupon',      [CartController::class, 'removeCoupon'])->name('coupon.remove');

// Premium toggle (demo)
Route::post('/premium/toggle', [CartController::class, 'togglePremium'])->name('premium.toggle');
