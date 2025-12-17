<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/**
 * Public user routes (for testing)
 */
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', function () {
        return response()->json(auth()->user());
    });

    Route::post('/logout', [AuthController::class, 'logout']);
    


    Route::apiResource('categories', CategoryController::class);

    Route::apiResource('products', ProductController::class);
    Route::post('/products/{id}/image', [ProductController::class, 'uploadImage']);
});
