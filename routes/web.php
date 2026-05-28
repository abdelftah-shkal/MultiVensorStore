<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Store\CartController;
use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index'])
->name('home');

Route::get('/products', [ProductController::class, 'index'])
->name('products.index');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])
->name('products.show');

Route::resource('cart', CartController::class)->names('cart');
// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
//     Route::resource('dashboard', AdminController::class);
// });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/dashboard.php';
