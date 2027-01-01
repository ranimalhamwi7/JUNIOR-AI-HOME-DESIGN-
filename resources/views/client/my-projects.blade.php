<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ar' ? 'ar' : 'en' }}"
    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="auth-status" content="{{ auth()->check() ? 'authenticated' : 'guest' }}" />
    <title>My Projects — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/client/my-projects.css', 'resources/js/client/my-projects.js'])
</head>

<body class="archora-body">
    @php
        $totalCount = $projects->count();
        $pendingCount = $projects->where('status', 'pending')->count();
        $inProgressCount = $projects->where('status', 'in_progress')->count();
        $completedCount = $projects->where('status', 'completed')->count();

        $availableServices = $projects
            ->pluck('service_type')
            ->filter(fn($v) => is_string($v) && trim($v) !== '')
            ->map(fn($v) => trim($v))
            ->unique()
            ->sort()
            ->values();

        $createProjectUrl = \Illuminate\Support\Facades\Route::has('client.projects.create')
            ? route('client.projects.create')
            : url('/create-project');

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('client.dashboard')
            ? route('client.dashboard')
            : url('/client/dashboard');

        $myProjectsUrl = \Illuminate\Support\Facades\Route::has('client.projects.index')
            ? route('client.projects.index')
            : url('/my-projects');

        $aiConsultantUrl = \Illuminate\Support\Facades\Route::has('client.ai.chat')
            ? route('client.ai.chat')
            : url('/client/ai/chat');
    @endphp

    <!-- ===================================================================
         HEADER — ARCHORA BRAND AND MAIN NAV
    ==================================================================== -->
    <header class="archora-header">
        <div class="header-container">
            <div class="header-top-row">
                <a href="{{ url('/') }}" class="brand-link" aria-label="ARCHORA Home">
                    <x-logo class="brand-monogram"
                        style="width: 2.5rem; height: 2.5rem; border: 0; background: transparent;" />
                    <span>
                        <span class="brand-title">ARCHORA</span>
                        <span class="brand-subtitle">Architectural Intelligence</span>
                    </span>
                </a>

                <nav class="main-nav" aria-label="Primary Navigation">
                    <ul class="main-nav-list">
                        <li>
                            <a href="{{ $dashboardUrl }}"
                                class="main-nav-link {{ request()->is('client/dashboard*') ? 'is-active' : '' }}"
                                data-i18n="nav_dashboard">Dashboard</a>
                        </li>
                        <li>
                            <a href="{{ $myProjectsUrl }}" class="main-nav-link is-active" aria-current="page"
                                data-i18n="nav_my_projects">My Projects</a>
                        </li>
                        <li>
                            <a href="{{ $aiConsultantUrl }}"
                                class="main-nav-link {{ request()->is('client/ai/chat*') ? 'is-active' : '' }}"
                                data-i18n="nav_ai_consultant">AI Consultant</a>
                        </li>
                        <li>
                            <a href="{{ $createProjectUrl }}"
                                class="main-nav-link {{ request()->is('create-project*') ? 'is-active' : '' }}"
                                data-i18n="nav_create_project">Create Project</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="header-right-cluster">
                <button type="button" id="mobileMenuToggleBtn" class="utility-btn mobile-menu-btn"
                    aria-expanded="false" aria-controls="mobileNavDrawer" aria-label="Toggle navigation menu">
                    <span class="mobile-menu-icon" aria-hidden="true">☰</span>
                    <span class="mobile-menu-label" data-i18n="mobile_menu_btn">Menu</span>
                </button>

                <!-- Language Switch: EN | عربي -->
                <div id="langToggleGroup" class="utility-btn" role="group" aria-label="Language switch">
                    <span class="lang-switch">
                        <button type="button" id="langSwitchEn" data-lang="en" class="lang-option is-active"
                            aria-pressed="true">EN</button>
                        <span class="lang-divider" aria-hidden="true">|</span>
                        <button type="button" id="langSwitchAr" data-lang="ar" class="lang-option"
                            aria-pressed="false">عربي</button>
                    </span>
                </div>
                @auth
                    <span class="portal-user-badge">
                        <span data-i18n="client_portal">CLIENT PORTAL</span> // {{ strtoupper(auth()->user()->name) }}
                    </span>
                @endauth
            </div>
        </div>

        <div id="mobileNavDrawer" class="mobile-nav-drawer" aria-hidden="true">
            <nav class="mobile-nav-panel" aria-label="Mobile Navigation">
                <a href="{{ $dashboardUrl }}"
                    class="mobile-nav-link {{ request()->is('client/dashboard*') ? 'is-active' : '' }}"
                    data-i18n="nav_dashboard">Dashboard</a>
                <a href="{{ $myProjectsUrl }}" class="mobile-nav-link is-active" aria-current="page"
                    data-i18n="nav_my_projects">My Projects</a>
                <a href="{{ $aiConsultantUrl }}"
                    class="mobile-nav-link {{ request()->is('client/ai/chat*') ? 'is-active' : '' }}"
                    data-i18n="nav_ai_consultant">AI Consultant</a>
                <a href="{{ $createProjectUrl }}"
                    class="mobile-nav-link {{ request()->is('create-project*') ? 'is-active' : '' }}"
                    data-i18n="nav_create_project">Create Project</a>
            </nav>
        </div>
    </header>

    <!-- ===================================================================
         MAIN PORTFOLIO CONTENT
    ==================================================================== -->
    <main class="main-container">
        <!-- Page Header (Change 01) -->
        <section class="page-header-section">
            <h1 class="page-main-title" data-i18n="page_title">My Projects</h1>
            <p class="page-subtitle" data-i18n="page_subtitle">
                Your design projects, all in one place.
            </p>
        </section>

        <!-- Controls Toolbar: Status Tabs + Search + Service/Sort Filters + New Project CTA -->
        <section class="portfolio-toolbar" aria-label="Project filters, search, and sorting">
            <div class="toolbar-top-row">
                <div class="status-tabs" role="tablist" aria-label="Filter projects by status">
                    <button type="button" role="tab" aria-selected="true" data-status-filter="all"
                        class="status-tab is-active">
                        <span class="status-tab-label" data-i18n="filter_all">All Projects</span>
                        <span class="tab-count">({{ $totalCount }})</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-status-filter="pending"
                        class="status-tab">
                        <span class="status-tab-label" data-i18n="filter_pending">Pending</span>
                        <span class="tab-count">({{ $pendingCount }})</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-status-filter="in_progress"
                        class="status-tab">
                        <span class="status-tab-label" data-i18n="filter_in_progress">In Progress</span>
                        <span class="tab-count">({{ $inProgressCount }})</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-status-filter="completed"
                        class="status-tab">
                        <span class="status-tab-label" data-i18n="filter_completed">Completed</span>
                        <span class="tab-count">({{ $completedCount }})</span>
                    </button>
                </div>

                <a href="{{ $createProjectUrl }}" class="btn-new-project">
                    <span aria-hidden="true">+</span>
                    <span data-i18n="new_project_btn">New Project</span>
                </a>
            </div>

            <div class="toolbar-controls-row">
                <div class="search-field-wrap">
                    <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="projectSearchInput" class="sr-only">Search projects</label>
                    <input type="search" id="projectSearchInput" class="search-input"
                        placeholder="Search by project, location, service, or style..."
                        data-i18n-placeholder="search_placeholder"
                        aria-label="Search by project, location, service, or style" />
                </div>

                <div class="filter-select-group">
                    <label for="serviceFilterSelect" class="sr-only">Filter by service type</label>
                    <select id="serviceFilterSelect" class="toolbar-select" aria-label="Filter by service type">
                        <option value="all">All Services</option>
                        @foreach ($availableServices as $serviceOption)
                            <option value="{{ strtolower($serviceOption) }}">{{ $serviceOption }}</option>
                        @endforeach
                    </select>

                    <label for="sortProjectsSelect" class="sr-only">Sort projects</label>
                    <select id="sortProjectsSelect" class="toolbar-select" aria-label="Sort projects">
                        <option value="newest" selected>Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="budget_asc">Budget: Low to High</option>
                        <option value="budget_desc">Budget: High to Low</option>
                    </select>

                    <button type="button" id="clearFiltersBtn" class="btn-clear-filters" disabled>
                        Clear Filters
                    </button>
                </div>
            </div>

            @if ($totalCount > 0)
                <div class="results-meta-bar">
                    <p id="resultsCount" class="results-count" aria-live="polite">
                        Showing {{ $totalCount }} of {{ $totalCount }}
                        {{ \Illuminate\Support\Str::plural('project', $totalCount) }}
                    </p>
                </div>
            @endif
        </section>

        <!-- Responsive Project Grid -->
        <section id="projectsGrid" class="projects-grid" aria-live="polite">
            @forelse ($projects as $project)
                @php
                    $house = $project->house;
                    $formattedId = 'PROJECT #' . str_pad((string) $project->project_id, 3, '0', STR_PAD_LEFT);
                    $createdDate = $project->created_at ? strtoupper($project->created_at->format('d M Y')) : '—';
                    $createdTimestamp = $project->created_at ? $project->created_at->timestamp : 0;

                    $location = filled($house?->location) ? trim((string) $house->location) : '—';
                    $areaValue =
                        isset($house?->area) && $house->area !== '' && (float) $house->area > 0
                            ? rtrim(rtrim(number_format((float) $house->area, 2, '.', ''), '0'), '.') . ' m²'
                            : '—';

                    $roomsValue =
                        isset($house?->number_of_rooms) &&
                        $house->number_of_rooms !== '' &&
                        (int) $house->number_of_rooms > 0
                            ? (int) $house->number_of_rooms
                            : '—';

                    $preferredStyle = filled($house?->preferred_style) ? trim((string) $house->preferred_style) : '—';
                    $serviceType = filled($project->service_type) ? trim((string) $project->service_type) : '—';

                    $hasBudget = isset($project->budget) && $project->budget !== '' && is_numeric($project->budget);
                    $budgetNumeric = $hasBudget ? (float) $project->budget : '';
                    $budgetFormatted = $hasBudget
                        ? '$' . number_format((float) $project->budget, 0, '.', ',') . ' USD'
                        : '—';

                    $rawStatus = strtolower(trim((string) ($project->status ?? '')));
                    $statusFilterKey = in_array($rawStatus, ['pending', 'in_progress', 'completed'], true)
                        ? $rawStatus
                        : ($rawStatus !== ''
                            ? $rawStatus
                            : 'unknown');

                    $statusLabel = match ($rawStatus) {
                        'completed' => 'COMPLETED',
                        'in_progress' => 'IN PROGRESS',
                        'pending' => 'PENDING',
                        '' => 'UNSPECIFIED',
                        default => strtoupper(str_replace('_', ' ', $rawStatus)),
                    };

                    $statusBadgeClass = match ($rawStatus) {
                        'completed' => 'status-badge--completed',
                        'in_progress' => 'status-badge--in-progress',
                        'pending' => 'status-badge--pending',
                        default => 'status-badge--neutral',
                    };

                    $firstPropertyImage = $house?->propertyImages?->first();
                    $coverImageUrl = null;
                    if ($firstPropertyImage && filled($firstPropertyImage->image_path)) {
                        $rawPath = ltrim((string) $firstPropertyImage->image_path, '/');
                        if (str_starts_with($rawPath, 'storage/')) {
                            $coverImageUrl = asset($rawPath);
                        } else {
                            $coverImageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($rawPath);
                        }
                    }

                    $detailsUrl = \Illuminate\Support\Facades\Route::has('client.projects.show')
                        ? route('client.projects.show', $project->project_id)
                        : url('/projects/' . $project->project_id);

                    $searchId = strtolower($formattedId . ' ' . $project->project_id);
                    $searchLocation = $location !== '—' ? strtolower($location) : '';
                    $searchService = $serviceType !== '—' ? strtolower($serviceType) : '';
                    $searchStyle = $preferredStyle !== '—' ? strtolower($preferredStyle) : '';
                    $searchStatus = strtolower($statusLabel . ' ' . $statusFilterKey);
                @endphp

                <article class="project-card" data-status="{{ $statusFilterKey }}"
                    data-status-text="{{ $searchStatus }}" data-project-id="{{ $searchId }}"
                    data-location="{{ $searchLocation }}" data-service="{{ $searchService }}"
                    data-style="{{ $searchStyle }}" data-budget="{{ $budgetNumeric }}"
                    data-created-ts="{{ $createdTimestamp }}">

                    <!-- Card Header: Project Number + Creation Date + Status Badge -->
                    <header class="project-card-header">
                        <div class="project-header-meta">
                            <span class="project-id-label">{{ $formattedId }}</span>
                            <span class="project-date-label">
                                <span class="date-dot" aria-hidden="true">•</span>
                                <span data-i18n="created_prefix">CREATED:</span> {{ $createdDate }}
                            </span>
                        </div>
                        <span class="status-badge {{ $statusBadgeClass }}"
                            data-status-badge="{{ $statusFilterKey }}">
                            {{ $statusLabel }}
                        </span>
                    </header>

                    <!-- Cover Image (16:10, single real property photo or architectural placeholder) -->
                    <div class="project-cover-frame">
                        @if ($coverImageUrl)
                            <img src="{{ $coverImageUrl }}"
                                alt="{{ $formattedId }} property cover in {{ $location !== '—' ? $location : 'selected site' }}"
                                class="project-cover-image" loading="lazy" />
                            <div class="project-cover-fallback hidden" aria-hidden="true">
                                <span class="cover-placeholder-mark">ARCHORA</span>
                                <span class="cover-placeholder-caption">Property Reference Unavailable</span>
                            </div>
                        @else
                            <div class="project-cover-fallback" aria-label="Architectural project placeholder">
                                <span class="cover-placeholder-mark">ARCHORA</span>
                                <span class="cover-placeholder-caption">Architectural Portfolio Brief</span>
                            </div>
                        @endif
                    </div>

                    <!-- Main Details -->
                    <dl class="project-specs-list">
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_location">Location</dt>
                            <dd class="spec-value">{{ $location }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_service">Service Type</dt>
                            <dd class="spec-value">{{ $serviceType }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_style">Preferred Style</dt>
                            <dd class="spec-value">{{ $preferredStyle }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_area">Property Area</dt>
                            <dd class="spec-value">{{ $areaValue }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_rooms">Rooms</dt>
                            <dd class="spec-value">{{ $roomsValue }}</dd>
                        </div>
                    </dl>

                    <!-- Prominent Budget Row -->
                    <div class="project-budget-row">
                        <span class="budget-label" data-i18n="spec_budget">Estimated Budget</span>
                        <span class="budget-value">{{ $budgetFormatted }}</span>
                    </div>

                    <!-- Card Footer -->
                    <footer class="project-card-footer">
                        <a href="{{ $detailsUrl }}" class="btn-view-details">
                            <span data-i18n="view_project">View Details</span>
                            <span class="btn-arrow" aria-hidden="true">→</span>
                        </a>
                    </footer>
                </article>
            @empty
                <div class="empty-portfolio-box" id="serverEmptyState">
                    <h2 class="empty-title" data-i18n="empty_title">No projects yet</h2>
                    <p class="empty-desc" data-i18n="empty_desc">
                        Start your first design project and bring your architectural vision to life.
                    </p>
                    <a href="{{ $createProjectUrl }}" class="btn-new-project btn-empty-cta">
                        <span aria-hidden="true">+</span>
                        <span data-i18n="new_project_btn">Create Project</span>
                    </a>
                </div>
            @endforelse
        </section>

        <!-- Dynamic Filter/Search No-Match State (Case B) -->
        <div id="filterEmptyState" class="empty-portfolio-box hidden" role="status" aria-live="polite">
            <h2 class="empty-title" data-i18n="no_match_title">No matching projects</h2>
            <p class="empty-desc" data-i18n="no_match_desc">
                Try adjusting your search or filters to find what you're looking for.
            </p>
            <button type="button" id="resetFiltersBtn" class="btn-view-details btn-reset-inline">
                <span data-i18n="clear_filters">Clear Filters</span>
            </button>
        </div>
    </main>

    <footer class="archora-editorial-footer"
        style="border-top: 1px solid #E9E1D6; background: #FAF8F5; color: #2D2A26; padding: 1.5rem 1.25rem;">
        <div
            style="max-width: 1180px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ url('/') }}" class="brand-link" aria-label="ARCHORA Home"
                style="text-decoration: none;">
                <x-logo style="width: 32px; height: 32px;" />
                <span><span class="brand-title">ARCHORA</span><span class="brand-subtitle">Architectural
                        Intelligence</span></span>
            </a>
            <nav aria-label="Footer Navigation" style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
                <a href="{{ url('/') }}" style="color: inherit; text-decoration: none;">Home</a>
                <a href="{{ $dashboardUrl }}" style="color: inherit; text-decoration: none;">Dashboard</a>
                <a href="{{ $createProjectUrl }}" style="color: inherit; text-decoration: none;">Create Project</a>
            </nav>
            <span style="font-size: 0.8rem; color: #756B62;">ARCHORA · Architectural Intelligence</span>
        </div>
    </footer>
</body>

</html>
