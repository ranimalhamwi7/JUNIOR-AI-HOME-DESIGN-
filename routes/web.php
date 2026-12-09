
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;

Route::view('/', 'landing.index')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/client/dashboard', function (Request $request) {
    $user = $request->user();
    abort_unless($user && $user->getAttribute('role') === 'client', 403);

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
})->middleware('auth:web')->name('client.dashboard');

Route::view('/ai-chat-demo', 'ai-chat-demo');
