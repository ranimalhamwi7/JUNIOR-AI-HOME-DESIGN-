@php
    $offersUrl = \Illuminate\Support\Facades\Route::has('client.proposals')
        ? route('client.proposals')
        : url('/client/proposals');

    $profileUrl = \Illuminate\Support\Facades\Route::has('client.profile')
        ? route('client.profile')
        : url('/client/profile');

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
            'href' => $offersUrl,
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
            'href' => $profileUrl,
        ],
    ];
@endphp

<x-layouts.dashboard title="Compare Offers — ARCHORA" pageHeading="Compare Offers"
    pageSubtitle="Compare company proposals side by side and make an informed project decision."
    initialSection="proposals">
    @push('head')
        @vite(['resources/css/client/compare-offers.css', 'resources/js/client/compare-offers.js'])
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
        <a href="{{ $offersUrl }}" class="compare-back-btn">
            Back to Offers
        </a>
    </x-slot:headerActions>

    <div class="compare-workspace" id="compareOffersWorkspace" data-endpoint="{{ url('/api/client/proposals') }}"
        data-respond-base="{{ url('/api/client/offers') }}" data-offers-url="{{ $offersUrl }}">
        <div class="compare-breadcrumb">CLIENT SPACE / OFFERS / COMPARE OFFERS</div>

        <div class="compare-alert compare-alert--success" id="compareAlertSuccess" role="status" hidden></div>
        <div class="compare-alert compare-alert--error" id="compareAlertError" role="alert" hidden></div>

        {{-- Project Context Card --}}
        <section class="compare-context-card" id="compareContextCard" aria-label="Project context" hidden>
            <div class="compare-context-main">
                <div class="compare-context-title-row">
                    <span class="compare-context-kicker">Project</span>
                    <h2 class="compare-context-title" id="contextProjectTitle">—</h2>
                </div>
                <div class="compare-context-meta">
                    <span>Project ID: <strong id="contextProjectId">—</strong></span>
                    <span>Status: <span class="compare-pill" id="contextProjectStatus">—</span></span>
                    <span>Publish Date: <strong id="contextPublishDate">—</strong></span>
                    <span>Selected Offers: <strong id="contextSelectedCount">0</strong></span>
                </div>
            </div>
            <div class="compare-context-actions">
                <button type="button" class="compare-btn compare-btn--secondary" id="clearSelectionBtn">
                    Clear Selection
                </button>
                <a href="{{ $offersUrl }}" class="compare-btn compare-btn--secondary">
                    Back to Offers
                </a>
            </div>
        </section>

        {{-- STATE D: Loading --}}
        <section class="compare-card compare-skeleton" id="compareLoadingState" aria-label="Loading comparison">
            <div class="skeleton-bar skeleton-bar--md"></div>
            <div class="skeleton-grid">
                <div class="skeleton-col"></div>
                <div class="skeleton-col"></div>
            </div>
        </section>

        {{-- STATES A / B / C / E: Empty or Invalid --}}
        <section class="compare-state-card" id="compareStateCard" hidden>
            <div class="compare-state-icon" aria-hidden="true">
                <svg viewBox="0 0 48 48" width="38" height="38" fill="none" stroke="currentColor"
                    stroke-width="1.5">
                    <rect x="7" y="10" width="14" height="28" rx="3"></rect>
                    <rect x="27" y="10" width="14" height="28" rx="3"></rect>
                    <path d="M21 24h6"></path>
                </svg>
            </div>
            <h2 class="compare-state-title" id="compareStateTitle">No Offers Selected</h2>
            <p class="compare-state-desc" id="compareStateDesc">
                Select at least two company offers from the Offers page to compare them.
            </p>
            <div class="compare-state-actions">
                <a href="{{ $offersUrl }}" class="compare-btn compare-btn--primary">Back to Offers</a>
                <button type="button" class="compare-btn compare-btn--secondary" id="compareRetryBtn"
                    hidden>Retry</button>
            </div>
        </section>

        {{-- STATE F: Side-by-Side Comparison Matrix --}}
        <section class="compare-matrix-wrap" id="compareMatrixWrap" aria-label="Side-by-side comparison" hidden>
            <div class="compare-table-scroll">
                <table class="compare-table">
                    <thead>
                        <tr id="compareHeaderRow">
                            <th scope="col" class="compare-row-label">Criterion</th>
                        </tr>
                    </thead>
                    <tbody id="compareMatrixBody"></tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Confirmation Dialog --}}
    <div class="compare-modal" id="compareConfirmModal" role="dialog" aria-modal="true"
        aria-labelledby="compareConfirmTitle" hidden>
        <div class="compare-modal-backdrop" data-close-confirm></div>
        <div class="compare-modal-card">
            <div class="compare-modal-header">
                <h2 class="compare-modal-title" id="compareConfirmTitle">Confirm Action</h2>
                <button type="button" class="compare-modal-close" id="closeCompareConfirmBtn"
                    aria-label="Close dialog">✕</button>
            </div>
            <p class="compare-confirm-copy" id="compareConfirmCopy"></p>
            <p class="compare-confirm-warning" id="compareConfirmWarning" hidden>
                Accepting this offer will automatically reject other pending offers for the same project.
            </p>
            <div class="compare-modal-footer">
                <button type="button" class="compare-btn compare-btn--secondary"
                    id="cancelCompareConfirmBtn">Cancel</button>
                <button type="button" class="compare-btn compare-btn--primary"
                    id="submitCompareConfirmBtn">Confirm</button>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
