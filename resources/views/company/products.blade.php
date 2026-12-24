<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Products — ARCHORA</title>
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
        .btn-primary, .btn-secondary, .btn-danger {
            text-decoration: none;
            padding: 0.65rem 1.1rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-primary { background: var(--accent); color: #FCFAF7; border-color: var(--accent); }
        .btn-secondary { background: var(--surface); color: var(--ink); }
        .btn-danger { background: var(--bad-bg); color: var(--bad-ink); border-color: #E4C4C0; }
        .btn-primary:hover { filter: brightness(1.08); }
        .btn-secondary:hover { background: var(--surface-muted); }
        .flash {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .flash-ok { background: var(--ok-bg); color: var(--ok-ink); border: 1px solid #C9DEC9; }
        .flash-bad { background: var(--bad-bg); color: var(--bad-ink); border: 1px solid #E4C4C0; }
        .flash-warn { background: var(--warn-bg); color: var(--warn-ink); border: 1px solid #E6D7B4; }
        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, 0.8fr);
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
        .count { color: var(--muted); font-size: 0.82rem; }
        .product-list { display: flex; flex-direction: column; gap: 0.85rem; }
        .product-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1rem;
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr);
            gap: 1rem;
        }
        .product-image {
            width: 76px;
            height: 76px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--surface-muted);
        }
        .image-placeholder {
            width: 76px;
            height: 76px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--surface-muted);
            display: grid;
            place-items: center;
            color: var(--muted);
            font-size: 0.72rem;
            text-align: center;
        }
        .product-content { min-width: 0; display: flex; flex-direction: column; gap: 0.65rem; }
        .product-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .product-title { font-size: 1rem; font-weight: 600; overflow-wrap: anywhere; }
        .product-price { color: var(--accent); font-weight: 600; white-space: nowrap; }
        .product-meta { display: flex; flex-wrap: wrap; gap: 0.4rem; }
        .tag {
            background: var(--surface-muted);
            border-radius: 999px;
            padding: 0.25rem 0.6rem;
            color: var(--muted);
            font-size: 0.75rem;
        }
        .product-description { color: var(--muted); font-size: 0.88rem; line-height: 1.55; white-space: pre-line; }
        .product-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.2rem; }
        details.edit-product { width: 100%; }
        details.edit-product > summary {
            color: var(--accent);
            cursor: pointer;
            font-size: 0.84rem;
            font-weight: 600;
            list-style-position: inside;
            margin: 0.3rem 0 0.75rem;
        }
        .field { display: flex; flex-direction: column; gap: 0.4rem; }
        .field label { font-size: 0.82rem; font-weight: 600; letter-spacing: 0.02em; }
        .field .hint { font-size: 0.78rem; color: var(--muted); }
        .required-mark { color: var(--bad-ink); font-weight: 700; }
        .field-legend { color: var(--muted); font-size: 0.8rem; }
        .field-legend span { color: var(--bad-ink); font-weight: 700; }
        .field input, .field textarea, .field select {
            width: 100%;
            background: var(--bg);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 0.85rem;
            font: inherit;
            font-size: 0.92rem;
        }
        .field textarea { min-height: 100px; resize: vertical; }
        .field input:focus, .field textarea:focus, .field select:focus { outline: 2px solid var(--accent); outline-offset: 1px; }
        .form-fields { display: flex; flex-direction: column; gap: 0.85rem; }
        .form-actions { display: flex; gap: 0.6rem; flex-wrap: wrap; }
        .category-custom[hidden], .image-preview[hidden], .image-error[hidden], .clear-image[hidden] { display: none; }
        .image-control { display: flex; flex-direction: column; gap: 0.6rem; }
        .image-dropzone {
            border: 1px dashed var(--border);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            color: var(--muted);
            background: var(--bg);
        }
        .image-dropzone.is-dragover { border-color: var(--accent); background: var(--surface-muted); }
        .file-input { display: none; }
        .image-preview {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--muted);
            font-size: 0.82rem;
            overflow-wrap: anywhere;
        }
        .image-preview img { width: 64px; height: 64px; object-fit: cover; border-radius: 7px; }
        .image-error { color: var(--bad-ink); font-size: 0.8rem; }
        .empty {
            border: 1px dashed var(--border);
            border-radius: 12px;
            padding: 2rem 1rem;
            text-align: center;
            color: var(--muted);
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
        @media (max-width: 560px) {
            .product-card { grid-template-columns: 1fr; }
            .product-top { flex-direction: column; }
        }
    </style>
</head>
<body>
    @php
        $companyName = $company->company_name ?? 'ARCHORA Partner Company';
        $categoryOptions = $categoryOptions ?? [];
        $otherCategoryValue = '__new_category__';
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
                <a href="{{ route('company.profile') }}" class="nav-pill">Profile</a>
                <a href="{{ route('company.products.index') }}" class="nav-pill is-active" aria-current="page">Products</a>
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
                    <h1 dir="auto">{{ $companyName }} Products</h1>
                    <p>Manage the products and materials in your company catalog.</p>
                </div>
                <a href="{{ route('company.dashboard') }}" class="btn-secondary">Back to Dashboard</a>
            </div>

            @if (session('status'))
                <div class="flash flash-ok" role="status">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="flash flash-bad" role="alert">{{ session('error') }}</div>
            @endif

            @if ($previewMode)
                <div class="flash flash-warn" role="status">
                    Read-only preview. Sign in with a linked company account to add, edit, or delete products.
                </div>
            @endif

            @if ($errors->any())
                <div class="flash flash-bad" role="alert">
                    <strong>Please correct the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (! $company)
                <section class="panel">
                    <div class="panel-head">
                        <h2>No company linked</h2>
                    </div>
                    <p class="product-description">This account does not have a company profile yet.</p>
                </section>
            @else
                <section class="content-grid">
                    <section class="panel" aria-labelledby="product-list-heading">
                        <div class="panel-head">
                            <h2 id="product-list-heading">Product Catalog</h2>
                            <span class="count">{{ $products->count() }} {{ \Illuminate\Support\Str::plural('product', $products->count()) }}</span>
                        </div>

                        @if ($products->isEmpty())
                            <div class="empty">No products yet. Add your first product to start building your catalog.</div>
                        @else
                            <div class="product-list">
                                @foreach ($products as $product)
                                    @php
                                        $imageUrl = trim((string) $product->image_url);
                                        if ($imageUrl !== '' && ! \Illuminate\Support\Str::startsWith($imageUrl, ['http://', 'https://', '/'])) {
                                            $imageUrl = asset('storage/' . ltrim($imageUrl, '/'));
                                        }
                                        $editCategory = old('category', $product->category);
                                        $editOtherSelected = $editCategory === $otherCategoryValue;
                                    @endphp
                                    <article class="product-card">
                                        @if ($imageUrl !== '')
                                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="product-image">
                                        @else
                                            <div class="image-placeholder" aria-hidden="true">No image</div>
                                        @endif
                                        <div class="product-content">
                                            <div class="product-top">
                                                <h3 class="product-title" dir="auto">{{ $product->name ?: 'Unnamed product' }}</h3>
                                                <span class="product-price">
                                                    @if ($product->price !== null)
                                                        {{ number_format((float) $product->price, 2) }}{{ $product->currency ? ' ' . $product->currency : '' }}
                                                    @else
                                                        Price not set
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="product-meta">
                                                @if ($product->category)
                                                    <span class="tag" dir="auto">{{ $product->category }}</span>
                                                @endif
                                                @if ($product->product_code)
                                                    <span class="tag">Code: {{ $product->product_code }}</span>
                                                @endif
                                            </div>
                                            @if ($product->description)
                                                <p class="product-description" dir="auto">{{ $product->description }}</p>
                                            @endif

                                            @unless ($previewMode)
                                                <div class="product-actions">
                                                    <details class="edit-product">
                                                        <summary>Edit product</summary>
                                                        <form method="POST" enctype="multipart/form-data" action="{{ route('company.products.update', $product->product_id) }}" class="form-fields">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="remove_image" value="0" data-remove-image>
                                                            <div class="field">
                                                                <label for="name-{{ $product->product_id }}">Product name <span class="required-mark" aria-hidden="true">*</span></label>
                                                                <input id="name-{{ $product->product_id }}" name="name" type="text" maxlength="255" placeholder="e.g. Oak dining table" value="{{ $product->name }}" required>
                                                            </div>
                                                            <div class="field">
                                                                <label for="price-{{ $product->product_id }}">Price <span class="required-mark" aria-hidden="true">*</span></label>
                                                                <input id="price-{{ $product->product_id }}" name="price" type="number" min="0.01" step="0.01" placeholder="e.g. 249.99" value="{{ $product->price }}" required>
                                                            </div>
                                                            <div class="field">
                                                                <label for="category-{{ $product->product_id }}">Category <span class="required-mark" aria-hidden="true">*</span></label>
                                                                <select id="category-{{ $product->product_id }}" name="category" data-category-select data-custom-target="category-custom-{{ $product->product_id }}" required>
                                                                    <option value="" @selected(! $editCategory)>Select a category</option>
                                                                    @foreach ($categoryOptions as $categoryOption)
                                                                        <option value="{{ $categoryOption }}" @selected($editCategory === $categoryOption)>{{ \Illuminate\Support\Str::headline($categoryOption) }}</option>
                                                                    @endforeach
                                                                    <option value="{{ $otherCategoryValue }}" @selected($editOtherSelected)>Other</option>
                                                                </select>
                                                                <div class="category-custom" id="category-custom-{{ $product->product_id }}" @if(! $editOtherSelected) hidden @endif>
                                                                    <label for="category-custom-input-{{ $product->product_id }}">New category</label>
                                                                    <input id="category-custom-input-{{ $product->product_id }}" name="category_custom" type="text" maxlength="255" value="{{ old('category_custom') }}" placeholder="Enter a category">
                                                                </div>
                                                            </div>
                                                            <div class="field">
                                                                <label for="code-{{ $product->product_id }}">Product code</label>
                                                                <input id="code-{{ $product->product_id }}" name="product_code" type="text" maxlength="255" placeholder="e.g. OAK-DIN-01" value="{{ $product->product_code }}">
                                                            </div>
                                                            <div class="field">
                                                                <label>Product image</label>
                                                                <span class="hint">Drop an image here or choose a file (up to 5 MB).</span>
                                                                <div class="image-control" data-image-control>
                                                                    <div class="image-dropzone" data-dropzone tabindex="0" role="group" aria-label="Product image upload">
                                                                        <button type="button" class="btn-secondary" data-browse>Choose image</button>
                                                                        <input class="file-input" id="image-file-{{ $product->product_id }}" name="image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif" data-image-input>
                                                                    </div>
                                                                    <div class="image-preview" data-image-preview @if($imageUrl === '') hidden @endif>
                                                                        <img data-preview-image src="{{ $imageUrl }}" alt="Current product image">
                                                                        <span data-preview-name>Current product image</span>
                                                                    </div>
                                                                    <button type="button" class="btn-secondary clear-image" data-clear-image @if($imageUrl === '') hidden @endif>Clear / remove image</button>
                                                                    <p class="image-error" data-image-error role="alert" hidden></p>
                                                                </div>
                                                            </div>
                                                            <div class="field">
                                                                <label for="description-{{ $product->product_id }}">Description</label>
                                                                <textarea id="description-{{ $product->product_id }}" name="description" placeholder="e.g. Solid oak finish, matte coating, dimensions...">{{ $product->description }}</textarea>
                                                            </div>
                                                            <div class="form-actions">
                                                                <button type="submit" class="btn-primary">Save Changes</button>
                                                            </div>
                                                        </form>
                                                    </details>
                                                    <form method="POST" action="{{ route('company.products.destroy', $product->product_id) }}" onsubmit="return confirm('Delete this product? This cannot be undone.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            @endunless
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    @unless ($previewMode)
                        @php
                            $addCategory = old('category');
                            $addOtherSelected = $addCategory === $otherCategoryValue;
                        @endphp
                        <form method="POST" enctype="multipart/form-data" action="{{ route('company.products.store') }}" class="panel form-fields">
                            @csrf
                            <input type="hidden" name="remove_image" value="0" data-remove-image>
                            <div class="panel-head">
                                <h2>Add Product</h2>
                            </div>
                            <p class="field-legend"><span aria-hidden="true">*</span> Required fields</p>
                            <div class="field">
                                <label for="new-name">Product name <span class="required-mark" aria-hidden="true">*</span></label>
                                <input id="new-name" name="name" type="text" maxlength="255" placeholder="e.g. Oak dining table" value="{{ old('name') }}" required>
                            </div>
                            <div class="field">
                                <label for="new-price">Price <span class="required-mark" aria-hidden="true">*</span></label>
                                <input id="new-price" name="price" type="number" min="0.01" step="0.01" placeholder="e.g. 249.99" value="{{ old('price') }}" required>
                            </div>
                            <div class="field">
                                <label for="new-category">Category <span class="required-mark" aria-hidden="true">*</span></label>
                                <select id="new-category" name="category" data-category-select data-custom-target="new-category-custom" required>
                                    <option value="" @selected(! $addCategory)>Select a category</option>
                                    @foreach ($categoryOptions as $categoryOption)
                                        <option value="{{ $categoryOption }}" @selected($addCategory === $categoryOption)>{{ \Illuminate\Support\Str::headline($categoryOption) }}</option>
                                    @endforeach
                                    <option value="{{ $otherCategoryValue }}" @selected($addOtherSelected)>Other</option>
                                </select>
                                <div class="category-custom" id="new-category-custom" @if(! $addOtherSelected) hidden @endif>
                                    <label for="new-category-custom-input">New category</label>
                                    <input id="new-category-custom-input" name="category_custom" type="text" maxlength="255" value="{{ old('category_custom') }}" placeholder="Enter a category">
                                </div>
                            </div>
                            <div class="field">
                                <label for="new-code">Product code</label>
                                <input id="new-code" name="product_code" type="text" maxlength="255" placeholder="e.g. OAK-DIN-01" value="{{ old('product_code') }}">
                            </div>
                            <div class="field">
                                <label>Product image</label>
                                <span class="hint">Drop an image here or choose a file (up to 5 MB).</span>
                                <div class="image-control" data-image-control>
                                    <div class="image-dropzone" data-dropzone tabindex="0" role="group" aria-label="Product image upload">
                                        <button type="button" class="btn-secondary" data-browse>Choose image</button>
                                        <input class="file-input" id="new-image-file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif" data-image-input>
                                    </div>
                                    <div class="image-preview" data-image-preview hidden>
                                        <img data-preview-image alt="Product image preview">
                                        <span data-preview-name></span>
                                    </div>
                                    <button type="button" class="btn-secondary clear-image" data-clear-image hidden>Clear / remove image</button>
                                    <p class="image-error" data-image-error role="alert" hidden></p>
                                </div>
                            </div>
                            <div class="field">
                                <label for="new-description">Description</label>
                                <textarea id="new-description" name="description" placeholder="e.g. Solid oak finish, matte coating, dimensions...">{{ old('description') }}</textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn-primary">Add Product</button>
                            </div>
                        </form>
                    @endunless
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
        document.querySelectorAll('[data-category-select]').forEach((select) => {
            const customInput = document.getElementById(select.dataset.customTarget);
            const updateCustomInput = () => {
                if (customInput) {
                    const isCustomCategory = select.value === '__new_category__';
                    customInput.hidden = !isCustomCategory;
                    customInput.querySelector('input').required = isCustomCategory;
                }
            };

            select.addEventListener('change', updateCustomInput);
            updateCustomInput();
        });

        document.querySelectorAll('[data-image-control]').forEach((control) => {
            const dropzone = control.querySelector('[data-dropzone]');
            const fileInput = control.querySelector('[data-image-input]');
            const preview = control.querySelector('[data-image-preview]');
            const clearButton = control.querySelector('[data-clear-image]');
            const errorMessage = control.querySelector('[data-image-error]');
            const removeImageInput = control.closest('form').querySelector('[data-remove-image]');
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            let previewObjectUrl = null;

            const clearError = () => {
                errorMessage.textContent = '';
                errorMessage.hidden = true;
            };

            const showError = (message) => {
                errorMessage.textContent = message;
                errorMessage.hidden = false;
            };

            const displayFile = (file) => {
                clearError();
                if (!file) {
                    return;
                }
                if (!allowedTypes.includes(file.type)) {
                    fileInput.value = '';
                    showError('Choose a JPEG, PNG, WebP, or GIF image.');
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    fileInput.value = '';
                    showError('The image must be 5 MB or smaller.');
                    return;
                }

                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                }
                previewObjectUrl = URL.createObjectURL(file);
                let image = preview.querySelector('img');
                if (!image) {
                    image = document.createElement('img');
                    image.alt = 'Selected product image preview';
                    preview.prepend(image);
                }
                image.src = previewObjectUrl;
                preview.querySelector('[data-preview-name]').textContent = file.name;
                preview.hidden = false;
                clearButton.hidden = false;
                removeImageInput.value = '0';
            };

            fileInput.addEventListener('change', () => displayFile(fileInput.files[0]));
            control.querySelector('[data-browse]').addEventListener('click', () => fileInput.click());
            dropzone.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    fileInput.click();
                }
            });
            dropzone.addEventListener('dragover', (event) => {
                event.preventDefault();
                dropzone.classList.add('is-dragover');
            });
            dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
            dropzone.addEventListener('drop', (event) => {
                event.preventDefault();
                dropzone.classList.remove('is-dragover');
                const file = event.dataTransfer.files[0];
                if (!file) {
                    return;
                }
                const transfer = new DataTransfer();
                transfer.items.add(file);
                fileInput.files = transfer.files;
                displayFile(file);
            });
            clearButton.addEventListener('click', () => {
                fileInput.value = '';
                removeImageInput.value = '1';
                preview.hidden = true;
                preview.querySelector('img')?.removeAttribute('src');
                clearButton.hidden = true;
                clearError();
                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                    previewObjectUrl = null;
                }
            });
        });
    </script>
</body>
</html>
