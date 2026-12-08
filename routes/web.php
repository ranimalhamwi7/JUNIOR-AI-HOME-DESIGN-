<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/create-project', function () {
    return view('client.create-project');
});

Route::get('/my-projects', function () {
    return view('client.my-projects');
});

Route::view('/ai-chat-demo', 'ai-chat-demo');
