(function () {
    'use strict';

    const ALLOWED_STATUSES = ['pending', 'in_progress', 'completed'];
    const STATUS_LABELS = {
        pending: 'Pending',
        in_progress: 'In Progress',
        completed: 'Completed',
    };

    function hasArabic(text) {
        return /[\u0600-\u06FF]/.test(String(text || ''));
    }

    function formatBudget(val) {
        if (val === null || val === undefined || val === '') return null;
        const num = Number(val);
        return Number.isFinite(num) ? num.toLocaleString('en-US') : String(val);
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = document.getElementById('engineerDashboardApp');
        if (!app) return;

        const profileEndpoint = app.dataset.profileEndpoint;
        const projectsEndpoint = app.dataset.projectsEndpoint;
        const statusUrlTemplate = app.dataset.statusUrlTemplate || '';
        const logoutEndpoint = app.dataset.logoutEndpoint || '/logout';
        const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');

        const sidebar = document.getElementById('engSidebar');
        const backdrop = document.getElementById('engSidebarBackdrop');
        const menuBtn = document.getElementById('engMenuBtn');
        const signOutBtn = document.getElementById('engSignOutBtn');

        const profileErrorEl = document.getElementById('engProfileError');
        const profileErrorText = document.getElementById('engProfileErrorText');
        const profileRetryBtn = document.getElementById('engProfileRetryBtn');

        const projectsLoadingEl = document.getElementById('engProjectsLoading');
        const projectsEmptyEl = document.getElementById('engProjectsEmpty');
        const projectsErrorEl = document.getElementById('engProjectsError');
        const projectsErrorText = document.getElementById('engProjectsErrorText');
        const projectsRetryBtn = document.getElementById('engProjectsRetryBtn');
        const projectsGridEl = document.getElementById('engProjectsGrid');

        let projectsState = [];
        const draftStatuses = new Map();
        const pendingConfirmations = new Set();
        const submittingIds = new Set();
        const feedbackMap = new Map();

        function toggleSidebar(open) {
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('is-open', open);
            backdrop.hidden = !open;
        }

        function computeStats(projects) {
            const total = projects.length;
            let pending = 0;
            let inProgress = 0;
            let completed = 0;
            let awaiting = 0;

            projects.forEach((p) => {
                const st = p?.status;
                if (st === 'pending') pending += 1;
                else if (st === 'in_progress') inProgress += 1;
                else if (st === 'completed') completed += 1;
                else awaiting += 1;
            });

            document.getElementById('statAssigned').textContent = String(total);
            document.getElementById('statPending').textContent = String(pending);
            document.getElementById('statInProgress').textContent = String(inProgress);
            document.getElementById('statCompleted').textContent = String(completed);

            if (total === 0) {
                document.getElementById('statAwaitingNote').textContent = 'No assigned projects yet';
            } else if (awaiting > 0) {
                document.getElementById('statAwaitingNote').textContent = `${awaiting} awaiting status`;
            } else {
                document.getElementById('statAwaitingNote').textContent = 'All statuses set';
            }

            document.getElementById('statPendingSub').textContent =
                pending > 0 ? `${pending} pending` : 'No pending projects';
            document.getElementById('statInProgressSub').textContent =
                inProgress > 0 ? `${inProgress} active` : 'No active projects';
            document.getElementById('statCompletedSub').textContent =
                completed > 0 ? `${completed} completed` : 'No completed projects';
        }

        function renderProfile(engineer) {
            const name = engineer?.user?.name || 'Engineer';
            const spec = engineer?.specialization || 'Engineer';
            const photoPath = engineer?.user?.profile_photo_path;

            document.getElementById('engSidebarName').textContent = name;
            document.getElementById('engSidebarSpec').textContent = spec;
            document.getElementById('engWelcomeTitle').textContent = `Welcome back, ${name}.`;

            const avatarEl = document.getElementById('engSidebarAvatar');
            if (avatarEl && typeof photoPath === 'string' && photoPath.trim()) {
                const url = /^https?:\/\//i.test(photoPath)
                    ? photoPath
                    : `${storageBase}/${photoPath.replace(/^\/+/, '')}`;
                const img = document.createElement('img');
                img.src = url;
                img.alt = name;
                img.addEventListener('error', () => img.remove());
                avatarEl.innerHTML = '';
                avatarEl.appendChild(img);
            }
        }

        function buildHouseDetails(house) {
            if (!house || typeof house !== 'object') return null;
            const rows = [
                ['Area', house.area],
                ['City', house.city],
                ['Location', house.location],
                ['Condition', house.house_condition],
                ['Finishing', house.finishing_status],
                ['Style', house.preferred_style],
            ].filter(([, v]) => v !== null && v !== undefined && String(v).trim() !== '');

            if (rows.length === 0) return null;

            const details = document.createElement('details');
            details.className = 'eng-details-panel';
            const summary = document.createElement('summary');
            summary.textContent = 'View Details';
            details.appendChild(summary);

            const dl = document.createElement('dl');
            dl.className = 'eng-details-list';
            rows.forEach(([label, value]) => {
                const dt = document.createElement('dt');
                dt.textContent = label;
                const dd = document.createElement('dd');
                dd.style.margin = '0';
                dd.textContent = String(value);
                dl.append(dt, dd);
            });
            details.appendChild(dl);
            return details;
        }

        function renderProjects() {
            computeStats(projectsState);
            projectsLoadingEl.hidden = true;
            projectsErrorEl.hidden = true;

            if (projectsState.length === 0) {
                projectsGridEl.hidden = true;
                projectsEmptyEl.hidden = false;
                return;
            }

            projectsEmptyEl.hidden = true;
            projectsGridEl.innerHTML = '';

            projectsState.forEach((project) => {
                const id = project?.project_id ?? project?.id;
                const currentStatus = project?.status ?? null;
                const draftStatus = draftStatuses.has(id) ? draftStatuses.get(id) : currentStatus;
                const isSubmitting = submittingIds.has(id);
                const awaitingConfirm = pendingConfirmations.has(id);

                const card = document.createElement('article');
                card.className = 'eng-project-card';

                const head = document.createElement('div');
                head.className = 'eng-project-head';

                const title = document.createElement('h3');
                title.className = 'eng-project-title';
                title.textContent = project?.title || `Project #${id}`;

                const pill = document.createElement('span');
                pill.className = 'eng-status-pill';
                pill.textContent = currentStatus ? (STATUS_LABELS[currentStatus] || currentStatus) : 'Not Set';

                head.append(title, pill);
                card.appendChild(head);

                const meta = document.createElement('div');
                meta.className = 'eng-meta-row';
                if (project?.service_type) {
                    const s = document.createElement('span');
                    s.textContent = `Service: ${project.service_type}`;
                    meta.appendChild(s);
                }
                const budgetText = formatBudget(project?.budget);
                if (budgetText) {
                    const b = document.createElement('span');
                    b.textContent = `Budget: ${budgetText}`;
                    meta.appendChild(b);
                }
                card.appendChild(meta);

                if (project?.project_goal) {
                    const goalBox = document.createElement('div');
                    goalBox.className = 'eng-goal-box';
                    const goalLabel = document.createElement('div');
                    goalLabel.className = 'eng-goal-label';
                    goalLabel.textContent = 'Project Goal';
                    const goalText = document.createElement('div');
                    goalText.className = 'eng-goal-text';
                    goalText.dir = hasArabic(project.project_goal) ? 'rtl' : 'ltr';
                    goalText.textContent = project.project_goal;
                    goalBox.append(goalLabel, goalText);
                    card.appendChild(goalBox);
                }

                const houseDetails = buildHouseDetails(project?.house);
                if (houseDetails) card.appendChild(houseDetails);

                const controls = document.createElement('div');
                controls.className = 'eng-status-controls';

                const chips = document.createElement('div');
                chips.className = 'eng-status-options';

                ALLOWED_STATUSES.forEach((st) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'eng-status-chip' + (draftStatus === st ? ' is-selected' : '');
                    btn.textContent = STATUS_LABELS[st];
                    btn.disabled = isSubmitting;
                    btn.addEventListener('click', () => {
                        draftStatuses.set(id, st);
                        pendingConfirmations.delete(id);
                        feedbackMap.delete(id);
                        renderProjects();
                    });
                    chips.appendChild(btn);
                });

                const updateBtn = document.createElement('button');
                updateBtn.type = 'button';
                updateBtn.className = 'eng-btn eng-btn--primary';
                updateBtn.textContent = isSubmitting ? 'Updating...' : 'Update Status';
                updateBtn.disabled = isSubmitting || !draftStatus || draftStatus === currentStatus;
                updateBtn.addEventListener('click', () => {
                    pendingConfirmations.add(id);
                    renderProjects();
                });

                controls.append(chips, updateBtn);
                card.appendChild(controls);

                if (awaitingConfirm && draftStatus) {
                    const strip = document.createElement('div');
                    strip.className = 'eng-confirm-strip';
                    const msg = document.createElement('span');
                    msg.textContent = `Confirm changing status to ${STATUS_LABELS[draftStatus]}?`;

                    const actions = document.createElement('div');
                    actions.style.display = 'flex';
                    actions.style.gap = '8px';

                    const cancelBtn = document.createElement('button');
                    cancelBtn.type = 'button';
                    cancelBtn.className = 'eng-btn eng-btn--outline';
                    cancelBtn.textContent = 'Cancel';
                    cancelBtn.disabled = isSubmitting;
                    cancelBtn.addEventListener('click', () => {
                        pendingConfirmations.delete(id);
                        renderProjects();
                    });

                    const confirmBtn = document.createElement('button');
                    confirmBtn.type = 'button';
                    confirmBtn.className = 'eng-btn eng-btn--primary';
                    confirmBtn.textContent = isSubmitting ? 'Saving...' : 'Confirm';
                    confirmBtn.disabled = isSubmitting;
                    confirmBtn.addEventListener('click', () => submitStatusUpdate(id, draftStatus));

                    actions.append(cancelBtn, confirmBtn);
                    strip.append(msg, actions);
                    card.appendChild(strip);
                }

                const fb = feedbackMap.get(id);
                if (fb) {
                    const fbEl = document.createElement('div');
                    fbEl.className = `eng-feedback eng-feedback--${fb.type}`;
                    fbEl.textContent = fb.text;
                    card.appendChild(fbEl);
                }

                projectsGridEl.appendChild(card);
            });

            projectsGridEl.hidden = false;
        }

        async function submitStatusUpdate(projectId, nextStatus) {
            if (submittingIds.has(projectId)) return;
            submittingIds.add(projectId);
            renderProjects();

            try {
                const url = statusUrlTemplate.replace('__PROJECT_ID__', encodeURIComponent(projectId));
                const headers = {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(url, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify({ status: nextStatus }),
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 401 || res.status === 403) {
                    feedbackMap.set(projectId, { type: 'error', text: 'Unauthorized or forbidden action.' });
                    return;
                }
                if (res.status === 404) {
                    feedbackMap.set(projectId, { type: 'error', text: 'Project not assigned or not found.' });
                    return;
                }
                if (res.status === 422) {
                    feedbackMap.set(projectId, { type: 'error', text: data?.message || 'Invalid status value.' });
                    return;
                }
                if (!res.ok) {
                    feedbackMap.set(projectId, { type: 'error', text: 'Unexpected server error. Please try again.' });
                    return;
                }

                projectsState = projectsState.map((p) => {
                    const pid = p?.project_id ?? p?.id;
                    return pid === projectId ? { ...p, status: nextStatus } : p;
                });
                draftStatuses.delete(projectId);
                pendingConfirmations.delete(projectId);
                feedbackMap.set(projectId, {
                    type: 'success',
                    text: data?.message || `Status updated to ${STATUS_LABELS[nextStatus]}.`,
                });
            } catch (_err) {
                feedbackMap.set(projectId, { type: 'error', text: 'Network error. Please try again.' });
            } finally {
                submittingIds.delete(projectId);
                renderProjects();
            }
        }

        async function loadProfile() {
            profileErrorEl.hidden = true;
            try {
                const res = await fetch(profileEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) {
                    profileErrorText.textContent =
                        res.status === 401 || res.status === 403
                            ? 'Authentication required to load engineer profile.'
                            : 'Unable to load engineer profile.';
                    profileErrorEl.hidden = false;
                    return;
                }
                const payload = await res.json();
                if (!payload?.engineer) {
                    profileErrorText.textContent = 'Engineer profile is missing.';
                    profileErrorEl.hidden = false;
                    return;
                }
                renderProfile(payload.engineer);
            } catch (_err) {
                profileErrorText.textContent = 'Unable to load engineer profile.';
                profileErrorEl.hidden = false;
            }
        }

        async function loadProjects() {
            projectsLoadingEl.hidden = false;
            projectsErrorEl.hidden = true;
            projectsEmptyEl.hidden = true;
            projectsGridEl.hidden = true;

            try {
                const res = await fetch(projectsEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) {
                    projectsLoadingEl.hidden = true;
                    projectsErrorText.textContent =
                        res.status === 401 || res.status === 403
                            ? 'Authentication required to load assigned projects.'
                            : 'Unable to load assigned projects.';
                    projectsErrorEl.hidden = false;
                    return;
                }
                const payload = await res.json();
                projectsState = Array.isArray(payload?.projects) ? payload.projects : [];
                renderProjects();
            } catch (_err) {
                projectsLoadingEl.hidden = true;
                projectsErrorText.textContent = 'Unable to load assigned projects.';
                projectsErrorEl.hidden = false;
            }
        }

        menuBtn?.addEventListener('click', () => toggleSidebar(!sidebar?.classList.contains('is-open')));
        backdrop?.addEventListener('click', () => toggleSidebar(false));
        profileRetryBtn?.addEventListener('click', loadProfile);
        projectsRetryBtn?.addEventListener('click', loadProjects);

        signOutBtn?.addEventListener('click', async () => {
            try {
                const headers = { Accept: 'application/json' };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;
                await fetch(logoutEndpoint, { method: 'POST', credentials: 'same-origin', headers });
            } finally {
                window.location.href = '/';
            }
        });

        loadProfile();
        loadProjects();
    });
})();