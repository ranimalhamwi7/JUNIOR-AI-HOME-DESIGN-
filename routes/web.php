<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\Project;
use App\Http\Controllers\CreateProjectController;
use App\Http\Controllers\VisionController;
use App\Models\Company;
use App\Http\Controllers\ClientProfileController;

Route::view('/', 'landing.index')->name('home');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/client/dashboard', function (Request $request) {

    $user = $request->user();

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
})->middleware(['auth:web', 'role:client'])
    ->name('client.dashboard');

Route::get('/company/dashboard', function (Request $request) {
    $user = $request->user();
    $previewMode = $user === null;

    $company = $previewMode
        ? Company::first()
        : ($user->getAttribute('role') === 'company'
            ? Company::where('user_id', $user->getKey())->first()
            : null);
    $companyId = $company?->getKey();

    $publishedProjectsCount = 0;
    $recentProjects = collect();

    $pendingOffersCount = 0;
    $acceptedOffersCount = 0;
    $recentOffers = collect();
    $productsCount = 0;

    if ($company) {
        $publishedProjectsQuery = Project::whereHas('proposals', function ($query) {
            $query->where('status', 'published');
        });
        $publishedProjectsCount = (clone $publishedProjectsQuery)->count();
        $recentProjects = (clone $publishedProjectsQuery)
            ->latest()
            ->take(3)
            ->get();

        if (! $previewMode && \Illuminate\Support\Facades\Schema::hasTable('offers') && $companyId) {
            $offersQuery = \Illuminate\Support\Facades\DB::table('offers')
                ->where('company_id', $companyId);

            $pendingOffersCount = (clone $offersQuery)->where('status', 'pending')->count();
            $acceptedOffersCount = (clone $offersQuery)->where('status', 'accepted')->count();
            $recentOffers = (clone $offersQuery)->latest()->take(3)->get();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('products') && $companyId) {
            $productsCount = \Illuminate\Support\Facades\DB::table('products')
                ->where('company_id', $companyId)
                ->count();
        }
    }

    $stats = [
        'published_projects' => $publishedProjectsCount,
        'pending_offers'     => $pendingOffersCount,
        'accepted_offers'    => $acceptedOffersCount,
        'products_count'     => $productsCount,
    ];

    return view('company.dashboard', compact('company', 'stats', 'recentProjects', 'recentOffers', 'previewMode'));
})->name('company.dashboard');

Route::get('/company/profile', function (Request $request) {
    $user = $request->user();

    if ($user && $user->getAttribute('role') === 'company') {
        $company = Company::with('user')->where('user_id', $user->getKey())->first();
    } elseif (! $user) {
        // Preview only while guest redirects are still unset (redirectGuestsTo is null
        // and CheckRole returns JSON). Guests may look at the first company.
        // A signed-in user with no company row must not fall through to Company::first().
        $company = Company::with('user')->first();
    } else {
        $company = null;
    }

    return view('company.profile', [
        'company' => $company,
        'previewMode' => $user === null,
    ]);
})->name('company.profile');

Route::put('/company/profile', function (Request $request) {
    $validated = $request->validate([
        'company_name' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'portfolio_images' => ['nullable', 'string'],
    ], [
        'company_name.required' => 'Company name is required.',
        'company_name.max' => 'Company name cannot exceed 255 characters.',
    ]);

    $user = $request->user();

    // Same preview rule as GET: never write Company::first() for a guest.
    if (! $user) {
        return redirect()
            ->route('company.profile')
            ->withInput()
            ->with('error', 'Preview mode is read-only. Sign in with a company account to save changes.');
    }

    $company = Company::where('user_id', $user->user_id)->first();

    if (! $company) {
        return redirect()
            ->route('company.profile')
            ->withInput()
            ->with('error', 'No company profile is linked to this account.');
    }

    $portfolio = trim((string) ($validated['portfolio_images'] ?? ''));
    $storedPortfolio = null;

    if ($portfolio !== '') {
        $decoded = json_decode($portfolio, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $items = array_values(array_filter(array_map(
                fn ($item) => is_string($item) ? trim($item) : '',
                $decoded
            )));
        } else {
            $items = array_values(array_filter(array_map(
                'trim',
                preg_split('/[\r\n,]+/u', $portfolio) ?: []
            )));
        }

        if (count($items) > 1) {
            $storedPortfolio = json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            $storedPortfolio = $items[0] ?? null;
        }
    }

    $description = trim((string) ($validated['description'] ?? ''));

    $company->update([
        'company_name' => trim($validated['company_name']),
        'description' => $description !== '' ? $description : null,
        'portfolio_images' => $storedPortfolio,
    ]);

    return redirect()
        ->route('company.profile')
        ->with('status', 'Company profile updated successfully.');
})->name('company.profile.update');

Route::get('/company/products', function (Request $request) {
    $user = $request->user();
    $company = $user === null
        ? Company::first()
        : ($user->getAttribute('role') === 'company'
            ? Company::where('user_id', $user->getKey())->first()
            : null);
    $products = $company
        ? $company->products()->latest()->get()
        : collect();
    $categoryOptions = array_values(array_unique(array_merge(
        \Illuminate\Support\Facades\DB::table('products')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all(),
        [
            'bedroom',
            'living_room',
            'kitchen',
            'bathroom',
            'appliances',
            'finishing',
            'construction',
            'labor',
            'decoration',
            'electrical',
            'plumbing',
            'outdoor',
            'other_furniture',
        ]
    )));

    return view('company.products', [
        'company' => $company,
        'products' => $products,
        'categoryOptions' => $categoryOptions,
        'previewMode' => $user === null,
    ]);
})->name('company.products.index');

Route::post('/company/products', function (Request $request) {
    $user = $request->user();
    if (! $user) {
        return redirect()->route('company.products.index')
            ->withInput()
            ->with('error', 'Preview mode is read-only. Sign in with a company account to add products.');
    }
    if ($user->role !== 'company') {
        return redirect()->route('company.products.index')
            ->withInput()
            ->with('error', 'Sign in with a company account to add products.');
    }

    $company = Company::where('user_id', $user->user_id)->first();
    if (! $company) {
        return redirect()->route('company.products.index')
            ->withInput()
            ->with('error', 'No company profile is linked to this account.');
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'price' => ['required', 'numeric', 'gt:0'],
        'description' => ['nullable', 'string'],
        'category' => ['required', 'string', 'max:255'],
        'category_custom' => ['nullable', 'required_if:category,__new_category__', 'string', 'max:255'],
        'product_code' => ['nullable', 'string', 'max:255'],
        'image_url' => ['nullable', 'string', 'max:2048'],
        'image_file' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
        'remove_image' => ['nullable', 'boolean'],
    ]);

    $validated['category'] = ($validated['category'] ?? null) === '__new_category__'
        ? trim($validated['category_custom'])
        : $validated['category'];

    if ($request->hasFile('image_file')) {
        $imagePath = $request->file('image_file')->store('products', 'public');
        if (! $imagePath) {
            return redirect()->route('company.products.index')
                ->withInput()
                ->with('error', 'The product image could not be uploaded. Please try again.');
        }
        $validated['image_url'] = $imagePath;
    } elseif ($request->boolean('remove_image')) {
        $validated['image_url'] = null;
    }
    unset($validated['category_custom'], $validated['image_file'], $validated['remove_image']);

    $company->products()->create($validated);

    return redirect()->route('company.products.index')
        ->with('status', 'Product added successfully.');
})->name('company.products.store');

Route::put('/company/products/{productId}', function (Request $request, int $productId) {
    $user = $request->user();
    if (! $user) {
        return redirect()->route('company.products.index')
            ->withInput()
            ->with('error', 'Preview mode is read-only. Sign in with a company account to update products.');
    }
    if ($user->role !== 'company') {
        return redirect()->route('company.products.index')
            ->withInput()
            ->with('error', 'Sign in with a company account to update products.');
    }

    $company = Company::where('user_id', $user->user_id)->first();
    if (! $company) {
        return redirect()->route('company.products.index')
            ->withInput()
            ->with('error', 'No company profile is linked to this account.');
    }

    $productQuery = \Illuminate\Support\Facades\DB::table('products')
        ->where('company_id', $company->getKey())
        ->where('product_id', $productId);
    if (! $productQuery->exists()) {
        return redirect()->route('company.products.index')
            ->with('error', 'Product not found in your company catalog.');
    }
    $previousImageUrl = $productQuery->value('image_url');

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'price' => ['required', 'numeric', 'gt:0'],
        'description' => ['nullable', 'string'],
        'category' => ['required', 'string', 'max:255'],
        'category_custom' => ['nullable', 'required_if:category,__new_category__', 'string', 'max:255'],
        'product_code' => ['nullable', 'string', 'max:255'],
        'image_url' => ['nullable', 'string', 'max:2048'],
        'image_file' => ['nullable', 'file', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
        'remove_image' => ['nullable', 'boolean'],
    ]);

    $validated['category'] = ($validated['category'] ?? null) === '__new_category__'
        ? trim($validated['category_custom'])
        : $validated['category'];

    $removeImage = $request->boolean('remove_image');
    $imageWasChanged = false;
    if ($request->hasFile('image_file')) {
        $imagePath = $request->file('image_file')->store('products', 'public');
        if (! $imagePath) {
            return redirect()->route('company.products.index')
                ->withInput()
                ->with('error', 'The product image could not be uploaded. Please try again.');
        }
        $validated['image_url'] = $imagePath;
        $imageWasChanged = true;
    } elseif ($removeImage) {
        $validated['image_url'] = null;
        $imageWasChanged = true;
    } elseif (array_key_exists('image_url', $validated)) {
        $imageWasChanged = $validated['image_url'] !== $previousImageUrl;
    } else {
        unset($validated['image_url']);
    }
    unset($validated['category_custom'], $validated['image_file'], $validated['remove_image']);

    $productQuery->update($validated);

    if ($imageWasChanged && is_string($previousImageUrl) && \Illuminate\Support\Str::startsWith($previousImageUrl, 'products/')) {
        $publicDisk = \Illuminate\Support\Facades\Storage::disk('public');
        if ($publicDisk->exists($previousImageUrl) && ! $publicDisk->delete($previousImageUrl)) {
            return redirect()->route('company.products.index')
                ->with('error', 'Product updated, but its previous image could not be removed from storage.');
        }
    }

    return redirect()->route('company.products.index')
        ->with('status', 'Product updated successfully.');
})->name('company.products.update');

Route::delete('/company/products/{productId}', function (Request $request, int $productId) {
    $user = $request->user();
    if (! $user) {
        return redirect()->route('company.products.index')
            ->with('error', 'Preview mode is read-only. Sign in with a company account to delete products.');
    }
    if ($user->role !== 'company') {
        return redirect()->route('company.products.index')
            ->with('error', 'Sign in with a company account to delete products.');
    }

    $company = Company::where('user_id', $user->user_id)->first();
    if (! $company) {
        return redirect()->route('company.products.index')
            ->with('error', 'No company profile is linked to this account.');
    }

    $deleted = \Illuminate\Support\Facades\DB::table('products')
        ->where('company_id', $company->getKey())
        ->where('product_id', $productId)
        ->delete();
    if (! $deleted) {
        return redirect()->route('company.products.index')
            ->with('error', 'Product not found in your company catalog.');
    }

    return redirect()->route('company.products.index')
        ->with('status', 'Product deleted successfully.');
})->name('company.products.destroy');

Route::get('/create-project', function () {
    return view('client.create-project');
})->middleware(['auth:web', 'role:client'])
    ->name('client.projects.create');

Route::post('/create-project/save', [CreateProjectController::class, 'store'])
    ->middleware(['auth:web', 'role:client'])
    ->name('client.projects.store');

Route::get('/my-projects', function (Request $request) {

    $client = $request->user()->client;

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
})->middleware(['auth:web', 'role:client'])
    ->name('client.projects.index');

Route::get('/projects/{projectId}', function (Request $request, int $projectId) {

    $project = $request->user()->client
        ->projects()
        ->with([
            'house',
            'house.propertyImages',
            'designs',
            'vision.images.room',
            'costEstimation',
            'proposals'
        ])
        ->where('project_id', $projectId)
        ->firstOrFail();

    $house = $project->house;

    $house->load('propertyImages');

    return view('client.project-details', [
        'project' => $project,
        'house' => $house,
        'designs' => $project->designs,
        'vision' => $project->vision,
        'costEstimation' => $project->costEstimation,
        'offers' => $project->proposals,
    ]);
})->middleware(['auth:web', 'role:client'])
    ->name('client.projects.show');

Route::post('/projects/{projectId}/vision/generate', [VisionController::class, 'generate'])
    ->middleware(['auth:web', 'role:client'])
    ->name('client.projects.vision.generate');

Route::get('/companies', function (Request $request) {
    $query = Company::query();

    if ($request->filled('q')) {
        $q = trim((string) $request->input('q'));
        $query->where(function ($builder) use ($q) {
            $builder->where('company_name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->orWhere('search_aliases', 'like', "%{$q}%");
        });
    }

    if ($request->filled('min_rating')) {
        $minRating = (float) $request->input('min_rating');
        $query->where('rating', '>=', $minRating);
    }

    $companies = $query->orderByDesc('rating')
        ->orderByDesc('company_id')
        ->get();

    return view('client.companies.index', compact('companies'));
})->middleware(['auth:web', 'role:client'])
    ->name('client.companies.index');

Route::get('/companies/{companyId}', function (int $companyId) {
    $company = Company::query()
        ->where('company_id', $companyId)
        ->firstOrFail();

    return view('client.companies.show', compact('company'));
})->middleware(['auth:web', 'role:client'])
    ->name('client.companies.show');

Route::get('/client/ai/chat', function () {
    return view('client.ai-chat-demo');
})->middleware(['auth:web', 'role:client'])
    ->name('client.ai.chat');

Route::view('/ai-chat-demo', 'client.ai-chat-demo')
    ->middleware(['auth:web', 'role:client']);

Route::get('/project-details-preview', function () {
    return view('client.project-details');
});

Route::view('/cost-estimation-demo', 'cost-estimation-demo')
    ->middleware('auth');

// ========================================
// Client Profile Routes
// ========================================

Route::middleware(['auth:web', 'role:client'])->group(function () {

    Route::get('/client/profile', [ClientProfileController::class, 'show'])
        ->name('client.profile');

    Route::put('/client/profile', [ClientProfileController::class, 'update'])
        ->name('client.profile.update');

    Route::put('/client/profile/password', [ClientProfileController::class, 'updatePassword'])
        ->name('client.profile.password');

    Route::post('/client/profile/photo', [ClientProfileController::class, 'uploadPhoto'])
        ->name('client.profile.photo.upload');

    Route::delete('/client/profile/photo', [ClientProfileController::class, 'destroyPhoto'])
        ->name('client.profile.photo.destroy');
});
