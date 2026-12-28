(function () {
    'use strict';

    function safeParsePortfolioImages(raw) {
        if (Array.isArray(raw)) return raw;
        if (typeof raw !== 'string' || !raw.trim()) return [];
        try {
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (_err) {
            return [];
        }
    }

    function matchesExperienceRange(yearsRaw, range) {
        if (!range) return true;
        const years = Number(yearsRaw);
        if (!Number.isFinite(years) || years < 0) return false;

        switch (range) {
            case '0-2': return years >= 0 && years <= 2;
            case '3-5': return years >= 3 && years <= 5;
            case '6-10': return years >= 6 && years <= 10;
            case '10+': return years > 10;
            default: return true;
        }
    }

    function createPlaceholderSvg() {
        const wrap = document.createElement('div');
        wrap.className = 'eng-placeholder-art';
        wrap.setAttribute('aria-hidden', 'true');
        wrap.innerHTML = `
            <svg viewBox="0 0 200 120" width="190" height="114" fill="none" stroke="currentColor" stroke-width="1.25">
                <path d="M20 102h160M38 102V54l44-24 44 24v48M82 30v72M126 62l36 16v24"></path>
                <path d="M52 68h14M52 84h14M96 60h14M96 76h14M138 82h10"></path>
                <path d="M20 30h160" stroke-dasharray="3 5" opacity="0.55"></path>
            </svg>
        `;
        return wrap;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const workspace = document.getElementById('browseEngineersWorkspace');
        if (!workspace) return;

        const endpoint = workspace.dataset.endpoint;
        const profileUrlTemplate = workspace.dataset.profileUrlTemplate || '';
        const storageBase = (workspace.dataset.storageBase || '/storage').replace(/\/+$/, '');

        const loadingEl = document.getElementById('engLoadingState');
        const gridEl = document.getElementById('engCardsGrid');
        const emptyEl = document.getElementById('engEmptyState');
        const emptyTitleEl = document.getElementById('engEmptyTitle');
        const emptyDescEl = document.getElementById('engEmptyDesc');
        const emptyClearBtn = document.getElementById('engEmptyClearBtn');
        const errorEl = document.getElementById('engErrorState');
        const toastEl = document.getElementById('engInfoToast');

        const searchInput = document.getElementById('engSearchInput');
        const specSelect = document.getElementById('engSpecSelect');
        const expSelect = document.getElementById('engExpSelect');
        const clearBtn = document.getElementById('engClearFiltersBtn');
        const retryBtn = document.getElementById('engRetryBtn');

        let allEngineers = [];

        function setViewState(state) {
            loadingEl.hidden = state !== 'loading';
            gridEl.hidden = state !== 'results';
            emptyEl.hidden = state !== 'empty-db' && state !== 'empty-filter';
            errorEl.hidden = state !== 'error';

            if (state === 'empty-db') {
                emptyTitleEl.textContent = 'No engineers are available yet.';
                emptyDescEl.textContent = 'Check back soon as new design professionals join ARCHORA.';
                emptyClearBtn.hidden = true;
            } else if (state === 'empty-filter') {
                emptyTitleEl.textContent = 'No engineers match your search.';
                emptyDescEl.textContent = 'Try adjusting your filters.';
                emptyClearBtn.hidden = false;
            }
        }

        function resolvePhotoUrl(engineer) {
            const path = engineer?.user?.profile_photo_path;
            if (typeof path === 'string' && path.trim()) {
                return path.startsWith('http')
                    ? path
                    : `${storageBase}/${path.replace(/^\/+/, '')}`;
            }

            const portfolio = safeParsePortfolioImages(engineer?.portfolio_images);
            if (portfolio.length > 0 && typeof portfolio[0] === 'string' && portfolio[0].trim()) {
                return portfolio[0].startsWith('http')
                    ? portfolio[0]
                    : `${storageBase}/${portfolio[0].replace(/^\/+/, '')}`;
            }

            return '';
        }

        function populateSpecializations(engineers) {
            const current = specSelect.value;
            const uniqueSpecs = Array.from(
                new Set(
                    engineers
                        .map((e) => (typeof e?.specialization === 'string' ? e.specialization.trim() : ''))
                        .filter(Boolean)
                )
            ).sort((a, b) => a.localeCompare(b));

            specSelect.innerHTML = '<option value="">All Specializations</option>';
            uniqueSpecs.forEach((spec) => {
                const option = document.createElement('option');
                option.value = spec;
                option.textContent = spec;
                specSelect.appendChild(option);
            });

            specSelect.value = uniqueSpecs.includes(current) ? current : '';
        }

        function renderCards(engineers) {
            gridEl.innerHTML = '';

            engineers.forEach((engineer) => {
                const engineerId = engineer?.engineer_id;
                const name = engineer?.user?.name || 'Unnamed Engineer';
                const specialization = engineer?.specialization || 'Architecture';
                const years = engineer?.experience_years;
                const description = engineer?.portfolio_description || 'No portfolio description provided.';
                const photoUrl = resolvePhotoUrl(engineer);

                const card = document.createElement('article');
                card.className = 'eng-card';
                card.dataset.engineerId = String(engineerId ?? '');

                const media = document.createElement('div');
                media.className = 'eng-card-media';
                if (photoUrl) {
                    const img = document.createElement('img');
                    img.src = photoUrl;
                    img.alt = name;
                    img.loading = 'lazy';
                    img.addEventListener('error', () => {
                        img.remove();
                        media.appendChild(createPlaceholderSvg());
                    });
                    media.appendChild(img);
                } else {
                    media.appendChild(createPlaceholderSvg());
                }

                const body = document.createElement('div');
                body.className = 'eng-card-body';

                const heading = document.createElement('h3');
                heading.className = 'eng-card-name';
                heading.textContent = name;

                const meta = document.createElement('div');
                meta.className = 'eng-card-meta';

                const specBadge = document.createElement('span');
                specBadge.className = 'eng-spec-badge';
                specBadge.textContent = specialization;

                const expSpan = document.createElement('span');
                expSpan.className = 'eng-exp-text';
                expSpan.textContent =
                    years !== null && years !== undefined && years !== ''
                        ? `${years} Years Experience`
                        : 'Experience not specified';

                meta.append(specBadge, expSpan);

                const descEl = document.createElement('p');
                descEl.className = 'eng-card-desc';
                descEl.textContent = description;

                const footer = document.createElement('div');
                footer.className = 'eng-card-footer';

                if (profileUrlTemplate && engineerId !== null && engineerId !== undefined) {
                    const link = document.createElement('a');
                    link.className = 'eng-btn eng-btn--secondary';
                    link.href = profileUrlTemplate.replace('__ID__', encodeURIComponent(engineerId));
                    link.textContent = 'View Profile';
                    footer.appendChild(link);
                } else {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'eng-btn eng-btn--secondary';
                    btn.textContent = 'View Profile';
                    btn.addEventListener('click', () => {
                        if (toastEl) {
                            toastEl.textContent = `Engineer profile page for engineer #${engineerId} is not yet configured.`;
                            toastEl.hidden = false;
                        }
                    });
                    footer.appendChild(btn);
                }

                body.append(heading, meta, descEl, footer);
                card.append(media, body);
                gridEl.appendChild(card);
            });
        }

        function applyFilters() {
            if (toastEl) toastEl.hidden = true;

            if (allEngineers.length === 0) {
                setViewState('empty-db');
                return;
            }

            const query = searchInput.value.trim().toLowerCase();
            const spec = specSelect.value;
            const expRange = expSelect.value;

            const filtered = allEngineers.filter((engineer) => {
                const name = String(engineer?.user?.name || '').toLowerCase();
                const matchesName = !query || name.includes(query);
                const matchesSpec = !spec || String(engineer?.specialization || '').trim() === spec;
                const matchesExp = matchesExperienceRange(engineer?.experience_years, expRange);
                return matchesName && matchesSpec && matchesExp;
            });

            if (filtered.length === 0) {
                gridEl.innerHTML = '';
                setViewState('empty-filter');
                return;
            }

            renderCards(filtered);
            setViewState('results');
        }

        function clearFilters() {
            searchInput.value = '';
            specSelect.value = '';
            expSelect.value = '';
            applyFilters();
        }

        async function loadEngineers() {
            setViewState('loading');
            if (toastEl) toastEl.hidden = true;

            try {
                const res = await fetch(endpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }

                const data = await res.json();
                allEngineers = Array.isArray(data?.engineers) ? data.engineers : [];

                populateSpecializations(allEngineers);
                applyFilters();
            } catch (_err) {
                allEngineers = [];
                setViewState('error');
            }
        }

        searchInput?.addEventListener('input', applyFilters);
        specSelect?.addEventListener('change', applyFilters);
        expSelect?.addEventListener('change', applyFilters);
        clearBtn?.addEventListener('click', clearFilters);
        emptyClearBtn?.addEventListener('click', clearFilters);
        retryBtn?.addEventListener('click', loadEngineers);

        loadEngineers();
    });
})();