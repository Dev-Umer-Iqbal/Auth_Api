<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// Lisa Smith Project API Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);   // Fetch Data
    Route::post('/update', [AuthController::class, 'update']);    // Update Data
    Route::delete('/delete', [AuthController::class, 'destroy']); // Delete Account
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/categories/add', [ProductController::class, 'storeCategory']);
    Route::post('/categories/update/{id}', [ProductController::class, 'updateCategory']); // PM ke mutabiq POST use kiya
    Route::delete('/categories/{id}', [ProductController::class, 'deleteCategory']);
});

Route::get('/categories', [ProductController::class, 'getCategories']);
Route::get('/products', [ProductController::class, 'getProducts']);

// Sirf Admin/Logged-in user hi naya product add kar sake (Token needed)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/products/add', [ProductController::class, 'storeProduct']);
    Route::post('/products/update/{id}', [ProductController::class, 'updateProduct']); // PM style POST update
    Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);
});