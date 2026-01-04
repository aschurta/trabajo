<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserAdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Product routes
Route::resource('products', ProductController::class);

// Category routes
Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('categories/create', [CategoryController::class, 'index'])->name('categories.create');

// Internal Users routes
Route::get('internal-users', [UserAdminController::class, 'index'])->name('internal-users.index');
Route::get('internal-users/create', [UserAdminController::class, 'create'])->name('internal-users.create');
Route::post('internal-users', [UserAdminController::class, 'store'])->name('internal-users.store');
