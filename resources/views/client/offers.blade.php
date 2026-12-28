@php
    $compareUrl = \Illuminate\Support\Facades\Route::has('client.proposals.compare')
        ? route('client.proposals.compare')
        : '';

    $dashboardNavItems = [
        [
            'key' => 'overview',
            'label' => 'Overview',
            'sub' => 'Summary & stats',
            'icon' => 'house',
            'href' => url('/client/dashboard'),
        ],
        [
            'key' => 'houses',
            'label' => 'My Houses',
            'sub' => 'Property profiles',
            'icon' => 'house',
            'href' => url('/client/dashboard#houses'),
        ],
        [
            'key' => 'projects',
            'label' => 'Projects & Costs',
            'sub' => 'Budgets, designs & estimates',
            'icon' => 'wallet',
            'href' => url('/my-projects'),
        ],
        [
            'key' => 'proposals',
            'label' => 'Proposals & Offers',
            'sub' => 'Bids & execution terms',
            'icon' => 'send',
            'href' => url('/client/proposals'),
            'active' => true,
        ],
        [
            'key' => 'messages',
            'label' => 'Messages & AI',
            'sub' => 'Chats & design assistant',
            'icon' => 'message-circle',
            'href' => url('/client/ai/chat'),
        ],
        [
            'key' => 'notifications',
            'label' => 'Notifications',
            'sub' => 'Activity updates',
            'icon' => 'bell',
            'href' => url('/client/dashboard#notifications'),
        ],
        [
            'key' => 'profile',
            'label' => 'Profile',
            'sub' => 'Account & preferences',
            'icon' => 'user',
            'href' => \Illuminate\Support\Facades\Route::has('client.profile')
                ? route('client.profile')
                : url('/client/profile'),
        ],
    ];
@endphp

<x-layouts.dashboard title="Offers — ARCHORA" pageHeading="Offers"
    pageSubtitle="Review company offers submitted for your projects." initialSection="proposals">
    @push('head')
        @vite(['resources/css/client/offers.css', 'resources/js/client/offers.js'])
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

    <x-slot:headerActions>
        <button type="button" class="offers-refresh-btn" id="offersRefreshBtn">
            Refresh
        </button>
    </x-slot:headerActions>

    <div class="offers-workspace" id="clientOffersWorkspace" data-endpoint="{{ url('/api/client/proposals') }}"
        data-respond-base="{{ url('/api/client/offers') }}" data-compare-url="{{ $compareUrl }}"
        data-projects-url="{{ url('/my-projects') }}">
        <div class="offers-breadcrumb">CLIENT SPACE / OFFERS</div>

        {{-- Feedback Banners --}}
        <div class="offers-alert offers-alert--success" id="offersAlertSuccess" role="status" hidden></div>
        <div class="offers-alert offers-alert--error" id="offersAlertError" role="alert" hidden></div>
        <div class="offers-alert offers-alert--info" id="offersAlertInfo" role="status" hidden></div>

        {{-- 01 // Summary Cards --}}
        <section class="offers-stats-grid" aria-label="Offers overview">
            <article class="offers-stat-card">
                <span class="offers-stat-label">Total Offers</span>
                <strong class="offers-stat-value" id="statTotalOffers">0</strong>
                <span class="offers-stat-meta">Company offers</span>
            </article>
            <article class="offers-stat-card">
                <span class="offers-stat-label">Pending Offers</span>
                <strong class="offers-stat-value" id="statPendingOffers">0</strong>
                <span class="offers-stat-meta">Awaiting response</span>
            </article>
            <article class="offers-stat-card">
                <span class="offers-stat-label">Accepted Offers</span>
                <strong class="offers-stat-value" id="statAcceptedOffers">0</strong>
                <span class="offers-stat-meta">Approved</span>
            </article>
            <article class="offers-stat-card">
                <span class="offers-stat-label">Rejected Offers</span>
                <strong class="offers-stat-value" id="statRejectedOffers">0</strong>
                <span class="offers-stat-meta">Declined</span>
            </article>
        </section>

        {{-- 02 // Project Filter & Request Meta --}}
        <section class="offers-filter-card" aria-labelledby="projectFilterHeading">
            <div class="offers-filter-controls">
                <div class="offers-filter-field">
                    <label for="projectFilterSelect" id="projectFilterHeading" class="offers-filter-label">
                        Project Filter
                    </label>
                    <select id="projectFilterSelect" class="offers-select" disabled>
                        <option value="all">All Projects</option>
                    </select>
                </div>

                <div class="offers-request-meta" id="selectedProjectMeta" hidden>
                    <div class="offers-meta-row">
                        <span class="offers-meta-title" id="metaProjectTitle">—</span>
                        <span class="offers-status-pill offers-status-pill--neutral" id="metaRequestStatus">—</span>
                    </div>
                    <div class="offers-meta-sub">
                        <span>Published: <strong id="metaPublishDate">—</strong></span>
                        <span>Project ID: <strong id="metaProjectId">—</strong></span>
                    </div>
                </div>
            </div>

            <div class="offers-filter-footer">
                <span class="offers-status-note" id="offersFilterSummary">Loading offers...</span>
                <div class="offers-compare-bar" id="offersCompareBar">
                    <span class="offers-compare-count" id="compareSelectedCount">0 selected</span>
                    <button type="button" class="offers-btn offers-btn--primary" id="compareSelectedBtn" disabled>
                        Compare Selected Offers
                    </button>
                </div>
            </div>
        </section>

        {{-- 03 // Loading Skeleton --}}
        <section class="offers-grid" id="offersLoadingState" aria-label="Loading offers">
            @for ($i = 0; $i < 4; $i++)
                <article class="offers-card offers-card--skeleton" aria-hidden="true">
                    <div class="skeleton-line skeleton-line--sm"></div>
                    <div class="skeleton-line skeleton-line--lg"></div>
                    <div class="skeleton-line skeleton-line--md"></div>
                    <div class="skeleton-row">
                        <div class="skeleton-line skeleton-line--xs"></div>
                        <div class="skeleton-line skeleton-line--xs"></div>
                    </div>
                </article>
            @endfor
        </section>

        {{-- 04 // Company Offer Cards --}}
        <section class="offers-grid" id="offersCardsGrid" aria-label="Company offers" hidden></section>

        {{-- 05 // Empty & Error States --}}
        <section class="offers-empty-card" id="offersEmptyState" hidden>
            <div class="offers-empty-icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" width="40" height="40" fill="none" stroke="currentColor"
                    stroke-width="1.5">
                    <rect x="8" y="10" width="32" height="28" rx="4"></rect>
                    <path d="M16 20h16M16 27h10M8 16h32"></path>
                </svg>
            </div>
            <h2 class="offers-empty-title" id="offersEmptyTitle">No Offers Yet</h2>
            <p class="offers-empty-desc" id="offersEmptyDesc">
                Company offers will appear here once you publish a project request and companies submit their proposals.
            </p>
            <div class="offers-empty-actions">
                <a href="{{ url('/my-projects') }}" class="offers-btn offers-btn--primary"
                    id="offersEmptyPrimaryAction">
                    View My Projects
                </a>
                <button type="button" class="offers-btn offers-btn--secondary" id="offersRetryBtn" hidden>
                    Retry
                </button>
            </div>
        </section>
    </div>

    {{-- Offer Details Modal --}}
    <div class="offers-modal" id="offerDetailsModal" role="dialog" aria-modal="true"
        aria-labelledby="offerDetailsTitle" hidden>
        <div class="offers-modal-backdrop" data-close-details></div>
        <div class="offers-modal-card">
            <div class="offers-modal-header">
                <div>
                    <p class="offers-modal-kicker" id="offerDetailsCompany">—</p>
                    <h2 class="offers-modal-title" id="offerDetailsTitle">Offer Details</h2>
                </div>
                <button type="button" class="offers-modal-close" id="closeOfferDetailsBtn"
                    aria-label="Close details">✕</button>
            </div>

            <dl class="offers-detail-list">
                <div>
                    <dt>Status</dt>
                    <dd><span class="offers-badge" id="offerDetailsStatus">—</span></dd>
                </div>
                <div>
                    <dt>Offered Price</dt>
                    <dd id="offerDetailsPrice">—</dd>
                </div>
                <div>
                    <dt>Execution Duration</dt>
                    <dd id="offerDetailsDuration">—</dd>
                </div>
                <div>
                    <dt>Publish Date</dt>
                    <dd id="offerDetailsDate">—</dd>
                </div>
                <div class="offers-detail-full">
                    <dt>Description</dt>
                    <dd id="offerDetailsDescription">—</dd>
                </div>
            </dl>

            <div class="offers-modal-footer">
                <button type="button" class="offers-btn offers-btn--secondary"
                    id="dismissOfferDetailsBtn">Close</button>
            </div>
        </div>
    </div>

    {{-- Confirm Accept / Reject Modal --}}
    <div class="offers-modal" id="offerConfirmModal" role="dialog" aria-modal="true"
        aria-labelledby="offerConfirmTitle" hidden>
        <div class="offers-modal-backdrop" data-close-confirm></div>
        <div class="offers-modal-card offers-modal-card--compact">
            <div class="offers-modal-header">
                <h2 class="offers-modal-title" id="offerConfirmTitle">Confirm Action</h2>
                <button type="button" class="offers-modal-close" id="closeOfferConfirmBtn"
                    aria-label="Close dialog">✕</button>
            </div>

            <p class="offers-confirm-copy" id="offerConfirmMessage"></p>
            <p class="offers-confirm-warning" id="offerConfirmWarning" hidden>
                Accepting this offer will automatically reject other pending offers for the same project.
            </p>

            <div class="offers-modal-footer">
                <button type="button" class="offers-btn offers-btn--secondary"
                    id="cancelOfferConfirmBtn">Cancel</button>
                <button type="button" class="offers-btn offers-btn--primary"
                    id="submitOfferConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
