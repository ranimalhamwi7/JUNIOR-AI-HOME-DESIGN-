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
    <title>My Professional Profile — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/engineer/dashboard.css', 'resources/css/engineer/profile.css', 'resources/js/engineer/profile.js'])
</head>

<body class="eng-body">
    <div class="eng-shell" id="engineerProfileApp" data-profile-endpoint="{{ url('/api/engineer/profile') }}"
        data-photo-endpoint="{{ url('/api/engineer/profile/photo') }}" data-logout-endpoint="{{ url('/logout') }}"
        data-login-url="{{ url('/login') }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">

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
                    <a href="{{ route('engineer.profile') }}" class="eng-nav-item is-active" aria-current="page">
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
                        <div class="eng-breadcrumb">Workspace / Engineer Profile</div>
                        <h1 class="eng-page-title">My Professional Profile</h1>
                        <p class="eng-page-sub">Manage your personal information and professional identity within
                            ARCHORA.</p>
                    </div>
                </div>
            </header>

            <main class="eng-content">
                {{-- Loading / Error States --}}
                <div class="ep-skeleton-card" id="epLoadingState">Loading profile...</div>

                <div class="eng-alert eng-alert--error" id="epLoadError" role="alert" hidden>
                    <div>
                        <div id="epLoadErrorText">Unable to load your profile.</div>
                        <a href="{{ url('/login') }}" id="epLoginLink" class="ep-inline-link" hidden>Sign in again</a>
                    </div>
                    <button type="button" class="eng-btn eng-btn--outline" id="epRetryBtn">Retry</button>
                </div>

                <div id="epWorkspace" hidden>
                    {{-- Profile Hero --}}
                    <section class="ep-hero" aria-label="Engineer profile summary">
                        <div class="ep-hero-left">
                            <div class="ep-avatar-wrap">
                                <div class="ep-hero-avatar" id="epHeroAvatar" data-initials="{{ $userInitials }}">
                                    <span>{{ $userInitials }}</span>
                                </div>

                                <button type="button" class="ep-camera-btn" id="epPhotoMenuBtn"
                                    aria-label="Profile photo options" aria-expanded="false"
                                    aria-controls="epPhotoMenu">
                                    📷
                                </button>

                                <div class="ep-photo-menu" id="epPhotoMenu" role="menu" hidden>
                                    <button type="button" class="ep-photo-menu-item" id="epChoosePhotoBtn"
                                        role="menuitem">
                                        Upload Photo
                                    </button>
                                    <button type="button" class="ep-photo-menu-item is-danger"
                                        id="epRemovePhotoTriggerBtn" role="menuitem" hidden>
                                        Remove Photo
                                    </button>
                                </div>

                                <input type="file" id="epPhotoInput" accept="image/jpeg,image/png,image/webp"
                                    hidden>
                            </div>

                            <div class="ep-hero-meta">
                                <span class="ep-hero-eyebrow">ARCHORA ENGINEER</span>
                                <h2 class="ep-hero-name" id="epHeroName">{{ $userName }}</h2>
                                <div class="ep-hero-sub" id="epHeroSub"></div>

                                <div class="ep-photo-stage" id="epPhotoStage" hidden>
                                    <span class="ep-photo-stage-label" id="epPhotoStageLabel">Preview selected</span>
                                    <button type="button" class="eng-btn eng-btn--primary ep-btn-sm"
                                        id="epSavePhotoBtn">
                                        Save Photo
                                    </button>
                                    <button type="button" class="eng-btn eng-btn--outline ep-btn-sm"
                                        id="epCancelPhotoBtn">
                                        Cancel
                                    </button>
                                </div>

                                <div class="ep-photo-confirm" id="epPhotoConfirm" hidden>
                                    <span>Remove current profile photo?</span>
                                    <button type="button" class="eng-btn eng-btn--outline ep-btn-sm"
                                        id="epCancelDeleteBtn">
                                        Keep
                                    </button>
                                    <button type="button" class="eng-btn eng-btn--primary ep-btn-sm"
                                        id="epConfirmDeleteBtn">
                                        Confirm Remove
                                    </button>
                                </div>

                                <div class="ep-hero-actions">
                                    <button type="button" class="eng-btn eng-btn--primary" id="epEditBtn">
                                        Edit Profile
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="ep-hero-art" aria-hidden="true">
                            <svg viewBox="0 0 300 110" fill="none" stroke="currentColor" stroke-width="1.2">
                                <rect x="16" y="16" width="120" height="78" rx="6"></rect>
                                <rect x="136" y="16" width="148" height="44" rx="6"></rect>
                                <rect x="136" y="60" width="84" height="34" rx="6"></rect>
                                <path d="M56 94V68h32v26M16 48h16M180 16v14M220 60v14"></path>
                            </svg>
                        </div>
                    </section>

                    {{-- Inline Feedback --}}
                    <div class="ep-feedback" id="epFeedback" role="status" hidden></div>

                    {{-- View Mode Cards --}}
                    <div class="ep-cards-grid" id="epViewCards">
                        <section class="ep-card" aria-labelledby="epPersonalTitle">
                            <h3 class="ep-card-title" id="epPersonalTitle">Personal Information</h3>
                            <p class="ep-card-sub">Your account and contact details.</p>

                            <dl class="ep-dl">
                                <div>
                                    <dt>Full Name</dt>
                                    <dd id="epViewName">—</dd>
                                </div>
                                <div>
                                    <dt>Email Address <span class="ep-readonly-tag">Read-only</span></dt>
                                    <dd id="epViewEmail">—</dd>
                                </div>
                                <div class="ep-dl-span">
                                    <dt>Phone Number</dt>
                                    <dd id="epViewPhone">—</dd>
                                </div>
                            </dl>
                        </section>

                        <section class="ep-card" aria-labelledby="epProfTitle">
                            <h3 class="ep-card-title" id="epProfTitle">Professional Details</h3>
                            <p class="ep-card-sub">Your architectural expertise and experience.</p>

                            <dl class="ep-dl">
                                <div>
                                    <dt>Specialization</dt>
                                    <dd id="epViewSpec">—</dd>
                                </div>
                                <div>
                                    <dt>Years of Experience</dt>
                                    <dd id="epViewExp">—</dd>
                                </div>
                                <div class="ep-dl-span">
                                    <dt>Portfolio Description</dt>
                                    <dd class="ep-desc-text" id="epViewDesc">—</dd>
                                </div>
                            </dl>
                        </section>
                    </div>

                    {{-- Edit Mode Form --}}
                    <form class="ep-form" id="epEditForm" novalidate hidden>
                        <div class="ep-cards-grid">
                            <section class="ep-card">
                                <h3 class="ep-card-title">Personal Information</h3>
                                <p class="ep-card-sub">Update your name and phone number.</p>

                                <div class="ep-field">
                                    <label for="epInputName">Full Name</label>
                                    <input id="epInputName" name="name" type="text" maxlength="255" required>
                                    <span class="ep-field-error" data-error-for="name"></span>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputEmail">Email Address <span
                                            class="ep-readonly-tag">Read-only</span></label>
                                    <input id="epInputEmail" type="email" readonly disabled>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputPhone">Phone Number</label>
                                    <input id="epInputPhone" name="phone" type="text" inputmode="numeric"
                                        pattern="^09[0-9]{8}$" required>
                                    <span class="ep-field-error" data-error-for="phone"></span>
                                </div>
                            </section>

                            <section class="ep-card">
                                <h3 class="ep-card-title">Professional Details</h3>
                                <p class="ep-card-sub">Update your specialization, experience, and description.</p>

                                <div class="ep-field">
                                    <label for="epInputSpec">Specialization</label>
                                    <input id="epInputSpec" name="specialization" type="text" maxlength="255">
                                    <span class="ep-field-error" data-error-for="specialization"></span>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputExp">Years of Experience</label>
                                    <input id="epInputExp" name="experience_years" type="number" min="0"
                                        step="1">
                                    <span class="ep-field-error" data-error-for="experience_years"></span>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputDesc">Portfolio Description</label>
                                    <textarea id="epInputDesc" name="portfolio_description" rows="4"></textarea>
                                    <span class="ep-field-error" data-error-for="portfolio_description"></span>
                                </div>
                            </section>
                        </div>

                        <div class="ep-form-actions">
                            <button type="button" class="eng-btn eng-btn--outline" id="epCancelBtn">Cancel</button>
                            <button type="submit" class="eng-btn eng-btn--primary" id="epSaveBtn">Save
                                Changes</button>
                        </div>
                    </form>

                    {{-- Portfolio Highlights --}}
                    <section class="ep-card ep-portfolio-section" aria-labelledby="epPortfolioTitle">
                        <h3 class="ep-card-title" id="epPortfolioTitle">Portfolio Highlights</h3>
                        <p class="ep-card-sub">A preview of your architectural work.</p>

                        <div class="ep-gallery" id="epPortfolioGallery" hidden></div>

                        <div class="ep-empty-portfolio" id="epPortfolioEmpty" hidden>
                            <div class="ep-empty-icon" aria-hidden="true">📐</div>
                            <div class="ep-empty-heading">No portfolio images yet</div>
                            <p class="ep-empty-copy">Your architectural work will appear here once images are added to
                                your portfolio.</p>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>

</html>
