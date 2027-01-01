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
    <title data-i18n="ep.pageTitle">My Professional Profile — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/engineer/dashboard.css', 'resources/css/engineer/profile.css', 'resources/js/engineer/profile.js'])
</head>

<body class="eng-body">
    <div class="eng-shell" id="engineerProfileApp" data-profile-endpoint="{{ url('/api/engineer/profile') }}"
        data-photo-endpoint="{{ url('/api/engineer/profile/photo') }}" data-logout-endpoint="{{ url('/logout') }}"
        data-login-url="{{ url('/login') }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">

        <div class="eng-backdrop" id="engSidebarBackdrop" hidden></div>

        {{-- Shared ARCHORA Engineer Sidebar --}}
        <aside class="eng-sidebar" id="engSidebar" aria-label="Engineer workspace navigation"
            data-i18n-aria-label="nav.ariaLabel">
            <div>
                <div class="eng-brand">
                    <span class="eng-brand-mark" aria-hidden="true">
                        <x-logo class="eng-brand-logo" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="eng-brand-title" data-i18n="brand.name">ARCHORA</div>
                        <div class="eng-brand-sub" data-i18n="brand.subtitle">Engineer workspace</div>
                    </div>
                </div>

                <nav class="eng-nav">
                    <a href="{{ route('engineer.dashboard') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <rect x="3" y="3" width="6" height="6" rx="1.5"></rect>
                                <rect x="11" y="3" width="6" height="4" rx="1.5"></rect>
                                <rect x="11" y="9" width="6" height="8" rx="1.5"></rect>
                                <rect x="3" y="11" width="6" height="6" rx="1.5"></rect>
                            </svg>
                            <span data-i18n="nav.dashboard">Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.profile') }}" class="eng-nav-item is-active" aria-current="page">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <circle cx="10" cy="6.5" r="3"></circle>
                                <path d="M4 16.5c0-2.8 2.7-4.5 6-4.5s6 1.7 6 4.5" stroke-linecap="round"></path>
                            </svg>
                            <span data-i18n="nav.profile">My Profile</span>
                        </span>
                    </a>

                    <a href="{{ route('engineer.portfolio') }}"
                        class="eng-nav-item{{ request()->routeIs('engineer.portfolio') ? ' is-active' : '' }}"
                        @if (request()->routeIs('engineer.portfolio')) aria-current="page" @endif>
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <rect x="3" y="4" width="14" height="12" rx="2"></rect>
                                <path d="M6.5 13l2.5-2.5 2 2 2.5-3 2 3.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span data-i18n="nav.portfolio">Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio.manage') }}"
                        class="eng-nav-item{{ request()->routeIs('engineer.portfolio.manage') ? ' is-active' : '' }}"
                        @if (request()->routeIs('engineer.portfolio.manage')) aria-current="page" @endif>
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <path d="M4 14.5V16h1.5L14.8 6.7l-1.5-1.5L4 14.5z" stroke-linejoin="round"></path>
                                <path d="M11.8 6.7l1.5 1.5" stroke-linecap="round"></path>
                            </svg>
                            <span data-i18n="nav.managePortfolio">Manage Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.chat') }}"
                        class="eng-nav-item{{ request()->routeIs('engineer.chat') ? ' is-active' : '' }}"
                        @if (request()->routeIs('engineer.chat')) aria-current="page" @endif>
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <path
                                    d="M4.5 5.5h11a1.5 1.5 0 0 1 1.5 1.5v6a1.5 1.5 0 0 1-1.5 1.5H8.5L5 17.5v-3H4.5A1.5 1.5 0 0 1 3 13V7a1.5 1.5 0 0 1 1.5-1.5z"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span data-i18n="nav.messages">Messages</span>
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
                        <div class="eng-user-spec" id="epSidebarSpec" data-i18n="role.engineer">
                            {{ ucfirst($userRole) }}</div>
                    </div>
                </div>

                <button type="button" class="eng-signout-btn" id="epSignOutBtn" data-i18n="controls.signOut">
                    Sign Out
                </button>
            </div>
        </aside>

        <div class="eng-main-col">
            <header class="eng-topbar">
                <div class="eng-topbar-left">
                    <button type="button" class="eng-menu-btn" id="engMenuBtn" aria-label="Toggle navigation"
                        data-i18n-aria-label="controls.menuToggle">☰</button>
                    <div>
                        <div class="eng-breadcrumb" data-i18n="ep.breadcrumb">Workspace / Engineer Profile</div>
                        <h1 class="eng-page-title" data-i18n="ep.title">My Professional Profile</h1>
                        <p class="eng-page-sub" data-i18n="ep.subtitle">Manage your personal information and
                            professional identity within
                            ARCHORA.</p>
                    </div>
                </div>

                <div class="eng-lang-bar" role="group" aria-label="Language switcher"
                    data-i18n-aria-label="lang.ariaLabel">
                    <button type="button" class="eng-lang-btn" data-eng-lang="en" lang="en">EN</button>
                    <button type="button" class="eng-lang-btn" data-eng-lang="ar" lang="ar">AR</button>
                </div>
            </header>

            <main class="eng-content">
                {{-- Loading / Error States --}}
                <div class="ep-skeleton-card" id="epLoadingState" data-i18n="ep.loading">Loading profile...</div>

                <div class="eng-alert eng-alert--error" id="epLoadError" role="alert" hidden>
                    <div>
                        <div id="epLoadErrorText" data-i18n="ep.loadError">Unable to load your profile.</div>
                        <a href="{{ url('/login') }}" id="epLoginLink" class="ep-inline-link" hidden
                            data-i18n="ep.signInAgain">Sign in again</a>
                    </div>
                    <button type="button" class="eng-btn eng-btn--outline" id="epRetryBtn"
                        data-i18n="common.retry">Retry</button>
                </div>

                <div id="epWorkspace" hidden>
                    {{-- Profile Hero --}}
                    <section class="ep-hero" aria-label="Engineer profile summary"
                        data-i18n-aria-label="ep.heroAriaLabel">
                        <div class="ep-hero-left">
                            <div class="ep-avatar-wrap">
                                <div class="ep-hero-avatar" id="epHeroAvatar" data-initials="{{ $userInitials }}">
                                    <span>{{ $userInitials }}</span>
                                </div>

                                <button type="button" class="ep-camera-btn" id="epPhotoMenuBtn"
                                    aria-label="Profile photo options" data-i18n-aria-label="ep.photoOptionsAria"
                                    aria-expanded="false" aria-controls="epPhotoMenu">
                                    📷
                                </button>

                                <div class="ep-photo-menu" id="epPhotoMenu" role="menu" hidden>
                                    <button type="button" class="ep-photo-menu-item" id="epChoosePhotoBtn"
                                        role="menuitem" data-i18n="ep.uploadPhoto">
                                        Upload Photo
                                    </button>
                                    <button type="button" class="ep-photo-menu-item is-danger"
                                        id="epRemovePhotoTriggerBtn" role="menuitem" hidden
                                        data-i18n="ep.removePhoto">
                                        Remove Photo
                                    </button>
                                </div>

                                <input type="file" id="epPhotoInput" accept="image/jpeg,image/png,image/webp"
                                    hidden>
                            </div>

                            <div class="ep-hero-meta">
                                <span class="ep-hero-eyebrow" data-i18n="ep.eyebrow">ARCHORA ENGINEER</span>
                                <h2 class="ep-hero-name" id="epHeroName">{{ $userName }}</h2>
                                <div class="ep-hero-sub" id="epHeroSub"></div>

                                <div class="ep-photo-stage" id="epPhotoStage" hidden>
                                    <span class="ep-photo-stage-label" id="epPhotoStageLabel"
                                        data-i18n="ep.previewSelected">Preview selected</span>
                                    <button type="button" class="eng-btn eng-btn--primary ep-btn-sm"
                                        id="epSavePhotoBtn" data-i18n="ep.savePhoto">
                                        Save Photo
                                    </button>
                                    <button type="button" class="eng-btn eng-btn--outline ep-btn-sm"
                                        id="epCancelPhotoBtn" data-i18n="common.cancel">
                                        Cancel
                                    </button>
                                </div>

                                <div class="ep-photo-confirm" id="epPhotoConfirm" hidden>
                                    <span data-i18n="ep.confirmRemovePhoto">Remove current profile photo?</span>
                                    <button type="button" class="eng-btn eng-btn--outline ep-btn-sm"
                                        id="epCancelDeleteBtn" data-i18n="ep.keepPhoto">
                                        Keep
                                    </button>
                                    <button type="button" class="eng-btn eng-btn--primary ep-btn-sm"
                                        id="epConfirmDeleteBtn" data-i18n="ep.confirmRemove">
                                        Confirm Remove
                                    </button>
                                </div>

                                <div class="ep-hero-actions">
                                    <button type="button" class="eng-btn eng-btn--primary" id="epEditBtn"
                                        data-i18n="ep.editProfile">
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
                            <h3 class="ep-card-title" id="epPersonalTitle" data-i18n="ep.personalTitle">Personal
                                Information</h3>
                            <p class="ep-card-sub" data-i18n="ep.personalSub">Your account and contact details.</p>

                            <dl class="ep-dl">
                                <div>
                                    <dt data-i18n="ep.fullName">Full Name</dt>
                                    <dd id="epViewName">—</dd>
                                </div>
                                <div>
                                    <dt><span data-i18n="ep.email">Email Address</span> <span class="ep-readonly-tag"
                                            data-i18n="ep.readOnly">Read-only</span></dt>
                                    <dd id="epViewEmail">—</dd>
                                </div>
                                <div class="ep-dl-span">
                                    <dt data-i18n="ep.phone">Phone Number</dt>
                                    <dd id="epViewPhone">—</dd>
                                </div>
                            </dl>
                        </section>

                        <section class="ep-card" aria-labelledby="epProfTitle">
                            <h3 class="ep-card-title" id="epProfTitle" data-i18n="ep.profTitle">Professional Details
                            </h3>
                            <p class="ep-card-sub" data-i18n="ep.profSub">Your architectural expertise and experience.
                            </p>

                            <dl class="ep-dl">
                                <div>
                                    <dt data-i18n="ep.specialization">Specialization</dt>
                                    <dd id="epViewSpec">—</dd>
                                </div>
                                <div>
                                    <dt data-i18n="ep.experience">Years of Experience</dt>
                                    <dd id="epViewExp">—</dd>
                                </div>
                                <div class="ep-dl-span">
                                    <dt data-i18n="ep.portfolioDesc">Portfolio Description</dt>
                                    <dd class="ep-desc-text" id="epViewDesc">—</dd>
                                </div>
                            </dl>
                        </section>
                    </div>

                    {{-- Edit Mode Form --}}
                    <form class="ep-form" id="epEditForm" novalidate hidden>
                        <div class="ep-cards-grid">
                            <section class="ep-card">
                                <h3 class="ep-card-title" data-i18n="ep.personalTitle">Personal Information</h3>
                                <p class="ep-card-sub" data-i18n="ep.editPersonalSub">Update your name and phone
                                    number.</p>

                                <div class="ep-field">
                                    <label for="epInputName" data-i18n="ep.fullName">Full Name</label>
                                    <input id="epInputName" name="name" type="text" maxlength="255" required>
                                    <span class="ep-field-error" data-error-for="name"></span>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputEmail"><span data-i18n="ep.email">Email Address</span> <span
                                            class="ep-readonly-tag" data-i18n="ep.readOnly">Read-only</span></label>
                                    <input id="epInputEmail" type="email" readonly disabled>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputPhone" data-i18n="ep.phone">Phone Number</label>
                                    <input id="epInputPhone" name="phone" type="text" inputmode="numeric"
                                        pattern="^09[0-9]{8}$" required>
                                    <span class="ep-field-error" data-error-for="phone"></span>
                                </div>
                            </section>

                            <section class="ep-card">
                                <h3 class="ep-card-title" data-i18n="ep.profTitle">Professional Details</h3>
                                <p class="ep-card-sub" data-i18n="ep.editProfSub">Update your specialization,
                                    experience, and description.</p>

                                <div class="ep-field">
                                    <label for="epInputSpec" data-i18n="ep.specialization">Specialization</label>
                                    <input id="epInputSpec" name="specialization" type="text" maxlength="255">
                                    <span class="ep-field-error" data-error-for="specialization"></span>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputExp" data-i18n="ep.experience">Years of Experience</label>
                                    <input id="epInputExp" name="experience_years" type="number" min="0"
                                        step="1">
                                    <span class="ep-field-error" data-error-for="experience_years"></span>
                                </div>

                                <div class="ep-field">
                                    <label for="epInputDesc" data-i18n="ep.portfolioDesc">Portfolio
                                        Description</label>
                                    <textarea id="epInputDesc" name="portfolio_description" rows="4"></textarea>
                                    <span class="ep-field-error" data-error-for="portfolio_description"></span>
                                </div>
                            </section>
                        </div>

                        <div class="ep-form-actions">
                            <button type="button" class="eng-btn eng-btn--outline" id="epCancelBtn"
                                data-i18n="common.cancel">Cancel</button>
                            <button type="submit" class="eng-btn eng-btn--primary" id="epSaveBtn"
                                data-i18n="ep.saveChanges">Save
                                Changes</button>
                        </div>
                    </form>

                    {{-- Portfolio Highlights --}}
                    <section class="ep-card ep-portfolio-section" aria-labelledby="epPortfolioTitle">
                        <h3 class="ep-card-title" id="epPortfolioTitle" data-i18n="ep.portfolioHighlights">Portfolio
                            Highlights</h3>
                        <p class="ep-card-sub" data-i18n="ep.portfolioSub">A preview of your architectural work.</p>

                        <div class="ep-gallery" id="epPortfolioGallery" hidden></div>

                        <div class="ep-empty-portfolio" id="epPortfolioEmpty" hidden>
                            <div class="ep-empty-icon" aria-hidden="true">📐</div>
                            <div class="ep-empty-heading" data-i18n="ep.emptyPortfolioTitle">No portfolio images yet
                            </div>
                            <p class="ep-empty-copy" data-i18n="ep.emptyPortfolioSub">Your architectural work will
                                appear here once images are added to
                                your portfolio.</p>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>

</html>
