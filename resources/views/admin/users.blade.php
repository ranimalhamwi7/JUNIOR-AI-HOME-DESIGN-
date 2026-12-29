@php
    $roleOptions = [
        ['value' => '', 'label' => 'All roles'],
        ['value' => 'admin', 'label' => 'Admin'],
        ['value' => 'company', 'label' => 'Company'],
        ['value' => 'engineer', 'label' => 'Engineer'],
        ['value' => 'client', 'label' => 'Client'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Users — ARCHORA</title>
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
            grid-template-columns: minmax(240px, 1fr) 205px auto;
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
        .select-trigger,
        .btn,
        .clear-link {
            min-height: 46px;
            border-radius: 10px;
            font: 500 .88rem Inter, sans-serif;
        }

        .search-input {
            width: 100%;
            padding: .65rem .85rem .65rem 2.65rem;
            border: 1px solid var(--border);
            background: #FFFEFC;
            color: var(--ink);
        }

        .search-input::placeholder {
            color: #8A8177;
        }

        .custom-select {
            position: relative;
            min-width: 0;
        }

        .select-trigger {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: .8rem;
            padding: .6rem .8rem;
            border: 1px solid #CBBBA8;
            background: #FFFEFC;
            color: var(--ink);
            text-align: start;
            cursor: pointer;
            transition: border-color .15s ease, background .15s ease, box-shadow .15s ease;
        }

        .select-trigger:hover,
        .custom-select.is-open .select-trigger {
            border-color: var(--espresso);
            background: #F7F1E9;
        }

        .select-trigger svg {
            width: 16px;
            height: 16px;
            flex: 0 0 auto;
            color: #766454;
            transition: transform .15s ease;
        }

        .custom-select.is-open .select-trigger svg {
            transform: rotate(180deg);
        }

        .select-menu {
            position: absolute;
            z-index: 20;
            inset-inline: 0;
            top: calc(100% + .35rem);
            display: grid;
            gap: .2rem;
            max-height: 260px;
            overflow-y: auto;
            padding: .35rem;
            border: 1px solid #D7C8B7;
            border-radius: 11px;
            background: #FFFEFC;
            box-shadow: 0 12px 28px #33231624;
        }

        .select-option {
            width: 100%;
            min-height: 38px;
            padding: .5rem .65rem;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: var(--ink);
            font: 500 .85rem Inter, sans-serif;
            text-align: start;
            cursor: pointer;
        }

        .select-option:hover,
        .select-option:focus-visible,
        .select-option[aria-selected="true"] {
            outline: none;
            background: var(--espresso);
            color: #FFFDF9;
        }

        .btn,
        .clear-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .6rem .95rem;
            border: 1px solid var(--accent);
            background: var(--accent);
            color: #FFFDF9;
            font-weight: 600;
            white-space: nowrap;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease, transform .15s ease;
        }

        .btn:hover {
            border-color: var(--espresso);
            background: var(--espresso);
        }

        .clear-link {
            border-color: var(--border);
            background: transparent;
            color: var(--muted);
        }

        .clear-link:hover {
            border-color: #B9A58E;
            background: #F4EEE6;
            color: var(--espresso);
        }

        .search-input:focus-visible,
        .select-trigger:focus-visible,
        .btn:focus-visible,
        .clear-link:focus-visible,
        .delete-form button:focus-visible,
        .select-option:focus-visible,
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
            min-width: 950px;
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

        .identity strong {
            display: block;
            font-weight: 600;
        }

        .identity span {
            display: block;
            margin-top: .2rem;
            color: var(--muted);
            font-size: .82rem;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            min-height: 27px;
            padding: .25rem .65rem;
            border: 1px solid transparent;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .role-admin {
            border-color: #D7C3AC;
            background: #EDE0D1;
            color: #5C4033;
        }

        .role-company {
            border-color: #D9CBAE;
            background: #F3EBDD;
            color: #735633;
        }

        .role-engineer {
            border-color: #C9D3C0;
            background: #E9EEE5;
            color: #53634B;
        }

        .role-client {
            border-color: #E1C9BE;
            background: #F6EAE4;
            color: #80584B;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: .55rem;
            white-space: nowrap;
        }

        .role-form,
        .delete-form {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin: 0;
        }

        .role-form {
            min-width: 0;
        }

        .row-select {
            width: 145px;
        }

        .row-select .select-trigger {
            min-height: 38px;
            padding: .45rem .65rem;
            font-size: .82rem;
        }

        .row-select .select-menu {
            min-width: 155px;
        }

        .row-select .select-option {
            min-height: 34px;
            font-size: .8rem;
        }

        .btn.compact {
            min-height: 38px;
            padding: .5rem .75rem;
            font-size: .8rem;
        }

        .btn.danger {
            border-color: #8B4A3F;
            background: #8B4A3F;
        }

        .btn.danger:hover {
            border-color: #713A32;
            background: #713A32;
        }

        .btn:disabled {
            border-color: #C8BFB5;
            background: #DDD6CE;
            color: #736B63;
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
            .filters {
                grid-template-columns: minmax(0, 1fr) auto;
            }

            .search-wrap {
                grid-column: 1 / -1;
            }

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

            .filters {
                grid-template-columns: minmax(0, 1fr) auto;
                gap: .55rem;
            }

            .search-wrap {
                grid-column: 1 / -1;
            }

            .filters>.custom-select {
                grid-column: 1 / -1;
            }

            .filters .btn {
                justify-self: start;
            }

            .clear-link {
                justify-self: start;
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
            <h1>User management</h1>
            <p class="page-subtitle">Search accounts, review access roles, and manage users.</p>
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
        <section class="panel" aria-label="Users">
            <form class="filters" id="users-filter-form" method="GET" action="{{ route('admin.users.index') }}">
                <div class="search-wrap">
                    <label class="visually-hidden" for="user-search">Search users by name or email</label>
                    <svg class="search-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7">
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>
                        <path d="m16 16 4.2 4.2"></path>
                    </svg>
                    <input class="search-input" id="user-search" type="search" name="search"
                        value="{{ $search }}" placeholder="Search name or email" maxlength="255"
                        autocomplete="off">
                </div>
                <div class="custom-select" data-custom-select>
                    <input type="hidden" id="role-filter-value" name="role" value="{{ $selectedRole ?? '' }}">
                    <span class="visually-hidden" id="role-filter-label">Filter by role</span>
                    <button class="select-trigger" type="button"
                        aria-labelledby="role-filter-label role-filter-current" aria-haspopup="listbox"
                        aria-expanded="false" aria-controls="role-filter-options">
                        <span id="role-filter-current"
                            data-select-current>{{ collect($roleOptions)->firstWhere('value', $selectedRole ?? '')['label'] ?? 'All roles' }}</span>
                        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                            stroke-width="1.7">
                            <path d="m5 7.5 5 5 5-5"></path>
                        </svg>
                    </button>
                    <div class="select-menu" id="role-filter-options" role="listbox" aria-labelledby="role-filter-label"
                        data-select-menu hidden>
                        @foreach ($roleOptions as $option)
                            <button class="select-option" type="button" role="option"
                                data-value="{{ $option['value'] }}"
                                aria-selected="{{ ($selectedRole ?? '') === $option['value'] ? 'true' : 'false' }}"
                                tabindex="{{ ($selectedRole ?? '') === $option['value'] ? '0' : '-1' }}">{{ $option['label'] }}</button>
                        @endforeach
                    </div>
                </div>
                <a class="clear-link" id="clear-user-filters" href="{{ route('admin.users.index') }}"
                    @if ($search === '' && !$selectedRole) hidden @endif>Clear</a>
            </form>
            <div class="notice error fetch-error" id="users-fetch-error" role="alert" hidden></div>
            <p class="visually-hidden" id="users-fetch-status" role="status" aria-live="polite"></p>
            <div id="users-results" aria-busy="false">
                @if ($users->isEmpty())
                    <div class="empty"><strong>No users found</strong>Try a different search or role filter.</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">User</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Joined</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->getKey() }}</td>
                                        <td class="identity">
                                            <strong>{{ $user->name }}</strong>
                                            <span>{{ $user->email }}</span>
                                        </td>
                                        <td><span
                                                class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                                        </td>
                                        <td>{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                                        <td>
                                            <div class="actions">
                                                <form class="role-form" method="POST"
                                                    action="{{ route('admin.users.updateRole', $user) }}"
                                                    onsubmit="return confirm('Update this user role?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="custom-select row-select" data-custom-select>
                                                        <input type="hidden" name="role"
                                                            value="{{ $user->role }}">
                                                        <button class="select-trigger" type="button"
                                                            aria-label="Change role for {{ $user->name }}"
                                                            aria-haspopup="listbox" aria-expanded="false"
                                                            aria-controls="user-role-options-{{ $user->getKey() }}">
                                                            <span data-select-current>{{ ucfirst($user->role) }}</span>
                                                            <svg aria-hidden="true" viewBox="0 0 20 20"
                                                                fill="none" stroke="currentColor"
                                                                stroke-width="1.7">
                                                                <path d="m5 7.5 5 5 5-5"></path>
                                                            </svg>
                                                        </button>
                                                        <div class="select-menu"
                                                            id="user-role-options-{{ $user->getKey() }}"
                                                            role="listbox"
                                                            aria-label="Choose a role for {{ $user->name }}"
                                                            data-select-menu hidden>
                                                            @foreach (array_slice($roleOptions, 1) as $option)
                                                                <button class="select-option" type="button"
                                                                    role="option"
                                                                    data-value="{{ $option['value'] }}"
                                                                    aria-selected="{{ $user->role === $option['value'] ? 'true' : 'false' }}"
                                                                    tabindex="{{ $user->role === $option['value'] ? '0' : '-1' }}">{{ $option['label'] }}</button>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    <button class="btn compact" type="submit">Save role</button>
                                                </form>
                                                <form class="delete-form" method="POST"
                                                    action="{{ route('admin.users.destroy', $user) }}"
                                                    onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn danger compact" type="submit"
                                                        @disabled((string) $user->getKey() === (string) $currentUserId)>Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($users->total() > 0)
                        <nav class="pagination-bar" aria-label="User list pagination">
                            <p class="pagination-summary" data-page-summary tabindex="-1">
                                Page <strong>{{ $users->currentPage() }}</strong> of
                                <strong>{{ $users->lastPage() }}</strong>
                                <span> · {{ $users->total() }} users</span>
                            </p>
                            <div class="pagination-actions">
                                @if ($users->onFirstPage())
                                    <span class="pagination-pill is-disabled" aria-disabled="true">Previous</span>
                                @else
                                    <a class="pagination-pill" href="{{ $users->previousPageUrl() }}"
                                        data-page-link>Previous</a>
                                @endif
                                @if ($users->hasMorePages())
                                    <a class="pagination-pill" href="{{ $users->nextPageUrl() }}"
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
            const filterForm = document.getElementById('users-filter-form');
            const searchInput = document.getElementById('user-search');
            const roleInput = document.getElementById('role-filter-value');
            const roleDropdown = roleInput.closest('[data-custom-select]');
            const clearLink = document.getElementById('clear-user-filters');
            const results = document.getElementById('users-results');
            const fetchError = document.getElementById('users-fetch-error');
            const fetchStatus = document.getElementById('users-fetch-status');
            let debounceTimer;
            let activeController;

            const optionsFor = (dropdown) => Array.from(dropdown.querySelectorAll('[role="option"]'));

            const closeDropdown = (dropdown, restoreFocus = false) => {
                const trigger = dropdown.querySelector('.select-trigger');
                const menu = dropdown.querySelector('[data-select-menu]');
                dropdown.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                menu.hidden = true;
                if (restoreFocus) trigger.focus();
            };

            const closeOthers = (activeDropdown) => {
                document.querySelectorAll('[data-custom-select].is-open').forEach((dropdown) => {
                    if (dropdown !== activeDropdown) closeDropdown(dropdown);
                });
            };

            const setDropdownValue = (dropdown, value) => {
                const options = optionsFor(dropdown);
                const selected = options.find((option) => option.dataset.value === value);
                if (!selected) return;

                dropdown.querySelector('input[type="hidden"]').value = value;
                dropdown.querySelector('[data-select-current]').textContent = selected.textContent.trim();
                options.forEach((option) => {
                    const isSelected = option === selected;
                    option.setAttribute('aria-selected', String(isSelected));
                    option.tabIndex = isSelected ? 0 : -1;
                });
            };

            const updateClearLink = () => {
                clearLink.hidden = searchInput.value.trim() === '' && roleInput.value === '';
            };

            const initializeDropdowns = (root) => {
                const dropdowns = [];
                if (root instanceof Element && root.matches('[data-custom-select]')) dropdowns.push(root);
                dropdowns.push(...root.querySelectorAll('[data-custom-select]'));

                dropdowns.forEach((dropdown) => {
                    if (dropdown.dataset.initialized === 'true') return;
                    dropdown.dataset.initialized = 'true';
                    const trigger = dropdown.querySelector('.select-trigger');
                    const options = optionsFor(dropdown);

                    dropdown.addEventListener('focusout', (event) => {
                        if (!dropdown.contains(event.relatedTarget) && dropdown.classList.contains(
                                'is-open')) {
                            closeDropdown(dropdown);
                        }
                    });
                    trigger.addEventListener('click', () => {
                        if (dropdown.classList.contains('is-open')) {
                            closeDropdown(dropdown);
                        } else {
                            closeOthers(dropdown);
                            const menu = dropdown.querySelector('[data-select-menu]');
                            const selected = options.find((option) => option.getAttribute(
                                'aria-selected') === 'true');
                            dropdown.classList.add('is-open');
                            trigger.setAttribute('aria-expanded', 'true');
                            menu.hidden = false;
                            (selected || options[0])?.focus();
                        }
                    });
                    trigger.addEventListener('keydown', (event) => {
                        if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
                            event.preventDefault();
                            trigger.click();
                        }
                    });
                    options.forEach((option, index) => {
                        option.addEventListener('click', () => {
                            setDropdownValue(dropdown, option.dataset.value);
                            dropdown.querySelector('input[type="hidden"]')
                                .dispatchEvent(new Event('change', {
                                    bubbles: true
                                }));
                            closeDropdown(dropdown, true);
                        });
                        option.addEventListener('keydown', (event) => {
                            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                                event.preventDefault();
                                const direction = event.key === 'ArrowDown' ? 1 : -1;
                                options[(index + direction + options.length) % options
                                    .length].focus();
                            } else if (event.key === 'Home' || event.key === 'End') {
                                event.preventDefault();
                                options[event.key === 'Home' ? 0 : options.length - 1]
                                    .focus();
                            } else if (event.key === 'Escape') {
                                event.preventDefault();
                                closeDropdown(dropdown, true);
                            } else if (event.key === 'Enter' || event.key === ' ') {
                                event.preventDefault();
                                option.click();
                            }
                        });
                    });
                });
            };

            const buildFilterUrl = () => {
                searchInput.value = searchInput.value.trim();
                const url = new URL(filterForm.action, window.location.href);
                const params = new URLSearchParams();
                if (searchInput.value) params.set('search', searchInput.value);
                if (roleInput.value) params.set('role', roleInput.value);
                url.search = params.toString();
                return url;
            };

            const refreshUsers = async (targetUrl = buildFilterUrl(), historyMode = 'replaceState', focusSummary =
                false) => {
                if (activeController) activeController.abort();
                const controller = new AbortController();
                activeController = controller;
                results.setAttribute('aria-busy', 'true');
                fetchError.hidden = true;
                fetchStatus.textContent = 'Updating users…';

                try {
                    const url = new URL(targetUrl, window.location.href);
                    if (url.origin !== window.location.origin) throw new Error(
                        'Refusing to fetch users from another origin.');

                    const response = await fetch(url.href, {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'text/html',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: controller.signal,
                    });
                    if (!response.ok) throw new Error(
                        `The users request failed with status ${response.status}.`);

                    const responseDocument = new DOMParser().parseFromString(await response.text(),
                    'text/html');
                    const updatedResults = responseDocument.getElementById('users-results');
                    if (!updatedResults) throw new Error(
                        'The users response did not contain the results section.');

                    results.innerHTML = updatedResults.innerHTML;
                    initializeDropdowns(results);
                    if (historyMode) {
                        window.history[historyMode]({}, '', `${url.pathname}${url.search}`);
                    }
                    const summary = results.querySelector('[data-page-summary]');
                    fetchStatus.textContent = summary?.textContent.trim() || 'No users found.';
                    if (focusSummary) summary?.focus();
                } catch (error) {
                    if (error.name === 'AbortError') return;
                    fetchError.textContent = 'The user list could not be updated. Please try again.';
                    fetchError.hidden = false;
                    fetchStatus.textContent = 'The user list update failed.';
                    console.error('Unable to refresh admin users.', error);
                } finally {
                    if (activeController === controller) {
                        activeController = null;
                        results.setAttribute('aria-busy', 'false');
                    }
                }
            };

            const scheduleSearch = () => {
                updateClearLink();
                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(() => refreshUsers(), 300);
            };

            initializeDropdowns(document);
            searchInput.addEventListener('input', scheduleSearch);
            searchInput.addEventListener('search', scheduleSearch);
            roleInput.addEventListener('change', () => {
                updateClearLink();
                window.clearTimeout(debounceTimer);
                refreshUsers();
            });
            filterForm.addEventListener('submit', (event) => {
                event.preventDefault();
                window.clearTimeout(debounceTimer);
                refreshUsers();
            });
            clearLink.addEventListener('click', (event) => {
                event.preventDefault();
                window.clearTimeout(debounceTimer);
                searchInput.value = '';
                setDropdownValue(roleDropdown, '');
                updateClearLink();
                refreshUsers();
            });
            results.addEventListener('click', (event) => {
                const link = event.target instanceof Element ? event.target.closest('a[data-page-link]') : null;
                if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event
                    .altKey) return;
                event.preventDefault();
                refreshUsers(new URL(link.href, window.location.href), 'pushState', true);
            });
            window.addEventListener('popstate', () => {
                const params = new URLSearchParams(window.location.search);
                searchInput.value = params.get('search') || '';
                setDropdownValue(roleDropdown, params.get('role') || '');
                updateClearLink();
                refreshUsers(new URL(window.location.href), null);
            });
        })();
    </script>
</body>

</html>
