(function () {
    'use strict';

    function parseImageList(raw) {
        if (Array.isArray(raw)) return raw;
        if (typeof raw !== 'string' || !raw.trim()) return [];
        try {
            const parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : [];
        } catch (_err) {
            return [];
        }
    }

    function toStorageUrl(value, storageBase) {
        if (typeof value !== 'string') return '';
        const trimmed = value.trim();
        if (!trimmed) return '';
        if (/^https?:\/\//i.test(trimmed)) return trimmed;

        const cleanBase = storageBase.replace(/\/+$/, '');
        let cleanPath = trimmed.replace(/^\/+/, '');
        if (cleanPath.startsWith('storage/')) {
            cleanPath = cleanPath.slice('storage/'.length);
        }
        return `${cleanBase}/${cleanPath}`;
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function extractEngineerUserId(engineer) {
        if (!engineer || typeof engineer !== 'object') return null;
        const candidates = [
            engineer?.user?.user_id,
            engineer?.user?.id,
            engineer?.user_id,
        ];

        for (const candidate of candidates) {
            const num = Number(candidate);
            if (Number.isInteger(num) && num > 0) {
                return num;
            }
        }
        return null;
    }

    function extractConversationId(payload) {
        if (!payload || typeof payload !== 'object') return null;
        const candidates = [
            payload?.conversation_id,
            payload?.data?.conversation_id,
            payload?.conversation?.conversation_id,
            payload?.data?.conversation?.conversation_id,
        ];

        for (const candidate of candidates) {
            if (candidate !== undefined && candidate !== null && String(candidate).trim() !== '') {
                return String(candidate).trim();
            }
        }
        return null;
    }

    function createPortraitPlaceholder() {
        const wrap = document.createElement('div');
        wrap.className = 'ep-placeholder-svg';
        wrap.setAttribute('aria-hidden', 'true');
        wrap.innerHTML = `
            <svg viewBox="0 0 220 140" width="200" height="128" fill="none" stroke="currentColor" stroke-width="1.25">
                <path d="M24 118h172M44 118V64l48-26 48 26v54M92 38v80M140 74l36 16v28"></path>
                <path d="M60 80h14M60 98h14M108 72h14M108 90h14"></path>
            </svg>
        `;
        return wrap;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const workspace = document.getElementById('engineerProfileWorkspace');
        if (!workspace) return;

        const endpoint = workspace.dataset.endpoint;
        const projectsEndpoint = workspace.dataset.projectsEndpoint;
        const assignUrlTemplate = workspace.dataset.assignUrlTemplate || '';
        const conversationsEndpoint = workspace.dataset.conversationsEndpoint || '/api/conversations';
        const messagesUrl = workspace.dataset.messagesUrl || '/client/messages';
        const storageBase = workspace.dataset.storageBase || '/storage';
        const initialEngineerId = Number(workspace.dataset.engineerId);

        let activeEngineer = null;
        let isSubmittingCollab = false;
        let isStartingConversation = false;

        const states = {
            loading: document.getElementById('epLoadingState'),
            notFound: document.getElementById('epNotFoundState'),
            auth: document.getElementById('epAuthState'),
            error: document.getElementById('epErrorState'),
            content: document.getElementById('epContent'),
        };

        const retryBtn = document.getElementById('epRetryBtn');

        // Contact Engineer elements
        const contactBtn = document.getElementById('epContactEngineerBtn');
        const contactFeedback = document.getElementById('epContactFeedback');

        // Lightbox elements
        const lightbox = document.getElementById('epLightbox');
        const lightboxImg = document.getElementById('epLightboxImg');
        const lightboxCaption = document.getElementById('epLightboxCaption');
        const lightboxClose = document.getElementById('epLightboxClose');

        // Collaboration modal elements
        const openCollabBtn = document.getElementById('epOpenCollabBtn');
        const collabModal = document.getElementById('epCollabModal');
        const collabCloseBtn = document.getElementById('epCollabCloseBtn');
        const collabCancelBtn = document.getElementById('epCollabCancelBtn');
        const collabEngineerName = document.getElementById('epCollabEngineerName');
        const projectsLoadingEl = document.getElementById('epProjectsLoading');
        const projectsEmptyEl = document.getElementById('epProjectsEmpty');
        const projectsErrorEl = document.getElementById('epProjectsError');
        const projectsErrorText = document.getElementById('epProjectsErrorText');
        const retryProjectsBtn = document.getElementById('epRetryProjectsBtn');
        const collabForm = document.getElementById('epCollabForm');
        const projectSelect = document.getElementById('epProjectSelect');
        const collabFeedback = document.getElementById('epCollabFeedback');
        const collabSubmitBtn = document.getElementById('epCollabSubmitBtn');

        function showState(activeKey) {
            Object.entries(states).forEach(([key, el]) => {
                if (el) el.hidden = key !== activeKey;
            });
        }

        function setModalView(view) {
            projectsLoadingEl.hidden = view !== 'loading';
            projectsEmptyEl.hidden = view !== 'empty';
            projectsErrorEl.hidden = view !== 'error';
            collabForm.hidden = view !== 'form';
        }

        function showFeedback(message, type) {
            collabFeedback.textContent = message;
            collabFeedback.className = 'ep-modal-alert';
            if (type === 'error') collabFeedback.classList.add('ep-modal-alert--error');
            if (type === 'success') collabFeedback.classList.add('ep-modal-alert--success');
            collabFeedback.hidden = false;
        }

        function clearFeedback() {
            collabFeedback.hidden = true;
            collabFeedback.textContent = '';
            collabFeedback.className = 'ep-modal-alert';
        }

        function showContactFeedback(message) {
            if (!contactFeedback) return;
            contactFeedback.textContent = message;
            contactFeedback.hidden = !message;
        }

        function clearContactFeedback() {
            if (!contactFeedback) return;
            contactFeedback.textContent = '';
            contactFeedback.hidden = true;
        }

        async function startConsultationConversation() {
            if (isStartingConversation) return;
            clearContactFeedback();

            if (!activeEngineer || typeof activeEngineer !== 'object') {
                showContactFeedback('Please wait for the engineer profile to finish loading.');
                return;
            }

            const receiverId = extractEngineerUserId(activeEngineer);
            if (!receiverId) {
                showContactFeedback('Unable to start conversation because this engineer account is unavailable.');
                return;
            }

            isStartingConversation = true;
            if (contactBtn) {
                contactBtn.disabled = true;
                contactBtn.textContent = 'Opening Chat...';
            }

            try {
                const headers = {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(conversationsEndpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify({ receiver_id: receiverId }),
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 401) {
                    showContactFeedback('Your session has expired. Please sign in again.');
                    return;
                }
                if (res.status === 403) {
                    showContactFeedback('You do not have permission to start a consultation conversation.');
                    return;
                }
                if (res.status === 404) {
                    showContactFeedback(data?.message || 'Engineer account was not found.');
                    return;
                }
                if (res.status === 419) {
                    showContactFeedback('Your session token expired. Please refresh the page and try again.');
                    return;
                }
                if (res.status === 422) {
                    const validationMsg = data?.errors?.receiver_id?.[0] || data?.message || 'Invalid consultation request.';
                    showContactFeedback(validationMsg);
                    return;
                }
                if (!res.ok) {
                    showContactFeedback(data?.message || 'Unable to start conversation. Please try again.');
                    return;
                }

                const conversationId = extractConversationId(data);
                const targetUrl = new URL(messagesUrl, window.location.origin);
                if (conversationId) {
                    targetUrl.searchParams.set('conversation', conversationId);
                }
                window.location.assign(targetUrl.toString());
            } catch (_err) {
                showContactFeedback('Network error while opening conversation. Please try again.');
            } finally {
                isStartingConversation = false;
                if (contactBtn) {
                    contactBtn.disabled = false;
                    contactBtn.textContent = 'Contact Engineer';
                }
            }
        }

        function openLightbox(url, caption) {
            if (!lightbox || !lightboxImg) return;
            lightboxImg.src = url;
            lightboxImg.alt = caption;
            if (lightboxCaption) lightboxCaption.textContent = caption;
            lightbox.hidden = false;
        }

        function closeLightbox() {
            if (!lightbox || !lightboxImg) return;
            lightbox.hidden = true;
            lightboxImg.src = '';
        }

        function openCollabModal() {
            collabEngineerName.textContent = activeEngineer?.user?.name || 'this engineer';
            clearFeedback();
            collabModal.hidden = false;
            loadClientProjects();
        }

        function closeCollabModal() {
            if (isSubmittingCollab) return;
            collabModal.hidden = true;
        }

        async function loadClientProjects() {
            setModalView('loading');
            clearFeedback();

            try {
                const res = await fetch(projectsEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                if (res.status === 401 || res.status === 403) {
                    projectsErrorText.textContent = 'Authentication required or permission denied.';
                    setModalView('error');
                    return;
                }

                if (!res.ok) {
                    projectsErrorText.textContent = 'Unable to load your projects.';
                    setModalView('error');
                    return;
                }

                const payload = await res.json();
                const projects = Array.isArray(payload?.projects)
                    ? payload.projects
                    : Array.isArray(payload?.data)
                        ? payload.data
                        : Array.isArray(payload)
                            ? payload
                            : [];

                if (projects.length === 0) {
                    setModalView('empty');
                    return;
                }

                projectSelect.innerHTML = '<option value="">Select a project...</option>';
                projects.forEach((project) => {
                    const id = project?.project_id ?? project?.id;
                    if (id === undefined || id === null || id === '') return;

                    const label = project?.title || project?.name || `Project #${id}`;
                    const option = document.createElement('option');
                    option.value = String(id);
                    option.textContent = label;
                    projectSelect.appendChild(option);
                });

                collabSubmitBtn.disabled = !projectSelect.value;
                setModalView('form');
            } catch (_err) {
                projectsErrorText.textContent = 'Unable to load your projects. Please try again.';
                setModalView('error');
            }
        }

        async function submitCollaboration(event) {
            event.preventDefault();
            if (isSubmittingCollab) return;

            const projectId = projectSelect.value;
            const engineerId = activeEngineer?.engineer_id ?? initialEngineerId;

            if (!projectId || !engineerId) {
                showFeedback('Please select a valid project.', 'error');
                return;
            }

            isSubmittingCollab = true;
            collabSubmitBtn.disabled = true;
            collabSubmitBtn.textContent = 'Assigning...';
            clearFeedback();

            try {
                const url = assignUrlTemplate.replace('__PROJECT_ID__', encodeURIComponent(projectId));
                const headers = {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify({ engineer_id: Number(engineerId) }),
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 409) {
                    showFeedback('This project already has an assigned engineer.', 'error');
                    return;
                }

                if (res.status === 401 || res.status === 403) {
                    showFeedback('You do not have permission to assign an engineer to this project.', 'error');
                    return;
                }

                if (res.status === 404) {
                    showFeedback('Project or engineer not found.', 'error');
                    return;
                }

                if (res.status === 422) {
                    showFeedback(data?.message || 'Validation failed. Please check your selection.', 'error');
                    return;
                }

                if (!res.ok) {
                    showFeedback('Unexpected server error. Please try again.', 'error');
                    return;
                }

                showFeedback(data?.message || 'Engineer assigned to your project successfully.', 'success');
                setTimeout(() => {
                    isSubmittingCollab = false;
                    closeCollabModal();
                }, 1400);
            } catch (_err) {
                showFeedback('Network error. Please check your connection and try again.', 'error');
            } finally {
                isSubmittingCollab = false;
                collabSubmitBtn.textContent = 'Confirm Collaboration';
                collabSubmitBtn.disabled = !projectSelect.value;
            }
        }

        function renderPortfolio(engineer, name) {
            const galleryGrid = document.getElementById('epGalleryGrid');
            const galleryEmpty = document.getElementById('epGalleryEmpty');
            if (!galleryGrid || !galleryEmpty) return;

            const rawItems = parseImageList(engineer?.portfolio_images);
            const validUrls = rawItems
                .map((item) => {
                    if (typeof item === 'string') return toStorageUrl(item, storageBase);
                    if (item && typeof item === 'object' && typeof item.path === 'string') {
                        return toStorageUrl(item.path, storageBase);
                    }
                    return '';
                })
                .filter(Boolean);

            galleryGrid.innerHTML = '';

            if (validUrls.length === 0) {
                galleryGrid.hidden = true;
                galleryEmpty.hidden = false;
                return;
            }

            validUrls.forEach((url, idx) => {
                const caption = `${name} — Selected Work ${idx + 1}`;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ep-gallery-card';
                btn.setAttribute('aria-label', `Preview ${caption}`);

                const img = document.createElement('img');
                img.src = url;
                img.alt = caption;
                img.loading = 'lazy';
                img.addEventListener('error', () => {
                    btn.remove();
                    if (galleryGrid.children.length === 0) {
                        galleryGrid.hidden = true;
                        galleryEmpty.hidden = false;
                    }
                });

                btn.addEventListener('click', () => openLightbox(url, caption));
                btn.appendChild(img);
                galleryGrid.appendChild(btn);
            });

            galleryEmpty.hidden = true;
            galleryGrid.hidden = false;
        }

        function renderProfile(engineer) {
            activeEngineer = engineer;
            clearContactFeedback();

            const name = engineer?.user?.name || 'Engineer';
            const specialization = engineer?.specialization || 'Architecture';
            const years = engineer?.experience_years;
            const expLabel =
                years !== null && years !== undefined && years !== ''
                    ? `${years} Years of Experience`
                    : 'Experience not specified';
            const description =
                typeof engineer?.portfolio_description === 'string' && engineer.portfolio_description.trim()
                    ? engineer.portfolio_description.trim()
                    : 'No professional description is available yet.';

            document.title = `${name} — ARCHORA`;

            const heroNameEl = document.getElementById('epHeroName');
            const heroSpecEl = document.getElementById('epHeroSpec');
            const heroExpEl = document.getElementById('epHeroExp');
            const aboutTextEl = document.getElementById('epAboutText');
            const infoSpecEl = document.getElementById('epInfoSpec');
            const infoExpEl = document.getElementById('epInfoExp');

            if (heroNameEl) heroNameEl.textContent = name;
            if (heroSpecEl) heroSpecEl.textContent = specialization;
            if (heroExpEl) heroExpEl.textContent = expLabel;

            if (aboutTextEl) aboutTextEl.textContent = description;
            if (infoSpecEl) infoSpecEl.textContent = specialization;
            if (infoExpEl) {
                infoExpEl.textContent =
                    years !== null && years !== undefined && years !== '' ? `${years} Years` : 'Not specified';
            }

            const frame = document.getElementById('epPortraitFrame');
            if (frame) {
                frame.innerHTML = '';
                const photoUrl = toStorageUrl(engineer?.user?.profile_photo_path, storageBase);
                if (photoUrl) {
                    const img = document.createElement('img');
                    img.src = photoUrl;
                    img.alt = name;
                    img.addEventListener('error', () => {
                        frame.innerHTML = '';
                        frame.appendChild(createPortraitPlaceholder());
                    });
                    frame.appendChild(img);
                } else {
                    frame.appendChild(createPortraitPlaceholder());
                }
            }

            renderPortfolio(engineer, name);
            showState('content');
        }

        async function loadProfile() {
            showState('loading');
            clearContactFeedback();

            try {
                const res = await fetch(endpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                if (res.status === 404) {
                    showState('notFound');
                    return;
                }

                if (res.status === 401 || res.status === 403) {
                    showState('auth');
                    return;
                }

                if (!res.ok) {
                    showState('error');
                    return;
                }

                const payload = await res.json();
                const engineer = payload?.engineer;

                if (!engineer || typeof engineer !== 'object') {
                    showState('notFound');
                    return;
                }

                renderProfile(engineer);
            } catch (_err) {
                showState('error');
            }
        }

        // Event bindings
        retryBtn?.addEventListener('click', loadProfile);
        contactBtn?.addEventListener('click', startConsultationConversation);
        openCollabBtn?.addEventListener('click', openCollabModal);
        collabCloseBtn?.addEventListener('click', closeCollabModal);
        collabCancelBtn?.addEventListener('click', closeCollabModal);
        retryProjectsBtn?.addEventListener('click', loadClientProjects);
        projectSelect?.addEventListener('change', () => {
            collabSubmitBtn.disabled = !projectSelect.value;
            clearFeedback();
        });
        collabForm?.addEventListener('submit', submitCollaboration);

        collabModal?.addEventListener('click', (event) => {
            if (event.target === collabModal) closeCollabModal();
        });

        lightboxClose?.addEventListener('click', closeLightbox);
        lightbox?.addEventListener('click', (event) => {
            if (event.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            if (lightbox && !lightbox.hidden) closeLightbox();
            else if (collabModal && !collabModal.hidden) closeCollabModal();
        });

        loadProfile();
    });
})();