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
    <title data-i18n="epm.pageTitle">Manage Portfolio — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/engineer/dashboard.css', 'resources/css/engineer/portfolio-manage.css', 'resources/js/engineer/portfolio-manage.js'])
</head>

<body class="eng-body">
    <div class="eng-shell" id="engineerPortfolioManageApp" data-profile-endpoint="{{ url('/api/engineer/profile') }}"
        data-upload-endpoint="{{ url('/api/engineer/portfolio/images') }}"
        data-delete-endpoint="{{ url('/api/engineer/portfolio/images') }}" data-logout-endpoint="{{ url('/logout') }}"
        data-login-url="{{ url('/login') }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">

        <div class="eng-backdrop" id="engSidebarBackdrop" hidden></div>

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
                    <a href="{{ route('engineer.profile') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <circle cx="10" cy="6.5" r="3"></circle>
                                <path d="M4 16.5c0-2.8 2.7-4.5 6-4.5s6 1.7 6 4.5" stroke-linecap="round"></path>
                            </svg>
                            <span data-i18n="nav.profile">My Profile</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio') }}" class="eng-nav-item">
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
                    <a href="{{ route('engineer.portfolio.manage') }}" class="eng-nav-item is-active"
                        aria-current="page">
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
                    <div class="eng-avatar" id="epmSidebarAvatar" data-initials="{{ $userInitials }}">
                        @if ($userPhotoUrl)
                            <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}" onerror="this.remove();">
                        @else
                            <span>{{ $userInitials }}</span>
                        @endif
                    </div>
                    <div class="eng-user-meta">
                        <div class="eng-user-name" id="epmSidebarName">{{ $userName }}</div>
                        <div class="eng-user-spec" id="epmSidebarSpec" data-i18n="role.engineer">
                            {{ ucfirst($userRole) }}</div>
                    </div>
                </div>

                <button type="button" class="eng-signout-btn" id="epmSignOutBtn" data-i18n="controls.signOut">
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
                        <div class="eng-breadcrumb" data-i18n="epm.breadcrumb">Workspace / Manage Portfolio</div>
                        <h1 class="eng-page-title" data-i18n="epm.title">Manage Portfolio</h1>
                        <p class="eng-page-sub" data-i18n="epm.subtitle">Curate your architectural work and keep your
                            professional portfolio up
                            to date.</p>
                    </div>
                </div>
                <div class="epm-topbar-actions">
                    <div class="eng-lang-bar" role="group" aria-label="Language switcher"
                        data-i18n-aria-label="lang.ariaLabel">
                        <button type="button" class="eng-lang-btn" data-eng-lang="en" lang="en">EN</button>
                        <button type="button" class="eng-lang-btn" data-eng-lang="ar" lang="ar">AR</button>
                    </div>
                    <a href="{{ route('engineer.portfolio') }}"
                        class="eng-btn eng-btn--outline epm-view-portfolio-btn">
                        <span data-i18n="epm.viewPortfolio">View My Portfolio</span>
                        <svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor"
                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 3.5h6.5V10"></path>
                            <path d="M12.5 3.5 6.5 9.5"></path>
                            <path d="M11 8.5v4H3.5V5h4"></path>
                        </svg>
                    </a>
                </div>
            </header>

            <main class="eng-content">
                <div class="epm-skeleton" id="epmLoadingState" data-i18n="epm.loading">Loading portfolio management
                    workspace...</div>

                <div class="eng-alert eng-alert--error" id="epmLoadError" role="alert" hidden>
                    <div>
                        <div id="epmLoadErrorText" data-i18n="epm.loadError">Unable to load portfolio data.</div>
                        <a href="{{ url('/login') }}" id="epmLoginLink" class="epm-inline-link" hidden
                            data-i18n="epm.signInAgain">Sign in
                            again</a>
                    </div>
                    <button type="button" class="eng-btn eng-btn--outline" id="epmRetryBtn"
                        data-i18n="common.retry">Retry</button>
                </div>

                <div class="epm-feedback" id="epmGlobalFeedback" role="status" aria-live="polite"
                    aria-atomic="true" hidden></div>

                <div id="epmWorkspace" hidden>
                    {{-- Overview --}}
                    <section class="epm-stats-grid" aria-label="Portfolio overview"
                        data-i18n-aria-label="epm.overviewAriaLabel">
                        <article class="epm-stat-card">
                            <div class="epm-stat-label" data-i18n="epm.statEngineer">ENGINEER</div>
                            <div class="epm-stat-value" id="epmOverviewName">{{ $userName }}</div>
                        </article>
                        <article class="epm-stat-card">
                            <div class="epm-stat-label" data-i18n="epm.statSpec">SPECIALIZATION</div>
                            <div class="epm-stat-value" id="epmOverviewSpec">—</div>
                        </article>
                        <article class="epm-stat-card">
                            <div class="epm-stat-label" data-i18n="epm.statImages">PORTFOLIO IMAGES</div>
                            <div class="epm-stat-value" id="epmOverviewCount">0</div>
                        </article>
                    </section>

                    {{-- Description Editor --}}
                    <section class="epm-card" aria-labelledby="epmDescHeading">
                        <div class="epm-card-head">
                            <span class="epm-eyebrow" data-i18n="epm.descEyebrow">OVERVIEW COPY</span>
                            <h2 class="epm-card-title" id="epmDescHeading" data-i18n="epm.descTitle">Portfolio
                                Description</h2>
                        </div>

                        <form id="epmDescriptionForm" novalidate>
                            <div class="epm-field">
                                <label for="epmDescriptionInput" data-i18n="epm.descLabel">Description</label>
                                <textarea id="epmDescriptionInput" name="portfolio_description" rows="4" maxlength="2000"></textarea>
                                <div class="epm-field-meta">
                                    <span class="epm-field-error" id="epmDescriptionError" role="alert"></span>
                                    <span class="epm-counter" id="epmDescriptionCounter">0 / 2000</span>
                                </div>
                            </div>

                            <div class="epm-form-actions">
                                <button type="button" class="eng-btn eng-btn--outline" id="epmResetDescBtn" disabled
                                    data-i18n="epm.resetChanges">Reset Changes</button>
                                <button type="submit" class="eng-btn eng-btn--primary" id="epmSaveDescBtn" disabled
                                    data-i18n="epm.saveChanges">Save Changes</button>
                            </div>
                        </form>
                    </section>

                    {{-- Upload Images --}}
                    <section class="epm-card" aria-labelledby="epmUploadHeading">
                        <div class="epm-card-head">
                            <span class="epm-eyebrow" data-i18n="epm.uploadEyebrow">MEDIA UPLOAD</span>
                            <h2 class="epm-card-title" id="epmUploadHeading" data-i18n="epm.uploadTitle">Upload
                                Portfolio Images</h2>
                            <p class="epm-card-sub" data-i18n="epm.uploadSub">JPG, JPEG, PNG, or WEBP • Up to 5 MB per
                                image • Maximum 10 images
                                per upload.</p>
                        </div>

                        <div class="epm-dropzone" id="epmDropzone" tabindex="0" role="button"
                            aria-label="Select or drop portfolio images" data-i18n-aria-label="epm.dropzoneAria">
                            <input type="file" id="epmFileInput" name="images[]"
                                accept="image/jpeg,image/png,image/webp" multiple hidden>
                            <div class="epm-dropzone-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="22" height="22" fill="none"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M12 16V4"></path>
                                    <path d="m7 9 5-5 5 5"></path>
                                    <path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                                </svg>
                            </div>
                            <div class="epm-dropzone-title" data-i18n="epm.dropzoneTitle">Drag and drop images here,
                                or click to browse</div>
                            <div class="epm-dropzone-sub" data-i18n="epm.dropzoneSub">Files are validated before
                                upload and only sent when you
                                click Upload Images.</div>
                            <button type="button" class="eng-btn eng-btn--outline epm-browse-btn"
                                id="epmBrowseImagesBtn" data-i18n="epm.browseImages">
                                Browse Images
                            </button>
                        </div>

                        <div class="epm-upload-error" id="epmUploadError" role="alert" hidden></div>

                        <div class="epm-selection-bar" id="epmSelectionBar" hidden>
                            <div class="epm-selection-summary" id="epmSelectionSummary">0 images selected</div>
                            <div class="epm-selection-actions">
                                <button type="button" class="eng-btn eng-btn--outline" id="epmClearSelectionBtn"
                                    data-i18n="epm.clearSelection">Clear Selection</button>
                                <button type="button" class="eng-btn eng-btn--primary" id="epmUploadBtn"
                                    data-i18n="epm.uploadImages">Upload
                                    Images</button>
                            </div>
                        </div>

                        <div class="epm-upload-status" id="epmUploadStatus" aria-live="polite" hidden></div>

                        <div class="epm-selected-grid" id="epmSelectedGrid" hidden></div>
                    </section>

                    {{-- Existing Gallery --}}
                    <section class="epm-card" aria-labelledby="epmGalleryHeading">
                        <div class="epm-card-head">
                            <span class="epm-eyebrow" data-i18n="epm.galleryEyebrow">PUBLISHED GALLERY</span>
                            <h2 class="epm-card-title" id="epmGalleryHeading" data-i18n="epm.galleryTitle">Existing
                                Portfolio Images</h2>
                        </div>

                        <div class="epm-gallery" id="epmGalleryGrid" hidden></div>

                        <div class="epm-empty" id="epmGalleryEmpty" hidden>
                            <div class="epm-empty-icon" aria-hidden="true">
                                <svg viewBox="0 0 28 28" width="24" height="24" fill="none"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="4" y="6" width="20" height="16" rx="3"></rect>
                                    <circle cx="10" cy="11.5" r="1.5"></circle>
                                    <path d="m6.5 19.5 5-5 3.5 3.5 3-3 4.5 4.5"></path>
                                </svg>
                            </div>
                            <h3 class="epm-empty-title" data-i18n="epm.emptyTitle">No portfolio images yet</h3>
                            <p class="epm-empty-copy" data-i18n="epm.emptySub">Upload your architectural work to start
                                building your
                                professional portfolio.</p>
                            <button type="button" class="eng-btn eng-btn--primary epm-empty-cta"
                                id="epmEmptyUploadCtaBtn" data-i18n="epm.emptyCta">
                                Upload Your First Images
                            </button>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>

    {{-- Image Preview Modal --}}
    <div class="epm-modal-backdrop" id="epmPreviewModal" hidden>
        <div class="epm-modal" role="dialog" aria-modal="true" aria-labelledby="epmPreviewTitle">
            <div class="epm-modal-head">
                <h2 class="epm-modal-title" id="epmPreviewTitle" data-i18n="epm.previewTitle">Portfolio Image Preview
                </h2>
                <button type="button" class="eng-btn eng-btn--outline" id="epmPreviewCloseBtn"
                    data-i18n="epm.close">Close</button>
            </div>
            <div class="epm-modal-body">
                <img id="epmPreviewImg" src="" alt="Portfolio image preview" data-i18n-alt="epm.previewAlt">
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="epm-modal-backdrop" id="epmDeleteModal" hidden>
        <div class="epm-modal epm-modal--sm" role="dialog" aria-modal="true" aria-labelledby="epmDeleteTitle"
            aria-describedby="epmDeleteCopy">
            <div class="epm-modal-head">
                <h2 class="epm-modal-title" id="epmDeleteTitle" data-i18n="epm.deleteTitle">Delete this image?</h2>
            </div>
            <p class="epm-modal-copy" id="epmDeleteCopy" data-i18n="epm.deleteCopy">This image will be permanently
                removed from your portfolio.
            </p>
            <div class="epm-modal-actions">
                <button type="button" class="eng-btn eng-btn--outline" id="epmCancelDeleteBtn"
                    data-i18n="common.cancel">Cancel</button>
                <button type="button" class="eng-btn eng-btn--danger" id="epmConfirmDeleteBtn"
                    data-i18n="epm.deleteImage">Delete Image</button>
            </div>
        </div>
    </div>
</body>

</html>
