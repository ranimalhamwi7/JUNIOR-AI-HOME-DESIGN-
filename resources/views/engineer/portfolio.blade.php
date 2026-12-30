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
    <title>My Portfolio — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/engineer/dashboard.css', 'resources/css/engineer/portfolio.css', 'resources/js/engineer/portfolio.js'])
</head>

<body class="eng-body">
    <div class="eng-shell" id="engineerPortfolioApp" data-profile-endpoint="{{ url('/api/engineer/profile') }}"
        data-logout-endpoint="{{ url('/logout') }}" data-login-url="{{ url('/login') }}"
        data-storage-base="{{ rtrim(asset('storage'), '/') }}">

        <div class="eng-backdrop" id="engSidebarBackdrop" hidden></div>

        {{-- Shared ARCHORA Engineer Sidebar --}}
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
                    <a href="{{ route('engineer.dashboard') }}" class="eng-nav-item">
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
                    <a href="{{ route('engineer.portfolio') }}" class="eng-nav-item is-active" aria-current="page">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Portfolio</span>
                        </span>
                    </a>
                    @if (\Illuminate\Support\Facades\Route::has('engineer.portfolio.manage'))
                        <a href="{{ route('engineer.portfolio.manage') }}" class="eng-nav-item">
                            <span class="eng-nav-main">
                                <span class="eng-nav-dot" aria-hidden="true"></span>
                                <span>Manage Portfolio</span>
                            </span>
                        </a>
                    @else
                    @endif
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
                    <div class="eng-avatar" id="epSidebarAvatar" data-initials="{{ $userInitials }}">
                        @if ($userPhotoUrl)
                            <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}" onerror="this.remove();">
                        @else
                            <span>{{ $userInitials }}</span>
                        @endif
                    </div>
                    <div class="eng-user-meta">
                        <div class="eng-user-name" id="epSidebarName">{{ $userName }}</div>
                        <div class="eng-user-spec" id="epSidebarSpec">{{ ucfirst($userRole) }}</div>
                    </div>
                </div>

                <button type="button" class="eng-signout-btn" id="epSignOutBtn">
                    Sign Out
                </button>
            </div>
        </aside>

        <div class="eng-main-col">
            <header class="eng-topbar">
                <div class="eng-topbar-left">
                    <button type="button" class="eng-menu-btn" id="engMenuBtn"
                        aria-label="Toggle navigation">☰</button>
                    <div>
                        <div class="eng-breadcrumb">Workspace / Engineer Portfolio</div>
                        <h1 class="eng-page-title">My Portfolio</h1>
                        <p class="eng-page-sub">A curated showcase of your architectural work and professional design
                            expertise.</p>
                    </div>
                </div>
            </header>

            <main class="eng-content">
                <div class="epf-skeleton" id="epfLoadingState">Loading portfolio...</div>

                <div class="eng-alert eng-alert--error" id="epfLoadError" role="alert" hidden>
                    <div>
                        <div id="epfLoadErrorText">Unable to load portfolio data.</div>
                        <a href="{{ url('/login') }}" id="epfLoginLink" class="epf-inline-link" hidden>Sign in
                            again</a>
                    </div>
                    <button type="button" class="eng-btn eng-btn--outline" id="epfRetryBtn">Retry</button>
                </div>

                <div id="epfWorkspace" hidden>
                    {{-- Portfolio Hero --}}
                    <section class="epf-hero" aria-label="Portfolio summary">
                        <div class="epf-hero-left">
                            <div class="epf-avatar" id="epfHeroAvatar" data-initials="{{ $userInitials }}">
                                @if ($userPhotoUrl)
                                    <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}"
                                        onerror="this.remove();">
                                @else
                                    <span>{{ $userInitials }}</span>
                                @endif
                            </div>

                            <div class="epf-hero-meta">
                                <span class="epf-eyebrow">ARCHORA ENGINEER PORTFOLIO</span>
                                <h2 class="epf-hero-name" id="epfHeroName">{{ $userName }}</h2>
                                <div class="epf-hero-sub" id="epfHeroMeta"></div>
                            </div>
                        </div>

                        <div class="epf-hero-art" aria-hidden="true">
                            <svg viewBox="0 0 300 110" fill="none" stroke="currentColor" stroke-width="1.2">
                                <rect x="16" y="16" width="120" height="78" rx="6"></rect>
                                <rect x="136" y="16" width="148" height="44" rx="6"></rect>
                                <rect x="136" y="60" width="84" height="34" rx="6"></rect>
                                <path d="M56 94V68h32v26M16 48h16M180 16v14M220 60v14"></path>
                            </svg>
                        </div>
                    </section>

                    {{-- Professional Overview --}}
                    <section class="epf-card" aria-labelledby="epfOverviewHeading">
                        <div class="epf-card-head">
                            <span class="epf-eyebrow">PROFILE SUMMARY</span>
                            <h2 class="epf-card-title" id="epfOverviewHeading">Professional Overview</h2>
                        </div>

                        <dl class="epf-overview-grid">
                            <div>
                                <dt>Specialization</dt>
                                <dd id="epfSpecialization">—</dd>
                            </div>
                            <div>
                                <dt>Years of Experience</dt>
                                <dd id="epfExperience">—</dd>
                            </div>
                            <div class="epf-span-all">
                                <dt>Portfolio Description</dt>
                                <dd id="epfDescription" class="epf-description">—</dd>
                            </div>
                        </dl>
                    </section>

                    {{-- Portfolio Gallery --}}
                    <section class="epf-card" aria-labelledby="epfGalleryHeading">
                        <div class="epf-card-head">
                            <span class="epf-eyebrow">CURATED WORKS</span>
                            <h2 class="epf-card-title" id="epfGalleryHeading">Portfolio Gallery</h2>
                            <p class="epf-card-sub">Explore your uploaded architectural work.</p>
                        </div>

                        <div class="epf-gallery" id="epfGalleryGrid" hidden></div>

                        <div class="epf-empty" id="epfGalleryEmpty" hidden>
                            <div class="epf-empty-mark" aria-hidden="true">
                                <svg viewBox="0 0 36 36" width="28" height="28" fill="none"
                                    stroke="currentColor" stroke-width="1.5">
                                    <rect x="5" y="7" width="26" height="22" rx="4"></rect>
                                    <path d="M10 24l6-6 5 5 5-7 5 10"></path>
                                    <circle cx="13" cy="13" r="2"></circle>
                                </svg>
                            </div>
                            <h3 class="epf-empty-title">No portfolio images yet</h3>
                            <p class="epf-empty-copy">Your architectural work will appear here once images are added to
                                your portfolio.</p>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>

    {{-- Read-only Image Preview Modal --}}
    <div class="epf-modal-backdrop" id="epfPreviewModal" hidden>
        <div class="epf-modal" role="dialog" aria-modal="true" aria-labelledby="epfPreviewTitle">
            <div class="epf-modal-head">
                <h2 class="epf-modal-title" id="epfPreviewTitle">Portfolio Image Preview</h2>
                <button type="button" class="eng-btn eng-btn--outline" id="epfPreviewCloseBtn">Close</button>
            </div>
            <div class="epf-modal-body">
                <img id="epfPreviewImg" src="" alt="Portfolio image preview">
            </div>
        </div>
    </div>
</body>

</html>
