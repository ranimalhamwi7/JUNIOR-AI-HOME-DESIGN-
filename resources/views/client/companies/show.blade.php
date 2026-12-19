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
        body { background: var(--bg); color: var(--ink); font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 1.5rem; }
        .header-inner, .container, .footer-inner { max-width: 1020px; margin: 0 auto; }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: var(--ink); }
        .brand-mark { width: 38px; height: 38px; }
        .brand-title { font-family: 'Playfair Display', serif; font-size: 1.15rem; letter-spacing: 0.08em; }
        .brand-sub { font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--muted); }
        .back-link { text-decoration: none; color: var(--accent); font-size: 0.9rem; font-weight: 500; }
        main { flex: 1; padding: 2.5rem 1.5rem; }
        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 2rem; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem; }
        h1 { font-family: 'Playfair Display', serif; font-size: 2.1rem; font-weight: 600; }
        .badge { font-size: 0.85rem; padding: 0.35rem 0.8rem; border-radius: 999px; background: var(--surface-muted); }
        .aliases { color: var(--muted); font-size: 0.9rem; margin-bottom: 1.25rem; }
        .desc { line-height: 1.75; color: var(--ink); margin-bottom: 2rem; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; }
        .gallery img { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border); }
        footer { border-top: 1px solid var(--border); background: var(--surface-muted); padding: 1.4rem 1.5rem; text-align: center; }
        .footer-inner { display: flex; align-items: center; justify-content: center; gap: 0.75rem; font-size: 11px; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; }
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
            <a href="{{ route('client.companies.index') }}" class="back-link">← Back to Companies</a>
        </div>
    </header>

    <main>
        <div class="container">
            <section class="panel">
                <div class="top">
                    <h1>{{ $company->company_name }}</h1>
                    <span class="badge">{{ number_format((float) ($company->rating ?? 0), 1) }} ★</span>
                </div>

                @if ($company->search_aliases)
                    <p class="aliases">Keywords: {{ $company->search_aliases }}</p>
                @endif

                <p class="desc">{{ $company->description ?: 'No description provided yet.' }}</p>

                @php
                    $rawImages = $company->portfolio_images;
                    $decodedImages = is_array($rawImages) ? $rawImages : json_decode($rawImages ?? '[]', true);
                    $images = is_array($decodedImages) ? $decodedImages : (filled($rawImages) ? [$rawImages] : []);
                @endphp

                @if (!empty($images))
                    <div class="gallery">
                        @foreach ($images as $img)
                            @if (is_string($img) && $img !== '')
                                @php
                                    $src = \Illuminate\Support\Str::startsWith($img, ['http://', 'https://', '/'])
                                        ? $img
                                        : asset('storage/' . ltrim($img, '/'));
                                @endphp
                                <img src="{{ $src }}" alt="{{ $company->company_name }} portfolio">
                            @endif
                        @endforeach
                    </div>
                @endif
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
