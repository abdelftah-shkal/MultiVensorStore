<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\ProductController; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\checkoutController;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])
->name('home');

Route::get('/products', [ProductController::class, 'index'])
->name('products.index');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])
->name('products.show');
Route::get('/checkout', [checkoutController::class, 'create'])
->name('checkout');
Route::post('/checkout', [checkoutController::class, 'store'])
->name('checkout.store');

Route::resource('cart', CartController::class)->names('cart');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/dashboard.php';
