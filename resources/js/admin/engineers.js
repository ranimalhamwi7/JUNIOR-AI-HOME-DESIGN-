(() => {
    const app = document.getElementById('admin-engineers-app');
    if (!app) return;

    const baseUrl = app.dataset.baseUrl;
    const indexUrl = app.dataset.indexUrl;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const noticeEl = document.getElementById('page-notice');
    const filterForm = document.getElementById('engineers-filter-form');
    const searchInput = document.getElementById('engineer-search');
    const clearSearchBtn = document.getElementById('clear-search-btn');
    const assignmentSelect = document.getElementById('assignment-filter');
    const clearFiltersLink = document.getElementById('clear-filters-link');
    const resultsEl = document.getElementById('engineers-results');

    const viewModal = document.getElementById('view-modal');
    const viewBody = document.getElementById('view-modal-body');
    const formModal = document.getElementById('form-modal');
    const formModalTitle = document.getElementById('form-modal-title');
    const formErrorBox = document.getElementById('form-error-box');
    const engineerForm = document.getElementById('engineer-form');
    const formMode = document.getElementById('form-mode');
    const formEngineerId = document.getElementById('form-engineer-id');
    const submitBtn = document.getElementById('form-submit-btn');

    const deleteModal = document.getElementById('delete-modal');
    const deleteMessage = document.getElementById('delete-modal-message');
    const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');

    let debounceTimer;
    let listController = null;
    let pendingDeleteId = null;

    const showNotice = (type, message) => {
        noticeEl.className = `notice ${type}`;
        noticeEl.textContent = message;
        noticeEl.hidden = false;
    };

    const closeAllModals = () => {
        [viewModal, formModal, deleteModal].forEach((m) => { m.hidden = true; });
    };

    const clearFieldErrors = () => {
        formErrorBox.hidden = true;
        formErrorBox.textContent = '';
        engineerForm.querySelectorAll('[data-err]').forEach((el) => { el.textContent = ''; });
    };

    const buildQueryUrl = () => {
        const search = searchInput.value.trim();
        const assignment = assignmentSelect.value;
        const url = new URL(indexUrl, window.location.origin);
        const params = new URLSearchParams();
        if (search !== '') params.set('search', search);
        if (assignment && assignment !== 'all') params.set('assignment', assignment);
        url.search = params.toString();
        return url;
    };

    const syncClearButtons = () => {
        const hasSearch = searchInput.value.trim() !== '';
        const hasAssignment = assignmentSelect.value !== 'all';
        clearSearchBtn.hidden = !hasSearch;
        clearFiltersLink.hidden = !hasSearch && !hasAssignment;
    };

    const refreshList = async (url = buildQueryUrl(), pushState = true) => {
        if (listController) listController.abort();
        listController = new AbortController();

        try {
            const res = await fetch(url.toString(), {
                credentials: 'same-origin',
                signal: listController.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            });
            if (res.status === 401) return showNotice('error', 'Session expired. Please sign in again.');
            if (res.status === 403) return showNotice('error', 'You are not authorized to access this resource.');
            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            const nextResults = doc.getElementById('engineers-results');
            if (nextResults) resultsEl.innerHTML = nextResults.innerHTML;
            if (pushState) window.history.replaceState({}, '', `${url.pathname}${url.search}`);
        } catch (err) {
            if (err?.name === 'AbortError') return;
            showNotice('error', 'Unable to load engineers list. Please try again.');
        }
    };

    const openCreateModal = () => {
        clearFieldErrors();
        engineerForm.reset();
        formMode.value = 'create';
        formEngineerId.value = '';
        formModalTitle.textContent = 'Add Engineer';
        submitBtn.textContent = 'Create Engineer';
        document.getElementById('field-email').readOnly = false;
        engineerForm.querySelectorAll('[data-create-only]').forEach((el) => { el.hidden = false; });
        engineerForm.querySelectorAll('[data-edit-only]').forEach((el) => { el.hidden = true; });
        formModal.hidden = false;
    };

    const openEditModal = async (id) => {
        clearFieldErrors();
        engineerForm.reset();
        formMode.value = 'edit';
        formEngineerId.value = String(id);
        formModalTitle.textContent = 'Edit Engineer';
        submitBtn.textContent = 'Save Changes';
        document.getElementById('field-email').readOnly = true;
        engineerForm.querySelectorAll('[data-create-only]').forEach((el) => { el.hidden = true; });
        engineerForm.querySelectorAll('[data-edit-only]').forEach((el) => { el.hidden = false; });

        try {
            const res = await fetch(`${baseUrl}/${id}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) return showNotice('error', 'Unable to load engineer details.');
            const { engineer } = await res.json();

            document.getElementById('field-name').value = engineer.user?.name || '';
            document.getElementById('field-email').value = engineer.user?.email || '';
            document.getElementById('field-phone').value = engineer.user?.phone || '';
            document.getElementById('field-specialization').value = engineer.specialization || '';
            document.getElementById('field-experience').value = engineer.experience_years ?? '';
            document.getElementById('field-bio').value = engineer.portfolio_description || '';
            formModal.hidden = false;
        } catch {
            showNotice('error', 'Network error while loading engineer details.');
        }
    };

    const openViewModal = async (id) => {
        try {
            const res = await fetch(`${baseUrl}/${id}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
            if (!res.ok) return showNotice('error', 'Unable to load engineer details.');
            const { engineer } = await res.json();

            const name = engineer.user?.name ?? '—';
            const initials = name
                .trim()
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map((part) => part[0])
                .join('')
                .toUpperCase() || '—';

            const avatarHtml = engineer.user?.profile_photo_url
                ? `<img src="${engineer.user.profile_photo_url}" alt="${name}" class="avatar" style="width:52px;height:52px;object-fit:cover;border-radius:999px;">`
                : `<span class="avatar" aria-hidden="true" style="width:52px;height:52px;display:inline-flex;align-items:center;justify-content:center;">${initials}</span>`;

            const thumbs = (engineer.portfolio_images || []).length
                ? engineer.portfolio_images.map((src) => `<img src="${src}" alt="Portfolio image" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:8px;">`).join('')
                : '<p style="color:#6B645C;font-size:.85rem;">No portfolio images uploaded.</p>';

            viewBody.innerHTML = `
                <div style="display:flex;align-items:center;gap:.8rem;margin-bottom:1rem;">
                    ${avatarHtml}
                    <div>
                        <strong style="display:block;font-size:1rem;">${name}</strong>
                        <span style="color:#6B645C;font-size:.85rem;">${engineer.user?.email ?? '—'}</span>
                    </div>
                </div>
                <p><strong>Phone:</strong> ${engineer.user?.phone ?? '—'}</p>
                <p><strong>Specialization:</strong> ${engineer.specialization ?? '—'}</p>
                <p><strong>Experience:</strong> ${engineer.experience_years ?? '—'} years</p>
                <p><strong>Assigned Projects:</strong> ${engineer.projects_count ?? 0}</p>
                <p><strong>Portfolio Description:</strong> ${engineer.portfolio_description ?? '—'}</p>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.5rem;margin-top:.6rem;">${thumbs}</div>
            `;
            viewModal.hidden = false;
        } catch {
            showNotice('error', 'Network error while loading engineer details.');
        }
    };

    document.getElementById('open-add-modal').addEventListener('click', openCreateModal);
    cancelDeleteBtn?.addEventListener('click', closeAllModals);

    document.addEventListener('click', (e) => {
        if (e.target.matches('[data-close-modal]') || e.target.classList.contains('modal-backdrop')) {
            closeAllModals();
        }
        const actionBtn = e.target.closest('[data-action]');

        if (actionBtn) {
            const id = actionBtn.dataset.id;

            if (actionBtn.dataset.action === 'view') openViewModal(id);
            if (actionBtn.dataset.action === 'edit') openEditModal(id);

            if (actionBtn.dataset.action === 'delete') {
                const projectsCount = Number(actionBtn.dataset.projects || 0);
                const engineerName = actionBtn.dataset.name || 'this engineer';

                if (projectsCount > 0) {
                    pendingDeleteId = null;
                    deleteMessage.textContent =
                        `This engineer has ${projectsCount} assigned project(s) and cannot be deleted until assignments are resolved.`;
                    confirmDeleteBtn.disabled = true;
                    confirmDeleteBtn.hidden = true;
                    if (cancelDeleteBtn) cancelDeleteBtn.textContent = 'Close';
                } else {
                    pendingDeleteId = id;
                    deleteMessage.textContent =
                        `Delete engineer account for "${engineerName}"? This action cannot be undone.`;
                    confirmDeleteBtn.disabled = false;
                    confirmDeleteBtn.hidden = false;
                    if (cancelDeleteBtn) cancelDeleteBtn.textContent = 'Cancel';
                }

                deleteModal.hidden = false;
            }
        }
        const pageLink = e.target.closest('a[data-page-link]');
        if (pageLink) {
            e.preventDefault();
            refreshList(new URL(pageLink.href, window.location.origin), true);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllModals();
    });

    searchInput.addEventListener('input', () => {
        syncClearButtons();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => refreshList(), 300);
    });
    clearSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        syncClearButtons();
        refreshList();
    });
    assignmentSelect.addEventListener('change', () => {
        syncClearButtons();
        refreshList();
    });
    filterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        refreshList();
    });

    engineerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearFieldErrors();
        submitBtn.disabled = true;

        const isEdit = formMode.value === 'edit';
        const url = isEdit ? `${baseUrl}/${formEngineerId.value}` : baseUrl;
        const payload = {
            name: document.getElementById('field-name').value.trim(),
            phone: document.getElementById('field-phone').value.trim(),
            specialization: document.getElementById('field-specialization').value.trim() || null,
            experience_years: document.getElementById('field-experience').value === '' ? null : Number(document.getElementById('field-experience').value),
        };
        if (!isEdit) {
            payload.email = document.getElementById('field-email').value.trim();
            payload.password = document.getElementById('field-password').value;
            payload.password_confirmation = document.getElementById('field-password-confirmation').value;
        } else {
            payload.portfolio_description = document.getElementById('field-bio').value.trim() || null;
        }

        try {
            const res = await fetch(url, {
                method: isEdit ? 'PATCH' : 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(payload),
            });

            if (res.status === 422) {
                const data = await res.json();
                Object.entries(data.errors || {}).forEach(([field, msgs]) => {
                    const errEl = engineerForm.querySelector(`[data-err="${field}"]`);
                    if (errEl) errEl.textContent = msgs[0];
                });
                formErrorBox.textContent = data.message || 'Please fix the highlighted fields.';
                formErrorBox.hidden = false;
                return;
            }
            if (res.status === 419) return showNotice('error', 'CSRF token expired. Please refresh the page.');
            if (res.status === 403) return showNotice('error', 'You are not authorized to perform this action.');
            if (!res.ok) throw new Error(`HTTP ${res.status}`);

            const data = await res.json();
            closeAllModals();
            showNotice('success', data.message || 'Saved successfully.');
            await refreshList(buildQueryUrl(), false);
        } catch {
            formErrorBox.textContent = 'Network or server error while saving.';
            formErrorBox.hidden = false;
        } finally {
            submitBtn.disabled = false;
        }
    });

    confirmDeleteBtn.addEventListener('click', async () => {
        if (!pendingDeleteId || confirmDeleteBtn.hidden) return;
        const targetId = pendingDeleteId;
        confirmDeleteBtn.disabled = true;
        try {
            const res = await fetch(`${baseUrl}/${targetId}`, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await res.json().catch(() => ({}));
            closeAllModals();
            if (res.status === 409 || res.status === 422) {
                showNotice('error', data.message || 'This engineer has assigned projects and cannot be deleted until assignments are resolved.');
            } else if (!res.ok) {
                showNotice('error', data.message || 'Unable to delete engineer.');
            } else {
                showNotice('success', data.message || 'Engineer deleted.');
                await refreshList(buildQueryUrl(), false);
            }
        } catch {
            showNotice('error', 'Network error while deleting engineer.');
        } finally {
            pendingDeleteId = null;
            confirmDeleteBtn.disabled = false;
        }
    });
})();