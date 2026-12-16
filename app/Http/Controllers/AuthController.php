<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'unique:users,email',
            ],
            'phone' => [
                'required',
                'regex:/^09[0-9]{8}$/'
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
            'city' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
            ],
            'preferred_style' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u',
            ],
        ], [
            'name.required' => 'Name is required.',
            'name.regex' => 'Name must contain letters only.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Phone number must start with 09 and contain exactly 10 digits.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'city.regex' => 'City must contain letters only.',
            'preferred_style.regex' => 'Preferred style must contain letters only.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'role' => 'client',
            ]);

            Client::create([
                'user_id' => $user->getKey(),
                'city' => $validated['city'] ?? null,
                'preferred_style' => $validated['preferred_style'] ?? null,
            ]);

            return $user;
        });

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return $this->authenticatedResponse($user, 'Account created successfully.', 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid email or password.',
            ], 401);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return $this->authenticatedResponse($user, 'Login successful.', 200);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (!$request->expectsJson()) {
            return redirect('/');
        }

        return response()->json([
            'message' => 'Logout successful.',
        ], 200);
    }
    private function authenticatedResponse(User $user, string $message, int $status): JsonResponse
    {
        $dashboardRoutes = [
            'client' => 'client.dashboard',
            'engineer' => 'engineer.dashboard',
            'company' => 'company.dashboard',
            'admin' => 'admin.dashboard',
        ];
        $role = $user->getAttribute('role');
        $routeName = \is_string($role) ? ($dashboardRoutes[$role] ?? null) : null;
        $redirectUrl = $routeName && Route::has($routeName)
            ? route($routeName)
            : route('home');

        return response()->json([
            'message' => $message,
            'user' => $user,
            'redirect_url' => $redirectUrl,
        ], $status);
    }
}
