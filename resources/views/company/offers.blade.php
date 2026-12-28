<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Offers — ARCHORA</title>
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
        header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 1.5rem; }
        .header-inner, .container, .footer-inner { max-width: 1180px; margin: 0 auto; }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: var(--ink); }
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
        }
        .nav-pill:hover { background: var(--surface-muted); }
        .nav-pill.is-active { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        main { flex: 1; padding: 2.25rem 1.5rem; }
        .page-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .page-head h1, .empty-state h1 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 600; margin-bottom: 0.35rem; }
        .page-head p, .muted { color: var(--muted); font-size: 0.9rem; }
        .button {
            appearance: none;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.62rem 0.95rem;
            font: 500 0.88rem 'Inter', sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .button-primary { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        .button-secondary { background: var(--surface); color: var(--ink); }
        .button-danger { background: var(--bad-bg); color: var(--bad-ink); border-color: #E4C4C0; }
        .button:disabled { opacity: 0.55; cursor: not-allowed; }
        .flash, .preview-banner { border-radius: 10px; padding: 0.85rem 1rem; margin-bottom: 1rem; font-size: 0.9rem; }
        .flash-ok { background: var(--ok-bg); color: var(--ok-ink); border: 1px solid #C9DEC9; }
        .flash-error { background: var(--bad-bg); color: var(--bad-ink); border: 1px solid #E4C4C0; }
        .preview-banner { background: var(--warn-bg); color: var(--warn-ink); border: 1px solid #E6D7B4; }
        .panel, .empty-state {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.35rem;
            margin-bottom: 1.25rem;
        }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; padding-bottom: 0.75rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border); }
        .panel-head h2 { font: 600 1.25rem 'Playfair Display', serif; }
        .field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
        .field { display: flex; flex-direction: column; gap: 0.4rem; }
        .field-wide { grid-column: 1 / -1; }
        .field label { font-size: 0.82rem; font-weight: 600; }
        .field input, .field select, .field textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 0.7rem 0.8rem;
            background: var(--bg);
            color: var(--ink);
            font: 0.92rem 'Inter', sans-serif;
        }
        .field textarea { min-height: 90px; resize: vertical; }
        .field-error, .error-list { color: var(--bad-ink); font-size: 0.8rem; }
        .error-list { margin: 0 0 1rem 1.2rem; }
        .form-actions, .offer-actions { display: flex; gap: 0.55rem; flex-wrap: wrap; margin-top: 1rem; }
        .offer-list { display: flex; flex-direction: column; gap: 0.9rem; }
        .offer-card { background: var(--bg); border: 1px solid var(--border); border-radius: 11px; padding: 1rem; }
        .offer-card:target { outline: 2px solid var(--accent); outline-offset: 2px; scroll-margin-top: 1rem; }
        .offer-heading { display: flex; justify-content: space-between; align-items: flex-start; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 0.75rem; }
        .offer-title { font-size: 1rem; font-weight: 600; }
        .offer-meta { margin-top: 0.28rem; color: var(--muted); font-size: 0.82rem; }
        .offer-details { white-space: pre-wrap; overflow-wrap: anywhere; color: var(--muted); margin: 0.7rem 0; font-size: 0.9rem; }
        .status { border-radius: 999px; padding: 0.3rem 0.7rem; font-size: 0.76rem; font-weight: 600; text-transform: capitalize; }
        .status-pending { color: var(--warn-ink); background: var(--warn-bg); }
        .status-accepted { color: var(--ok-ink); background: var(--ok-bg); }
        .status-rejected { color: var(--bad-ink); background: var(--bad-bg); }
        .status-unknown { color: var(--muted); background: var(--surface-muted); }
        .edit-form { border-top: 1px solid var(--border); padding-top: 0.9rem; margin-top: 0.9rem; }
        .edit-grid { display: grid; grid-template-columns: minmax(130px, 0.35fr) minmax(0, 1fr); gap: 0.8rem; }
        .empty-state { max-width: 680px; }
        .empty-state h1 { font-size: 1.6rem; }
        .empty-state p { color: var(--muted); line-height: 1.6; margin-top: 0.5rem; }
        footer { border-top: 1px solid var(--border); background: var(--surface-muted); padding: 1.4rem 1.5rem; text-align: center; }
        .footer-inner { display: flex; align-items: center; justify-content: center; gap: 0.75rem; flex-wrap: wrap; font-size: 11px; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; }
        @media (max-width: 720px) {
            .field-grid, .edit-grid { grid-template-columns: 1fr; }
            .field-wide { grid-column: auto; }
        }
    </style>
</head>
<body>
    @php
        $offers = collect($offers ?? []);
        $publishedRequests = collect($publishedRequests ?? []);
        $previewMode = $previewMode ?? false;
        $showCreateForm = $showCreateForm ?? false;
        $selectedProposalId = is_scalar($selectedProposalId ?? null) ? (string) $selectedProposalId : '';
        $oldProposalId = old('proposal_id', $selectedProposalId);
        $oldProposalId = is_scalar($oldProposalId) ? (string) $oldProposalId : '';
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
                <a href="{{ url('/company/dashboard') }}" class="nav-pill">Dashboard</a>
                <a href="{{ url('/company/profile') }}" class="nav-pill">Profile</a>
                <a href="{{ url('/company/products') }}" class="nav-pill">Products</a>
                <a href="{{ route('company.projects') }}" class="nav-pill">Published Projects</a>
                <a href="{{ route('company.offers.index') }}" class="nav-pill is-active" aria-current="page">Offers</a>
                <a href="{{ url('/company/chat') }}" class="nav-pill">Chat</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            @if ($previewMode)
                <div class="preview-banner" role="status">
                    Read-only preview. Company offers are private; sign in with a linked company account to manage offers.
                </div>
            @endif

            @if (session('status'))
                <div class="flash flash-ok" role="status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="flash flash-error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <ul class="error-list" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($previewMode)
                <section class="empty-state" role="status">
                    <h1>Offers are private</h1>
                    <p>This preview does not display another company's offer data or allow offer changes.</p>
                </section>
            @elseif (! $company)
                <section class="empty-state" role="status">
                    <h1>No company linked</h1>
                    <p>This account does not have a company profile linked to it. Offer data and actions are unavailable.</p>
                </section>
            @else
                <div class="page-head">
                    <div>
                        <h1>Company Offers</h1>
                        <p>Create offers for published client requests and manage your pending submissions.</p>
                    </div>
                    <a href="{{ route('company.offers.create') }}" class="button button-primary">Create Offer</a>
                </div>

                @if ($showCreateForm)
                    <section class="panel" aria-labelledby="create-offer-heading">
                        <div class="panel-head">
                            <h2 id="create-offer-heading">Submit an Offer</h2>
                            <a href="{{ route('company.offers.index') }}" class="button button-secondary">Cancel</a>
                        </div>
                        @if ($publishedRequests->isEmpty())
                            <p class="muted">There are no published requests available for a new offer.</p>
                        @else
                            <form method="POST" action="{{ route('company.offers.store') }}">
                                @csrf
                                <div class="field-grid">
                                    <div class="field field-wide">
                                        <label for="proposal_id">Published request *</label>
                                        <select id="proposal_id" name="proposal_id" required>
                                            <option value="">Choose a client request</option>
                                            @foreach ($publishedRequests as $publishedRequest)
                                                @php
                                                    $requestLabel = $publishedRequest->title
                                                        ?: ($publishedRequest->project_goal ?: 'Client request');
                                                @endphp
                                                <option value="{{ $publishedRequest->proposal_id }}"
                                                    @selected($oldProposalId === (string) $publishedRequest->proposal_id)>
                                                    {{ $requestLabel }} · Project #{{ $publishedRequest->project_id ?? $publishedRequest->proposal_id }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('proposal_id')<span class="field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="field">
                                        <label for="price">Offer price *</label>
                                        <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price') }}" required>
                                        @error('price')<span class="field-error">{{ $message }}</span>@enderror
                                    </div>
                                    <div class="field field-wide">
                                        <label for="details">Offer details</label>
                                        <textarea id="details" name="details" placeholder="Describe the proposed work, materials, or terms.">{{ old('details') }}</textarea>
                                        @error('details')<span class="field-error">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" class="button button-primary">Submit Offer</button>
                                </div>
                            </form>
                        @endif
                    </section>
                @endif

                <section class="panel" aria-labelledby="offers-heading">
                    <div class="panel-head">
                        <h2 id="offers-heading">Your Offers</h2>
                        <span class="muted">{{ $offers->count() }} total</span>
                    </div>
                    <div class="offer-list">
                        @forelse ($offers as $offer)
                            @php
                                $status = strtolower((string) ($offer->status ?? ''));
                                $statusClass = in_array($status, ['pending', 'accepted', 'rejected'], true)
                                    ? $status
                                    : 'unknown';
                                $offerTitle = $offer->request_title
                                    ?: ($offer->project_goal ?: 'Client request');
                            @endphp
                            <article class="offer-card" id="offer-{{ $offer->offer_id }}">
                                <div class="offer-heading">
                                    <div>
                                        <div class="offer-title">{{ $offerTitle }}</div>
                                        <div class="offer-meta">
                                            Project #{{ $offer->project_id }} · Submitted {{ $offer->submission_date ?: 'date unavailable' }} · Price {{ $offer->price }}
                                        </div>
                                    </div>
                                    <span class="status status-{{ $statusClass }}">{{ $status ?: 'Unknown' }}</span>
                                </div>
                                @if ($offer->details)
                                    <p class="offer-details">{{ $offer->details }}</p>
                                @endif

                                @if ($status === 'pending')
                                    <form method="POST" action="{{ route('company.offers.update', ['offerId' => $offer->offer_id]) }}" class="edit-form">
                                        @csrf
                                        @method('PUT')
                                        <div class="edit-grid">
                                            <div class="field">
                                                <label for="price-{{ $offer->offer_id }}">Offer price</label>
                                                <input id="price-{{ $offer->offer_id }}" name="price" type="number" min="0" step="0.01" value="{{ $offer->price }}" required>
                                            </div>
                                            <div class="field">
                                                <label for="details-{{ $offer->offer_id }}">Offer details</label>
                                                <textarea id="details-{{ $offer->offer_id }}" name="details">{{ $offer->details }}</textarea>
                                            </div>
                                        </div>
                                        <div class="offer-actions">
                                            <button type="submit" class="button button-secondary">Save Changes</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('company.offers.destroy', ['offerId' => $offer->offer_id]) }}" class="offer-actions" onsubmit="return confirm('Withdraw this pending offer?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger">Withdraw Offer</button>
                                    </form>
                                @endif
                            </article>
                        @empty
                            <p class="muted">Your company has not submitted any offers yet.</p>
                        @endforelse
                    </div>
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
