<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Companies — ARCHORA</title>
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
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
        }
        .header-inner, .container, .footer-inner {
            max-width: 1180px;
            margin: 0 auto;
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--ink);
        }
        .brand-mark { width: 38px; height: 38px; }
        .brand-title { font-family: 'Playfair Display', serif; font-size: 1.15rem; letter-spacing: 0.08em; }
        .brand-sub { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--muted); }
        nav { display: flex; gap: 0.6rem; flex-wrap: wrap; }
        .nav-pill {
            text-decoration: none;
            color: var(--ink);
            border: 1px solid var(--border);
            background: var(--bg);
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            font-size: 0.85rem;
        }
        .nav-pill.is-active { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        main { flex: 1; padding: 2.5rem 1.5rem; }
        .page-head { margin-bottom: 1.75rem; }
        .page-head h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 600; margin-bottom: 0.4rem; }
        .page-head p { color: var(--muted); font-size: 0.95rem; }
        .filters {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(190px, 1fr) auto;
            gap: 0.85rem;
            align-items: start;
            margin-bottom: 2rem;
        }
        .input, .rating-filter-toggle {
            width: 100%;
            padding: 0.75rem 0.95rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--ink);
            font: 0.92rem 'Inter', sans-serif;
        }
        .rating-filter { position: relative; z-index: 10; min-width: 0; }
        .rating-filter-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            text-align: left;
            cursor: pointer;
        }
        .rating-filter-toggle:hover { background: #F7F1EC; }
        .rating-filter-toggle:focus-visible, .rating-option:focus-visible {
            outline: 2px solid #B28C67;
            outline-offset: 2px;
        }
        .rating-menu {
            position: absolute;
            top: calc(100% + 0.35rem);
            right: 0;
            left: 0;
            z-index: 50;
            padding: 0.35rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface);
            box-shadow: 0 12px 28px rgba(45, 42, 38, 0.16);
        }
        .rating-option {
            display: block;
            width: 100%;
            padding: 0.62rem 0.7rem;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--ink);
            font: 0.88rem 'Inter', sans-serif;
            text-align: left;
            cursor: pointer;
        }
        .rating-option:hover, .rating-option[aria-selected="true"] {
            background: var(--surface-muted);
            color: var(--accent);
        }
        .reset-btn {
            padding: 0.75rem 1.1rem;
            border-radius: 10px;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid var(--border);
        }
        .reset-btn { background: var(--surface); color: var(--ink); }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.25rem;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .card-thumb {
            width: 100%;
            height: 170px;
            object-fit: cover;
            background: var(--surface-muted);
            display: block;
        }
        .card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            flex: 1;
        }
        .card-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem; }
        .badge {
            font-size: 0.75rem;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            background: var(--surface-muted);
            color: var(--ink);
            white-space: nowrap;
        }
        .card h2 { font-size: 1.12rem; }
        .meta { font-size: 0.84rem; color: var(--muted); }
        .desc { font-size: 0.9rem; color: var(--ink); line-height: 1.55; }
        .card-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-top: 0.65rem;
            margin-top: auto;
            border-top: 1px solid var(--border);
        }
        .btn {
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--accent);
        }
        .empty {
            text-align: center;
            padding: 3rem 1rem;
            border: 1px dashed var(--border);
            border-radius: 14px;
            color: var(--muted);
        }
        footer {
            border-top: 1px solid var(--border);
            background: var(--surface-muted);
            padding: 1.4rem 1.5rem;
            text-align: center;
        }
        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }
        @media (max-width: 768px) {
            .filters { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="ARCHORA Home">
                <x-logo class="brand-mark" aria-hidden="true" />
                <div>
                    <div class="brand-title">ARCHORA</div>
                    <div class="brand-sub">Architectural Intelligence</div>
                </div>
            </a>
            <nav aria-label="Client navigation">
                <a href="{{ route('client.dashboard') }}" class="nav-pill">Dashboard</a>
                <a href="{{ route('client.projects.index') }}" class="nav-pill">My Projects</a>
                <a href="{{ route('client.projects.create') }}" class="nav-pill">Create Project</a>
                <a href="{{ route('client.companies.index') }}" class="nav-pill is-active">Browse Companies</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="page-head">
                <h1>Browse Companies</h1>
                <p>Explore verified contracting, interior design, and finishing firms from the ARCHORA directory.</p>
            </div>

            @php
                $ratingOptions = [
                    '' => 'All Ratings',
                    '4.5' => '4.5 ★ & above',
                    '4.0' => '4.0 ★ & above',
                    '3.0' => '3.0 ★ & above',
                ];
                $currentRating = (string) request('min_rating', '');
                if (! array_key_exists($currentRating, $ratingOptions)) {
                    $currentRating = '';
                }
            @endphp
            <form method="GET" action="{{ route('client.companies.index') }}" class="filters" id="companyFilters">
                <input
                    id="companySearch"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    class="input"
                    placeholder="Type a company name to filter instantly..."
                    autocomplete="off"
                >
                <div class="rating-filter" id="ratingFilterDropdown">
                    <button
                        type="button"
                        id="ratingFilterToggle"
                        class="rating-filter-toggle"
                        aria-label="Filter by minimum rating"
                        aria-haspopup="listbox"
                        aria-expanded="false"
                        aria-controls="ratingFilterOptions"
                    >
                        <span id="ratingFilterLabel">{{ $ratingOptions[$currentRating] }}</span>
                        <span aria-hidden="true">⌄</span>
                    </button>
                    <div id="ratingFilterOptions" class="rating-menu" role="listbox" aria-label="Minimum rating options" hidden>
                        @foreach ($ratingOptions as $ratingValue => $ratingLabel)
                            <div
                                class="rating-option"
                                role="option"
                                data-value="{{ $ratingValue }}"
                                aria-selected="{{ $currentRating === (string) $ratingValue ? 'true' : 'false' }}"
                                tabindex="-1"
                            >{{ $ratingLabel }}</div>
                        @endforeach
                    </div>
                    <input type="hidden" id="ratingFilter" name="min_rating" value="{{ $currentRating }}">
                </div>
                <a href="{{ route('client.companies.index') }}" class="reset-btn">Reset</a>
            </form>

            @php
                $resolveImage = function ($raw) {
                    if (blank($raw)) {
                        return null;
                    }
                    $decoded = is_array($raw) ? $raw : json_decode($raw, true);
                    $first = is_array($decoded) ? ($decoded[0] ?? null) : $raw;
                    if (!is_string($first) || $first === '') {
                        return null;
                    }
                    if (\Illuminate\Support\Str::startsWith($first, ['http://', 'https://', '/'])) {
                        return $first;
                    }
                    return asset('storage/' . ltrim($first, '/'));
                };
            @endphp

            @if ($companies->isNotEmpty())
                <div class="grid" id="companiesGrid">
                    @foreach ($companies as $company)
                        @php $cover = $resolveImage($company->portfolio_images); @endphp
                        <article
                            class="card"
                            data-name="{{ mb_strtolower($company->company_name, 'UTF-8') }}"
                            data-aliases="{{ mb_strtolower($company->search_aliases ?? '', 'UTF-8') }}"
                            data-rating="{{ (float) ($company->rating ?? 0) }}"
                        >
                            @if ($cover)
                                <img src="{{ $cover }}" alt="{{ $company->company_name }}" class="card-thumb">
                            @endif
                            <div class="card-body">
                                <div class="card-top">
                                    <h2 dir="auto">{{ $company->company_name }}</h2>
                                    <span class="badge">{{ number_format((float) ($company->rating ?? 0), 1) }} ★</span>
                                </div>
                                @if ($company->search_aliases)
                                    <div class="meta" dir="auto">{{ $company->search_aliases }}</div>
                                @endif
                                <p class="desc" dir="auto">
                                    {{ \Illuminate\Support\Str::limit($company->description ?: 'Architectural & execution partner on ARCHORA.', 140) }}
                                </p>
                                <div class="card-actions">
                                    <a href="{{ route('client.companies.show', $company->company_id) }}" class="btn">View Details →</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="empty" id="liveEmpty" style="display: none;">No companies match your current search or rating filter.</div>
            @else
                <div class="empty">No companies match your current search or rating filter.</div>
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
            const form = document.getElementById('companyFilters');
            const searchInput = document.getElementById('companySearch');
            const ratingDropdown = document.getElementById('ratingFilterDropdown');
            const ratingToggle = document.getElementById('ratingFilterToggle');
            const ratingLabel = document.getElementById('ratingFilterLabel');
            const ratingFilter = document.getElementById('ratingFilter');
            const ratingOptionsMenu = document.getElementById('ratingFilterOptions');
            const cards = Array.from(document.querySelectorAll('#companiesGrid .card'));
            const emptyMsg = document.getElementById('liveEmpty');

            if (!form || !searchInput || !ratingDropdown || !ratingToggle || !ratingLabel || !ratingFilter || !ratingOptionsMenu) {
                return;
            }

            const options = Array.from(ratingOptionsMenu.querySelectorAll('[role="option"]'));

            const syncUrl = () => {
                const url = new URL(window.location.href);
                const query = searchInput.value.trim();
                if (query) {
                    url.searchParams.set('q', query);
                } else {
                    url.searchParams.delete('q');
                }

                if (ratingFilter.value) {
                    url.searchParams.set('min_rating', ratingFilter.value);
                } else {
                    url.searchParams.delete('min_rating');
                }

                window.history.replaceState(null, '', `${url.pathname}${url.search}${url.hash}`);
            };

            const liveFilter = () => {
                const query = searchInput.value.trim().toLowerCase();
                const minRating = parseFloat(ratingFilter.value || '0') || 0;
                let visible = 0;

                cards.forEach((card) => {
                    const name = card.dataset.name || '';
                    const aliases = card.dataset.aliases || '';
                    const rating = parseFloat(card.dataset.rating || '0') || 0;
                    const matchesStart = !query
                        || name.startsWith(query)
                        || aliases.split(/[,\-،\s]+/).some((word) => word.startsWith(query));
                    const show = matchesStart && rating >= minRating;
                    card.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                if (emptyMsg) {
                    emptyMsg.style.display = visible === 0 ? 'block' : 'none';
                }
            };

            const selectedOptionIndex = () => Math.max(
                0,
                options.findIndex((option) => option.dataset.value === ratingFilter.value)
            );

            const focusOption = (index) => {
                const boundedIndex = Math.max(0, Math.min(index, options.length - 1));
                options.forEach((option, optionIndex) => {
                    option.tabIndex = optionIndex === boundedIndex ? 0 : -1;
                });
                options[boundedIndex]?.focus();
            };

            const setMenuOpen = (isOpen, focusIndex) => {
                ratingToggle.setAttribute('aria-expanded', String(isOpen));
                ratingOptionsMenu.hidden = !isOpen;
                if (isOpen && options.length > 0) {
                    focusOption(focusIndex ?? selectedOptionIndex());
                }
            };

            const chooseOption = (option) => {
                ratingFilter.value = option.dataset.value || '';
                ratingLabel.textContent = option.textContent.trim();
                options.forEach((item) => {
                    item.setAttribute('aria-selected', String(item === option));
                    item.tabIndex = -1;
                });
                setMenuOpen(false);
                ratingToggle.focus();
                liveFilter();
                syncUrl();
            };

            ratingToggle.addEventListener('click', () => {
                setMenuOpen(ratingOptionsMenu.hidden);
            });
            ratingToggle.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    setMenuOpen(true, selectedOptionIndex());
                } else if (event.key === 'Home') {
                    event.preventDefault();
                    setMenuOpen(true, 0);
                } else if (event.key === 'End') {
                    event.preventDefault();
                    setMenuOpen(true, options.length - 1);
                } else if (event.key === 'Escape' && !ratingOptionsMenu.hidden) {
                    event.preventDefault();
                    setMenuOpen(false);
                }
            });
            ratingOptionsMenu.addEventListener('click', (event) => {
                const option = event.target.closest('[role="option"]');
                if (option && ratingOptionsMenu.contains(option)) {
                    chooseOption(option);
                }
            });
            ratingOptionsMenu.addEventListener('keydown', (event) => {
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
                    if (options[currentIndex]) {
                        chooseOption(options[currentIndex]);
                    }
                } else if (event.key === 'Escape') {
                    event.preventDefault();
                    setMenuOpen(false);
                    ratingToggle.focus();
                } else if (event.key === 'Tab') {
                    setMenuOpen(false);
                }
            });
            document.addEventListener('pointerdown', (event) => {
                if (!ratingDropdown.contains(event.target)) {
                    setMenuOpen(false);
                }
            });
            searchInput.addEventListener('input', () => {
                liveFilter();
                syncUrl();
            });
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                liveFilter();
                syncUrl();
            });
        })();
    </script>
</body>
</html>
