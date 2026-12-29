<?php

namespace App\Http\Controllers;

use App\Models\Engineer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AdminEngineerController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'assignment' => ['nullable', 'in:all,assigned,unassigned'],
        ]);

        $search = trim($validated['search'] ?? '');
        $assignment = $validated['assignment'] ?? 'all';
        $searchLower = mb_strtolower($search);

        $query = Engineer::query()
            ->with('user')
            ->withCount('projects')
            ->when($search !== '', function ($q) use ($search, $searchLower) {
                $prefix = $search . '%';
                $wordPrefix = '% ' . $search . '%';
                $numeric = ctype_digit($search) ? (int) $search : null;

                $q->where(function ($sub) use ($prefix, $wordPrefix, $numeric) {
                    $sub->where('specialization', 'like', $prefix)
                        ->orWhere('specialization', 'like', $wordPrefix)
                        ->orWhere('portfolio_description', 'like', $prefix)
                        ->orWhere('portfolio_description', 'like', $wordPrefix)
                        ->orWhereHas('user', function ($u) use ($prefix, $wordPrefix) {
                            $u->where('name', 'like', $prefix)
                                ->orWhere('name', 'like', $wordPrefix)
                                ->orWhere('email', 'like', $prefix)
                                ->orWhere('phone', 'like', $prefix);
                        });

                    if ($numeric !== null) {
                        $sub->orWhere('engineer_id', $numeric)
                            ->orWhere('experience_years', $numeric);
                    }
                });

                $q->orderByRaw(
                    'CASE
                        WHEN LOWER(COALESCE(specialization, "")) LIKE ? THEN 0
                        WHEN LOWER(COALESCE(specialization, "")) LIKE ? THEN 1
                        WHEN EXISTS (
                            SELECT 1 FROM users
                            WHERE users.user_id = engineers.user_id
                            AND (LOWER(users.name) LIKE ? OR LOWER(users.name) LIKE ?)
                        ) THEN 2
                        ELSE 3
                    END',
                    [
                        $searchLower . '%',
                        '% ' . $searchLower . '%',
                        $searchLower . '%',
                        '% ' . $searchLower . '%',
                    ]
                );
            })
            ->when($assignment === 'assigned', fn($q) => $q->has('projects'))
            ->when($assignment === 'unassigned', fn($q) => $q->doesntHave('projects'))
            ->orderByDesc('engineer_id');

        $engineers = $query->paginate(15)->withQueryString();

        $totalEngineers = Engineer::query()->count();
        $engineersWithProjects = Engineer::query()->has('projects')->count();
        $engineersWithoutProjects = Engineer::query()->doesntHave('projects')->count();

        return view('admin.engineers', [
            'engineers' => $engineers,
            'search' => $search,
            'assignment' => $assignment,
            'stats' => [
                'total' => $totalEngineers,
                'with_projects' => $engineersWithProjects,
                'without_projects' => $engineersWithoutProjects,
            ],
        ]);
    }

    public function show(Engineer $engineer)
    {
        $engineer->load('user')->loadCount('projects');

        $rawPaths = json_decode($engineer->portfolio_images ?? '[]', true);
        $portfolioImages = is_array($rawPaths)
            ? array_values(array_map(fn($p) => asset('storage/' . ltrim((string) $p, '/')), $rawPaths))
            : [];

        $photoPath = $engineer->user?->profile_photo_path;
        $photoUrl = ($photoPath && trim($photoPath) !== '')
            ? asset('storage/' . ltrim($photoPath, '/'))
            : null;

        return response()->json([
            'engineer' => [
                'engineer_id' => $engineer->engineer_id,
                'specialization' => $engineer->specialization,
                'experience_years' => $engineer->experience_years,
                'portfolio_description' => $engineer->portfolio_description,
                'portfolio_images' => $portfolioImages,
                'projects_count' => (int) $engineer->projects_count,
                'created_at' => $engineer->created_at?->format('M j, Y'),
                'user' => [
                    'name' => $engineer->user?->name,
                    'email' => $engineer->user?->email,
                    'phone' => $engineer->user?->phone,
                    'profile_photo_url' => $photoUrl,
                ],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^09[0-9]{8}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'specialization' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
        ]);

        $engineer = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'role' => 'engineer',
            ]);

            return Engineer::create([
                'user_id' => $user->user_id,
                'specialization' => $validated['specialization'] ?? null,
                'experience_years' => $validated['experience_years'] ?? null,
            ])->load('user');
        });

        return response()->json([
            'message' => 'Engineer account created successfully.',
            'engineer' => $engineer,
        ], 201);
    }

    public function update(Request $request, Engineer $engineer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s]+$/u'],
            'phone' => ['required', 'regex:/^09[0-9]{8}$/'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'portfolio_description' => ['nullable', 'string'],
        ]);

        $engineer->load('user');

        DB::transaction(function () use ($validated, $engineer) {
            if ($engineer->user) {
                $engineer->user->update([
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                ]);
            }

            $engineer->update([
                'specialization' => $validated['specialization'] ?? null,
                'experience_years' => $validated['experience_years'] ?? null,
                'portfolio_description' => $validated['portfolio_description'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Engineer profile updated successfully.',
            'engineer' => $engineer->fresh()->load('user')->loadCount('projects'),
        ]);
    }

    public function destroy(Engineer $engineer)
    {
        $result = DB::transaction(function () use ($engineer) {
            $lockedEngineer = Engineer::query()
                ->whereKey($engineer->getKey())
                ->lockForUpdate()
                ->with('user')
                ->withCount('projects')
                ->first();

            if (! $lockedEngineer) {
                return [
                    'status' => 404,
                    'message' => 'Engineer account not found.',
                ];
            }

            if ((int) $lockedEngineer->projects_count > 0) {
                return [
                    'status' => 409,
                    'message' => 'This engineer has assigned projects and cannot be deleted until assignments are resolved.',
                ];
            }

            $user = $lockedEngineer->user;
            $lockedEngineer->delete();

            if ($user && $user->role === 'engineer') {
                $user->delete();
            }

            return [
                'status' => 200,
                'message' => 'Engineer account deleted successfully.',
            ];
        });

        return response()->json([
            'message' => $result['message'],
        ], $result['status']);
    }
}
