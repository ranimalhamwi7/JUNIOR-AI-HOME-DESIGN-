<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile — ARCHORA</title>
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
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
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
            cursor: pointer;
            font-family: inherit;
        }
        .btn-primary { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        .btn-secondary { background: var(--surface); color: var(--ink); }
        .btn-primary:hover { filter: brightness(1.08); }
        .btn-secondary:hover { background: var(--surface-muted); }
        .btn-primary:disabled {
            cursor: not-allowed;
            filter: none;
            opacity: 0.6;
        }
        .content-grid {
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 1.25rem;
            align-items: start;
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
        .flash {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .flash-ok { background: var(--ok-bg); color: var(--ok-ink); border: 1px solid #C9DEC9; }
        .flash-bad { background: var(--bad-bg); color: var(--bad-ink); border: 1px solid #E4C4C0; }
        .flash-warn { background: var(--warn-bg); color: var(--warn-ink); border: 1px solid #E6D7B4; }
        .field { display: flex; flex-direction: column; gap: 0.4rem; }
        .field label { font-size: 0.82rem; font-weight: 600; letter-spacing: 0.02em; }
        .field .hint { font-size: 0.78rem; color: var(--muted); }
        .field input,
        .field textarea {
            width: 100%;
            background: var(--bg);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 0.85rem;
            font: inherit;
            font-size: 0.92rem;
        }
        .field textarea { min-height: 140px; resize: vertical; }
        .field input:focus,
        .field textarea:focus {
            outline: 2px solid var(--accent);
            outline-offset: 1px;
        }
        .field-error { font-size: 0.8rem; color: var(--bad-ink); }
        .form-actions { display: flex; gap: 0.6rem; flex-wrap: wrap; }
        .info-list { display: flex; flex-direction: column; gap: 0.85rem; }
        .info-row {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.85rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .info-label { font-size: 0.75rem; letter-spacing: 0.08em; text-transform: uppercase; color: var(--muted); }
        .info-value { font-size: 0.95rem; font-weight: 600; }
        .rating-value { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 600; }
        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(96px, 1fr));
            gap: 0.6rem;
        }
        .preview-grid img {
            width: 100%;
            height: 84px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--surface-muted);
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
        @media (max-width: 900px) {
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    @php
        $companyName = $company->company_name ?? 'ARCHORA Partner Company';
        $owner = $company?->user;
        $ratingValue = number_format((float) ($company->rating ?? 0), 1);

        $rawPortfolio = old('portfolio_images');
        if ($rawPortfolio === null) {
            $storedPortfolio = $company->portfolio_images ?? '';
            $decodedPortfolio = is_array($storedPortfolio)
                ? $storedPortfolio
                : json_decode((string) $storedPortfolio, true);

            if (is_array($decodedPortfolio)) {
                $rawPortfolio = implode("\n", array_values(array_filter($decodedPortfolio, 'is_string')));
            } else {
                $rawPortfolio = (string) $storedPortfolio;
            }
        }

        $previewSource = trim((string) $rawPortfolio);
        $previewDecoded = json_decode($previewSource, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($previewDecoded)) {
            $previewItems = array_values(array_filter($previewDecoded, 'is_string'));
        } else {
            $previewItems = $previewSource === ''
                ? []
                : array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/u', $previewSource) ?: [])));
        }

        $resolveImage = function (string $path): string {
            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '/'])) {
                return $path;
            }

            return asset('storage/' . ltrim($path, '/'));
        };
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
                <a href="{{ route('company.profile') }}" class="nav-pill is-active" aria-current="page">Profile</a>
                <a href="{{ url('/company/products') }}" class="nav-pill">Products</a>
                <a href="{{ route('company.projects') }}" class="nav-pill">Published Projects</a>
                <a href="{{ url('/company/offers') }}" class="nav-pill">Offers</a>
                <a href="{{ url('/company/chat') }}" class="nav-pill">Chat</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="page-head">
                <div>
                    <h1>Company Profile</h1>
                    <p>Update the public name, description, and portfolio shown on ARCHORA.</p>
                </div>
                <div class="head-actions">
                    <a href="{{ route('company.dashboard') }}" class="btn-secondary">Back to Dashboard</a>
                </div>
            </div>

            @if (session('status'))
                <div class="flash flash-ok" role="status">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="flash flash-bad" role="alert">{{ session('error') }}</div>
            @endif

            @if ($previewMode)
                <div class="flash flash-warn" role="status">
                    Read-only preview. Sign in with a linked company account to edit this profile.
                </div>
            @endif

            @if (! $company)
                <section class="panel">
                    <div class="panel-head">
                        <h2>No company linked</h2>
                    </div>
                    <p class="hint" style="color: var(--muted); font-size: 0.92rem;">
                        This account does not have a company profile yet.
                    </p>
                </section>
            @else
                <section class="content-grid">
                    <form class="panel" method="POST" action="{{ route('company.profile.update') }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="panel-head">
                            <h2 dir="auto">{{ $companyName }}</h2>
                        </div>

                        <div class="field">
                            <label for="company_name">Company name</label>
                            <input
                                id="company_name"
                                name="company_name"
                                type="text"
                                maxlength="255"
                                value="{{ old('company_name', $company->company_name) }}"
                                @disabled($previewMode)
                                required
                            >
                            @error('company_name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" dir="auto" @disabled($previewMode)>{{ old('description', $company->description) }}</textarea>
                            @error('description')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="portfolio_images">Portfolio images</label>
                            <textarea id="portfolio_images" name="portfolio_images" dir="ltr" placeholder="https://example.com/project-1.jpg" @disabled($previewMode)>{{ $rawPortfolio }}</textarea>
                            <span class="hint">Add one image link or path per line to showcase your previous work.</span>
                            @error('portfolio_images')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                            @if ($previewItems !== [])
                                <div class="preview-grid" aria-label="Portfolio preview">
                                    @foreach ($previewItems as $image)
                                        <img src="{{ $resolveImage($image) }}" alt="">
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary" @disabled($previewMode)>Save Profile</button>
                            <a href="{{ route('company.dashboard') }}" class="btn-secondary">Cancel</a>
                        </div>
                    </form>

                    <aside class="panel" aria-label="Company details">
                        <div class="panel-head">
                            <h2>Account</h2>
                        </div>
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-label">Rating</span>
                                <span class="info-value rating-value">{{ $ratingValue }} ★</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Owner</span>
                                <span class="info-value" dir="auto">{{ $owner->name ?? 'Not linked' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Email</span>
                                <span class="info-value">{{ $owner->email ?? 'Not provided' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Phone</span>
                                <span class="info-value">{{ $owner->phone ?? 'Not provided' }}</span>
                            </div>
                        </div>
                    </aside>
                </section>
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
