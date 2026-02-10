<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Lisa Smith Project API Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);   // Fetch Data
    Route::put('/update', [AuthController::class, 'update']);    // Update Data
    Route::delete('/delete', [AuthController::class, 'destroy']); // Delete Account
    Route::post('/logout', [AuthController::class, 'logout']);
});