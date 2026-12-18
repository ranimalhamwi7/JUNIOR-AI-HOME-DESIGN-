<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title data-i18n="page_title">Cost Estimation | ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    @vite(['resources/css/cost-estimation-demo.css', 'resources/js/cost-estimation-demo.js'])
</head>

<body>

    <!-- Navigation -->
    <header class="archora-header">
        <div class="header-container">
            <a href="/" class="brand-link" aria-label="ARCHORA Home">
                <x-logo
                    class="brand-monogram"
                    style="width: 40px; height: 40px; border: 0; background: transparent;"
                />
                <span>
                    <span class="brand-title">ARCHORA</span>
                    <span class="brand-subtitle">Architectural Intelligence</span>
                </span>
            </a>

            <div class="header-right-cluster" style="flex-wrap: wrap; justify-content: flex-end;">
                <nav aria-label="Client Navigation" style="display: flex; align-items: center; gap: 0.55rem; flex-wrap: wrap; justify-content: flex-end;">
                    <a href="{{ url('/client/dashboard') }}" class="utility-btn">Dashboard</a>
                    <a href="{{ url('/my-projects') }}" class="utility-btn">My Projects</a>
                    <a href="{{ url('/create-project') }}" class="utility-btn">Create Project</a>
                </nav>

                {{--
                <div id="langSwitchGroup" class="utility-btn lang-switch" role="group" aria-label="Language Switch">
                    <button type="button" id="langSwitchEn" class="lang-option is-active" data-lang="en"
                        aria-pressed="true">EN</button>
                    <span class="lang-divider" aria-hidden="true">|</span>
                    <button type="button" id="langSwitchAr" class="lang-option" data-lang="ar"
                        aria-pressed="false">عربي</button>
                    <span id="dirToggleLabel" class="sr-only">LTR</span>
                </div>

                <button type="button" id="themeToggleBtn" class="utility-btn" aria-label="Toggle Dark or Light Mode">
                    <svg id="themeIconMoon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                    <svg id="themeIconSun" class="sr-only" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <circle cx="12" cy="12" r="5" />
                        <path
                            d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                    </svg>
                    <span id="themeToggleLabel" data-i18n="theme_dark">Dark</span>
                </button>
                --}}
            </div>
        </div>
    </header>

    <main class="page">

        <!-- Meta Bar -->
        <div class="meta-bar">
            <div class="meta-left">
                <span class="meta-dot"></span>
                <span data-i18n="meta_coordinate">COST ESTIMATION // ARCHITECTURAL PRICING INTELLIGENCE</span>
            </div>
            <div class="meta-right">
                <span data-i18n="meta_ref">DOSSIER REF: ARC-EST-2026</span>
                <span>•</span>
                <span data-i18n="meta_mode">AI COST STUDIO</span>
            </div>
        </div>

        <!-- Intro Section -->
        <section class="intro">
            <div>
                <p class="eyebrow" data-i18n="hero_eyebrow">COST ESTIMATION STUDIO</p>
                <h2 data-i18n="hero_heading">AI-Powered Architectural Cost Analysis</h2>
            </div>

            <p class="intro-description" data-i18n="hero_subheading">
                Generate a professional cost report for furnishing, finishing, materials and construction using ARCHORA
                AI and market pricing intelligence.
            </p>
        </section>

        <!-- Estimation Form -->
        <section class="form-card">
            <div class="section-heading">
                <h3 data-i18n="form_title">Project Cost Estimation</h3>
                <span class="section-number" data-i18n="form_badge">ESTIMATE · 01</span>
            </div>

            <form id="estimationForm">
                <label for="prompt" class="field-label" data-i18n="prompt_label">
                    DESCRIBE YOUR REQUIREMENTS
                </label>

                <textarea id="prompt" name="prompt" data-i18n-placeholder="prompt_placeholder"
                    placeholder="Example: I want a complete bedroom with a bed, wardrobe, mattress, curtains and wall painting..."
                    required maxlength="3000"></textarea>

                <!-- Image Upload -->
                <div class="upload-area">
                    <label class="field-label" data-i18n="upload_label">UPLOAD IMAGE (OPTIONAL)</label>

                    <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/webp">

                    <label for="image" id="dropzoneBox" class="upload-box">
                        <span class="upload-icon-ring" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.6">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                        </span>

                        <span class="upload-main-text" data-i18n="upload_main">Upload an Image</span>
                        <span class="upload-sub-text" data-i18n="upload_sub">Click to browse, drag &amp; drop, or
                            select an image from your device</span>
                        <span class="upload-spec-text" data-i18n="upload_spec">JPG, PNG or WEBP · Maximum 5 MB</span>
                    </label>

                    <div class="preview-container" id="previewContainer">
                        <div class="preview-card-inner">
                            <div class="preview-media-group">
                                <img id="imagePreview" src="" alt="Selected image preview">
                                <div class="preview-meta">
                                    <span class="preview-badge" data-i18n="preview_badge">ATTACHED REFERENCE</span>
                                    <p id="fileName"></p>
                                </div>
                            </div>

                            <button type="button" class="remove-image" id="removeImage">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                                <span data-i18n="remove_image">Remove Image</span>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <span class="btn-spinner" aria-hidden="true"></span>
                    <span id="submitBtnText" data-i18n="submit_btn">GENERATE COST ESTIMATE</span>
                </button>
            </form>

            <div id="message" class="message" role="alert" aria-live="polite"></div>
        </section>

        <!-- ARCHORA COST DOSSIER Result Section -->
        <section class="result" id="result">
            <div class="dossier-header-bar">
                <div>
                    <p class="eyebrow" style="margin-bottom: 4px;" data-i18n="dossier_eyebrow">ARCHORA COST DOSSIER
                    </p>
                    <p style="font-size: 12px; color: var(--ink-secondary);" data-i18n="dossier_subtitle_bar">
                        Architectural Pricing &amp; Material Breakdown Report</p>
                </div>
                <span class="dossier-tag" data-i18n="dossier_tag">VERIFIED ESTIMATE</span>
            </div>

            <div class="dossier-body">
                <div class="result-heading">
                    <h3 data-i18n="result_heading">ARCHORA COST DOSSIER</h3>
                    <p data-i18n="result_sub">A structured breakdown of the estimated expenses for your architectural
                        brief.</p>
                </div>

                <!-- Summary Cards -->
                <div class="totals">
                    <div class="total-box">
                        <span data-i18n="min_usd_label">MINIMUM COST USD</span>
                        <strong id="minUsd">-</strong>
                    </div>

                    <div class="total-box">
                        <span data-i18n="max_usd_label">MAXIMUM COST USD</span>
                        <strong id="maxUsd">-</strong>
                    </div>

                    <div class="total-box">
                        <span data-i18n="min_syp_label">MINIMUM COST SYP</span>
                        <strong id="minSyp">-</strong>
                    </div>

                    <div class="total-box">
                        <span data-i18n="max_syp_label">MAXIMUM COST SYP</span>
                        <strong id="maxSyp">-</strong>
                    </div>
                </div>

                <!-- Result Statistics -->
                <div class="stats-grid" aria-label="Estimation Statistics">
                    <div class="stat-card">
                        <span class="stat-label" data-i18n="stat_materials">Materials Identified</span>
                        <strong class="stat-value" id="statMaterials">-</strong>
                    </div>

                    <div class="stat-card">
                        <span class="stat-label" data-i18n="stat_items">Estimated Items</span>
                        <strong class="stat-value" id="statItems">-</strong>
                    </div>

                    <div class="stat-card">
                        <span class="stat-label" data-i18n="stat_sources">Price Sources Used</span>
                        <strong class="stat-value" id="statSources">-</strong>
                    </div>

                    <div class="stat-card">
                        <span class="stat-label" data-i18n="stat_range">Total Estimated Range</span>
                        <strong class="stat-value" id="statRange">-</strong>
                    </div>
                </div>

                <!-- Estimation Breakdown -->
                <h3 class="items-title" data-i18n="items_title">Items Breakdown</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th data-i18n="th_item">ITEM</th>
                                <th data-i18n="th_category">CATEGORY</th>
                                <th data-i18n="th_quantity">QUANTITY</th>
                                <th data-i18n="th_unit">UNIT</th>
                                <th data-i18n="th_min_price">MIN UNIT PRICE</th>
                                <th data-i18n="th_max_price">MAX UNIT PRICE</th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>

                <div class="exchange-info" id="exchangeInfo"></div>

                <div class="unmatched-info" id="unmatchedInfo"></div>

                <p class="report-note" data-i18n="report_note">
                    This report provides an estimated cost based on the available price catalog. Actual prices may vary
                    depending on product quality, location and market conditions.
                </p>
            </div>
        </section>

    </main>

    <footer
        class="footer"
        style="border-top-color: var(--border-hairline); background: var(--surface-beige); color: var(--ink-primary); padding: 2rem 1.5rem;"
    >
        <div style="max-width: 1180px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <x-logo style="width: 40px; height: 40px;" />
            <span data-i18n="footer_text">ARCHORA · ARCHITECTURAL INTELLIGENCE</span>
            <nav aria-label="Footer Navigation" style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
                <a href="{{ url('/') }}" style="color: inherit; text-decoration: none;">Home</a>
                <a href="{{ url('/client/dashboard') }}" style="color: inherit; text-decoration: none;">Dashboard</a>
                <a href="{{ url('/my-projects') }}" style="color: inherit; text-decoration: none;">My Projects</a>
                <a href="{{ url('/create-project') }}" style="color: inherit; text-decoration: none;">Create Project</a>
            </nav>
        </div>
    </footer>

</body>

</html>
