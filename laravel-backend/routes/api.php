<?php

use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Http\Controllers\Api\V1\AuthController;

Route::middleware('auth:api')->group(function () {
    Route::post('/v1/auth/logout', [AuthController::class, 'logout']);
});

Route::get('/products', function () {
    return Product::all();
});