@php
    $offersUrl = \Illuminate\Support\Facades\Route::has('client.proposals')
        ? route('client.proposals')
        : url('/client/proposals');

    $profileUrl = \Illuminate\Support\Facades\Route::has('client.profile')
        ? route('client.profile')
        : url('/client/profile');

    $engineersUrl = \Illuminate\Support\Facades\Route::has('client.engineers')
        ? route('client.engineers')
        : url('/client/engineers');

    $messagesUrl = \Illuminate\Support\Facades\Route::has('client.messages')
        ? route('client.messages')
        : url('/client/messages');

    $dashboardNavItems = [
        [
            'key' => 'overview',
            'label' => 'Dashboard',
            'sub' => 'Summary & stats',
            'icon' => 'house',
            'href' => url('/client/dashboard'),
        ],
        [
            'key' => 'projects',
            'label' => 'My Projects',
            'sub' => 'Budgets, designs & estimates',
            'icon' => 'wallet',
            'href' => url('/my-projects'),
        ],
        [
            'key' => 'proposals',
            'label' => 'Offers',
            'sub' => 'Bids & execution terms',
            'icon' => 'send',
            'href' => $offersUrl,
        ],
        [
            'key' => 'engineers',
            'label' => 'Engineers',
            'sub' => 'Design professionals',
            'icon' => 'user',
            'href' => $engineersUrl,
            'active' => true,
        ],
        [
            'key' => 'messages',
            'label' => 'Messages',
            'sub' => 'Consultations & replies',
            'icon' => 'send',
            'href' => $messagesUrl,
        ],
        [
            'key' => 'profile',
            'label' => 'Profile',
            'sub' => 'Account & preferences',
            'icon' => 'user',
            'href' => $profileUrl,
        ],
    ];
@endphp

<x-layouts.dashboard title="Engineer Profile — ARCHORA" pageHeading="Engineer Profile"
    pageSubtitle="Design professional portfolio and credentials." initialSection="engineers">
    @push('head')
        @vite(['resources/css/app.css', 'resources/css/client/engineer-profile.css', 'resources/js/client/engineer-profile.js'])
    @endpush

    <x-slot:navigation>
        @foreach ($dashboardNavItems as $item)
            @php $isActive = !empty($item['active']); @endphp
            <a href="{{ $item['href'] }}" @if ($isActive) aria-current="page" @endif
                class="group w-full text-start px-3.5 py-2.5 rounded-[15px] border border-transparent transition-colors duration-200 flex items-center justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50 {{ $isActive ? 'bg-[#F1E5DC] text-[#5B3829] font-semibold' : 'bg-transparent text-[#5B3829] hover:bg-[#F7F0EA] hover:text-[#3F281D]' }}">
                <div class="flex items-center gap-3">
                    <x-dashboard-icon :name="$item['icon']"
                        class="h-4 w-4 {{ $isActive ? '' : 'group-hover:stroke-[#3F281D]' }}" />
                    <div>
                        <div class="text-sm font-semibold">{{ $item['label'] }}</div>
                        <div class="text-[11px] {{ $isActive ? 'text-[#7A6558]' : 'text-[#A3978D]' }}">
                            {{ $item['sub'] }}
                        </div>
                    </div>
                </div>
                <span
                    class="w-2 h-2 rounded-full transition {{ $isActive ? 'bg-[#95613F]' : 'bg-transparent' }}"></span>
            </a>
        @endforeach
    </x-slot:navigation>

    <main class="eng-profile-page" id="engineerProfileWorkspace" data-engineer-id="{{ (int) $engineerId }}"
        data-endpoint="{{ url('/api/client/engineers/' . (int) $engineerId) }}"
        data-projects-endpoint="{{ url('/api/client/projects') }}"
        data-assign-url-template="{{ url('/api/client/projects/__PROJECT_ID__/engineers') }}"
        data-conversations-endpoint="{{ url('/api/conversations') }}" data-messages-url="{{ $messagesUrl }}"
        data-back-url="{{ $engineersUrl }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">
        <div class="eng-profile-topbar">
            <nav class="ep-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ $engineersUrl }}">Engineers</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Engineer Profile</span>
            </nav>

            <a href="{{ $engineersUrl }}" class="eng-back-link">
                <span aria-hidden="true">←</span>
                <span>Back to Engineers</span>
            </a>
        </div>

        {{-- STATE: Loading Skeleton --}}
        <section id="epLoadingState" class="eng-profile-skeleton" aria-label="Loading engineer profile">
            <div class="ep-skel-hero">
                <div class="ep-skel-block ep-skel-title"></div>
                <div class="ep-skel-block ep-skel-line"></div>
                <div class="ep-skel-block ep-skel-card"></div>
            </div>
            <div class="ep-skel-media"></div>
        </section>

        {{-- STATE: Not Found (404) --}}
        <section id="epNotFoundState" class="ep-state-card" hidden>
            <h2 class="ep-state-heading">Engineer not found.</h2>
            <p class="ep-state-copy">The requested engineer profile could not be located.</p>
            <a href="{{ $engineersUrl }}" class="ep-btn ep-btn--primary">Back to Engineers</a>
        </section>

        {{-- STATE: Unauthorized (401 / 403) --}}
        <section id="epAuthState" class="ep-state-card" role="alert" hidden>
            <h2 class="ep-state-heading">Access denied.</h2>
            <p class="ep-state-copy">Authentication is required or you do not have permission to view this profile.</p>
            <a href="{{ $engineersUrl }}" class="ep-btn ep-btn--secondary">Back to Engineers</a>
        </section>

        {{-- STATE: Server / Network Error --}}
        <section id="epErrorState" class="ep-state-card" role="alert" hidden>
            <h2 class="ep-state-heading">Unable to load engineer profile.</h2>
            <p class="ep-state-copy">Please try again.</p>
            <div class="ep-state-actions">
                <button type="button" id="epRetryBtn" class="ep-btn ep-btn--primary">Retry</button>
                <a href="{{ $engineersUrl }}" class="ep-btn ep-btn--secondary">Back to Engineers</a>
            </div>
        </section>

        {{-- STATE: Loaded Profile --}}
        <article id="epContent" class="ep-content" hidden>
            {{-- Two-Column Hero (name, specialization, experience only) --}}
            <section class="ep-hero" aria-label="Engineer overview">
                <div class="ep-hero-info">
                    <span class="ep-eyebrow">DESIGN PROFESSIONAL</span>
                    <h1 id="epHeroName" class="ep-title"></h1>
                    <div class="ep-hero-badges">
                        <span id="epHeroSpec" class="ep-badge"></span>
                        <span id="epHeroExp" class="ep-meta-text"></span>
                    </div>
                </div>

                <div id="epPortraitFrame" class="ep-portrait-frame"></div>
            </section>

            {{-- About the Engineer --}}
            <section class="ep-section" aria-labelledby="epAboutHeading">
                <span class="ep-eyebrow">PROFESSIONAL BACKGROUND</span>
                <h2 id="epAboutHeading" class="ep-section-title">About the Engineer</h2>
                <p id="epAboutText" class="ep-section-copy"></p>
            </section>

            {{-- Professional Details (Specialization & Experience only) --}}
            <section class="ep-section" aria-labelledby="epDetailsHeading">
                <h2 id="epDetailsHeading" class="ep-section-title">Professional Details</h2>
                <dl class="ep-info-grid">
                    <div class="ep-info-item">
                        <dt>Specialization</dt>
                        <dd id="epInfoSpec"></dd>
                    </div>
                    <div class="ep-info-item">
                        <dt>Experience</dt>
                        <dd id="epInfoExp"></dd>
                    </div>
                </dl>
            </section>

            {{-- Portfolio Gallery --}}
            <section class="ep-section" aria-labelledby="epWorksHeading">
                <span class="ep-eyebrow">SELECTED WORKS</span>
                <h2 id="epWorksHeading" class="ep-section-title">Portfolio</h2>

                <div id="epGalleryGrid" class="ep-gallery-grid" hidden></div>

                <div id="epGalleryEmpty" class="ep-gallery-empty" hidden>
                    <div class="ep-placeholder-svg" aria-hidden="true">
                        <svg viewBox="0 0 200 120" width="176" height="106" fill="none"
                            stroke="currentColor" stroke-width="1.25">
                            <rect x="24" y="22" width="152" height="76" rx="8"></rect>
                            <path d="M40 82l34-30 28 24 22-18 30 24"></path>
                            <circle cx="136" cy="46" r="7"></circle>
                        </svg>
                    </div>
                    <p class="ep-gallery-empty-title">Portfolio images are not available yet.</p>
                    <p class="ep-gallery-empty-copy">Uploaded project imagery will appear here once added by the
                        engineer.</p>
                </div>
            </section>

            {{-- Bottom Collaboration & Consultation CTA --}}
            <section class="ep-collab-band" aria-labelledby="epCollabHeading">
                <div class="ep-collab-copy">
                    <h2 id="epCollabHeading" class="ep-collab-title">Bring Your Vision to Life</h2>
                    <p class="ep-collab-text">Explore professional support for your next residential design project.
                    </p>
                    <p id="epContactFeedback" class="ep-contact-feedback" role="status" aria-live="polite" hidden>
                    </p>
                </div>
                <div class="ep-collab-actions">
                    <div class="ep-collab-actions">
                        <button type="button" id="epContactEngineerBtn" class="ep-btn ep-btn--collab">
                            Contact Engineer
                        </button>
                        <button type="button" id="epOpenCollabBtn" class="ep-btn ep-btn--collab">
                            Collaborate on a Project
                        </button>
                    </div>

                </div>
            </section>
        </article>

        {{-- Collaboration Modal --}}
        <div id="epCollabModal" class="ep-modal-backdrop" role="dialog" aria-modal="true"
            aria-labelledby="epCollabModalTitle" hidden>
            <div class="ep-modal">
                <div class="ep-modal-header">
                    <div>
                        <span class="ep-eyebrow">PROJECT COLLABORATION</span>
                        <h3 id="epCollabModalTitle" class="ep-modal-title">Collaborate on a Project</h3>
                    </div>
                    <button type="button" id="epCollabCloseBtn" class="ep-modal-close"
                        aria-label="Close modal">×</button>
                </div>

                <p class="ep-modal-subtitle">
                    Select one of your projects to assign <strong id="epCollabEngineerName">this engineer</strong>.
                </p>

                <div id="epProjectsLoading" class="ep-modal-state" hidden>
                    Loading your projects...
                </div>

                <div id="epProjectsEmpty" class="ep-modal-state" hidden>
                    <p>You do not have any projects available yet.</p>
                    <a href="{{ url('/create-project') }}" class="ep-btn ep-btn--secondary">Create a Project</a>
                </div>

                <div id="epProjectsError" class="ep-modal-alert ep-modal-alert--error" role="alert" hidden>
                    <span id="epProjectsErrorText">Unable to load your projects.</span>
                    <button type="button" id="epRetryProjectsBtn" class="ep-btn ep-btn--secondary">Retry</button>
                </div>

                <form id="epCollabForm" hidden>
                    <label for="epProjectSelect" class="ep-modal-label">Choose a project</label>
                    <select id="epProjectSelect" class="ep-modal-select" required>
                        <option value="">Select a project...</option>
                    </select>

                    <div id="epCollabFeedback" class="ep-modal-alert" role="status" hidden></div>

                    <div class="ep-modal-actions">
                        <button type="button" id="epCollabCancelBtn"
                            class="ep-btn ep-btn--secondary">Cancel</button>
                        <button type="submit" id="epCollabSubmitBtn" class="ep-btn ep-btn--primary" disabled>
                            Confirm Collaboration
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Portfolio Lightbox --}}
        <div id="epLightbox" class="ep-lightbox" role="dialog" aria-modal="true"
            aria-label="Portfolio image preview" hidden>
            <button type="button" id="epLightboxClose" class="ep-lightbox-close"
                aria-label="Close preview">×</button>
            <img id="epLightboxImg" src="" alt="" class="ep-lightbox-img">
            <p id="epLightboxCaption" class="ep-lightbox-caption"></p>
        </div>
    </main>
</x-layouts.dashboard>
