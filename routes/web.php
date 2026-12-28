<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\Project;
use App\Http\Controllers\CreateProjectController;
use App\Http\Controllers\VisionController;
use App\Http\Controllers\ClientProfileController;

Route::view('/', 'landing.index')->name('home');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/client/dashboard', function (Request $request) {

    $user = $request->user();

    $client = $user->client;

    $clientProfile = [
        'user_id' => $user->getKey(),
        'client_id' => $client ? $client->getKey() : null,
        'name' => $user->getAttribute('name'),
        'email' => $user->getAttribute('email'),
        'phone' => $user->getAttribute('phone'),
        'role' => $user->getAttribute('role'),
        'city' => $client ? $client->getAttribute('city') : null,
        'preferred_style' => $client ? $client->getAttribute('preferred_style') : null,
    ];

    return view('client.dashboard', compact('clientProfile'));
})->middleware(['auth:web', 'role:client'])
    ->name('client.dashboard');

Route::get('/create-project', function () {
    return view('client.create-project');
})->middleware(['auth:web', 'role:client'])
    ->name('client.projects.create');

Route::post('/create-project/save', [CreateProjectController::class, 'store'])
    ->middleware(['auth:web', 'role:client'])
    ->name('client.projects.store');

Route::get('/my-projects', function (Request $request) {

    $client = $request->user()->client;

    if (!$client) {
        return view('client.my-projects', [
            'projects' => collect([])
        ]);
    }

    $projects = $client->projects()
        ->with('house')
        ->latest()
        ->get();

    return view('client.my-projects', compact('projects'));
})->middleware(['auth:web', 'role:client'])
    ->name('client.projects.index');

Route::get('/projects/{projectId}', function (Request $request, int $projectId) {

    $project = $request->user()->client
        ->projects()
        ->with([
            'house',
            'house.propertyImages',
            'designs',
            'vision.images.room',
            'costEstimation',
            'proposals'
        ])
        ->where('project_id', $projectId)
        ->firstOrFail();

    $house = $project->house;

    $house->load('propertyImages');

    return view('client.project-details', [
        'project' => $project,
        'house' => $house,
        'designs' => $project->designs,
        'vision' => $project->vision,
        'costEstimation' => $project->costEstimation,
        'offers' => $project->proposals,
    ]);
})->middleware(['auth:web', 'role:client'])
    ->name('client.projects.show');

Route::post('/projects/{projectId}/vision/generate', [VisionController::class, 'generate'])
    ->middleware(['auth:web', 'role:client'])
    ->name('client.projects.vision.generate');

Route::get('/client/ai/chat', function () {
    return view('client.ai-chat-demo');
})->middleware(['auth:web', 'role:client'])
    ->name('client.ai.chat');

Route::view('/ai-chat-demo', 'client.ai-chat-demo')
    ->middleware(['auth:web', 'role:client']);

Route::get('/project-details-preview', function () {
    return view('client.project-details');
});

Route::view('/cost-estimation-demo', 'cost-estimation-demo')
    ->middleware('auth');

// ========================================
// Client Profile, Proposals & Engineers Routes
// ========================================

Route::middleware(['auth:web', 'role:client'])->group(function () {

    Route::get('/client/profile', [ClientProfileController::class, 'show'])
        ->name('client.profile');

    Route::put('/client/profile', [ClientProfileController::class, 'update'])
        ->name('client.profile.update');

    Route::put('/client/profile/password', [ClientProfileController::class, 'updatePassword'])
        ->name('client.profile.password');

    Route::post('/client/profile/photo', [ClientProfileController::class, 'uploadPhoto'])
        ->name('client.profile.photo.upload');

    Route::delete('/client/profile/photo', [ClientProfileController::class, 'destroyPhoto'])
        ->name('client.profile.photo.destroy');

    Route::prefix('client')
        ->name('client.')
        ->group(function () {
            Route::view('/proposals', 'client.offers')->name('proposals');
            Route::view('/proposals/compare', 'client.compare-offers')->name('proposals.compare');
            Route::view('/engineers', 'client.engineers')->name('engineers');
            Route::get('/engineers/{engineerId}', function (int $engineerId) {
                return view('client.engineer-profile', [
                    'engineerId' => $engineerId,
                ]);
            })->whereNumber('engineerId')->name('engineers.show');
        });
});
Route::middleware(['auth:web', 'role:engineer'])->group(function () {

    Route::get('/engineer/dashboard', function () {
        return view('engineer.dashboard');
    })->name('engineer.dashboard');

    Route::get('/engineer/profile', function () {
        return view('engineer.profile');
    })->name('engineer.profile');
});
