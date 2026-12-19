<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\Project;
use App\Http\Controllers\CreateProjectController;
use App\Http\Controllers\VisionController;
use App\Models\Company;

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

Route::get('/companies', function (Request $request) {
    $query = Company::query();

    if ($request->filled('q')) {
        $q = trim((string) $request->input('q'));
        $query->where(function ($builder) use ($q) {
            $builder->where('company_name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->orWhere('search_aliases', 'like', "%{$q}%");
        });
    }

    if ($request->filled('min_rating')) {
        $minRating = (float) $request->input('min_rating');
        $query->where('rating', '>=', $minRating);
    }

    $companies = $query->orderByDesc('rating')
        ->orderByDesc('company_id')
        ->get();

    return view('client.companies.index', compact('companies'));
})->middleware(['auth:web', 'role:client'])
    ->name('client.companies.index');

Route::get('/companies/{companyId}', function (int $companyId) {
    $company = Company::query()
        ->where('company_id', $companyId)
        ->firstOrFail();

    return view('client.companies.show', compact('company'));
})->middleware(['auth:web', 'role:client'])
    ->name('client.companies.show');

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
