<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveReviewController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProductImportController;
use App\Http\Controllers\ProductReportController;
use App\Http\Controllers\ProductTableController;
use App\Http\Controllers\ProductTagController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\UserController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');

Route::get('/products/import', [ProductImportController::class, 'create'])->name('products.import.create');
Route::post('/products/import', [ProductImportController::class, 'store'])->name('products.import.store');

Route::get('/categories/{category}/products', fn (Category $category) => $category->products()->orderBy('name')->get(['id', 'name', 'price']))->name('categories.products');
Route::get('/products/picker', fn () => view('products.picker', ['categories' => Category::orderBy('name')->get()]))->name('products.picker');

Route::get('/products/table', [ProductTableController::class, 'index'])->name('products.table');
Route::get('/products/table/data', [ProductTableController::class, 'data'])->name('products.table.data');

Route::resource('products', ProductController::class)->except('show');
Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

Route::get('/products/{product}/tags', [ProductTagController::class, 'edit'])->name('products.tags.edit');
Route::put('/products/{product}/tags', [ProductTagController::class, 'update'])->name('products.tags.update');

Route::get('/products/{product}/image', [ProductImageController::class, 'edit'])->name('products.image.edit');
Route::put('/products/{product}/image', [ProductImageController::class, 'update'])->name('products.image.update');
Route::delete('/products/{product}/image', [ProductImageController::class, 'destroy'])->name('products.image.destroy');

Route::get('/reports/products/pdf', [ProductReportController::class, 'pdf'])->name('reports.products.pdf');
Route::get('/reports/products/excel', [ProductReportController::class, 'excel'])->name('reports.products.excel');
Route::get('/reports/sales', [SalesReportController::class, 'index'])->name('reports.sales');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1'); // 5 kali per menit
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
    Route::resource('leave-requests', LeaveRequestController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::put('/leave-requests/{leaveRequest}/review', [LeaveReviewController::class, 'update'])->name('leave-requests.review');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
