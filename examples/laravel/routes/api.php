<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [TokenController::class, 'store'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [TokenController::class, 'destroy']);
    Route::apiResource('products', ProductController::class);
});
