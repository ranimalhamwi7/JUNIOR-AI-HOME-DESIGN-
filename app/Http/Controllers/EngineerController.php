<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Engineer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class EngineerController extends Controller
{
    // Admin creates a new Engineer account
    public function store(Request $request)
    {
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

            'specialization' => [
                'nullable',
                'string',
                'max:255'
            ],

            'experience_years' => [
                'nullable',
                'integer',
                'min:0'
            ],
        ]);

        $engineer = DB::transaction(function () use ($validated) {

            // Create User account
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'role' => 'engineer',
            ]);

            // Create Engineer profile
            $engineer = Engineer::create([
                'user_id' => $user->user_id,
                'specialization' => $validated['specialization'] ?? null,
                'experience_years' => $validated['experience_years'] ?? null,
            ]);

            return $engineer->load('user');
        });

        return response()->json([
            'message' => 'Engineer account created successfully.',
            'engineer' => $engineer,
        ], 201);
    }

    // Engineer views his own profile
    public function profile(Request $request)
    {
        $user = $request->user();

        $engineer = Engineer::with('user')
            ->where('user_id', $user->user_id)
            ->first();

        if (!$engineer) {
            return response()->json([
                'message' => 'Engineer profile not found.'
            ], 404);
        }

        // Convert stored image paths to public URLs
        $imagePaths = json_decode(
            $engineer->portfolio_images ?? '[]',
            true
        ) ?? [];

        $engineer->portfolio_images = array_map(
            fn ($path) => asset('storage/' . $path),
            $imagePaths
        );

        return response()->json([
            'message' => 'Engineer profile retrieved successfully.',
            'engineer' => $engineer
        ], 200);
    }

    // Engineer updates his own profile
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $engineer = Engineer::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$engineer) {
            return response()->json([
                'message' => 'Engineer profile not found.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\s]+$/u'
            ],

            'phone' => [
                'sometimes',
                'required',
                'regex:/^09[0-9]{8}$/'
            ],

            'specialization' => [
                'sometimes',
                'nullable',
                'string',
                'max:255'
            ],

            'experience_years' => [
                'sometimes',
                'nullable',
                'integer',
                'min:0'
            ],
           'portfolio_description' => [
                'sometimes',
                'nullable',
                'string'
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $user,
            $engineer
        ) {

            // Update User information
            $user->update([
                'name' => $validated['name'] ?? $user->name,
                'phone' => $validated['phone'] ?? $user->phone,
            ]);

            // Update Engineer information
            $engineer->update([
                'specialization' =>
                    $validated['specialization'] ?? $engineer->specialization,

                'experience_years' =>
                    $validated['experience_years'] ?? $engineer->experience_years,

                'portfolio_description' =>
                    $validated['portfolio_description'] ?? $engineer->portfolio_description,
            ]);
        });

        return response()->json([
            'message' => 'Engineer profile updated successfully.',
            'engineer' => $engineer->fresh()->load('user')
        ], 200);
    }

    // Engineer uploads portfolio images
    public function uploadPortfolioImages(Request $request)
    {
        $user = $request->user();

        $engineer = Engineer::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$engineer) {
            return response()->json([
                'message' => 'Engineer profile not found.'
            ], 404);
        }

        $validated = $request->validate([
            'images' => [
                'required',
                'array',
                'min:1',
                'max:10'
            ],

            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],
        ]);

        $paths = json_decode(
            $engineer->portfolio_images ?? '[]',
            true
        ) ?? [];

        foreach ($validated['images'] as $image) {
            $paths[] = $image->store(
                'engineer-portfolios',
                'public'
            );
        }

        $engineer->update([
            'portfolio_images' => json_encode($paths),
        ]);

        return response()->json([
            'message' => 'Portfolio images uploaded successfully.',

            'portfolio_images' => array_map(
                fn ($path) => asset('storage/' . $path),
                $paths
            ),
        ], 200);
    }
    // Engineer deletes one portfolio image
public function deletePortfolioImage(Request $request)
{
    $user = $request->user();

    $engineer = Engineer::where(
        'user_id',
        $user->user_id
    )->first();

    if (!$engineer) {
        return response()->json([
            'message' => 'Engineer profile not found.'
        ], 404);
    }

    $validated = $request->validate([
        'image' => ['required', 'string'],
    ]);

    $paths = json_decode(
        $engineer->portfolio_images ?? '[]',
        true
    ) ?? [];

    $imagePath = $validated['image'];

    if (!in_array($imagePath, $paths, true)) {
        return response()->json([
            'message' => 'Image not found in portfolio.'
        ], 404);
    }

    // Delete image from public storage
    \Illuminate\Support\Facades\Storage::disk('public')
        ->delete($imagePath);

    // Remove image path from portfolio
    $paths = array_values(array_filter(
        $paths,
        fn ($path) => $path !== $imagePath
    ));

    $engineer->update([
        'portfolio_images' => json_encode($paths),
    ]);

    return response()->json([
        'message' => 'Portfolio image deleted successfully.',
        'portfolio_images' => array_map(
            fn ($path) => asset('storage/' . $path),
            $paths
        ),
    ], 200);
}

    // Engineer views his assigned projects
    public function assignedProjects(Request $request)
    {
        $user = $request->user();

        $engineer = Engineer::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$engineer) {
            return response()->json([
                'message' => 'Engineer profile not found.'
            ], 404);
        }

        $projects = $engineer->projects()
            ->with(['house', 'client.user'])
            ->get();

        return response()->json([
            'message' => 'Assigned projects retrieved successfully.',
            'projects' => $projects
        ], 200);
    }
    // Engineer updates the status of his assigned project
public function updateProjectStatus(Request $request, $projectId)
{
    $user = $request->user();

    $engineer = Engineer::where(
        'user_id',
        $user->user_id
    )->first();

    if (!$engineer) {
        return response()->json([
            'message' => 'Engineer profile not found.'
        ], 404);
    }

    $project = $engineer->projects()
        ->where('projects.project_id', $projectId)
        ->first();

    if (!$project) {
        return response()->json([
            'message' => 'Project not found or not assigned to you.'
        ], 404);
    }

    $validated = $request->validate([
        'status' => [
            'required',
            'in:pending,in_progress,completed'
        ],
    ]);

    $project->update([
        'status' => $validated['status']
    ]);

    return response()->json([
        'message' => 'Project status updated successfully.',
        'project_id' => $project->project_id,
        'status' => $project->status
    ], 200);
}

}