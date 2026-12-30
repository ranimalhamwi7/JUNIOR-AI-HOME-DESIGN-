document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('engineerPortfolioApp');
    if (!app) return;

    const profileEndpoint = app.dataset.profileEndpoint;
    const logoutEndpoint = app.dataset.logoutEndpoint;
    const loginUrl = app.dataset.loginUrl || '/login';
    const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const sidebar = document.getElementById('engSidebar');
    const menuBtn = document.getElementById('engMenuBtn');
    const backdrop = document.getElementById('engSidebarBackdrop');
    const signOutBtn = document.getElementById('epSignOutBtn');

    const loadingState = document.getElementById('epfLoadingState');
    const loadError = document.getElementById('epfLoadError');
    const loadErrorText = document.getElementById('epfLoadErrorText');
    const loginLink = document.getElementById('epfLoginLink');
    const retryBtn = document.getElementById('epfRetryBtn');
    const workspace = document.getElementById('epfWorkspace');

    const sidebarAvatar = document.getElementById('epSidebarAvatar');
    const sidebarName = document.getElementById('epSidebarName');
    const sidebarSpec = document.getElementById('epSidebarSpec');

    const heroAvatar = document.getElementById('epfHeroAvatar');
    const heroName = document.getElementById('epfHeroName');
    const heroMeta = document.getElementById('epfHeroMeta');

    const specializationEl = document.getElementById('epfSpecialization');
    const experienceEl = document.getElementById('epfExperience');
    const descriptionEl = document.getElementById('epfDescription');

    const galleryGrid = document.getElementById('epfGalleryGrid');
    const galleryEmpty = document.getElementById('epfGalleryEmpty');

    const previewModal = document.getElementById('epfPreviewModal');
    const previewImg = document.getElementById('epfPreviewImg');
    const previewCloseBtn = document.getElementById('epfPreviewCloseBtn');

    let lastTriggerEl = null;

    const getInitials = (name) => {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return parts.map((p) => p.charAt(0).toUpperCase()).join('') || 'E';
    };

    const resolvePhotoUrl = (path) => {
        if (!path || typeof path !== 'string') return '';
        const trimmed = path.trim();
        if (!trimmed) return '';
        if (/^https?:\/\//i.test(trimmed)) return trimmed;
        const normalized = trimmed.replace(/^\/+/, '').replace(/^storage\//, '');
        return `${storageBase}/${normalized}`;
    };

    const renderAvatar = (container, name, photoPath) => {
        if (!container) return;
        const initials = getInitials(name);
        container.dataset.initials = initials;

        const url = resolvePhotoUrl(photoPath);
        container.innerHTML = '';

        if (url) {
            const img = document.createElement('img');
            img.src = url;
            img.alt = name || 'Engineer';
            img.addEventListener('error', () => {
                container.innerHTML = '';
                const span = document.createElement('span');
                span.textContent = initials;
                container.appendChild(span);
            }, { once: true });
            container.appendChild(img);
        } else {
            const span = document.createElement('span');
            span.textContent = initials;
            container.appendChild(span);
        }
    };

    const setSidebarOpen = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('is-open', open);
        backdrop.hidden = !open;
        menuBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    menuBtn?.addEventListener('click', () => {
        setSidebarOpen(!sidebar?.classList.contains('is-open'));
    });

    backdrop?.addEventListener('click', () => setSidebarOpen(false));

    const openPreview = (src, alt, triggerEl) => {
        if (!previewModal || !previewImg) return;
        lastTriggerEl = triggerEl || document.activeElement;
        previewImg.src = src;
        previewImg.alt = alt || 'Portfolio image preview';
        previewModal.hidden = false;
        previewCloseBtn?.focus();
    };

    const closePreview = () => {
        if (!previewModal || previewModal.hidden) return;
        previewModal.hidden = true;
        if (previewImg) previewImg.src = '';
        lastTriggerEl?.focus();
        lastTriggerEl = null;
    };

    previewCloseBtn?.addEventListener('click', closePreview);
    previewModal?.addEventListener('click', (e) => {
        if (e.target === previewModal) closePreview();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closePreview();
            setSidebarOpen(false);
        }
    });

    const renderGallery = (images, engineerName) => {
        if (!galleryGrid || !galleryEmpty) return;
        const list = Array.isArray(images)
            ? images.map((item) => (typeof item === 'string' ? item.trim() : '')).filter(Boolean)
            : [];

        galleryGrid.innerHTML = '';

        if (list.length === 0) {
            galleryGrid.hidden = true;
            galleryEmpty.hidden = false;
            return;
        }

        let renderedCount = 0;

        list.forEach((url, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'epf-gallery-item';
            btn.setAttribute('aria-label', `Preview portfolio image ${idx + 1}`);

            const img = document.createElement('img');
            img.src = url;
            img.alt = `${engineerName || 'Engineer'} portfolio work ${idx + 1}`;
            img.loading = 'lazy';

            img.addEventListener('load', () => {
                renderedCount += 1;
                galleryEmpty.hidden = renderedCount > 0;
            });

            img.addEventListener('error', () => {
                btn.remove();
                if (galleryGrid.children.length === 0) {
                    galleryGrid.hidden = true;
                    galleryEmpty.hidden = false;
                }
            }, { once: true });

            btn.appendChild(img);
            btn.addEventListener('click', () => openPreview(url, img.alt, btn));
            galleryGrid.appendChild(btn);
        });

        galleryGrid.hidden = false;
        galleryEmpty.hidden = true;
    };

    const renderPortfolio = (engineer) => {
        const user = engineer?.user || {};
        const name = user.name || 'Engineer';
        const specialization = (engineer?.specialization || '').trim();
        const expYears = engineer?.experience_years;
        const description = (engineer?.portfolio_description || '').trim();

        if (sidebarName) sidebarName.textContent = name;
        if (sidebarSpec) sidebarSpec.textContent = specialization || 'Engineer';
        renderAvatar(sidebarAvatar, name, user.profile_photo_path);

        if (heroName) heroName.textContent = name;
        renderAvatar(heroAvatar, name, user.profile_photo_path);

        const metaParts = [];
        if (specialization) metaParts.push(specialization);
        if (expYears !== null && expYears !== undefined && expYears !== '') {
            metaParts.push(`${expYears} ${Number(expYears) === 1 ? 'year' : 'years'} of experience`);
        }
        if (heroMeta) heroMeta.textContent = metaParts.join(' • ') || 'ARCHORA Engineer';

        if (specializationEl) specializationEl.textContent = specialization || '—';
        if (experienceEl) {
            experienceEl.textContent =
                expYears !== null && expYears !== undefined && expYears !== ''
                    ? `${expYears} ${Number(expYears) === 1 ? 'year' : 'years'}`
                    : '—';
        }

        if (descriptionEl) {
            if (description) {
                descriptionEl.textContent = description;
                descriptionEl.classList.remove('is-empty');
            } else {
                descriptionEl.textContent = 'No portfolio description provided yet.';
                descriptionEl.classList.add('is-empty');
            }
        }

        renderGallery(engineer?.portfolio_images, name);
    };

    const showError = (status, message) => {
        if (loadingState) loadingState.hidden = true;
        if (workspace) workspace.hidden = true;
        if (loadError) loadError.hidden = false;
        if (loadErrorText) loadErrorText.textContent = message;
        if (loginLink) loginLink.hidden = status !== 401;
    };

    const loadPortfolio = async () => {
        if (!profileEndpoint) return;

        if (loadingState) loadingState.hidden = false;
        if (loadError) loadError.hidden = true;
        if (workspace) workspace.hidden = true;

        try {
            const response = await fetch(profileEndpoint, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.status === 401) {
                showError(401, 'Your session has expired. Please sign in again to view your portfolio.');
                return;
            }
            if (response.status === 403) {
                showError(403, 'You are not authorized to access the Engineer Portfolio.');
                return;
            }
            if (response.status === 404) {
                showError(404, 'Engineer profile was not found.');
                return;
            }
            if (!response.ok) {
                showError(response.status, 'Unable to load your portfolio right now. Please try again.');
                return;
            }

            const data = await response.json();
            if (!data?.engineer) {
                showError(500, 'Unexpected response format from server.');
                return;
            }

            renderPortfolio(data.engineer);

            if (loadingState) loadingState.hidden = true;
            if (loadError) loadError.hidden = true;
            if (workspace) workspace.hidden = false;
        } catch (err) {
            showError(0, 'Network error while loading your portfolio. Please check your connection and retry.');
        }
    };

    retryBtn?.addEventListener('click', loadPortfolio);

    signOutBtn?.addEventListener('click', async () => {
        signOutBtn.disabled = true;
        try {
            await fetch(logoutEndpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
        } finally {
            window.location.assign(loginUrl);
        }
    });

    loadPortfolio();
});