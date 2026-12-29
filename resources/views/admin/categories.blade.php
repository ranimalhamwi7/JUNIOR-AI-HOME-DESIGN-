<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Categories — ARCHORA</title>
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

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #E5DDD2;
            border-radius: 12px;
            scrollbar-color: #B9A58E #F2ECE4;
        }

        table {
            width: 100%;
            min-width: 930px;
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

        .category-cell {
            min-width: 205px;
        }

        .category-name {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            color: var(--ink);
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .product-count {
            display: inline-flex;
            min-width: 38px;
            min-height: 30px;
            align-items: center;
            justify-content: center;
            padding: .2rem .6rem;
            border: 1px solid #D9CBB7;
            border-radius: 999px;
            background: #F3EBDD;
            color: #735633;
            font-size: .78rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .rename-form,
        .clear-form {
            display: flex;
            align-items: center;
            gap: .55rem;
            margin: 0;
        }

        .rename-form {
            min-width: 355px;
        }

        .rename-input {
            width: 100%;
            min-width: 0;
            min-height: 40px;
            padding: .55rem .7rem;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #FFFEFC;
            color: var(--ink);
            font: 500 .85rem Inter, sans-serif;
        }

        .rename-input:focus-visible,
        .btn:focus-visible,
        a:focus-visible,
        .logout-btn:focus-visible {
            outline: 2px solid #B28C67;
            outline-offset: 2px;
        }

        .rename-input::placeholder {
            color: #8A8177;
        }

        .btn {
            display: inline-flex;
            min-height: 40px;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            padding: .55rem .85rem;
            border: 1px solid var(--accent);
            border-radius: 9px;
            background: var(--accent);
            color: #FFFDF9;
            font: 600 .82rem Inter, sans-serif;
            white-space: nowrap;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease;
        }

        .btn:hover {
            border-color: var(--espresso);
            background: var(--espresso);
        }

        .btn.danger {
            border-color: #8B4A3F;
            background: #8B4A3F;
        }

        .btn.danger:hover {
            border-color: #713A32;
            background: #713A32;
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
            <h1>Product categories</h1>
            <p class="page-subtitle">Rename a category across its products or clear it from the catalog.</p>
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
        <section class="panel" aria-label="Product categories">
            @if ($categories->isEmpty())
                <div class="empty">
                    <strong>No categories yet</strong>
                    Categories appear here when products have a category assigned.
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Category</th>
                                <th scope="col">Products</th>
                                <th scope="col">Rename</th>
                                <th scope="col">Clear</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td class="category-cell">
                                        <span class="category-name" dir="auto">{{ $category->category }}</span>
                                    </td>
                                    <td><span
                                            class="product-count">{{ number_format($category->products_count) }}</span>
                                    </td>
                                    <td>
                                        <form class="rename-form" method="POST"
                                            action="{{ route('admin.categories.rename') }}">
                                            @csrf
                                            <input type="hidden" name="old_category"
                                                value="{{ $category->category }}">
                                            <input class="rename-input" type="text" name="new_category"
                                                value="{{ $category->category }}" maxlength="255" required
                                                dir="auto" aria-label="New name for {{ $category->category }}">
                                            <button class="btn" type="submit">Rename</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form class="clear-form" method="POST"
                                            action="{{ route('admin.categories.destroy') }}"
                                            onsubmit="return confirm('Clear this category from all matching products?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="category" value="{{ $category->category }}">
                                            <button class="btn danger" type="submit">Clear category</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>

</html>
