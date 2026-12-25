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
        .portfolio-dropzone {
            border: 1px dashed var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            background: var(--bg);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            text-align: center;
            color: var(--muted);
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease;
        }
        .portfolio-dropzone:focus,
        .portfolio-dropzone.is-dragging {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
            border-color: var(--accent);
            background: var(--surface-muted);
        }
        .portfolio-file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .portfolio-grid { margin-top: 0.75rem; }
        .portfolio-card {
            min-width: 0;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.45rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .portfolio-card img {
            display: block;
            width: 100%;
            height: 84px;
            object-fit: cover;
            border-radius: 7px;
            background: var(--surface-muted);
        }
        .portfolio-file-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 0.72rem;
            color: var(--muted);
        }
        .portfolio-remove-button {
            align-self: flex-start;
            border: 0;
            background: transparent;
            color: var(--bad-ink);
            font: inherit;
            font-size: 0.75rem;
            text-decoration: underline;
            cursor: pointer;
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

        $storedPortfolio = $company->portfolio_images ?? '';
        $decodedPortfolio = is_array($storedPortfolio)
            ? $storedPortfolio
            : json_decode((string) $storedPortfolio, true);

        if (is_array($decodedPortfolio)) {
            $portfolioItems = array_values(array_filter(array_map(
                fn ($item) => is_string($item) ? trim($item) : '',
                $decodedPortfolio
            )));
        } else {
            $portfolioSource = trim((string) $storedPortfolio);
            $portfolioItems = $portfolioSource === ''
                ? []
                : array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/u', $portfolioSource) ?: [])));
        }

        $oldRemovedPortfolioIndexes = old('removed_portfolio_images', []);
        $removedPortfolioIndexes = is_array($oldRemovedPortfolioIndexes)
            ? array_values(array_unique(array_map('intval', $oldRemovedPortfolioIndexes)))
            : [];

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
                    <form class="panel" method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data" novalidate>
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
                            <label for="portfolio-files">Portfolio images</label>
                            <div
                                class="portfolio-dropzone"
                                id="portfolio-dropzone"
                                role="button"
                                tabindex="0"
                                aria-label="Choose or drop multiple portfolio images"
                            >
                                <span class="hint">Drop or click to choose JPEG, PNG, WebP, or GIF images · 5 MB max each</span>
                                <input
                                    class="portfolio-file-input"
                                    id="portfolio-files"
                                    name="portfolio_files[]"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,image/gif"
                                    multiple
                                    @disabled($previewMode)
                                >
                            </div>

                            @foreach ($errors->getMessages() as $fieldName => $messages)
                                @if ($fieldName === 'portfolio_files' || \Illuminate\Support\Str::startsWith($fieldName, 'portfolio_files.') || $fieldName === 'removed_portfolio_images' || \Illuminate\Support\Str::startsWith($fieldName, 'removed_portfolio_images.'))
                                    @foreach ($messages as $message)
                                        <span class="field-error">{{ $message }}</span>
                                    @endforeach
                                @endif
                            @endforeach

                            @if ($portfolioItems !== [])
                                <div class="preview-grid portfolio-grid" aria-label="Saved portfolio images">
                                    @foreach ($portfolioItems as $index => $image)
                                        @unless (in_array($index, $removedPortfolioIndexes, true))
                                            <div class="portfolio-card">
                                                <img src="{{ $resolveImage($image) }}" alt="Saved portfolio image">
                                                <span class="portfolio-file-name" title="{{ $image }}">{{ basename($image) }}</span>
                                                <button
                                                    class="portfolio-remove-button"
                                                    type="button"
                                                    data-remove-saved-portfolio="{{ $index }}"
                                                    @disabled($previewMode)
                                                >Remove</button>
                                            </div>
                                        @endunless
                                    @endforeach
                                </div>
                            @else
                                <span class="hint">No portfolio images have been added yet.</span>
                            @endif

                            <div id="removed-portfolio-inputs">
                                @foreach ($removedPortfolioIndexes as $removedIndex)
                                    <input type="hidden" name="removed_portfolio_images[]" value="{{ $removedIndex }}">
                                @endforeach
                            </div>
                            <div class="preview-grid portfolio-grid" id="selected-portfolio-preview" aria-live="polite"></div>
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
    <script>
        (() => {
            const dropzone = document.getElementById('portfolio-dropzone');
            const fileInput = document.getElementById('portfolio-files');
            const previewGrid = document.getElementById('selected-portfolio-preview');
            const removedPortfolioInputs = document.getElementById('removed-portfolio-inputs');

            if (!dropzone || !fileInput || !previewGrid || !removedPortfolioInputs || fileInput.disabled) {
                return;
            }

            let selectedFiles = [];
            let previewUrls = [];

            const syncFileInput = () => {
                const transfer = new DataTransfer();
                selectedFiles.forEach((file) => transfer.items.add(file));
                fileInput.files = transfer.files;
            };

            const renderPreviews = () => {
                previewUrls.forEach((url) => URL.revokeObjectURL(url));
                previewUrls = [];
                previewGrid.replaceChildren();

                selectedFiles.forEach((file, index) => {
                    const card = document.createElement('div');
                    card.className = 'portfolio-card';

                    const image = document.createElement('img');
                    const url = URL.createObjectURL(file);
                    previewUrls.push(url);
                    image.src = url;
                    image.alt = 'Selected portfolio image preview';

                    const fileName = document.createElement('span');
                    fileName.className = 'portfolio-file-name';
                    fileName.textContent = file.name;
                    fileName.title = file.name;

                    const removeButton = document.createElement('button');
                    removeButton.className = 'portfolio-remove-button';
                    removeButton.type = 'button';
                    removeButton.textContent = 'Remove';
                    removeButton.addEventListener('click', () => {
                        selectedFiles.splice(index, 1);
                        syncFileInput();
                        renderPreviews();
                    });

                    card.append(image, fileName, removeButton);
                    previewGrid.append(card);
                });
            };

            const addFiles = (files) => {
                Array.from(files).forEach((file) => {
                    if (!file.type || file.type.startsWith('image/')) {
                        selectedFiles.push(file);
                    }
                });
                syncFileInput();
                renderPreviews();
            };

            document.querySelectorAll('[data-remove-saved-portfolio]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'removed_portfolio_images[]';
                    input.value = button.dataset.removeSavedPortfolio;
                    removedPortfolioInputs.append(input);
                    button.closest('.portfolio-card').remove();
                });
            });
            dropzone.addEventListener('click', (event) => {
                if (event.target !== fileInput) {
                    fileInput.click();
                }
            });
            dropzone.addEventListener('keydown', (event) => {
                if (event.target === dropzone && (event.key === 'Enter' || event.key === ' ')) {
                    event.preventDefault();
                    fileInput.click();
                }
            });
            fileInput.addEventListener('change', () => addFiles(fileInput.files));

            ['dragenter', 'dragover'].forEach((eventName) => {
                dropzone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropzone.classList.add('is-dragging');
                });
            });
            ['dragleave', 'drop'].forEach((eventName) => {
                dropzone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropzone.classList.remove('is-dragging');
                });
            });
            dropzone.addEventListener('drop', (event) => addFiles(event.dataTransfer.files));
        })();
    </script>
</body>
</html>
