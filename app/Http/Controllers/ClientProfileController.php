<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ClientProfileController extends Controller
{
    public function show(Request $request): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->loadMissing('client');

        $client = $user->client;

        $parts = preg_split('/\s+/u', trim((string) $user->name)) ?: [];
        $initials = collect($parts)
            ->filter()
            ->take(2)
            ->map(fn(string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'A';

        return view('client.profile', [
            'user' => $user,
            'client' => $client,
            'initials' => $initials,
        ]);
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $userKey = $user->getKey();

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
                Rule::unique('users', 'email')->ignore($userKey, 'user_id'),
            ],
            'phone' => [
                'nullable',
                'regex:/^09[0-9]{8}$/',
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
            'name.regex' => 'Name must contain letters and spaces only.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'phone.regex' => 'Phone number must start with 09 and contain exactly 10 digits.',
            'city.regex' => 'City must contain letters and spaces only.',
            'preferred_style.regex' => 'Preferred style must contain letters and spaces only.',
        ]);

        [$updatedUser, $updatedClient] = DB::transaction(function () use ($userKey, $validated): array {
            /** @var User $freshUser */
            $freshUser = User::whereKey($userKey)->lockForUpdate()->firstOrFail();

            $freshUser->forceFill([
                'name' => trim($validated['name']),
                'email' => trim($validated['email']),
                'phone' => isset($validated['phone']) && $validated['phone'] !== ''
                    ? trim($validated['phone'])
                    : null,
            ])->save();

            $client = Client::where('user_id', $freshUser->getKey())->lockForUpdate()->first();

            $cityValue = isset($validated['city']) && trim($validated['city']) !== ''
                ? trim($validated['city'])
                : null;

            $styleValue = isset($validated['preferred_style']) && trim($validated['preferred_style']) !== ''
                ? trim($validated['preferred_style'])
                : null;

            if ($client) {
                $client->forceFill([
                    'city' => $cityValue,
                    'preferred_style' => $styleValue,
                ])->save();
            } else {
                $client = Client::create([
                    'user_id' => $freshUser->getKey(),
                    'city' => $cityValue,
                    'preferred_style' => $styleValue,
                ]);
            }

            return [$freshUser, $client];
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profile updated successfully.',
                'profile' => [
                    'name' => $updatedUser->name,
                    'email' => $updatedUser->email,
                    'phone' => $updatedUser->phone,
                    'role' => $updatedUser->role,
                    'member_since' => optional($updatedUser->created_at)->format('M Y'),
                    'city' => $updatedClient->city,
                    'preferred_style' => $updatedClient->preferred_style,
                ],
            ], 200);
        }

        return redirect()
            ->route('client.profile')
            ->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $userKey = $user->getKey();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Current password is required.',
            'password.required' => 'New password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters long.',
        ]);

        /** @var User $freshUser */
        $freshUser = User::whereKey($userKey)->firstOrFail();

        if (!Hash::check($validated['current_password'], $freshUser->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'The current password is incorrect.',
                    'errors' => [
                        'current_password' => ['The current password is incorrect.'],
                    ],
                ], 422);
            }

            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        DB::transaction(function () use ($freshUser, $validated): void {
            $freshUser->forceFill([
                'password' => $validated['password'],
            ])->save();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Password updated successfully.',
            ], 200);
        }

        return redirect()
            ->route('client.profile')
            ->with('password_status', 'Password updated successfully.');
    }

    public function uploadPhoto(Request $request): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $userKey = $user->getKey();

        $validated = $request->validate([
            'photo' => [
                'required',
                File::types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max(2048),
            ],
        ], [
            'photo.required' => 'Please select a profile photo.',
            'photo.mimes' => 'Only JPEG, PNG, and WebP images are allowed.',
            'photo.max' => 'Profile photo must not exceed 2MB.',
        ]);

        $newPath = $validated['photo']->store("profile-photos/{$userKey}", 'public');
        $oldPath = null;

        /** @var User $freshUser */
        $freshUser = DB::transaction(function () use ($userKey, $newPath, &$oldPath): User {
            /** @var User $lockedUser */
            $lockedUser = User::whereKey($userKey)->lockForUpdate()->firstOrFail();
            $oldPath = $lockedUser->profile_photo_path;

            $lockedUser->forceFill([
                'profile_photo_path' => $newPath,
            ])->save();

            return $lockedUser;
        });

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        $photoUrl = Storage::disk('public')->url($freshUser->profile_photo_path);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profile photo updated successfully.',
                'photo_url' => $photoUrl,
            ], 200);
        }

        return redirect()
            ->route('client.profile')
            ->with('status', 'Profile photo updated successfully.');
    }

    public function destroyPhoto(Request $request): JsonResponse|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $userKey = $user->getKey();

        $oldPath = null;

        DB::transaction(function () use ($userKey, &$oldPath): void {
            /** @var User $lockedUser */
            $lockedUser = User::whereKey($userKey)->lockForUpdate()->firstOrFail();
            $oldPath = $lockedUser->profile_photo_path;

            if ($oldPath !== null) {
                $lockedUser->forceFill([
                    'profile_photo_path' => null,
                ])->save();
            }
        });

        if ($oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Profile photo removed successfully.',
            ], 200);
        }

        return redirect()
            ->route('client.profile')
            ->with('status', 'Profile photo removed successfully.');
    }
}
