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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#F8F5F0; --surface:#FCFAF7; --muted-surface:#EEE8DF; --ink:#2D2A26; --muted:#6B645C; --border:#D8CEC0; --accent:#5A402A; --success:#E6F0E6; --success-ink:#2C5E2E; --error:#F5E2E0; --error-ink:#7A2E26; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:var(--bg); color:var(--ink); font-family:Inter,sans-serif; }
        header { padding:1rem 1.5rem; background:var(--surface); border-bottom:1px solid var(--border); }
        .header-inner, main { width:min(1180px,100%); margin:0 auto; }
        .header-inner { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
        .brand { color:var(--ink); text-decoration:none; font:600 1.25rem 'Playfair Display',serif; letter-spacing:.08em; }
        nav { display:flex; gap:.5rem; flex-wrap:wrap; }
        nav a { padding:.55rem .9rem; border:1px solid var(--border); border-radius:999px; background:var(--bg); color:var(--ink); text-decoration:none; font-size:.86rem; }
        nav a:hover, nav a.active { background:var(--accent); color:#FCFAF7; border-color:var(--accent); }
        main { padding:2rem 1.5rem 3rem; }
        .page-head { margin-bottom:1.35rem; }
        h1 { margin:0 0 .35rem; font:600 2rem 'Playfair Display',serif; }
        .subtitle { margin:0; color:var(--muted); line-height:1.55; }
        .panel { background:var(--surface); border:1px solid var(--border); border-radius:16px; padding:1.25rem; box-shadow:0 8px 24px #40311e0a; }
        .notice { margin-bottom:1rem; padding:.85rem 1rem; border-radius:10px; line-height:1.45; }
        .notice.success { background:var(--success); color:var(--success-ink); }
        .notice.error { background:var(--error); color:var(--error-ink); }
        .filters { display:flex; align-items:end; gap:.75rem; flex-wrap:wrap; margin-bottom:1rem; }
        label { display:grid; gap:.35rem; color:var(--muted); font-size:.82rem; font-weight:600; }
        input { min-height:42px; padding:.58rem .7rem; border:1px solid var(--border); border-radius:9px; background:#fffdfa; color:var(--ink); font:inherit; }
        input:focus,button:focus-visible,a:focus-visible { outline:2px solid #B28C67; outline-offset:2px; }
        .search-field { flex:1 1 280px; }
        .search-field input { width:100%; }
        .btn { display:inline-flex; align-items:center; justify-content:center; min-height:40px; padding:.55rem .85rem; border:1px solid var(--border); border-radius:9px; background:var(--accent); color:#fff; font:600 .85rem Inter,sans-serif; text-decoration:none; cursor:pointer; }
        .btn.secondary { background:var(--surface); color:var(--ink); }
        .btn.danger { background:#7A2E26; border-color:#7A2E26; }
        .btn.compact { min-height:36px; padding:.45rem .65rem; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; text-align:start; }
        th,td { padding:.85rem .7rem; border-bottom:1px solid var(--border); vertical-align:middle; }
        th { color:var(--muted); font-size:.75rem; letter-spacing:.06em; text-transform:uppercase; }
        td { font-size:.9rem; }
        .identity strong { display:block; }
        .identity span,.subtle { color:var(--muted); font-size:.82rem; }
        .empty { padding:2.5rem 1rem; text-align:center; color:var(--muted); }
        .empty strong { display:block; margin-bottom:.35rem; color:var(--ink); font:600 1.2rem 'Playfair Display',serif; }
        .pagination { margin-top:1rem; }
        .pagination nav { justify-content:center; }
        @media (max-width:640px) { header { padding:.9rem 1rem; } main { padding:1.4rem 1rem 2rem; } .panel { padding:.9rem; } h1 { font-size:1.7rem; } }
    </style>
</head>
<body>
<header>
    <div class="header-inner">
        <div class="brand">ARCHORA <span class="subtle">/ ADMIN</span></div>
        <nav aria-label="Admin navigation">
            <a href="{{ route('admin.users.index') }}">Users</a>
            <a class="active" aria-current="page" href="{{ route('admin.companies.index') }}">Companies</a>
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @endif
        </nav>
    </div>
</header>
<main>
    <div class="page-head">
        <h1>Company management</h1>
        <p class="subtitle">Review company profiles, owners, and catalog sizes.</p>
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
        <form class="filters" method="GET" action="{{ route('admin.companies.index') }}">
            <label class="search-field">Search company or owner
                <input type="search" name="search" value="{{ $search }}" placeholder="Company, owner name, or email">
            </label>
            <button class="btn" type="submit">Search</button>
            @if ($search !== '')
                <a class="btn secondary" href="{{ route('admin.companies.index') }}">Clear</a>
            @endif
        </form>
        @if ($companies->isEmpty())
            <div class="empty"><strong>No companies found</strong>Try a different search, or check back when companies have registered.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">ID</th><th scope="col">Company</th><th scope="col">Owner</th><th scope="col">Rating</th><th scope="col">Products</th><th scope="col">Actions</th></tr></thead>
                    <tbody>
                    @foreach ($companies as $company)
                        <tr>
                            <td>{{ $company->getKey() }}</td>
                            <td class="identity"><strong>{{ $company->company_name ?: 'Unnamed company' }}</strong><span>{{ $company->description ?: 'No description' }}</span></td>
                            <td class="identity"><strong>{{ $company->user?->name ?? 'Unknown owner' }}</strong><span>{{ $company->user?->email ?? 'No email' }}</span></td>
                            <td>{{ number_format((float) $company->rating, 1) }}</td>
                            <td>{{ $company->products_count }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.companies.destroy', $company) }}" onsubmit="return confirm('Delete this company? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger compact" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $companies->links() }}</div>
        @endif
    </section>
</main>
</body>
</html>
