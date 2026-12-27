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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#F8F5F0; --surface:#FCFAF7; --ink:#2D2A26; --muted:#6B645C; --border:#D8CEC0; --accent:#5A402A; --success:#E6F0E6; --success-ink:#2C5E2E; --error:#F5E2E0; --error-ink:#7A2E26; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:var(--bg); color:var(--ink); font-family:Inter,sans-serif; }
        header { padding:1rem 1.5rem; background:var(--surface); border-bottom:1px solid var(--border); }
        .header-inner, main { width:min(1180px,100%); margin:0 auto; }
        .header-inner { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; }
        .brand { color:var(--ink); text-decoration:none; font:600 1.25rem 'Playfair Display',serif; letter-spacing:.08em; }
        .brand span { font:500 .78rem Inter,sans-serif; color:var(--muted); }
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
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; text-align:start; }
        th,td { padding:.85rem .7rem; border-bottom:1px solid var(--border); vertical-align:middle; }
        th { color:var(--muted); font-size:.75rem; letter-spacing:.06em; text-transform:uppercase; }
        td { font-size:.9rem; }
        .category-name { font-weight:600; overflow-wrap:anywhere; }
        .actions { display:flex; align-items:end; gap:.5rem; flex-wrap:wrap; }
        label { display:grid; gap:.35rem; color:var(--muted); font-size:.78rem; font-weight:600; }
        input { min-width:190px; min-height:38px; padding:.5rem .65rem; border:1px solid var(--border); border-radius:9px; background:#fffdfa; color:var(--ink); font:inherit; }
        input:focus,button:focus-visible,a:focus-visible { outline:2px solid #B28C67; outline-offset:2px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; min-height:38px; padding:.5rem .75rem; border:1px solid var(--border); border-radius:9px; background:var(--accent); color:#fff; font:600 .82rem Inter,sans-serif; cursor:pointer; }
        .btn.danger { background:#7A2E26; border-color:#7A2E26; }
        .empty { padding:2.5rem 1rem; text-align:center; color:var(--muted); }
        .empty strong { display:block; margin-bottom:.35rem; color:var(--ink); font:600 1.2rem 'Playfair Display',serif; }
        @media (max-width:640px) { header { padding:.9rem 1rem; } main { padding:1.4rem 1rem 2rem; } .panel { padding:.9rem; } h1 { font-size:1.7rem; } input { min-width:150px; } }
    </style>
</head>
<body>
<header>
    <div class="header-inner">
        <div class="brand">ARCHORA <span>/ ADMIN</span></div>
        <nav aria-label="Admin navigation">
            <a href="{{ route('admin.users.index') }}">Users</a>
            <a href="{{ route('admin.companies.index') }}">Companies</a>
            <a class="active" aria-current="page" href="{{ route('admin.categories.index') }}">Categories</a>
            @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @endif
        </nav>
    </div>
</header>
<main>
    <div class="page-head">
        <h1>Product categories</h1>
        <p class="subtitle">Rename a category across its products or clear it from the catalog.</p>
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
            <div class="empty"><strong>No categories yet</strong>Categories appear here when products have a category assigned.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">Category</th><th scope="col">Products</th><th scope="col">Rename</th><th scope="col">Clear</th></tr></thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="category-name">{{ $category->category }}</td>
                            <td>{{ number_format($category->products_count) }}</td>
                            <td>
                                <form class="actions" method="POST" action="{{ route('admin.categories.rename') }}">
                                    @csrf
                                    <input type="hidden" name="old_category" value="{{ $category->category }}">
                                    <label>New name
                                        <input type="text" name="new_category" value="{{ $category->category }}" maxlength="255" required aria-label="New name for {{ $category->category }}">
                                    </label>
                                    <button class="btn" type="submit">Rename</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.destroy') }}" onsubmit="return confirm('Clear this category from all matching products?')">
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
