<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\catgoryController;
use App\Http\Controllers\Admin\AdminController;

Route::group([
    'prefix' => 'dashboard',
    'as' => 'dashboard.',
    'middleware' => 'auth',
], function () {
    Route::resource('categories', catgoryController::class);
    Route::resource('admins', AdminController::class);
});
