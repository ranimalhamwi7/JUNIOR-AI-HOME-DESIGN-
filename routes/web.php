<?php

use Illuminate\Support\Facades\Route;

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
