<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Published Projects — ARCHORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F8F5F0;
            --surface: #FCFAF7;
            --surface-muted: #E9E1D6;
            --ink: #2D2A26;
            --muted: #6B645C;
            --border: #D8CEC0;
            --accent: #5A402A;
            --ok-bg: #E6F0E6;
            --ok-ink: #2C5E2E;
            --warn-bg: #F5ECD8;
            --warn-ink: #7A5416;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 1.5rem; }
        .header-inner, .container, .footer-inner { max-width: 1180px; margin: 0 auto; }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: var(--ink); }
        .brand-mark { width: 38px; height: 38px; }
        .brand-title { font-family: 'Playfair Display', serif; font-size: 1.15rem; letter-spacing: 0.08em; }
        .brand-sub { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--muted); }
        nav { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .nav-pill {
            text-decoration: none;
            color: var(--ink);
            border: 1px solid var(--border);
            background: var(--bg);
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            font-size: 0.84rem;
        }
        .nav-pill:hover { background: var(--surface-muted); }
        .nav-pill.is-active { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        main { flex: 1; padding: 2.25rem 1.5rem; }
        .page-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .page-head h1, .empty-state h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 600; margin-bottom: 0.35rem; }
        .page-head p, .muted { color: var(--muted); font-size: 0.9rem; }
        .preview-banner {
            background: var(--warn-bg);
            color: var(--warn-ink);
            border: 1px solid #E6D7B4;
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.2rem;
            font-size: 0.9rem;
        }
        .filters { display: grid; grid-template-columns: minmax(0, 1fr) minmax(190px, 250px); gap: 0.75rem; margin-bottom: 1.1rem; }
        .filters input, .service-filter-toggle {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.72rem 0.85rem;
            background: var(--surface);
            color: var(--ink);
            font: 0.9rem 'Inter', sans-serif;
        }
        .service-filter { position: relative; z-index: 10; min-width: 0; }
        .service-filter-toggle { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; text-align: left; cursor: pointer; }
        .service-filter-toggle:hover { background: #F7F1EC; }
        .service-filter-toggle:focus-visible, .service-option:focus-visible { outline: 2px solid #B28C67; outline-offset: 2px; }
        .service-menu {
            position: absolute;
            top: calc(100% + 0.35rem);
            right: 0;
            left: 0;
            z-index: 50;
            max-height: 16rem;
            overflow-y: auto;
            padding: 0.35rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            box-shadow: 0 12px 28px rgba(45, 42, 38, 0.16);
        }
        .service-option { display: block; width: 100%; padding: 0.62rem 0.7rem; border: 0; border-radius: 8px; background: transparent; color: var(--ink); font: 0.88rem 'Inter', sans-serif; text-align: left; cursor: pointer; }
        .service-option:hover, .service-option[aria-selected="true"] { background: var(--surface-muted); color: var(--accent); }
        .project-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 430px), 1fr)); gap: 1rem; }
        .project-card, .empty-state {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem;
        }
        .project-card { display: flex; flex-direction: column; gap: 0.9rem; }
        .project-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem; }
        .project-title { font-size: 1.05rem; font-weight: 600; line-height: 1.4; }
        .project-service { color: var(--muted); font-size: 0.78rem; margin-top: 0.25rem; }
        .project-facts { display: flex; flex-wrap: wrap; gap: 0.45rem; }
        .fact { border: 1px solid var(--border); background: var(--bg); color: var(--muted); border-radius: 999px; padding: 0.32rem 0.65rem; font-size: 0.78rem; }
        .project-goal, .proposal-description { color: var(--muted); font-size: 0.88rem; line-height: 1.6; white-space: pre-line; }
        .proposal-box { border-top: 1px solid var(--border); padding-top: 0.85rem; display: flex; flex-direction: column; gap: 0.55rem; }
        .proposal-heading { display: flex; align-items: center; justify-content: space-between; gap: 0.65rem; flex-wrap: wrap; }
        .proposal-label { color: var(--muted); font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.06em; }
        .proposal-title { font-weight: 600; font-size: 0.9rem; }
        .proposal-date { color: var(--muted); font-size: 0.77rem; }
        .project-actions { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; margin-top: auto; }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 0.58rem 0.85rem;
            font: 600 0.82rem 'Inter', sans-serif;
        }
        .button-primary { background: var(--accent); border-color: var(--accent); color: #FCFAF7; }
        .button-secondary { background: var(--surface); color: var(--ink); }
        .submitted { display: inline-flex; align-items: center; gap: 0.35rem; border-radius: 999px; background: var(--ok-bg); color: var(--ok-ink); padding: 0.38rem 0.7rem; font-size: 0.78rem; font-weight: 600; }
        .empty-state { text-align: center; padding: 2.5rem 1.25rem; }
        .empty-state h1 { font-size: 1.6rem; }
        .empty-state p { color: var(--muted); line-height: 1.6; margin-top: 0.45rem; }
        .empty-state .button { margin-top: 1rem; }
        footer { border-top: 1px solid var(--border); background: var(--surface-muted); padding: 1.4rem 1.5rem; text-align: center; }
        .footer-inner { display: flex; align-items: center; justify-content: center; gap: 0.75rem; flex-wrap: wrap; font-size: 11px; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; }
        [hidden] { display: none !important; }
        @media (max-width: 650px) {
            .filters { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @php
        $projects = collect($projects ?? []);
        $submittedOffersByProposal = is_array($submittedOffersByProposal ?? null) ? $submittedOffersByProposal : [];
        $previewMode = $previewMode ?? false;
        $serviceTypes = $projects->pluck('service_type')->filter()->unique()->values();
        $publishedProposalCount = $projects->sum(fn ($project) => $project->proposals->count());
    @endphp

    <header>
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="ARCHORA Home">
                <x-logo class="brand-mark" aria-hidden="true" />
                <div>
                    <div class="brand-title">ARCHORA</div>
                    <div class="brand-sub">Company Workspace</div>
                </div>
            </a>
            <nav aria-label="Company navigation">
                <a href="{{ route('company.dashboard') }}" class="nav-pill">Dashboard</a>
                <a href="{{ route('company.projects') }}" class="nav-pill is-active" aria-current="page">Published Projects</a>
                <a href="{{ route('company.offers.index') }}" class="nav-pill">Offers</a>
                <a href="{{ route('company.profile') }}" class="nav-pill">Profile</a>
                <a href="{{ route('company.products.index') }}" class="nav-pill">Products</a>
                <a href="{{ route('company.chat') }}" class="nav-pill">Chat</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            @if ($previewMode)
                <div class="preview-banner" role="status">
                    Read-only preview. Sign in with a linked company account to submit an offer.
                </div>
            @endif

            @if (! $company)
                <section class="empty-state" role="status">
                    @if ($previewMode)
                        <h1>Preview unavailable</h1>
                        <p>No company workspace is available to preview right now.</p>
                    @else
                        <h1>No company linked</h1>
                        <p>Published requests are available to linked company accounts. No company workspace is connected to this account.</p>
                    @endif
                </section>
            @elseif ($projects->isEmpty())
                <section class="empty-state" role="status">
                    <h1>No published projects yet</h1>
                    <p>Published client requests will appear here when available.</p>
                </section>
            @else
                <div class="page-head">
                    <div>
                        <h1>Published Projects</h1>
                        <p>Browse {{ $publishedProposalCount }} published client {{ \Illuminate\Support\Str::plural('request', $publishedProposalCount) }} and submit offers.</p>
                    </div>
                    @unless ($previewMode)
                        <a href="{{ route('company.offers.index') }}" class="button button-secondary">View Your Offers</a>
                    @endunless
                </div>

                <div class="filters" id="project-filters" role="search">
                    <input type="search" id="project-search" placeholder="Search requests, goals, or locations" aria-label="Search published requests">
                    <div class="service-filter" id="service-filter">
                        <button
                            type="button"
                            id="service-filter-toggle"
                            class="service-filter-toggle"
                            aria-label="Filter by service"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            aria-controls="service-filter-options"
                        >
                            <span id="service-filter-label">All services</span>
                            <span aria-hidden="true">⌄</span>
                        </button>
                        <div id="service-filter-options" class="service-menu" role="listbox" aria-label="Service options" hidden>
                            <div id="service-option-all" class="service-option" role="option" data-value="" aria-selected="true" tabindex="-1">All services</div>
                            @foreach ($serviceTypes as $serviceType)
                                <div
                                    id="service-option-{{ $loop->index }}"
                                    class="service-option"
                                    role="option"
                                    data-value="{{ \Illuminate\Support\Str::lower($serviceType) }}"
                                    aria-selected="false"
                                    tabindex="-1"
                                >{{ \Illuminate\Support\Str::headline($serviceType) }}</div>
                            @endforeach
                        </div>
                        <input type="hidden" id="service-filter-value" value="">
                    </div>
                </div>

                <p class="muted" id="no-search-results" hidden>No published requests match those filters.</p>
                <div class="project-list" id="published-project-list">
                    @foreach ($projects as $project)
                        @foreach ($project->proposals as $publishedProposal)
                            @php
                                $location = data_get($project, 'house.location');
                                $projectTitle = $project->project_goal
                                    ?: ('Project #' . $project->project_id);
                                $searchText = implode(' ', array_filter([
                                    $projectTitle,
                                    $publishedProposal->description,
                                    $project->project_goal,
                                    $project->service_type,
                                    $location,
                                ]));
                                $proposalIdKey = (string) $publishedProposal->proposal_id;
                                $submittedOfferId = $submittedOffersByProposal[$proposalIdKey]
                                    ?? $submittedOffersByProposal[$publishedProposal->proposal_id]
                                    ?? null;
                                $hasSubmittedOffer = $submittedOfferId !== null;
                            @endphp
                            <article
                                class="project-card"
                                data-search="{{ \Illuminate\Support\Str::lower($searchText) }}"
                                data-service="{{ \Illuminate\Support\Str::lower((string) $project->service_type) }}"
                            >
                                <div class="project-header">
                                    <div>
                                        <h2 class="project-title">{{ $projectTitle }}</h2>
                                        @if ($project->service_type)
                                            <p class="project-service">{{ \Illuminate\Support\Str::headline($project->service_type) }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="project-facts">
                                    @if ($location)
                                        <span class="fact">{{ $location }}</span>
                                    @endif
                                    @if ($project->budget !== null)
                                        <span class="fact">Budget: {{ number_format((float) $project->budget, 2) }}</span>
                                    @endif
                                    @if ($publishedProposal->publish_date)
                                        <span class="fact">Published {{ \Illuminate\Support\Carbon::parse($publishedProposal->publish_date)->format('M j, Y') }}</span>
                                    @endif
                                </div>

                                @if ($project->project_goal)
                                    <p class="project-goal">{{ $project->project_goal }}</p>
                                @endif

                                <div class="proposal-box">
                                    <div class="proposal-heading">
                                        <span class="proposal-label">Published request</span>
                                        @if ($hasSubmittedOffer)
                                            <span class="submitted">Offer Submitted</span>
                                        @endif
                                    </div>
                                    <div class="proposal-title">{{ $publishedProposal->title ?: 'Published client request' }}</div>
                                    @if ($publishedProposal->description)
                                        <p class="proposal-description">{{ $publishedProposal->description }}</p>
                                    @endif
                                </div>

                                <div class="project-actions">
                                    @if ($hasSubmittedOffer)
                                        <a href="{{ route('company.offers.index', ['offer_id' => $submittedOfferId]) }}#offer-{{ $submittedOfferId }}" class="button button-secondary">View Your Offer</a>
                                    @elseif ($previewMode)
                                        <a href="{{ route('login') }}" class="button button-secondary">Sign in to Submit an Offer</a>
                                    @else
                                        <a href="{{ route('company.offers.create', ['proposal_id' => $publishedProposal->proposal_id]) }}" class="button button-primary">Submit Offer</a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <x-logo style="width: 36px; height: 36px;" />
            <span>ARCHORA · ARCHITECTURAL INTELLIGENCE</span>
        </div>
    </footer>

    <script>
        (() => {
            const searchInput = document.getElementById('project-search');
            const serviceFilter = document.getElementById('service-filter');
            const filterToggle = document.getElementById('service-filter-toggle');
            const filterLabel = document.getElementById('service-filter-label');
            const filterValue = document.getElementById('service-filter-value');
            const filterOptions = document.getElementById('service-filter-options');
            const cards = Array.from(document.querySelectorAll('.project-card'));
            const emptyResults = document.getElementById('no-search-results');
            const options = Array.from(document.querySelectorAll('#service-filter-options [role="option"]'));

            if (!searchInput || !serviceFilter || !filterToggle || !filterLabel || !filterValue || !filterOptions || !emptyResults) return;

            const filterProjects = () => {
                const search = searchInput.value.trim().toLowerCase();
                const service = filterValue.value;
                let visibleCount = 0;

                cards.forEach((card) => {
                    const matchesSearch = !search || card.dataset.search.includes(search);
                    const matchesService = !service || card.dataset.service === service;
                    const isVisible = matchesSearch && matchesService;
                    card.hidden = !isVisible;
                    if (isVisible) visibleCount += 1;
                });

                emptyResults.hidden = visibleCount > 0;
            };

            const selectedOptionIndex = () => Math.max(
                0,
                options.findIndex((option) => option.dataset.value === filterValue.value)
            );

            const focusOption = (index) => {
                const boundedIndex = Math.max(0, Math.min(index, options.length - 1));
                options.forEach((option, optionIndex) => {
                    option.tabIndex = optionIndex === boundedIndex ? 0 : -1;
                });
                options[boundedIndex]?.focus();
            };

            const setMenuOpen = (isOpen, focusIndex) => {
                filterToggle.setAttribute('aria-expanded', String(isOpen));
                filterOptions.hidden = !isOpen;
                if (isOpen && options.length > 0) {
                    focusOption(focusIndex ?? selectedOptionIndex());
                }
            };

            const chooseOption = (option) => {
                filterValue.value = option.dataset.value || '';
                filterLabel.textContent = option.textContent.trim();
                options.forEach((item) => {
                    item.setAttribute('aria-selected', String(item === option));
                    item.tabIndex = -1;
                });
                setMenuOpen(false);
                filterToggle.focus();
                filterProjects();
            };

            filterToggle.addEventListener('click', () => {
                setMenuOpen(filterOptions.hidden);
            });

            filterToggle.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    setMenuOpen(true, selectedOptionIndex());
                } else if (event.key === 'Home') {
                    event.preventDefault();
                    setMenuOpen(true, 0);
                } else if (event.key === 'End') {
                    event.preventDefault();
                    setMenuOpen(true, options.length - 1);
                }
            });

            filterOptions.addEventListener('click', (event) => {
                const option = event.target.closest('[role="option"]');
                if (option && filterOptions.contains(option)) chooseOption(option);
            });

            filterOptions.addEventListener('keydown', (event) => {
                const currentIndex = options.indexOf(document.activeElement);
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    const direction = event.key === 'ArrowDown' ? 1 : -1;
                    focusOption((currentIndex + direction + options.length) % options.length);
                } else if (event.key === 'Home' || event.key === 'End') {
                    event.preventDefault();
                    focusOption(event.key === 'Home' ? 0 : options.length - 1);
                } else if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    if (options[currentIndex]) chooseOption(options[currentIndex]);
                } else if (event.key === 'Escape') {
                    event.preventDefault();
                    setMenuOpen(false);
                    filterToggle.focus();
                } else if (event.key === 'Tab') {
                    setMenuOpen(false);
                }
            });

            document.addEventListener('pointerdown', (event) => {
                if (!serviceFilter.contains(event.target)) setMenuOpen(false);
            });

            searchInput.addEventListener('input', filterProjects);
        })();
    </script>
</body>
</html>
