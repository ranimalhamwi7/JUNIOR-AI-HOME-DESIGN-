<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\CostEstimationController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ProductController;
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

    // Houses CRUD
    Route::get('/houses', [HouseController::class, 'index']);
    Route::post('/houses', [HouseController::class, 'store']);
    Route::get('/houses/{houseId}', [HouseController::class, 'show']);
    Route::put('/houses/{houseId}', [HouseController::class, 'update']);
    Route::delete('/houses/{houseId}', [HouseController::class, 'destroy']);

    // Project Routes
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::get('/projects/{projectId}', [ProjectController::class, 'show']);
    Route::put('/projects/{projectId}', [ProjectController::class, 'update']);
    Route::delete('/projects/{projectId}', [ProjectController::class, 'destroy']);

    // Proposal Routes
    Route::get('/proposals', [ProposalController::class, 'index']);
    Route::post('/projects/{projectId}/proposal', [ProposalController::class, 'store']);
    Route::get('/projects/{projectId}/proposal', [ProposalController::class, 'show']);
    Route::put('/projects/{projectId}/proposal', [ProposalController::class, 'update']);
    Route::delete('/projects/{projectId}/proposal', [ProposalController::class, 'destroy']);
    
    // Cost Estimation Routes

Route::get('/cost-estimations', [CostEstimationController::class, 'index']);

Route::post('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'store']);

Route::get('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'show']);

Route::put('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'update']);

Route::delete('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'destroy']);

// Design Routes
Route::get('/designs', [DesignController::class, 'index']);

Route::get('/projects/{projectId}/designs', [DesignController::class, 'show']);

Route::post('/projects/{projectId}/designs', [DesignController::class, 'store']);

Route::put('/projects/{projectId}/designs/{designId}', [DesignController::class, 'update']);

Route::delete('/projects/{projectId}/designs/{designId}', [DesignController::class, 'destroy']);
   
// Client Product Routes
Route::get('/products', [ProductController::class, 'index']);

Route::get('/products/{productId}', [ProductController::class, 'show']);

});
    // ========================================
    // Company Routes
    // ========================================

    Route::middleware('role:company')->prefix('company')->group(function () {

       // Company Product Routes
Route::get('/products', [ProductController::class, 'myProducts']);

Route::post('/products', [ProductController::class, 'store']);

Route::put('/products/{productId}', [ProductController::class, 'update']);

Route::delete('/products/{productId}', [ProductController::class, 'destroy']);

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