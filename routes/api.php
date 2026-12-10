<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\admin\AdminAuthController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\ProductController;

// Public Authentication Routes
Route::post('/user/register', [UserAuthController::class, 'register']);
Route::post('/user/login', [UserAuthController::class, 'authenticate']);
Route::post('/admin/login', [AdminAuthController::class, 'authenticate']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    // Authenticated User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Category APIs
    Route::post('/admin/categories', [CategoryController::class, 'store']);
    Route::get('/admin/categories', [CategoryController::class, 'index']);
    Route::get('/admin/categories/{id}', [CategoryController::class, 'show']);
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    // Dishes Api
    Route::post('/admin/product', [ProductController::class, 'store']);
    Route::get('/admin/product', [ProductController::class, 'index']);
    Route::get('/admin/product/{id}', [ProductController::class, 'show']);
    Route::put('/admin/product/{id}', [ProductController::class, 'update']);
    Route::delete('/admin/product/{id}', [ProductController::class, 'destroy']);
    

});