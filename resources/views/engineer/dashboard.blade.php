@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Engineer';
    $userRole = $user?->role ?? 'engineer';
    $userPhotoUrl = !empty($user?->profile_photo_path)
        ? asset('storage/' . ltrim($user->profile_photo_path, '/')) .
            '?v=' .
            (optional($user->updated_at)->timestamp ?? time())
        : '';
    $userInitials =
        collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?:
        'E';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Engineer Dashboard — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/engineer/dashboard.css', 'resources/js/engineer/dashboard.js'])
</head>

<body class="eng-body">
    <div class="eng-shell" id="engineerDashboardApp" data-profile-endpoint="{{ url('/api/engineer/profile') }}"
        data-projects-endpoint="{{ url('/api/engineer/projects') }}"
        data-status-url-template="{{ url('/api/engineer/projects/__PROJECT_ID__/status') }}"
        data-logout-endpoint="{{ url('/logout') }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">

        <div class="eng-backdrop" id="engSidebarBackdrop" hidden></div>

        {{-- Sidebar (aligned with Client Workspace styling) --}}
        <aside class="eng-sidebar" id="engSidebar" aria-label="Engineer workspace navigation">
            <div>
                <div class="eng-brand">
                    <span class="eng-brand-mark" aria-hidden="true">
                        <x-logo class="eng-brand-logo" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="eng-brand-title">ARCHORA</div>
                        <div class="eng-brand-sub">Engineer workspace</div>
                    </div>
                </div>

                <nav class="eng-nav">
                    <a href="{{ route('engineer.dashboard') }}" class="eng-nav-item is-active" aria-current="page">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.profile') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>My Profile</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio') }}"
                        class="eng-nav-item{{ request()->routeIs('engineer.portfolio') ? ' is-active' : '' }}"
                        @if (request()->routeIs('engineer.portfolio')) aria-current="page" @endif>
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio.manage') }}"
                        class="eng-nav-item{{ request()->routeIs('engineer.portfolio.manage') ? ' is-active' : '' }}"
                        @if (request()->routeIs('engineer.portfolio.manage')) aria-current="page" @endif>
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Manage Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.chat') }}"
                        class="eng-nav-item{{ request()->routeIs('engineer.chat') ? ' is-active' : '' }}"
                        @if (request()->routeIs('engineer.chat')) aria-current="page" @endif>
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Messages</span>
                        </span>
                    </a>
                </nav>
            </div>

            <div class="eng-sidebar-footer">
                <div class="eng-user-card">
                    <div class="eng-avatar" id="engSidebarAvatar" data-initials="{{ $userInitials }}">
                        @if ($userPhotoUrl)
                            <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}" onerror="this.remove();">
                        @else
                            <span>{{ $userInitials }}</span>
                        @endif
                    </div>
                    <div class="eng-user-meta">
                        <div class="eng-user-name" id="engSidebarName">{{ $userName }}</div>
                        <div class="eng-user-spec" id="engSidebarSpec">{{ ucfirst($userRole) }}</div>
                    </div>
                </div>

                <button type="button" class="eng-signout-btn" id="engSignOutBtn">
                    Sign Out
                </button>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="eng-main-col">
            <header class="eng-topbar">
                <div class="eng-topbar-left">
                    <button type="button" class="eng-menu-btn" id="engMenuBtn"
                        aria-label="Toggle navigation">☰</button>
                    <div>
                        <div class="eng-breadcrumb">Workspace / Engineer Dashboard</div>
                        <h1 class="eng-page-title">Engineer Dashboard</h1>
                        <p class="eng-page-sub">Manage your assigned projects and professional workspace.</p>
                    </div>
                </div>
            </header>

            <main class="eng-content">
                <div class="eng-alert eng-alert--error" id="engProfileError" role="alert" hidden>
                    <span id="engProfileErrorText">Unable to load engineer profile.</span>
                    <button type="button" class="eng-btn eng-btn--outline" id="engProfileRetryBtn">Retry</button>
                </div>

                {{-- Welcome Banner with subtle architectural line art --}}
                <section class="eng-welcome" aria-label="Welcome">
                    <div class="eng-welcome-copy">
                        <span class="eng-eyebrow">YOUR ARCHITECTURAL WORKSPACE</span>
                        <h2 class="eng-welcome-title" id="engWelcomeTitle">Welcome back, {{ $userName }}.</h2>
                        <p class="eng-welcome-sub">Your projects, progress, and professional journey in one refined
                            workspace.</p>
                    </div>
                    <div class="eng-welcome-art" aria-hidden="true">
                        <svg viewBox="0 0 320 120" fill="none" stroke="currentColor" stroke-width="1.2">
                            <rect x="24" y="20" width="128" height="80" rx="6"></rect>
                            <rect x="152" y="20" width="144" height="46" rx="6"></rect>
                            <rect x="152" y="66" width="88" height="34" rx="6"></rect>
                            <path d="M68 100V74h32v26M24 52h18M194 20v14M240 66v14M268 66h28"></path>
                        </svg>
                    </div>
                </section>

                {{-- Statistic Cards --}}
                <section class="eng-stats-grid" aria-label="Project statistics">
                    <article class="eng-stat-card">
                        <div class="eng-stat-label">ASSIGNED PROJECTS</div>
                        <div class="eng-stat-value" id="statAssigned">—</div>
                        <div class="eng-stat-sub" id="statAwaitingNote">Loading...</div>
                    </article>
                    <article class="eng-stat-card">
                        <div class="eng-stat-label">PENDING</div>
                        <div class="eng-stat-value" id="statPending">—</div>
                        <div class="eng-stat-sub" id="statPendingSub">Loading...</div>
                    </article>
                    <article class="eng-stat-card">
                        <div class="eng-stat-label">IN PROGRESS</div>
                        <div class="eng-stat-value" id="statInProgress">—</div>
                        <div class="eng-stat-sub" id="statInProgressSub">Loading...</div>
                    </article>
                    <article class="eng-stat-card">
                        <div class="eng-stat-label">COMPLETED</div>
                        <div class="eng-stat-value" id="statCompleted">—</div>
                        <div class="eng-stat-sub" id="statCompletedSub">Loading...</div>
                    </article>
                </section>

                {{-- Assigned Projects --}}
                <section class="eng-section" aria-labelledby="engProjectsHeading">
                    <div class="eng-section-head">
                        <span class="eng-eyebrow">PROJECT MANAGEMENT</span>
                        <h2 class="eng-section-title" id="engProjectsHeading">Your Assigned Projects</h2>
                        <p class="eng-section-sub">Review project details and keep progress updated.</p>
                    </div>

                    <div class="eng-projects-grid is-loading" id="engProjectsLoading">
                        <article class="eng-project-card eng-skeleton"></article>
                    </div>

                    <div class="eng-empty-state" id="engProjectsEmpty" hidden>
                        <h3 class="eng-empty-title">No projects assigned yet.</h3>
                        <p class="eng-empty-sub">Your assigned residential projects will appear here.</p>
                    </div>

                    <div class="eng-alert eng-alert--error" id="engProjectsError" role="alert" hidden>
                        <span id="engProjectsErrorText">Unable to load assigned projects.</span>
                        <button type="button" class="eng-btn eng-btn--outline"
                            id="engProjectsRetryBtn">Retry</button>
                    </div>

                    <div class="eng-projects-grid" id="engProjectsGrid" hidden></div>
                </section>

                {{-- Quick Actions --}}
                <section class="eng-section" aria-labelledby="engQuickActionsHeading">
                    <div class="eng-section-head">
                        <span class="eng-eyebrow">QUICK ACTIONS</span>
                        <h2 class="eng-section-title" id="engQuickActionsHeading">Quick Actions</h2>
                    </div>

                    <div class="eng-actions-grid">
                        <a href="{{ route('engineer.profile') }}" class="eng-action-tile">
                            <span>View My Profile</span>
                            <span class="eng-soon-pill">Open ›</span>
                        </a>
                        <div class="eng-action-tile is-disabled" aria-disabled="true">
                            <span>View Portfolio</span>
                            <span class="eng-soon-pill">Coming Soon ›</span>
                        </div>
                        <div class="eng-action-tile is-disabled" aria-disabled="true">
                            <span>Manage Portfolio</span>
                            <span class="eng-soon-pill">Coming Soon ›</span>
                        </div>
                        <div class="eng-action-tile is-disabled" aria-disabled="true">
                            <span>Messages</span>
                            <span class="eng-soon-pill">Coming Soon ›</span>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>

</html>
