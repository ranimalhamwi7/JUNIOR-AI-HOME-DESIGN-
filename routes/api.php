<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HouseController;
// ========================================
// Public Routes (No Login Required)
// ========================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// ========================================
// Authenticated Routes (Login Required)
// ========================================

Route::middleware('auth:sanctum')->group(function () {

    // Logout - All Authenticated Users
    Route::post('/logout', [AuthController::class, 'logout']);


    // ========================================
    // Client Routes
    // ========================================

   Route::middleware('role:client')->prefix('client')->group(function () {

    // Add a new house
    Route::post('/houses', [HouseController::class, 'store']);

});
    // ========================================
    // Company Routes
    // ========================================

    Route::middleware('role:company')->prefix('company')->group(function () {

        // Company routes will be added here later

    });


    // ========================================
    // Engineer Routes
    // ========================================

    Route::middleware('role:engineer')->prefix('engineer')->group(function () {

        // Engineer routes will be added here later

    });


    // ========================================
    // Admin Routes
    // ========================================

    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // Admin routes will be added here later

    });

});