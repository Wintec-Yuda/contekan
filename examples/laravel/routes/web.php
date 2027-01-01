<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductReportController;
use App\Http\Controllers\ProductTagController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');

Route::resource('products', ProductController::class)->except('show');

Route::get('/products/{product}/tags', [ProductTagController::class, 'edit'])->name('products.tags.edit');
Route::put('/products/{product}/tags', [ProductTagController::class, 'update'])->name('products.tags.update');

Route::get('/products/{product}/image', [ProductImageController::class, 'edit'])->name('products.image.edit');
Route::put('/products/{product}/image', [ProductImageController::class, 'update'])->name('products.image.update');
Route::delete('/products/{product}/image', [ProductImageController::class, 'destroy'])->name('products.image.destroy');

Route::get('/reports/products/pdf', [ProductReportController::class, 'pdf'])->name('reports.products.pdf');
Route::get('/reports/products/excel', [ProductReportController::class, 'excel'])->name('reports.products.excel');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1'); // 5 kali per menit
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
