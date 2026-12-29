<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Companies — ARCHORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #F8F5F0;
            --surface: #FCFAF7;
            --surface-muted: #E9E1D6;
            --ink: #2D2A26;
            --muted: #6B645C;
            --border: #D8CEC0;
            --accent: #5A402A;
            --espresso: #5C4033;
            --success: #E6F0E6;
            --success-ink: #2C5E2E;
            --error: #F5E2E0;
            --error-ink: #7A2E26;
        }

        * {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Inter, sans-serif;
        }

        .site-header {
            flex: 0 0 auto;
            padding: 1rem 1.5rem;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .header-inner,
        main {
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem 1.5rem;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            flex: 0 0 auto;
            color: var(--ink);
            text-decoration: none;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
        }

        .brand-copy {
            display: flex;
            flex-direction: column;
        }

        .brand-title {
            font: 600 1.15rem 'Playfair Display', serif;
            letter-spacing: .08em;
        }

        .brand-sub {
            margin-top: .12rem;
            color: var(--muted);
            font-size: .68rem;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .admin-nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: .5rem;
            min-width: 0;
            max-width: 100%;
            flex-wrap: nowrap;
            overflow-x: auto;
        }

        .nav-pill {
            display: inline-flex;
            flex: 0 0 auto;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: .45rem .85rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--bg);
            color: var(--ink);
            font-size: .84rem;
            text-decoration: none;
            white-space: nowrap;
            transition: background .15s ease, color .15s ease, border-color .15s ease;
        }

        .nav-pill:hover:not(.is-disabled) {
            background: var(--surface-muted);
        }

        .nav-pill.is-active {
            border-color: var(--accent);
            background: var(--accent);
            color: #FCFAF7;
        }

        .nav-pill.is-disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .logout-form {
            margin: 0;
            flex: 0 0 auto;
        }

        .logout-btn {
            min-height: 38px;
            padding: .45rem .9rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--surface);
            color: var(--espresso);
            font: 600 .82rem Inter, sans-serif;
            cursor: pointer;
            white-space: nowrap;
            transition: background .15s ease, border-color .15s ease;
        }

        .logout-btn:hover {
            background: var(--surface-muted);
            border-color: #B9A58E;
        }

        main {
            flex: 1;
            padding: 2rem 1.5rem 3rem;
        }

        .page-head {
            margin-bottom: 1.4rem;
        }

        h1 {
            margin: 0 0 .35rem;
            font: 600 2rem 'Playfair Display', serif;
        }

        .page-subtitle {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
        }

        .panel {
            padding: 1.25rem;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: var(--surface);
            box-shadow: 0 8px 24px #40311e0a;
        }

        .notice {
            margin-bottom: 1rem;
            padding: .85rem 1rem;
            border-radius: 10px;
            line-height: 1.45;
        }

        .notice.success {
            background: var(--success);
            color: var(--success-ink);
        }

        .notice.error {
            background: var(--error);
            color: var(--error-ink);
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: .7rem;
            margin-bottom: 1rem;
        }

        .search-wrap {
            position: relative;
            min-width: 0;
        }

        .search-icon {
            position: absolute;
            inset-inline-start: .9rem;
            top: 50%;
            width: 18px;
            height: 18px;
            color: #8A7B6A;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-input,
        .clear-search,
        .clear-link {
            min-height: 46px;
            border-radius: 10px;
            font: 500 .88rem Inter, sans-serif;
        }

        .search-input {
            width: 100%;
            padding: .65rem;
            padding-inline-start: 2.65rem;
            padding-inline-end: 2.8rem;
            border: 1px solid var(--border);
            background: #FFFEFC;
            color: var(--ink);
        }

        .search-input::placeholder {
            color: #8A8177;
        }

        .search-input::-webkit-search-cancel-button {
            -webkit-appearance: none;
            appearance: none;
        }

        .clear-search {
            position: absolute;
            inset-inline-end: .45rem;
            top: 50%;
            display: inline-flex;
            width: 32px;
            min-height: 32px;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #817568;
            cursor: pointer;
            transform: translateY(-50%);
            transition: background .15s ease, color .15s ease;
        }

        .clear-search:hover {
            background: #F0E8DE;
            color: var(--espresso);
        }

        .clear-search svg {
            width: 17px;
            height: 17px;
        }

        .clear-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .6rem .95rem;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            font-weight: 600;
            white-space: nowrap;
            text-decoration: none;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }

        .clear-link:hover {
            border-color: #B9A58E;
            background: #F4EEE6;
            color: var(--espresso);
        }

        .search-input:focus-visible,
        .clear-search:focus-visible,
        .clear-link:focus-visible,
        .delete-button:focus-visible,
        a:focus-visible,
        .logout-btn:focus-visible {
            outline: 2px solid #B28C67;
            outline-offset: 2px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #E5DDD2;
            border-radius: 12px;
            scrollbar-color: #B9A58E #F2ECE4;
        }

        table {
            width: 100%;
            min-width: 960px;
            border-collapse: collapse;
            text-align: start;
        }

        th,
        td {
            padding: 1rem .9rem;
            border-bottom: 1px solid #E8E0D6;
            vertical-align: middle;
        }

        th {
            background: #F5F0E9;
            color: #71685E;
            font-size: .73rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            font-size: .88rem;
        }

        tbody tr {
            transition: background .15s ease;
        }

        tbody tr:hover {
            background: #F8F3EC;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        .company-cell {
            min-width: 300px;
            max-width: 480px;
        }

        .company-name,
        .owner-name {
            display: block;
            color: var(--ink);
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .company-description {
            display: -webkit-box;
            max-width: 460px;
            margin: .28rem 0 0;
            overflow: hidden;
            color: var(--muted);
            font-size: .81rem;
            line-height: 1.5;
            overflow-wrap: anywhere;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .owner-email {
            display: block;
            max-width: 250px;
            margin-top: .2rem;
            color: var(--muted);
            font-size: .81rem;
            overflow-wrap: anywhere;
        }

        .rating {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            color: #6D5639;
            font-weight: 600;
            white-space: nowrap;
        }

        .rating svg {
            width: 15px;
            height: 15px;
            color: #B28C67;
        }

        .product-count {
            display: inline-flex;
            min-width: 36px;
            min-height: 28px;
            align-items: center;
            justify-content: center;
            padding: .2rem .55rem;
            border: 1px solid #D9CBB7;
            border-radius: 999px;
            background: #F3EBDD;
            color: #735633;
            font-size: .78rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .btn {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: .5rem .75rem;
            border: 1px solid #8B4A3F;
            border-radius: 9px;
            background: #8B4A3F;
            color: #FFFDF9;
            font: 600 .8rem Inter, sans-serif;
            white-space: nowrap;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease;
        }

        .btn:hover {
            border-color: #713A32;
            background: #713A32;
        }

        .pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.1rem;
            padding: .2rem .1rem;
        }

        .pagination-summary {
            color: var(--muted);
            font-size: .84rem;
        }

        .pagination-summary strong {
            color: var(--ink);
        }

        .pagination-actions {
            display: flex;
            align-items: center;
            gap: .45rem;
        }

        .pagination-pill {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            justify-content: center;
            padding: .45rem .8rem;
            border: 1px solid #CBBBA8;
            border-radius: 999px;
            background: var(--surface);
            color: var(--espresso);
            font-size: .81rem;
            font-weight: 600;
            text-decoration: none;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }

        a.pagination-pill:hover {
            border-color: var(--espresso);
            background: #F2E9DE;
        }

        .pagination-pill.is-disabled {
            border-color: #E5DED5;
            background: #F3EFE9;
            color: #A49A8F;
            cursor: not-allowed;
        }

        .empty {
            padding: 3rem 1rem;
            color: var(--muted);
            text-align: center;
        }

        .empty strong {
            display: block;
            margin-bottom: .4rem;
            color: var(--ink);
            font: 600 1.25rem 'Playfair Display', serif;
        }

        .fetch-error {
            margin-bottom: 1rem;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        @media (max-width: 800px) {
            .header-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-nav {
                justify-content: flex-start;
            }
        }

        @media (max-width: 560px) {
            .site-header {
                padding: .85rem 1rem;
            }

            main {
                padding: 1.4rem 1rem 2rem;
            }

            .panel {
                padding: .85rem;
            }

            h1 {
                font-size: 1.7rem;
            }

            .pagination-bar {
                align-items: flex-start;
                flex-direction: column;
            }

            th,
            td {
                padding: .85rem .7rem;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="ARCHORA Home">
                <x-logo class="brand-mark" aria-hidden="true" />
                <span class="brand-copy">
                    <span class="brand-title">ARCHORA</span>
                    <span class="brand-sub">Admin Workspace</span>
                </span>
            </a>
            <nav class="admin-nav" aria-label="Admin navigation">
                @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-pill{{ request()->routeIs('admin.dashboard') ? ' is-active' : '' }}"
                        @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Dashboard</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.engineers'))
                    <a href="{{ route('admin.engineers') }}"
                        class="nav-pill{{ request()->routeIs('admin.engineers') ? ' is-active' : '' }}"
                        @if (request()->routeIs('admin.engineers')) aria-current="page" @endif>Engineers</a>
                @else
                    <span class="nav-pill is-disabled" aria-disabled="true" title="Coming Soon">Engineers</span>
                @endif
                <a class="nav-pill{{ request()->routeIs('admin.users.*') ? ' is-active' : '' }}"
                    @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                    href="{{ route('admin.users.index') }}">Users</a>
                <a class="nav-pill{{ request()->routeIs('admin.companies.*') ? ' is-active' : '' }}"
                    @if (request()->routeIs('admin.companies.*')) aria-current="page" @endif
                    href="{{ route('admin.companies.index') }}">Companies</a>
                <a class="nav-pill{{ request()->routeIs('admin.categories.*') ? ' is-active' : '' }}"
                    @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif
                    href="{{ route('admin.categories.index') }}">Categories</a>
            </nav>
            <form class="logout-form" method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </header>
    <main>
        <div class="page-head">
            <h1>Company management</h1>
            <p class="page-subtitle">Review company profiles, owners, and catalog sizes.</p>
        </div>
        @if (session('status'))
            <div class="notice success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="notice error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice error" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <section class="panel" aria-label="Companies">
            <form class="filters" id="companies-filter-form" method="GET"
                action="{{ route('admin.companies.index') }}">
                <div class="search-wrap">
                    <label class="visually-hidden" for="company-search">Search companies and owners</label>
                    <svg class="search-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 4.2 4.2"></path>
                    </svg>
                    <input class="search-input" id="company-search" type="search" name="search"
                        value="{{ $search }}" placeholder="Search company, owner, or email" maxlength="255"
                        autocomplete="off">
                    <button class="clear-search" id="clear-company-search" type="button" aria-label="Clear search"
                        @if ($search === '') hidden @endif>
                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <path stroke-linecap="round" d="m5 5 10 10M15 5 5 15"></path>
                        </svg>
                    </button>
                </div>
                <a class="clear-link" id="clear-company-filters" href="{{ route('admin.companies.index') }}"
                    @if ($search === '') hidden @endif>Clear</a>
            </form>
            <div class="notice error fetch-error" id="companies-fetch-error" role="alert" hidden></div>
            <p class="visually-hidden" id="companies-fetch-status" role="status" aria-live="polite"></p>
            <div id="companies-results" aria-busy="false">
                @if ($companies->isEmpty())
                    <div class="empty"><strong>No companies found</strong>Try a different search, or check back when
                        companies have registered.</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Company</th>
                                    <th scope="col">Owner</th>
                                    <th scope="col">Rating</th>
                                    <th scope="col">Products</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($companies as $company)
                                    <tr>
                                        <td>{{ $company->getKey() }}</td>
                                        <td class="company-cell">
                                            <strong class="company-name"
                                                dir="auto">{{ $company->company_name ?: 'Unnamed company' }}</strong>
                                            <p class="company-description" dir="auto"
                                                title="{{ $company->description ?: 'No description' }}">
                                                {{ $company->description ?: 'No description provided.' }}
                                            </p>
                                        </td>
                                        <td>
                                            <strong class="owner-name"
                                                dir="auto">{{ $company->user?->name ?? 'Unknown owner' }}</strong>
                                            <span class="owner-email"
                                                dir="auto">{{ $company->user?->email ?? 'No email' }}</span>
                                        </td>
                                        <td>
                                            <span class="rating">
                                                <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                                    <path
                                                        d="m10 1.8 2.45 4.97 5.48.8-3.96 3.86.94 5.46L10 14.31l-4.91 2.58.94-5.46L2.07 7.57l5.48-.8L10 1.8Z">
                                                    </path>
                                                </svg>
                                                {{ number_format((float) $company->rating, 1) }}
                                            </span>
                                        </td>
                                        <td><span
                                                class="product-count">{{ number_format((int) $company->products_count) }}</span>
                                        </td>
                                        <td>
                                            <form method="POST"
                                                action="{{ route('admin.companies.destroy', $company) }}"
                                                onsubmit="return confirm('Delete this company? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn delete-button" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($companies->total() > 0)
                        <nav class="pagination-bar" aria-label="Company list pagination">
                            <p class="pagination-summary" data-page-summary tabindex="-1">
                                Page <strong>{{ $companies->currentPage() }}</strong> of
                                <strong>{{ $companies->lastPage() }}</strong>
                                <span> · {{ $companies->total() }} companies</span>
                            </p>
                            <div class="pagination-actions">
                                @if ($companies->onFirstPage())
                                    <span class="pagination-pill is-disabled" aria-disabled="true">Previous</span>
                                @else
                                    <a class="pagination-pill" href="{{ $companies->previousPageUrl() }}"
                                        data-page-link>Previous</a>
                                @endif
                                @if ($companies->hasMorePages())
                                    <a class="pagination-pill" href="{{ $companies->nextPageUrl() }}"
                                        data-page-link>Next</a>
                                @else
                                    <span class="pagination-pill is-disabled" aria-disabled="true">Next</span>
                                @endif
                            </div>
                        </nav>
                    @endif
                @endif
            </div>
        </section>
    </main>
    <script>
        (() => {
            const filterForm = document.getElementById('companies-filter-form');
            const searchInput = document.getElementById('company-search');
            const clearSearch = document.getElementById('clear-company-search');
            const clearFilters = document.getElementById('clear-company-filters');
            const results = document.getElementById('companies-results');
            const fetchError = document.getElementById('companies-fetch-error');
            const fetchStatus = document.getElementById('companies-fetch-status');
            let debounceTimer;
            let activeController;

            const updateClearControls = () => {
                const hasSearch = searchInput.value.trim() !== '';
                clearSearch.hidden = !hasSearch;
                clearFilters.hidden = !hasSearch;
            };

            const buildSearchUrl = () => {
                searchInput.value = searchInput.value.trim();
                const url = new URL(filterForm.action, window.location.href);
                const params = new URLSearchParams();
                if (searchInput.value) params.set('search', searchInput.value);
                url.search = params.toString();
                return url;
            };

            const refreshCompanies = async (targetUrl = buildSearchUrl(), historyMode = 'replaceState', focusSummary =
                false) => {
                if (activeController) activeController.abort();
                const controller = new AbortController();
                activeController = controller;
                results.setAttribute('aria-busy', 'true');
                fetchError.hidden = true;
                fetchStatus.textContent = 'Updating companies…';

                try {
                    const url = new URL(targetUrl, window.location.href);
                    if (url.origin !== window.location.origin) throw new Error(
                        'Refusing to fetch companies from another origin.');

                    const response = await fetch(url.href, {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'text/html',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: controller.signal,
                    });
                    if (!response.ok) throw new Error(
                        `The companies request failed with status ${response.status}.`);

                    const responseDocument = new DOMParser().parseFromString(await response.text(),
                    'text/html');
                    const updatedResults = responseDocument.getElementById('companies-results');
                    if (!updatedResults) throw new Error(
                        'The companies response did not contain the results section.');

                    results.innerHTML = updatedResults.innerHTML;
                    if (historyMode) {
                        window.history[historyMode]({}, '', `${url.pathname}${url.search}`);
                    }
                    const summary = results.querySelector('[data-page-summary]');
                    fetchStatus.textContent = summary?.textContent.trim() || 'No companies found.';
                    if (focusSummary) summary?.focus();
                } catch (error) {
                    if (error.name === 'AbortError') return;
                    fetchError.textContent = 'The company list could not be updated. Please try again.';
                    fetchError.hidden = false;
                    fetchStatus.textContent = 'The company list update failed.';
                    console.error('Unable to refresh admin companies.', error);
                } finally {
                    if (activeController === controller) {
                        activeController = null;
                        results.setAttribute('aria-busy', 'false');
                    }
                }
            };

            const scheduleSearch = () => {
                updateClearControls();
                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(() => refreshCompanies(), 300);
            };

            searchInput.addEventListener('input', scheduleSearch);
            searchInput.addEventListener('search', scheduleSearch);
            filterForm.addEventListener('submit', (event) => {
                event.preventDefault();
                window.clearTimeout(debounceTimer);
                refreshCompanies();
            });
            clearSearch.addEventListener('click', () => {
                window.clearTimeout(debounceTimer);
                searchInput.value = '';
                updateClearControls();
                refreshCompanies();
                searchInput.focus();
            });
            clearFilters.addEventListener('click', (event) => {
                event.preventDefault();
                window.clearTimeout(debounceTimer);
                searchInput.value = '';
                updateClearControls();
                refreshCompanies();
                searchInput.focus();
            });
            results.addEventListener('click', (event) => {
                const link = event.target instanceof Element ? event.target.closest('a[data-page-link]') : null;
                if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event
                    .altKey) return;
                event.preventDefault();
                refreshCompanies(new URL(link.href, window.location.href), 'pushState', true);
            });
            window.addEventListener('popstate', () => {
                const params = new URLSearchParams(window.location.search);
                searchInput.value = params.get('search') || '';
                updateClearControls();
                refreshCompanies(new URL(window.location.href), null);
            });
        })();
    </script>
</body>

</html>
