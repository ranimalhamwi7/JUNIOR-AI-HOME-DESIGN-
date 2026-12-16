<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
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
                    <x-logo
                        class="brand-monogram"
                        style="width: 2.5rem; height: 2.5rem; border: 0; background: transparent;"
                    />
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
                <!-- Mobile / Tablet Menu Toggle -->
                <button type="button" id="mobileMenuToggleBtn" class="utility-btn mobile-menu-btn"
                    aria-expanded="false" aria-controls="mobileNavDrawer" aria-label="Toggle navigation menu">
                    <span class="mobile-menu-icon" aria-hidden="true">☰</span>
                    <span class="mobile-menu-label" data-i18n="mobile_menu_btn">Menu</span>
                </button>

                {{--
                <!-- Theme Toggle -->
                <button type="button" id="themeToggleBtn" class="utility-btn theme-icon-btn"
                    aria-label="Toggle color theme" title="Toggle Light / Dark Theme">
                    <svg id="themeIconSun" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="4" />
                        <path
                            d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                    </svg>
                    <svg id="themeIconMoon" class="hidden" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                    <span id="themeToggleLabel" class="sr-only">Dark</span>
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
                --}}

                @auth
                    <span class="portal-user-badge">
                        <span data-i18n="client_portal">CLIENT PORTAL</span> // {{ strtoupper(auth()->user()->name) }}
                    </span>
                @endauth
            </div>
        </div>

        <!-- Mobile / Tablet Collapsible Navigation Panel -->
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
        <!-- Page Header -->
        <section class="page-header-section">
            <p class="page-eyebrow">
                <span class="eyebrow-mark" aria-hidden="true">⌘</span>
                <span data-i18n="page_eyebrow">SECTION 05 // CLIENT PROJECT PORTFOLIO</span>
            </p>
            <h1 class="page-main-title" data-i18n="page_title">My Projects</h1>
            <p class="page-subtitle" data-i18n="page_subtitle">
                Review, manage, and monitor your architectural consultation projects.
            </p>
        </section>

        <!-- Controls Toolbar: Status Tabs + Search + New Project CTA -->
        <section class="portfolio-toolbar" aria-label="Project filters and search">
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

            <div class="toolbar-actions">
                <div class="search-field-wrap">
                    <svg class="search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="search" id="projectSearchInput" class="search-input"
                        placeholder="Search projects..." data-i18n-placeholder="search_placeholder"
                        aria-label="Search projects by Project ID, Location, or Service Type" />
                </div>

                <a href="{{ $createProjectUrl }}" class="btn-new-project">
                    <span aria-hidden="true">+</span>
                    <span data-i18n="new_project_btn">New Project</span>
                </a>
            </div>
        </section>

        <!-- Responsive Project Grid -->
        <section id="projectsGrid" class="projects-grid" aria-live="polite">
            @forelse ($projects as $project)
                @php
                    $house = $project->house;
                    $formattedId = 'PROJECT #' . str_pad((string) $project->project_id, 3, '0', STR_PAD_LEFT);
                    $createdDate = $project->created_at ? strtoupper($project->created_at->format('d M Y')) : '—';

                    $location = $house->location ?? '—';
                    $areaValue =
                        isset($house->area) && $house->area !== ''
                            ? rtrim(rtrim(number_format((float) $house->area, 2, '.', ''), '0'), '.') . ' m²'
                            : '—';

                    $roomsValue = $house->number_of_rooms ?? '—';

                    $rawCondition = (string) ($house->house_condition ?? '');
                    $conditionLabel = match (strtolower(trim($rawCondition))) {
                        'new house', 'new_house', 'new' => 'New House',
                        'needs renovation', 'renovation', 'needs_renovation' => 'Renovation',
                        default => $rawCondition !== '' ? $rawCondition : '—',
                    };

                    $rawFinishing = (string) ($house->finishing_status ?? '');
                    $finishingLabel = match (strtolower(trim($rawFinishing))) {
                        'shell' => 'Shell',
                        'semi_finished', 'semi finished', 'semi-finished' => 'Semi Finished',
                        'finished' => 'Finished',
                        default => $rawFinishing !== '' ? $rawFinishing : '—',
                    };

                    $preferredStyle = $house->preferred_style ?? '—';
                    $serviceType = $project->service_type ?? '—';

                    $budgetFormatted =
                        isset($project->budget) && $project->budget !== ''
                            ? '$' . number_format((float) $project->budget, 0, '.', ',') . ' USD'
                            : '—';

                    $statusKey = strtolower(trim((string) ($project->status ?? 'pending')));
                    $statusLabel = match ($statusKey) {
                        'completed' => 'COMPLETED',
                        'in_progress' => 'IN PROGRESS',
                        default => 'PENDING',
                    };
                    $statusBadgeClass = match ($statusKey) {
                        'completed' => 'status-badge--completed',
                        'in_progress' => 'status-badge--in-progress',
                        default => 'status-badge--pending',
                    };

                    $detailsUrl = Route::has('client.projects.show')
                        ? route('client.projects.show', $project->project_id)
                        : url('/projects/' . $project->project_id);
                @endphp

                <article class="project-card" data-status="{{ $statusKey }}"
                    data-project-id="{{ strtolower($formattedId . ' ' . $project->project_id) }}"
                    data-location="{{ strtolower($location) }}" data-service="{{ strtolower($serviceType) }}">
                    <!-- Card Top Bar: Project ID + Creation Date -->
                    <header class="project-card-header">
                        <span class="project-id-label">{{ $formattedId }}</span>
                        <span class="project-date-label">
                            <span class="date-dot" aria-hidden="true">•</span>
                            <span data-i18n="created_prefix">CREATED:</span> {{ $createdDate }}
                        </span>
                    </header>

                    <!-- Architectural Specifications List -->
                    <dl class="project-specs-list">
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_location">Location</dt>
                            <dd class="spec-value">{{ $location }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_area">Area</dt>
                            <dd class="spec-value">{{ $areaValue }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_rooms">Number of Rooms</dt>
                            <dd class="spec-value">{{ $roomsValue }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_condition">House Condition</dt>
                            <dd class="spec-value">{{ $conditionLabel }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_finishing">Finishing Status</dt>
                            <dd class="spec-value">{{ $finishingLabel }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_style">Preferred Style</dt>
                            <dd class="spec-value">{{ $preferredStyle }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-label" data-i18n="spec_service">Service Type</dt>
                            <dd class="spec-value">{{ $serviceType }}</dd>
                        </div>
                    </dl>

                    <!-- Budget & Status Strip -->
                    <div class="project-budget-row">
                        <span class="budget-label" data-i18n="spec_budget">Estimated Budget</span>
                        <div class="budget-status-group">
                            <span class="budget-value">{{ $budgetFormatted }}</span>
                            <span class="status-badge {{ $statusBadgeClass }}"
                                data-status-badge="{{ $statusKey }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>

                    <!-- View Details Action -->
                    <footer class="project-card-footer">
                        <a href="{{ $detailsUrl }}" class="btn-view-details">
                            <span data-i18n="view_details">View Details</span>
                            <span class="btn-arrow" aria-hidden="true">→</span>
                        </a>
                    </footer>
                </article>
            @empty
                <div class="empty-portfolio-box" id="serverEmptyState">
                    <p class="empty-eyebrow" data-i18n="empty_eyebrow">CLIENT PORTFOLIO</p>
                    <h2 class="empty-title" data-i18n="empty_title">No architectural projects yet</h2>
                    <p class="empty-desc" data-i18n="empty_desc">
                        Initiate your first consultation brief to generate tailored spatial plans, style directions, and
                        material specifications.
                    </p>
                </div>
            @endforelse
        </section>

        <!-- Dynamic Filter/Search No-Match State -->
        <div id="filterEmptyState" class="empty-portfolio-box hidden" role="status">
            <p class="empty-eyebrow" data-i18n="no_match_eyebrow">PORTFOLIO FILTER</p>
            <h2 class="empty-title" data-i18n="no_match_title">No matching projects found</h2>
            <p class="empty-desc" data-i18n="no_match_desc">
                Adjust your status filter or search by Project ID, Location, or Service Type.
            </p>
            <button type="button" id="resetFiltersBtn" class="btn-view-details btn-reset-inline">
                <span data-i18n="reset_filters">Reset Filters</span>
            </button>
        </div>
    </main>
    <footer class="archora-editorial-footer" style="border-top: 1px solid #E9E1D6; background: #FAF8F5; color: #2D2A26; padding: 1.5rem 1.25rem;">
        <div style="max-width: 1180px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ url('/') }}" class="brand-link" aria-label="ARCHORA Home" style="text-decoration: none;">
                <x-logo style="width: 32px; height: 32px;" />
                <span><span class="brand-title">ARCHORA</span><span class="brand-subtitle">Architectural Intelligence</span></span>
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
