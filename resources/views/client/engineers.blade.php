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
            'href' => url('/client/engineers'),
            'active' => true,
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

<x-layouts.dashboard title="Engineers — ARCHORA" pageHeading="Engineers"
    pageSubtitle="Discover talented architects and interior designers who can bring your vision to life."
    initialSection="engineers">
    @push('head')
        @vite(['resources/css/app.css', 'resources/css/client/engineers.css', 'resources/js/client/engineers.js'])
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

    <main class="engineers-page" id="browseEngineersWorkspace" data-endpoint="{{ url('/api/client/engineers') }}"
        data-profile-url-template="{{ \Illuminate\Support\Facades\Route::has('client.engineers.show') ? route('client.engineers.show', ['engineerId' => '__ID__']) : url('/client/engineers/__ID__') }}"
        data-storage-base="{{ rtrim(asset('storage'), '/') }}">
        {{-- Search & Filter Bar --}}
        <section class="eng-filter-bar" aria-label="Search and filter engineers">
            <div class="eng-filter-field eng-filter-field--search">
                <label for="engSearchInput" class="eng-filter-label">Search</label>
                <input type="search" id="engSearchInput" class="eng-input" placeholder="Search engineers by name..."
                    autocomplete="off">
            </div>

            <div class="eng-filter-field">
                <label for="engSpecSelect" class="eng-filter-label">Specialization</label>
                <select id="engSpecSelect" class="eng-select">
                    <option value="">All Specializations</option>
                </select>
            </div>

            <div class="eng-filter-field">
                <label for="engExpSelect" class="eng-filter-label">Experience</label>
                <select id="engExpSelect" class="eng-select">
                    <option value="">Any Experience</option>
                    <option value="0-2">0-2 Years</option>
                    <option value="3-5">3-5 Years</option>
                    <option value="6-10">6-10 Years</option>
                    <option value="10+">10+ Years</option>
                </select>
            </div>

            <div class="eng-filter-actions">
                <button type="button" class="eng-btn eng-btn--ghost" id="engClearFiltersBtn">
                    Clear Filters
                </button>
            </div>
        </section>

        {{-- Engineers Collection --}}
        <section class="eng-collection" id="engineersCollection" aria-labelledby="engCollectionTitle">
            <div class="eng-section-head">
                <span class="eng-eyebrow">CURATED PROFESSIONALS</span>
                <h2 class="eng-section-title" id="engCollectionTitle">Explore Our Engineers</h2>
                <p class="eng-section-subtitle">Find the right expertise for your next project.</p>
            </div>

            {{-- STATE: Loading Skeletons --}}
            <div class="eng-grid" id="engLoadingState" aria-label="Loading engineers">
                @for ($i = 0; $i < 3; $i++)
                    <article class="eng-card eng-card--skeleton" aria-hidden="true">
                        <div class="eng-skeleton-media"></div>
                        <div class="eng-card-body">
                            <div class="eng-skeleton-line eng-skeleton-line--title"></div>
                            <div class="eng-skeleton-line eng-skeleton-line--meta"></div>
                            <div class="eng-skeleton-line eng-skeleton-line--desc"></div>
                            <div class="eng-skeleton-line eng-skeleton-line--btn"></div>
                        </div>
                    </article>
                @endfor
            </div>

            {{-- STATE: Results Grid --}}
            <div class="eng-grid" id="engCardsGrid" hidden></div>

            {{-- STATE: Empty Database / No Filter Match --}}
            <div class="eng-state-box" id="engEmptyState" hidden>
                <div class="eng-state-icon" aria-hidden="true">
                    <svg viewBox="0 0 48 48" width="38" height="38" fill="none" stroke="currentColor"
                        stroke-width="1.4">
                        <path d="M24 8L10 38M24 8l14 30M15 27h18M24 5v4"></path>
                        <circle cx="24" cy="14" r="3"></circle>
                    </svg>
                </div>
                <h3 class="eng-state-title" id="engEmptyTitle">No engineers match your search.</h3>
                <p class="eng-state-desc" id="engEmptyDesc">Try adjusting your filters.</p>
                <button type="button" class="eng-btn eng-btn--secondary" id="engEmptyClearBtn">
                    Clear Filters
                </button>
            </div>

            {{-- STATE: API Error --}}
            <div class="eng-state-box eng-state-box--error" id="engErrorState" role="alert" hidden>
                <h3 class="eng-state-title">Unable to load engineers.</h3>
                <p class="eng-state-desc">Please try again.</p>
                <button type="button" class="eng-btn eng-btn--primary" id="engRetryBtn">
                    Retry
                </button>
            </div>
        </section>

        {{-- Inline notice if client engineer profile route is not yet registered --}}
        <div class="eng-toast" id="engInfoToast" role="status" hidden></div>
    </main>
</x-layouts.dashboard>
