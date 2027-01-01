<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Models\Project;
use App\Http\Controllers\CreateProjectController;
use App\Http\Controllers\VisionController;
use App\Models\Company;
use App\Http\Controllers\ClientProfileController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminEngineerController;
use App\Models\ConversationParticipant;
use Illuminate\Support\Facades\Broadcast;

Route::view('/', 'landing.index')->name('home');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::post('/locale', function (Request $request) {
    $validated = $request->validate([
        'locale' => ['required', 'in:en,ar'],
    ]);

    $request->session()->put('locale', $validated['locale']);

    return redirect()->back();
})->name('locale.update');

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
            ->with(['proposals' => function ($query) {
                $query->where('status', 'published');
            }])
            ->latest()
            ->take(3)
            ->get();

        if (! $previewMode && \Illuminate\Support\Facades\Schema::hasTable('offers') && $companyId) {
            $offersQuery = \Illuminate\Support\Facades\DB::table('offers')
                ->where('company_id', $companyId);

            $pendingOffersCount = (clone $offersQuery)->where('status', 'pending')->count();
            $acceptedOffersCount = (clone $offersQuery)->where('status', 'accepted')->count();
            $recentOffers = \Illuminate\Support\Facades\DB::table('offers as offer_records')
                ->join('proposals as requests', 'offer_records.proposal_id', '=', 'requests.proposal_id')
                ->where('offer_records.company_id', $companyId)
                ->select(
                    'offer_records.*',
                    'requests.title as project_title',
                    'requests.project_id'
                )
                ->orderByDesc('offer_records.created_at')
                ->take(3)
                ->get();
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

Route::get('/company/projects', function (Request $request) {
    $user = $request->user();
    $previewMode = $user === null;

    $company = $previewMode
        ? Company::first()
        : ($user->getAttribute('role') === 'company'
            ? Company::where('user_id', $user->getKey())->first()
            : null);

    $projects = collect();
    $submittedOffersByProposal = [];

    if ($company) {
        $publishedProjectsQuery = Project::whereHas('proposals', function ($query) {
            $query->where('status', 'published');
        });

        $projects = $publishedProjectsQuery
            ->with([
                'proposals' => function ($query) {
                    $query->where('status', 'published');
                },
                'house',
                'client',
            ])
            ->orderByDesc('projects.created_at')
            ->get();

        if (! $previewMode && \Illuminate\Support\Facades\Schema::hasTable('offers')) {
            $submittedOffersByProposal = \Illuminate\Support\Facades\DB::table('offers')
                ->where('company_id', $company->getKey())
                ->orderByDesc('offer_id')
                ->get(['proposal_id', 'offer_id'])
                ->unique('proposal_id')
                ->mapWithKeys(function ($offer) {
                    return [(string) $offer->proposal_id => $offer->offer_id];
                })
                ->all();
        }
    }

    return view('company.projects', compact(
        'company',
        'projects',
        'submittedOffersByProposal',
        'previewMode'
    ));
})->name('company.projects');

Route::get('/company/chat', function (Request $request) {
    $user = $request->user();
    $company = Company::where('user_id', $user->getKey())->first();

    return view('company.chat', compact('user', 'company'));
})->middleware(['auth:web', 'role:company'])
    ->name('company.chat');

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
        'portfolio_files' => ['nullable', 'array'],
        'portfolio_files.*' => ['file', 'image', 'mimes:jpeg,png,webp,gif', 'max:5120'],
        'removed_portfolio_images' => ['nullable', 'array'],
        'removed_portfolio_images.*' => ['integer', 'min:0'],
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

    $storedPortfolio = $company->portfolio_images;
    $decodedPortfolio = is_array($storedPortfolio)
        ? $storedPortfolio
        : json_decode((string) $storedPortfolio, true);

    if (is_array($decodedPortfolio)) {
        $portfolioItems = array_values(array_filter(array_map(
            fn($item) => is_string($item) ? trim($item) : '',
            $decodedPortfolio
        )));
    } else {
        $portfolioText = trim((string) $storedPortfolio);
        $portfolioItems = $portfolioText === ''
            ? []
            : array_values(array_filter(array_map(
                'trim',
                preg_split('/[\r\n,]+/u', $portfolioText) ?: []
            )));
    }

    $removeIndexes = array_fill_keys(array_map(
        'intval',
        $validated['removed_portfolio_images'] ?? []
    ), true);
    $keptPortfolioItems = [];
    $removedPortfolioItems = [];
    foreach ($portfolioItems as $index => $item) {
        if (isset($removeIndexes[$index])) {
            $removedPortfolioItems[] = $item;
        } elseif ($item !== '') {
            $keptPortfolioItems[] = $item;
        }
    }
    $portfolioItems = $keptPortfolioItems;

    $uploadedPaths = [];
    foreach ($request->file('portfolio_files', []) as $file) {
        $path = $file->store('company-portfolios/' . $company->getKey(), 'public');
        if (! $path) {
            $cleanupSucceeded = $uploadedPaths === []
                || \Illuminate\Support\Facades\Storage::disk('public')->delete($uploadedPaths);

            return redirect()
                ->route('company.profile')
                ->withInput()
                ->with('error', $cleanupSucceeded
                    ? 'A portfolio image could not be uploaded. Please try again.'
                    : 'A portfolio image could not be uploaded, and a temporary uploaded file could not be removed.');
        }

        $portfolioItems[] = $path;
        $uploadedPaths[] = $path;
    }

    $storedPortfolio = count($portfolioItems) > 1
        ? json_encode($portfolioItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        : ($portfolioItems[0] ?? null);
    $description = trim((string) ($validated['description'] ?? ''));

    $company->update([
        'company_name' => trim($validated['company_name']),
        'description' => $description !== '' ? $description : null,
        'portfolio_images' => $storedPortfolio,
    ]);

    $portfolioPrefix = 'company-portfolios/' . $company->getKey() . '/';
    $portfolioFilesToDelete = array_values(array_filter(
        $removedPortfolioItems,
        static function ($item) use ($portfolioPrefix) {
            if (! is_string($item) || ! \Illuminate\Support\Str::startsWith($item, $portfolioPrefix)) {
                return false;
            }

            $filename = substr($item, strlen($portfolioPrefix));
            return $filename !== ''
                && ! str_contains($filename, '/')
                && ! str_contains($filename, '\\');
        }
    ));

    if (
        $portfolioFilesToDelete !== []
        && ! \Illuminate\Support\Facades\Storage::disk('public')->delete($portfolioFilesToDelete)
    ) {
        return redirect()
            ->route('company.profile')
            ->with('error', 'Profile updated, but removed portfolio files could not be deleted from storage.');
    }

    return redirect()
        ->route('company.profile')
        ->with('status', 'Company profile updated successfully.');
})->middleware('role:company')
    ->name('company.profile.update');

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

Route::get('/company/offers', function (Request $request) {
    $user = $request->user();
    $previewMode = $user === null;
    $company = $user && $user->getAttribute('role') === 'company'
        ? Company::where('user_id', $user->getKey())->first()
        : null;
    $offers = collect();
    $publishedRequests = collect();
    $showCreateForm = false;
    $selectedProposalId = $request->query('proposal_id');
    if (! is_string($selectedProposalId) && ! is_int($selectedProposalId)) {
        $selectedProposalId = null;
    }

    if ($company) {
        $companyId = $company->getKey();
        $offers = \Illuminate\Support\Facades\DB::table('offers')
            ->join('proposals', 'offers.proposal_id', '=', 'proposals.proposal_id')
            ->join('projects', 'proposals.project_id', '=', 'projects.project_id')
            ->where('offers.company_id', $companyId)
            ->select(
                'offers.offer_id',
                'offers.proposal_id',
                'offers.price',
                'offers.details',
                'offers.submission_date',
                'offers.status',
                'offers.created_at',
                'proposals.title as request_title',
                'proposals.project_id',
                'projects.project_goal',
                'projects.budget'
            )
            ->orderByDesc('offers.created_at')
            ->get();

        $showCreateForm = $request->boolean('create');
        if ($showCreateForm) {
            $publishedRequests = \Illuminate\Support\Facades\DB::table('proposals as requests')
                ->join('projects', 'requests.project_id', '=', 'projects.project_id')
                ->where('requests.status', 'published')
                ->whereNotExists(function ($query) use ($companyId) {
                    $query->selectRaw('1')
                        ->from('offers')
                        ->whereColumn('offers.proposal_id', 'requests.proposal_id')
                        ->where('offers.company_id', $companyId);
                })
                ->select(
                    'requests.proposal_id',
                    'requests.title',
                    'requests.description',
                    'requests.publish_date',
                    'projects.project_id',
                    'projects.project_goal',
                    'projects.budget'
                )
                ->orderByDesc('requests.publish_date')
                ->get();
        }
    }

    return view('company.offers', [
        'company' => $company,
        'offers' => $offers,
        'publishedRequests' => $publishedRequests,
        'previewMode' => $previewMode,
        'showCreateForm' => $showCreateForm,
        'selectedProposalId' => $selectedProposalId,
    ]);
})->name('company.offers.index');

Route::get('/company/offers/create', function (Request $request) {
    $proposalId = $request->query('proposal_id');

    return redirect()->route('company.offers.index', array_filter([
        'create' => 1,
        'proposal_id' => is_string($proposalId) || is_int($proposalId) ? $proposalId : null,
    ], static fn($value) => $value !== null));
})->name('company.offers.create');

Route::post('/company/offers', function (Request $request) {
    $user = $request->user();
    if (! $user) {
        return redirect()->route('company.offers.index')
            ->with('error', 'Preview mode is read-only. Sign in with a company account to submit an offer.');
    }
    if ($user->getAttribute('role') !== 'company') {
        return redirect()->route('company.offers.index')
            ->with('error', 'Sign in with a company account to submit an offer.');
    }

    $company = Company::where('user_id', $user->getKey())->first();
    if (! $company) {
        return redirect()->route('company.offers.index')
            ->with('error', 'No company profile is linked to this account.');
    }

    $validated = $request->validate([
        'proposal_id' => ['required', 'integer'],
        'price' => ['required', 'numeric', 'min:0'],
        'details' => ['nullable', 'string'],
    ]);

    $result = \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $company) {
        $proposal = \Illuminate\Support\Facades\DB::table('proposals')
            ->where('proposal_id', $validated['proposal_id'])
            ->lockForUpdate()
            ->first();

        if (! $proposal || $proposal->status !== 'published') {
            return 'unavailable';
        }

        $alreadySubmitted = \Illuminate\Support\Facades\DB::table('offers')
            ->where('company_id', $company->getKey())
            ->where('proposal_id', $proposal->proposal_id)
            ->exists();
        if ($alreadySubmitted) {
            return 'duplicate';
        }

        $now = now();
        \Illuminate\Support\Facades\DB::table('offers')->insert([
            'proposal_id' => $proposal->proposal_id,
            'company_id' => $company->getKey(),
            'price' => $validated['price'],
            'details' => $validated['details'] ?? null,
            'submission_date' => $now->toDateString(),
            'status' => 'pending',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return 'created';
    });

    if ($result === 'unavailable') {
        return redirect()->route('company.offers.index', ['create' => 1])
            ->withInput()
            ->with('error', 'That request is no longer available for offers.');
    }
    if ($result === 'duplicate') {
        return redirect()->route('company.offers.index', ['create' => 1])
            ->withInput()
            ->with('error', 'Your company has already submitted an offer for this request.');
    }

    return redirect()->route('company.offers.index')
        ->with('status', 'Offer submitted successfully.');
})->name('company.offers.store');

Route::put('/company/offers/{offerId}', function (Request $request, int $offerId) {
    $user = $request->user();
    if (! $user) {
        return redirect()->route('company.offers.index')
            ->with('error', 'Preview mode is read-only. Sign in with a company account to update offers.');
    }
    if ($user->getAttribute('role') !== 'company') {
        return redirect()->route('company.offers.index')
            ->with('error', 'Sign in with a company account to update offers.');
    }

    $company = Company::where('user_id', $user->getKey())->first();
    if (! $company) {
        return redirect()->route('company.offers.index')
            ->with('error', 'No company profile is linked to this account.');
    }

    $validated = $request->validate([
        'price' => ['required', 'numeric', 'min:0'],
        'details' => ['nullable', 'string'],
    ]);
    $updated = \Illuminate\Support\Facades\DB::table('offers')
        ->where('offer_id', $offerId)
        ->where('company_id', $company->getKey())
        ->where('status', 'pending')
        ->update([
            'price' => $validated['price'],
            'details' => $validated['details'] ?? null,
            'updated_at' => now(),
        ]);

    if (! $updated) {
        return redirect()->route('company.offers.index')
            ->with('error', 'Only your pending offers can be updated.');
    }

    return redirect()->route('company.offers.index')
        ->with('status', 'Offer updated successfully.');
})->name('company.offers.update');

Route::delete('/company/offers/{offerId}', function (Request $request, int $offerId) {
    $user = $request->user();
    if (! $user) {
        return redirect()->route('company.offers.index')
            ->with('error', 'Preview mode is read-only. Sign in with a company account to withdraw offers.');
    }
    if ($user->getAttribute('role') !== 'company') {
        return redirect()->route('company.offers.index')
            ->with('error', 'Sign in with a company account to withdraw offers.');
    }

    $company = Company::where('user_id', $user->getKey())->first();
    if (! $company) {
        return redirect()->route('company.offers.index')
            ->with('error', 'No company profile is linked to this account.');
    }

    $deleted = \Illuminate\Support\Facades\DB::table('offers')
        ->where('offer_id', $offerId)
        ->where('company_id', $company->getKey())
        ->where('status', 'pending')
        ->delete();
    if (! $deleted) {
        return redirect()->route('company.offers.index')
            ->with('error', 'Only your pending offers can be withdrawn.');
    }

    return redirect()->route('company.offers.index')
        ->with('status', 'Offer withdrawn successfully.');
})->name('company.offers.destroy');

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
        ->with([
            'house.propertyImages' => function ($query) {
                $query->orderBy('image_id');
            },
        ])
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
        $hasSearchAliases = \Illuminate\Support\Facades\Schema::hasColumn('companies', 'search_aliases');
        $query->where(function ($builder) use ($q, $hasSearchAliases) {
            $builder->where('company_name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%");

            if ($hasSearchAliases) {
                $builder->orWhere('search_aliases', 'like', "%{$q}%");
            }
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
    $company = Company::with('user')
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
// Client Profile, Proposals & Engineers Routes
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


    Route::get('/client/messages', function () {
        return view('client.messages');
    })->name('client.messages');

    Route::prefix('client')
        ->name('client.')
        ->group(function () {
            Route::view('/proposals', 'client.offers')->name('proposals');
            Route::view('/proposals/compare', 'client.compare-offers')->name('proposals.compare');
            Route::view('/engineers', 'client.engineers')->name('engineers');
            Route::get('/engineers/{engineerId}', function (int $engineerId) {
                return view('client.engineer-profile', [
                    'engineerId' => $engineerId,
                ]);
            })->whereNumber('engineerId')->name('engineers.show');
        });
});


Route::middleware(['auth:web', 'role:engineer'])->group(function () {

    Route::get('/engineer/dashboard', function () {
        return view('engineer.dashboard');
    })->name('engineer.dashboard');

    Route::get('/engineer/chat', function () {
        return view('engineer.chat');
    })->name('engineer.chat');

    Route::get('/engineer/profile', function () {
        return view('engineer.profile');
    })->name('engineer.profile');

    Route::get('/engineer/portfolio', function () {
        return view('engineer.portfolio');
    })->name('engineer.portfolio');

    Route::get('/engineer/portfolio/manage', function () {
        return view('engineer.portfolio-manage');
    })->name('engineer.portfolio.manage');
});

// Admin management pages and actions
Route::middleware(['web', 'auth:web', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');


    Route::get('/engineers', [AdminEngineerController::class, 'index'])->name('admin.engineers');
    Route::post('/engineers', [AdminEngineerController::class, 'store'])->name('admin.engineers.store');
    Route::get('/engineers/{engineer}', [AdminEngineerController::class, 'show'])->name('admin.engineers.show');
    Route::patch('/engineers/{engineer}', [AdminEngineerController::class, 'update'])->name('admin.engineers.update');
    Route::delete('/engineers/{engineer}', [AdminEngineerController::class, 'destroy'])->name('admin.engineers.destroy');

    Route::get('/users', function (Request $request) {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:client,engineer,company,admin'],
        ]);
        $search = trim($validated['search'] ?? '');
        $role = $validated['role'] ?? null;

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($query) use ($like) {
                    $query->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->when($role, fn($query) => $query->where('role', $role))
            ->orderBy('user_id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'search' => $search,
            'selectedRole' => $role,
            'roles' => ['client', 'engineer', 'company', 'admin'],
            'currentUserId' => $request->user()->getKey(),
        ]);
    })->name('admin.users.index');

    Route::patch('/users/{user}/role', function (Request $request, User $user) {
        $validated = $request->validate([
            'role' => ['required', 'in:client,engineer,company,admin'],
        ]);

        if ($user->is($request->user())) {
            if ($validated['role'] !== 'admin') {
                return back()->with('error', 'You cannot change your own role and lose admin access.');
            }

            return back()->with('status', 'Your own Admin access is already active and protected.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('status', 'User role updated successfully.');
    })->name('admin.users.updateRole');

    Route::delete('/users/{user}', function (Request $request, User $user) {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete the currently authenticated admin account.');
        }

        $user->delete();

        return back()->with('status', 'User deleted successfully.');
    })->name('admin.users.destroy');

    Route::get('/companies', function (Request $request) {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['search'] ?? '');

        $companies = Company::query()
            ->with('user')
            ->withCount('products')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($query) use ($like) {
                    $query->where('company_name', 'like', $like)
                        ->orWhereHas('user', function ($ownerQuery) use ($like) {
                            $ownerQuery->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        });
                });
            })
            ->orderBy('company_id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.companies', compact('companies', 'search'));
    })->name('admin.companies.index');

    Route::delete('/companies/{company}', function (Company $company) {
        DB::transaction(function () use ($company) {
            $company->delete();
        });

        return back()->with('status', 'Company deleted successfully.');
    })->name('admin.companies.destroy');

    Route::get('/categories', function () {
        $categories = DB::table('products')
            ->select('category', DB::raw('COUNT(*) as products_count'))
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        return view('admin.categories', compact('categories'));
    })->name('admin.categories.index');

    Route::post('/categories', function (Request $request) {
        $validated = $request->validate([
            'old_category' => ['required', 'string', 'max:255', 'exists:products,category'],
            'new_category' => ['required', 'string', 'max:255', 'different:old_category'],
        ]);

        $updated = DB::transaction(function () use ($validated) {
            return DB::table('products')
                ->where('category', $validated['old_category'])
                ->update([
                    'category' => $validated['new_category'],
                    'updated_at' => now(),
                ]);
        });

        if ($updated === 0) {
            return back()->with('error', 'That category no longer has any products to rename.');
        }

        return back()->with('status', "Renamed the category for {$updated} product(s).");
    })->name('admin.categories.rename');

    Route::delete('/categories', function (Request $request) {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255', 'exists:products,category'],
        ]);

        $updated = DB::transaction(function () use ($validated) {
            return DB::table('products')
                ->where('category', $validated['category'])
                ->update([
                    'category' => null,
                    'updated_at' => now(),
                ]);
        });

        if ($updated === 0) {
            return back()->with('error', 'That category no longer has any products to clear.');
        }

        return back()->with('status', "Cleared the category from {$updated} product(s).");
    })->name('admin.categories.destroy');
});

Broadcast::channel('conversation.{conversationId}', function ($user, int $conversationId) {
    if (! $user) {
        return false;
    }

    return ConversationParticipant::query()
        ->where('conversation_id', $conversationId)
        ->where('user_id', $user->user_id)
        ->exists();
});
