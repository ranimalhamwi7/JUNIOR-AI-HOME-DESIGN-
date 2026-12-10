<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;

Route::view('/', 'landing.index')->name('home');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::get('/create-project', function () {
    return view('client.create-project');
});

Route::get('/my-projects', function () {

    if (!auth()->check()) {
        return redirect('/login');
    }

    $client = auth()->user()->client;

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
});

Route::get('/client/ai/chat', function () {

    if (!auth()->check()) {
        return redirect('/login');
    }

    return view('client.ai-chat-demo');
})->name('client.ai.chat');

Route::view('/ai-chat-demo', 'client.ai-chat-demo');

/*
|--------------------------------------------------------------------------
| Project Details Route
|--------------------------------------------------------------------------
*/

Route::get('/projects/{projectId}', function ($projectId) {

    if (!auth()->check()) {
        return redirect('/login');
    }

    $project = Project::with([
        'house',
        'designs',
        'costEstimation',
        'proposals'
    ])->findOrFail($projectId);

    return view('client.project-details', [
        'project'        => $project,
        'house'          => $project->house,
        'designs'        => $project->designs,
        'costEstimation' => $project->costEstimation,
        'offers'         => $project->proposals,
    ]);
})->name('client.projects.show');

/*
|--------------------------------------------------------------------------
| Preview Route
|--------------------------------------------------------------------------
*/

Route::get('/project-details-preview', function () {
    return view('client.project-details');
});
