<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard — ARCHORA</title>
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
            --bad-bg: #F5E2E0;
            --bad-ink: #7A2E26;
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
        nav { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .nav-pill {
            text-decoration: none;
            color: var(--ink);
            border: 1px solid var(--border);
            background: var(--bg);
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            font-size: 0.84rem;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .nav-pill:hover { background: var(--surface-muted); }
        .nav-pill.is-active { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        main { flex: 1; padding: 2.25rem 1.5rem; }
        .preview-banner {
            background: var(--warn-bg);
            color: var(--warn-ink);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
        }
        .empty-company { max-width: 680px; }
        .empty-company h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; }
        .empty-company p { color: var(--muted); line-height: 1.6; }
        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.75rem;
        }
        .page-head h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 600; margin-bottom: 0.35rem; }
        .page-head p { color: var(--muted); font-size: 0.94rem; }
        .head-actions { display: flex; gap: 0.6rem; flex-wrap: wrap; }
        .btn-primary, .btn-secondary {
            text-decoration: none;
            padding: 0.65rem 1.1rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .btn-primary { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        .btn-secondary { background: var(--surface); color: var(--ink); }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }
        .stat-label { font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); }
        .stat-value { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 600; color: var(--ink); }
        .stat-note { font-size: 0.82rem; color: var(--muted); }
        .content-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 1.25rem;
        }
        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.4rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--border);
        }
        .panel-head h2 { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 600; }
        .panel-link { font-size: 0.84rem; color: var(--accent); text-decoration: none; font-weight: 500; }
        .list { display: flex; flex-direction: column; gap: 0.85rem; }
        .item {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.95rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .item-info { display: flex; flex-direction: column; gap: 0.25rem; }
        .item-title { font-size: 0.95rem; font-weight: 600; color: var(--ink); }
        .item-meta { font-size: 0.82rem; color: var(--muted); }
        .badge {
            font-size: 0.76rem;
            font-weight: 500;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            white-space: nowrap;
        }
        .badge-pending { background: var(--warn-bg); color: var(--warn-ink); }
        .badge-accepted { background: var(--ok-bg); color: var(--ok-ink); }
        .badge-rejected { background: var(--bad-bg); color: var(--bad-ink); }
        .item-action {
            text-decoration: none;
            font-size: 0.83rem;
            font-weight: 500;
            color: var(--accent);
            white-space: nowrap;
        }
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 0.75rem;
            margin-top: 1.25rem;
        }
        .quick-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1rem;
            text-decoration: none;
            color: var(--ink);
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        .quick-card:hover { background: var(--surface-muted); }
        .quick-title { font-size: 0.9rem; font-weight: 600; }
        .quick-sub { font-size: 0.8rem; color: var(--muted); }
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
        @media (max-width: 900px) {
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @php
        $companyName = $company->company_name ?? 'ARCHORA Partner Company';
        $previewMode = $previewMode ?? false;
        $stats = $stats ?? [
            'published_projects' => 0,
            'pending_offers' => 0,
            'accepted_offers' => 0,
            'products_count' => 0,
        ];
        $recentProjects = collect($recentProjects ?? []);
        $recentOffers = collect($recentOffers ?? []);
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
                <a href="{{ url('/company/dashboard') }}" class="nav-pill is-active">Dashboard</a>
                <a href="{{ url('/company/profile') }}" class="nav-pill">Profile</a>
                <a href="{{ url('/company/products') }}" class="nav-pill">Products</a>
                <a href="{{ route('company.projects') }}" class="nav-pill">Published Projects</a>
                <a href="{{ url('/company/offers') }}" class="nav-pill">Offers</a>
                <a href="{{ url('/company/chat') }}" class="nav-pill">Chat</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            @if ($previewMode)
                <div class="preview-banner" role="status">
                    Read-only preview. Sign in with a linked company account to access company-only details and actions.
                </div>
            @endif

            @if (! $company)
                <section class="panel empty-company" role="status">
                    <h1>No company linked</h1>
                    <p>This account does not have a company profile linked to it. Company dashboard metrics and workspace data are unavailable.</p>
                </section>
            @else
            <div class="page-head">
                <div>
                    <h1 dir="auto">{{ $companyName }}</h1>
                    <p>Track published client projects, manage your offers, and keep your company catalog up to date.</p>
                </div>
                <div class="head-actions">
                    @if ($previewMode)
                        <a href="{{ url('/company/profile') }}" class="btn-secondary">Preview Profile</a>
                    @else
                        <a href="{{ url('/company/profile') }}" class="btn-secondary">Edit Profile</a>
                        <a href="{{ route('company.projects') }}" class="btn-primary">Browse Projects →</a>
                    @endif
                </div>
            </div>

            <section class="stats-grid" aria-label="Key metrics">
                <div class="stat-card">
                    <span class="stat-label">Published Projects</span>
                    <span class="stat-value">{{ $stats['published_projects'] ?? 0 }}</span>
                    <span class="stat-note">Open for new offers</span>
                </div>
                @unless ($previewMode)
                    <div class="stat-card">
                        <span class="stat-label">Pending Offers</span>
                        <span class="stat-value">{{ $stats['pending_offers'] ?? 0 }}</span>
                        <span class="stat-note">Awaiting client review</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-label">Accepted Offers</span>
                        <span class="stat-value">{{ $stats['accepted_offers'] ?? 0 }}</span>
                        <span class="stat-note">Ready for execution</span>
                    </div>
                @endunless
                <div class="stat-card">
                    <span class="stat-label">Active Products</span>
                    <span class="stat-value">{{ $stats['products_count'] ?? 0 }}</span>
                    <span class="stat-note">Listed in your catalog</span>
                </div>
            </section>

            <section class="content-grid">
                <div class="panel">
                    <div class="panel-head">
                        <h2>Latest Published Projects</h2>
                        <a href="{{ route('company.projects') }}" class="panel-link">View All →</a>
                    </div>
                    <div class="list">
                        @forelse ($recentProjects as $project)
                            @php
                                $requestProposal = $project->proposals->first();
                                $projectTitle = data_get($requestProposal, 'title')
                                    ?? data_get($project, 'title')
                                    ?? data_get($project, 'project_title')
                                    ?? data_get($project, 'name')
                                    ?? ('Project #' . (data_get($project, 'project_id') ?? data_get($project, 'id') ?? ''));
                                $projectLocation = data_get($project, 'location');
                                $projectBudget = data_get($project, 'budget');
                                $projectDate = data_get($project, 'created_at');
                                if ($projectDate && method_exists($projectDate, 'diffForHumans')) {
                                    $projectDate = $projectDate->diffForHumans();
                                } elseif ($projectDate) {
                                    $projectDate = \Illuminate\Support\Carbon::parse($projectDate)->diffForHumans();
                                }
                            @endphp
                            <div class="item">
                                <div class="item-info">
                                    <span class="item-title" dir="auto">{{ $projectTitle }}</span>
                                    <span class="item-meta">
                                        @if (!empty($projectLocation))
                                            {{ $projectLocation }} ·
                                        @endif
                                        @if (!empty($projectBudget))
                                            Est. {{ $projectBudget }} ·
                                        @endif
                                        {{ $projectDate }}
                                    </span>
                                </div>
                                @unless ($previewMode)
                                    @if ($requestProposal)
                                        <a href="{{ route('company.offers.create', ['proposal_id' => $requestProposal->proposal_id]) }}" class="item-action">Submit Offer →</a>
                                    @endif
                                @endunless
                            </div>
                        @empty
                            <div class="item">
                                <span class="item-meta">No published projects yet.</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                @unless ($previewMode)
                    <div class="panel">
                        <div class="panel-head">
                            <h2>Recent Offers</h2>
                            <a href="{{ url('/company/offers') }}" class="panel-link">Manage Offers →</a>
                        </div>
                        <div class="list">
                            @forelse ($recentOffers as $offer)
                                @php
                                    $status = strtolower((string) (data_get($offer, 'status') ?? 'pending'));
                                    $statusClass = in_array($status, ['pending', 'accepted', 'rejected']) ? $status : 'pending';
                                    $offerProject = data_get($offer, 'project_title')
                                        ?? ('Project #' . (data_get($offer, 'project_id') ?? ''));
                                    $offerAmount = data_get($offer, 'price') ?? data_get($offer, 'amount') ?? '—';
                                @endphp
                                <div class="item">
                                    <div class="item-info">
                                        <span class="item-title" dir="auto">{{ $offerProject }}</span>
                                        <span class="item-meta">Offer Amount: {{ $offerAmount }}</span>
                                    </div>
                                    <span class="badge badge-{{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </div>
                            @empty
                                <div class="item">
                                    <span class="item-meta">No offers submitted yet.</span>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endunless
            </section>

            @unless ($previewMode)
                <section class="quick-grid" aria-label="Quick actions">
                    <a href="{{ url('/company/products') }}" class="quick-card">
                        <span class="quick-title">Manage Products</span>
                        <span class="quick-sub">Add or update materials and items</span>
                    </a>
                    <a href="{{ url('/company/profile') }}" class="quick-card">
                        <span class="quick-title">Company Profile</span>
                        <span class="quick-sub">Update description, tags &amp; portfolio</span>
                    </a>
                    <a href="{{ url('/company/chat') }}" class="quick-card">
                        <span class="quick-title">Company Chat</span>
                        <span class="quick-sub">Reply to client inquiries</span>
                    </a>
                </section>
            @endunless
            @endif
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <x-logo style="width: 36px; height: 36px;" />
            <span>ARCHORA · ARCHITECTURAL INTELLIGENCE</span>
        </div>
    </footer>
</body>
</html>
