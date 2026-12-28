<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $company->company_name }} — ARCHORA</title>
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
            max-width: 1040px;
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
        .back-link {
            text-decoration: none;
            color: var(--accent);
            font-size: 0.9rem;
            font-weight: 500;
            border: 1px solid var(--border);
            background: var(--bg);
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
        }
        main { flex: 1; padding: 2.5rem 1.5rem; }
        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            flex-wrap: wrap;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .title-block { display: flex; flex-direction: column; gap: 0.35rem; }
        h1 { font-family: 'Playfair Display', serif; font-size: 2.15rem; font-weight: 600; line-height: 1.2; }
        .badge {
            font-size: 0.85rem;
            font-weight: 500;
            padding: 0.4rem 0.85rem;
            border-radius: 999px;
            background: var(--surface-muted);
            color: var(--ink);
            white-space: nowrap;
        }
        .section-title {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.65rem;
        }
        .desc {
            font-size: 0.98rem;
            line-height: 1.8;
            color: var(--ink);
            white-space: pre-line;
        }
        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .tag {
            font-size: 0.82rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--ink);
        }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.85rem;
        }
        .meta-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.85rem 1rem;
        }
        .meta-label { font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--muted); margin-bottom: 0.25rem; }
        .meta-value { font-size: 0.92rem; color: var(--ink); word-break: break-word; }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
        }
        .gallery img {
            width: 100%;
            height: 185px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--surface-muted);
            display: block;
        }
        .empty-gallery {
            border: 1px dashed var(--border);
            border-radius: 12px;
            padding: 1.75rem 1rem;
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            background: var(--bg);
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
        @media (max-width: 640px) {
            .panel { padding: 1.25rem; }
            h1 { font-size: 1.65rem; }
        }
    </style>
</head>
<body>
    @php
        $ratingValue = (float) ($company->rating ?? 0);

        $rawAliases = trim((string) ($company->search_aliases ?? ''));
        $aliasTags = $rawAliases !== ''
            ? array_values(array_filter(array_map('trim', preg_split('/[,،\-]+/u', $rawAliases))))
            : [];

        $rawImages = $company->portfolio_images;
        $decodedImages = is_array($rawImages) ? $rawImages : json_decode($rawImages ?? '[]', true);
        $images = is_array($decodedImages)
            ? array_values(array_filter($decodedImages, fn ($img) => is_string($img) && trim($img) !== ''))
            : (is_string($rawImages) && trim($rawImages) !== '' ? [trim($rawImages)] : []);

        $companyUser = method_exists($company, 'user') && $company->user_id
            ? ($company->relationLoaded('user') ? $company->user : null)
            : null;
    @endphp

    <header>
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="ARCHORA Home">
                <x-logo class="brand-mark" aria-hidden="true" />
                <div>
                    <div class="brand-title">ARCHORA</div>
                    <div class="brand-sub">Architectural Intelligence</div>
                </div>
            </a>
            <a href="{{ route('client.companies.index') }}" class="back-link">← Back to Companies</a>
        </div>
    </header>

    <main>
        <div class="container">
            <section class="panel">
                <div class="top">
                    <div class="title-block">
                        <h1 dir="auto">{{ $company->company_name }}</h1>
                    </div>
                    <span class="badge">
                        @if ($ratingValue > 0)
                            {{ number_format($ratingValue, 1) }} ★
                        @else
                            Not rated yet
                        @endif
                    </span>
                </div>

                <div>
                    <h2 class="section-title">About the Company</h2>
                    <p class="desc" dir="auto">{{ $company->description ?: 'No description provided yet.' }}</p>
                </div>

                @if (!empty($aliasTags))
                    <div>
                        <h2 class="section-title">Specialties &amp; Keywords</h2>
                        <div class="tags">
                            @foreach ($aliasTags as $tag)
                                <span class="tag" dir="auto">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h2 class="section-title">Company Information</h2>
                    <div class="meta-grid">
                        <div class="meta-card">
                            <div class="meta-label">Rating</div>
                            <div class="meta-value">
                                {{ $ratingValue > 0 ? number_format($ratingValue, 1) . ' / 5.0' : 'Not rated yet' }}
                            </div>
                        </div>
                        @if ($company->updated_at)
                            <div class="meta-card">
                                <div class="meta-label">Last Updated</div>
                                <div class="meta-value">{{ $company->updated_at->format('M d, Y') }}</div>
                            </div>
                        @endif
                        @if ($companyUser && $companyUser->email)
                            <div class="meta-card">
                                <div class="meta-label">Email</div>
                                <div class="meta-value">{{ $companyUser->email }}</div>
                            </div>
                        @endif
                        @if ($companyUser && $companyUser->phone)
                            <div class="meta-card">
                                <div class="meta-label">Phone</div>
                                <div class="meta-value">{{ $companyUser->phone }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h2 class="section-title">Portfolio Gallery</h2>
                    @if (!empty($images))
                        <div class="gallery">
                            @foreach ($images as $img)
                                @php
                                    $src = \Illuminate\Support\Str::startsWith($img, ['http://', 'https://', '/'])
                                        ? $img
                                        : asset('storage/' . ltrim($img, '/'));
                                @endphp
                                <img
                                    src="{{ $src }}"
                                    alt="{{ $company->company_name }} portfolio"
                                    onerror="this.style.display='none'"
                                >
                            @endforeach
                        </div>
                    @else
                        <div class="empty-gallery">No portfolio images uploaded yet.</div>
                    @endif
                </div>
            </section>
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
