<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard — ARCHORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/admin/dashboard.css', 'resources/js/admin/dashboard.js'])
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
                <a class="nav-pill is-active" aria-current="page" href="{{ route('admin.dashboard') }}">Dashboard</a>
                @if (\Illuminate\Support\Facades\Route::has('admin.engineers'))
                    <a class="nav-pill{{ request()->routeIs('admin.engineers') ? ' is-active' : '' }}"
                        href="{{ route('admin.engineers') }}">Engineers</a>
                @else
                    <span class="nav-pill is-disabled" aria-disabled="true" title="Coming Soon">Engineers</span>
                @endif
                <a class="nav-pill{{ request()->routeIs('admin.users.*') ? ' is-active' : '' }}"
                    href="{{ route('admin.users.index') }}">Users</a>
                <a class="nav-pill{{ request()->routeIs('admin.companies.*') ? ' is-active' : '' }}"
                    href="{{ route('admin.companies.index') }}">Companies</a>
                <a class="nav-pill{{ request()->routeIs('admin.categories.*') ? ' is-active' : '' }}"
                    href="{{ route('admin.categories.index') }}">Categories</a>
            </nav>
            <form class="logout-form" method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </header>

    <main id="admin-dashboard-app">
        <div class="page-head">
            <h1>Admin Dashboard</h1>
            <p class="page-subtitle">Monitor platform activity and manage the ARCHORA ecosystem from one refined
                workspace.</p>
        </div>

        @if (session('status'))
            <div class="notice success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="notice error" role="alert">{{ session('error') }}</div>
        @endif

        <section class="panel welcome-panel" aria-label="Welcome">
            <div class="welcome-copy">
                <h2>Welcome back, {{ $adminName }}.</h2>
                <p>A clear overview of your platform, professionals, companies, and projects.</p>
            </div>
            <div class="welcome-art" aria-hidden="true">
                <svg viewBox="0 0 320 110" fill="none" stroke="currentColor" stroke-width="1.2">
                    <path d="M36 100V52a36 36 0 0 1 72 0v48"></path>
                    <rect x="108" y="28" width="98" height="72" rx="4"></rect>
                    <rect x="206" y="48" width="88" height="52" rx="4"></rect>
                    <path d="M12 100h296M152 28v16M250 48v14"></path>
                </svg>
            </div>
        </section>

        <section class="stats-grid" aria-label="Platform statistics">
            <article class="panel stat-card">
                <div class="stat-label">TOTAL USERS</div>
                <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                <div class="stat-desc">Registered accounts</div>
            </article>
            <article class="panel stat-card">
                <div class="stat-label">TOTAL CLIENTS</div>
                <div class="stat-value">{{ number_format($stats['total_clients']) }}</div>
                <div class="stat-desc">Property owners</div>
            </article>
            <article class="panel stat-card">
                <div class="stat-label">TOTAL ENGINEERS</div>
                <div class="stat-value">{{ number_format($stats['total_engineers']) }}</div>
                <div class="stat-desc">Architects &amp; designers</div>
            </article>
            <article class="panel stat-card">
                <div class="stat-label">TOTAL COMPANIES</div>
                <div class="stat-value">{{ number_format($stats['total_companies']) }}</div>
                <div class="stat-desc">Execution partners</div>
            </article>
            <article class="panel stat-card">
                <div class="stat-label">TOTAL PROJECTS</div>
                <div class="stat-value">{{ number_format($stats['total_projects']) }}</div>
                <div class="stat-desc">Residential design projects</div>
            </article>
        </section>

        <section class="section-block" aria-labelledby="mgmt-heading">
            <h2 class="section-title" id="mgmt-heading">Management Overview</h2>
            <div class="mgmt-grid">
                @if (\Illuminate\Support\Facades\Route::has('admin.engineers'))
                    <a class="panel mgmt-card" href="{{ route('admin.engineers') }}">
                        <strong>Manage Engineers</strong>
                        <span>Verify credentials, review portfolios, and manage engineers.</span>
                        <em class="mgmt-cta">Open directory &rsaquo;</em>
                    </a>
                @else
                    <div class="panel mgmt-card is-disabled" aria-disabled="true">
                        <strong>Manage Engineers</strong>
                        <span>Verify credentials, review portfolios, and manage engineers.</span>
                        <em class="mgmt-cta">Coming Soon</em>
                    </div>
                @endif

                <a class="panel mgmt-card" href="{{ route('admin.users.index') }}">
                    <strong>Manage Users</strong>
                    <span>Search accounts, review access roles, and manage users.</span>
                    <em class="mgmt-cta">View list &rsaquo;</em>
                </a>

                <a class="panel mgmt-card" href="{{ route('admin.companies.index') }}">
                    <strong>Manage Companies</strong>
                    <span>Review partner companies and renovation profiles.</span>
                    <em class="mgmt-cta">View list &rsaquo;</em>
                </a>

                <a class="panel mgmt-card" href="{{ route('admin.categories.index') }}">
                    <strong>Product Categories</strong>
                    <span>Organize architectural styles, finishes, and materials.</span>
                    <em class="mgmt-cta">View list &rsaquo;</em>
                </a>
            </div>
        </section>

        <section class="activity-grid" aria-label="Recent activity">
            <article class="panel">
                <h2 class="panel-title">Recent Users</h2>
                @if ($recentUsers->isEmpty())
                    <div class="empty"><strong>No recent users found.</strong>New registrations will appear here.
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Joined Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentUsers as $recentUser)
                                    <tr>
                                        <td><strong dir="auto">{{ $recentUser->name }}</strong></td>
                                        <td><span
                                                class="role-badge role-{{ $recentUser->role }}">{{ ucfirst($recentUser->role) }}</span>
                                        </td>
                                        <td>{{ $recentUser->created_at?->format('M j, Y') ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>

            <article class="panel">
                <h2 class="panel-title">Recent Projects</h2>
                @if ($recentProjects->isEmpty())
                    <div class="empty"><strong>No recent projects available.</strong>Newly created projects will
                        appear here.</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">Project ID</th>
                                    <th scope="col">Service Type</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentProjects as $recentProject)
                                    <tr>
                                        <td>#{{ $recentProject->project_id }}</td>
                                        <td dir="auto">{{ $recentProject->service_type ?? '—' }}</td>
                                        <td>{{ $recentProject->status ? ucfirst(str_replace('_', ' ', $recentProject->status)) : 'Not Set' }}
                                        </td>
                                        <td>{{ $recentProject->created_at?->format('M j, Y') ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>
        </section>
    </main>
</body>

</html>
