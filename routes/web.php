<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.index')->name('home');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::get('/create-project', function () {
    return view('client.create-project');
});

Route::get('/my-projects', function () {
    return view('client.my-projects');
});

Route::view('/ai-chat-demo', 'ai-chat-demo');
