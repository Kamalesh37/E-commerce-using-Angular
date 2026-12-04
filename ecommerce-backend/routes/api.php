<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

// Public Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public Product routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/laptops', [ProductController::class, 'laptops']);
Route::get('/mobiles', [ProductController::class, 'mobiles']);
Route::get('/televisions', [ProductController::class, 'televisions']);
Route::get('/env-test', function () {
    return response()->json([
        'env_DB_HOST' => env('DB_HOST'),
        'env_DB_PORT' => env('DB_PORT'),
        'env_DB_DATABASE' => env('DB_DATABASE'),

        'config_DB_HOST' => config('database.connections.pgsql.host'),
        'config_DB_PORT' => config('database.connections.pgsql.port'),
        'config_DB_DATABASE' => config('database.connections.pgsql.database'),
    ]);
});

// Protected Auth routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Auth controlled routes
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/user/orders', [OrderController::class, 'index']);
    
    // Cart controlled routes
    Route::get('/user/cart', [CartController::class, 'index']);
    Route::post('/user/cart/sync', [CartController::class, 'sync']);
    Route::post('/user/cart', [CartController::class, 'store']);
    Route::put('/user/cart/{id}', [CartController::class, 'updateQuantity']);
    Route::delete('/user/cart/clear', [CartController::class, 'clear']);
    Route::delete('/user/cart/{id}', [CartController::class, 'destroy']);

    Route::post('/logout', [AuthController::class, 'logout']);
});
