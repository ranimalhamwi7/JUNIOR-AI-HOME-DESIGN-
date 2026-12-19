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
            grid-template-columns: 2fr 1fr auto auto;
            gap: 0.85rem;
            margin-bottom: 2rem;
        }
        .input, .select {
            width: 100%;
            padding: 0.75rem 0.95rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--ink);
            font-size: 0.92rem;
        }
        .filter-btn, .reset-btn {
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
        .filter-btn { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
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
            justify-content: space-between;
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

            <form method="GET" action="{{ route('client.companies.index') }}" class="filters">
                <input
                    id="companySearch"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    class="input"
                    placeholder="Type a company name to filter instantly..."
                    autocomplete="off"
                >
                <select id="ratingFilter" name="min_rating" class="select" aria-label="Minimum rating">
                    <option value="">All Ratings</option>
                    <option value="4.5" @selected(request('min_rating') == '4.5')>4.5 ★ &amp; above</option>
                    <option value="4.0" @selected(request('min_rating') == '4.0')>4.0 ★ &amp; above</option>
                    <option value="3.0" @selected(request('min_rating') == '3.0')>3.0 ★ &amp; above</option>
                </select>
                <button type="submit" class="filter-btn">Filter</button>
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
                                    <span class="meta">#{{ $company->company_id }}</span>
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
        const searchInput = document.getElementById('companySearch');
        const ratingSelect = document.getElementById('ratingFilter');
        const cards = Array.from(document.querySelectorAll('#companiesGrid .card'));
        const emptyMsg = document.getElementById('liveEmpty');

        function liveFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const minRating = parseFloat(ratingSelect?.value || '0') || 0;
            let visible = 0;

            cards.forEach((card) => {
                const name = card.dataset.name || '';
                const aliases = card.dataset.aliases || '';
                const rating = parseFloat(card.dataset.rating || '0') || 0;

                const matchesStart = !q
                    || name.startsWith(q)
                    || aliases.split(/[,\-،\s]+/).some((w) => w.startsWith(q));
                const matchesRating = rating >= minRating;

                const show = matchesStart && matchesRating;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (emptyMsg) {
                emptyMsg.style.display = visible === 0 ? 'block' : 'none';
            }
        }

        searchInput?.addEventListener('input', liveFilter);
        ratingSelect?.addEventListener('change', liveFilter);
    </script>
</body>
</html>
