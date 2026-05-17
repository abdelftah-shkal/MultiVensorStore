<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\catgoryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;

Route::group([
    'prefix' => 'dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth','admin:admin,super_admin']
], function () {
    Route::get('categories/trash', [catgoryController::class, 'trash'])->name('categories.trash');
    Route::put('categories/{category}/restore', [catgoryController::class, 'restore'])->name('categories.restore');
    Route::delete('categories/{category}/force-delete', [catgoryController::class, 'forceDelete'])->name('categories.forceDelete');
    Route::resource('categories', catgoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('admins', AdminController::class);
});
