<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // =====================================
    // REGISTER - Create a new Client account
    // =====================================

    public function register(Request $request)
    {
        // Validate registration data
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u'
            ],

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255',
                'unique:users,email'
            ],

            'phone' => [
                'required',
                'regex:/^09[0-9]{8}$/'
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8)
            ],

            'city' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u'
            ],

            'preferred_style' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u'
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

        // Create User and Client together
        $user = DB::transaction(function () use ($validated) {

            // Create User
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'role' => 'client',
            ]);

            // Create Client
            Client::create([
                'user_id' => $user->user_id,
                'city' => $validated['city'] ?? null,
                'preferred_style' => $validated['preferred_style'] ?? null,
            ]);

            return $user;
        });

        // Create API Token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Account created successfully.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }


    // =====================================
    // LOGIN - Authenticate User
    // =====================================

    public function login(Request $request)
    {
        // Validate login data
        $credentials = $request->validate([

            'email' => [
                'required',
                'email'
            ],

            'password' => [
                'required',
                'string'
            ],

        ], [

            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',

        ]);

        // Find User by email
        $user = User::where('email', $credentials['email'])->first();

        // Check password
        if (!$user || !Hash::check($credentials['password'], $user->password)) {

            return response()->json([
                'message' => 'Invalid email or password.'
            ], 401);
        }

        // Create API Token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }


    // =====================================
    // LOGOUT - Revoke Current API Token
    // =====================================

    public function logout(Request $request)
    {
        // Delete current API Token
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout successful.'
        ], 200);
    }
}