<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\CostEstimationController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\EngineerController;
use App\Http\Controllers\EngineerRecommendationController;
use App\Http\Controllers\CompanyRecommendationController;
use App\Http\Controllers\ProductRecommendationController;
use App\Http\Controllers\AI\CostEstimationRequestController;


// ========================================
// Session Authentication Routes
// ========================================

Route::middleware('web')->group(function () {

    // Register & Login
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Session Logout & AI Chat
    Route::middleware('auth:web')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        // AI Chat
        Route::post('/ai-chat', [\App\Http\Controllers\AIChatController::class, 'sendMessage']);
        Route::get('/ai-chat/conversations', [\App\Http\Controllers\AIChatController::class, 'index']);
        Route::get('/ai-chat/conversations/{id}', [\App\Http\Controllers\AIChatController::class, 'show']);
        Route::delete('/ai-chat/conversations/{id}', [\App\Http\Controllers\AIChatController::class, 'destroy']);
    });
});


// ========================================
// Token Authentication Routes
// ========================================

Route::middleware(['web', 'auth:web'])->group(function () {

    // ========================================
    // Ordinary Chat Routes
    // ========================================

    Route::post('/conversations', [ChatController::class, 'store']);
    Route::get('/conversations', [ChatController::class, 'index']);
    Route::get('/conversations/{conversationId}', [ChatController::class, 'show']);
    Route::post('/conversations/{conversationId}/messages', [ChatController::class, 'sendMessage']);
    Route::put('/messages/{messageId}/read', [ChatController::class, 'markAsRead']);
    Route::get('/messages/unread-count', [ChatController::class, 'unreadCount']);


    // ========================================
    // Notification Routes
    // ========================================

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::put('/notifications/{notificationId}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{notificationId}', [NotificationController::class, 'destroy']);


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
        // Display all available engineers
        Route::get('/engineers', [ProjectController::class, 'availableEngineers']);

        // Display a specific engineer profile for the client
        Route::get('/engineers/{engineerId}', [ProjectController::class, 'showEngineer']);

        // Assign an engineer to a client project
        Route::post('/projects/{projectId}/engineers', [ProjectController::class, 'assignEngineer']);

        // Cost Estimation Routes
        Route::get('/cost-estimations', [CostEstimationController::class, 'index']);
        Route::post('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'store']);
        Route::get('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'show']);
        Route::put('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'update']);
        Route::delete('/projects/{projectId}/cost-estimation', [CostEstimationController::class, 'destroy']);
        // AI Cost Estimation Request
        Route::post('/cost-estimations', [CostEstimationRequestController::class, 'store']);
        // Design Routes
        Route::get('/designs', [DesignController::class, 'index']);
        Route::get('/projects/{projectId}/designs', [DesignController::class, 'show']);
        Route::post('/projects/{projectId}/designs', [DesignController::class, 'store']);
        Route::put('/projects/{projectId}/designs/{designId}', [DesignController::class, 'update']);
        Route::delete('/projects/{projectId}/designs/{designId}', [DesignController::class, 'destroy']);

        // Client Product Routes
        Route::get('/products', [ProductController::class, 'index']);
        Route::get('/products/{productId}', [ProductController::class, 'show']);
        Route::put('/offers/{proposalId}/respond', [ProposalController::class, 'respondToOffer']);

        Route::get('/projects/{projectId}/recommended-engineers', [EngineerRecommendationController::class, 'index']);
        Route::get('/projects/{projectId}/recommended-companies', [CompanyRecommendationController::class, 'index']);
        Route::get('/projects/{projectId}/recommended-products', [ProductRecommendationController::class, 'index']);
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

        // Company Profile Routes
        Route::get('/dashboard', [CompanyController::class, 'dashboard']);
        Route::get('/profile', [CompanyController::class, 'show']);
        Route::put('/profile', [CompanyController::class, 'update']);

        Route::get('/published-projects', [CompanyController::class, 'publishedProjects']);

        // Company Proposal Routes
        Route::get('/proposals', [ProposalController::class, 'companyIndex']);
        Route::post('/projects/{projectId}/proposals', [ProposalController::class, 'companyStore']);
        Route::delete('/proposals/{proposalId}', [ProposalController::class, 'companyDestroy']);
        Route::get('/requests', [ProposalController::class, 'companyRequests']);
        Route::put('/proposals/{proposalId}', [ProposalController::class, 'companyUpdate']);
    });


    // ========================================
    // Engineer Routes
    // ========================================

    Route::middleware('role:engineer')->prefix('engineer')->group(function () {

        Route::get('/profile', [EngineerController::class, 'profile']);
        Route::put('/profile', [EngineerController::class, 'updateProfile']);
        Route::post('/profile/photo', [EngineerController::class, 'uploadProfilePhoto']);
        Route::delete('/profile/photo', [EngineerController::class, 'deleteProfilePhoto']);
        Route::post('/portfolio/images', [EngineerController::class, 'uploadPortfolioImages']);
        Route::delete('/portfolio/images', [EngineerController::class, 'deletePortfolioImage']);
        Route::get('/projects', [EngineerController::class, 'assignedProjects']);
        Route::put('/projects/{projectId}/status', [EngineerController::class, 'updateProjectStatus']);
    });


    // ========================================
    // Admin Routes
    // ========================================

    Route::middleware('role:admin')->prefix('admin')->group(function () {

        Route::post('/engineers', [EngineerController::class, 'store']);
    });
});
