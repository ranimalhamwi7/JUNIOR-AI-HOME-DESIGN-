document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('engineerPortfolioManageApp');
    if (!app) return;

    const profileEndpoint = app.dataset.profileEndpoint;
    const uploadEndpoint = app.dataset.uploadEndpoint;
    const deleteEndpoint = app.dataset.deleteEndpoint;
    const logoutEndpoint = app.dataset.logoutEndpoint;
    const loginUrl = app.dataset.loginUrl || '/login';
    const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const ALLOWED_TYPES = new Set(['image/jpeg', 'image/png', 'image/webp']);
    const MAX_BYTES = 5120 * 1024;
    const MAX_FILES_PER_UPLOAD = 10;

    const sidebar = document.getElementById('engSidebar');
    const menuBtn = document.getElementById('engMenuBtn');
    const backdrop = document.getElementById('engSidebarBackdrop');
    const signOutBtn = document.getElementById('epmSignOutBtn');

    const loadingState = document.getElementById('epmLoadingState');
    const loadError = document.getElementById('epmLoadError');
    const loadErrorText = document.getElementById('epmLoadErrorText');
    const loginLink = document.getElementById('epmLoginLink');
    const retryBtn = document.getElementById('epmRetryBtn');
    const workspace = document.getElementById('epmWorkspace');
    const globalFeedback = document.getElementById('epmGlobalFeedback');

    const sidebarAvatar = document.getElementById('epmSidebarAvatar');
    const sidebarName = document.getElementById('epmSidebarName');
    const sidebarSpec = document.getElementById('epmSidebarSpec');

    const overviewName = document.getElementById('epmOverviewName');
    const overviewSpec = document.getElementById('epmOverviewSpec');
    const overviewCount = document.getElementById('epmOverviewCount');

    const descForm = document.getElementById('epmDescriptionForm');
    const descInput = document.getElementById('epmDescriptionInput');
    const descError = document.getElementById('epmDescriptionError');
    const descCounter = document.getElementById('epmDescriptionCounter');
    const resetDescBtn = document.getElementById('epmResetDescBtn');
    const saveDescBtn = document.getElementById('epmSaveDescBtn');

    const dropzone = document.getElementById('epmDropzone');
    const browseImagesBtn = document.getElementById('epmBrowseImagesBtn');
    const emptyUploadCtaBtn = document.getElementById('epmEmptyUploadCtaBtn');
    const fileInput = document.getElementById('epmFileInput');
    const uploadError = document.getElementById('epmUploadError');
    const selectionBar = document.getElementById('epmSelectionBar');
    const selectionSummary = document.getElementById('epmSelectionSummary');
    const clearSelectionBtn = document.getElementById('epmClearSelectionBtn');
    const uploadBtn = document.getElementById('epmUploadBtn');
    const uploadStatus = document.getElementById('epmUploadStatus');
    const selectedGrid = document.getElementById('epmSelectedGrid');

    const galleryGrid = document.getElementById('epmGalleryGrid');
    const galleryEmpty = document.getElementById('epmGalleryEmpty');

    const previewModal = document.getElementById('epmPreviewModal');
    const previewImg = document.getElementById('epmPreviewImg');
    const previewCloseBtn = document.getElementById('epmPreviewCloseBtn');

    const deleteModal = document.getElementById('epmDeleteModal');
    const cancelDeleteBtn = document.getElementById('epmCancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('epmConfirmDeleteBtn');

    let savedDescription = '';
    let selectedItems = []; // { id, file, url }
    let pendingDeletePath = null;
    let lastTriggerEl = null;
    let isSavingDesc = false;
    let isUploading = false;
    let isDeleting = false;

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

    const formatSize = (bytes) => {
        if (bytes < 1024) return `${bytes} B`;
        if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
        return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
    };

    const renderAvatar = (container, name, photoPath) => {
        if (!container) return;
        const initials = getInitials(name);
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

    const showFeedback = (type, message) => {
        if (!globalFeedback) return;
        globalFeedback.textContent = message;
        globalFeedback.className = `epm-feedback is-${type}`;
        globalFeedback.hidden = false;
    };

    const clearFeedback = () => {
        if (!globalFeedback) return;
        globalFeedback.textContent = '';
        globalFeedback.hidden = true;
    };

    const showUploadError = (message) => {
        if (!uploadError) return;
        uploadError.textContent = message;
        uploadError.hidden = !message;
    };

    const handleApiError = (status, data, fallbackMessage) => {
        if (status === 401) {
            showFeedback('error', 'Your session has expired. Please sign in again.');
            if (loginLink) loginLink.hidden = false;
            return;
        }
        if (status === 403) {
            showFeedback('error', 'Access denied for this engineer resource.');
            return;
        }
        if (status === 404) {
            showFeedback('error', data?.message || 'Requested engineer profile or image was not found.');
            return;
        }
        if (status === 419) {
            showFeedback('error', 'Your CSRF token or session expired. Refresh the page and try again.');
            return;
        }
        if (status === 422) {
            const firstError = data?.errors
                ? Object.values(data.errors).flat().find(Boolean)
                : null;
            showFeedback('error', firstError || data?.message || 'Validation failed.');
            return;
        }
        showFeedback('error', data?.message || fallbackMessage);
    };

    const setSidebarOpen = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('is-open', open);
        backdrop.hidden = !open;
        menuBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    menuBtn?.addEventListener('click', () => setSidebarOpen(!sidebar?.classList.contains('is-open')));
    backdrop?.addEventListener('click', () => setSidebarOpen(false));

    const updateDescriptionState = () => {
        if (!descInput || !descCounter || !saveDescBtn || !resetDescBtn) return;
        const current = descInput.value;
        descCounter.textContent = `${current.length} / 2000`;
        const dirty = current !== savedDescription;
        saveDescBtn.disabled = !dirty || isSavingDesc;
        resetDescBtn.disabled = !dirty || isSavingDesc;
    };

    const renderEngineerInfo = (engineer) => {
        const user = engineer?.user || {};
        const name = user.name || 'Engineer';
        const specialization = (engineer?.specialization || '').trim();
        const items = Array.isArray(engineer?.portfolio_image_items)
            ? engineer.portfolio_image_items
            : [];

        if (sidebarName) sidebarName.textContent = name;
        if (sidebarSpec) sidebarSpec.textContent = specialization || 'Engineer';
        renderAvatar(sidebarAvatar, name, user.profile_photo_path);

        if (overviewName) overviewName.textContent = name;
        if (overviewSpec) overviewSpec.textContent = specialization || '—';
        if (overviewCount) overviewCount.textContent = String(items.length);
    };

    const renderPortfolioDescription = (engineer) => {
        savedDescription = typeof engineer?.portfolio_description === 'string'
            ? engineer.portfolio_description
            : '';
        if (descInput) {
            descInput.value = savedDescription;
        }
        if (descError) descError.textContent = '';
        updateDescriptionState();
    };

    const openImagePreview = (src, alt, triggerEl) => {
        if (!previewModal || !previewImg) return;
        lastTriggerEl = triggerEl || document.activeElement;
        previewImg.src = src;
        previewImg.alt = alt || 'Portfolio image preview';
        previewModal.hidden = false;
        previewCloseBtn?.focus();
    };

    const closeImagePreview = () => {
        if (!previewModal || previewModal.hidden) return;
        previewModal.hidden = true;
        if (previewImg) previewImg.src = '';
        lastTriggerEl?.focus();
        lastTriggerEl = null;
    };

    const openDeleteConfirmation = (path, triggerEl) => {
        if (!deleteModal || !path) return;
        pendingDeletePath = path;
        lastTriggerEl = triggerEl || document.activeElement;
        deleteModal.hidden = false;
        cancelDeleteBtn?.focus();
    };

    const closeDeleteConfirmation = () => {
        if (!deleteModal || deleteModal.hidden) return;
        deleteModal.hidden = true;
        pendingDeletePath = null;
        lastTriggerEl?.focus();
        lastTriggerEl = null;
    };

    previewCloseBtn?.addEventListener('click', closeImagePreview);
    previewModal?.addEventListener('click', (e) => {
        if (e.target === previewModal) closeImagePreview();
    });

    cancelDeleteBtn?.addEventListener('click', closeDeleteConfirmation);
    deleteModal?.addEventListener('click', (e) => {
        if (e.target === deleteModal && !isDeleting) closeDeleteConfirmation();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeImagePreview();
            if (!isDeleting) closeDeleteConfirmation();
            setSidebarOpen(false);
        }
    });

    const renderGallery = (engineer) => {
        if (!galleryGrid || !galleryEmpty) return;
        const items = Array.isArray(engineer?.portfolio_image_items)
            ? engineer.portfolio_image_items.filter((item) => item && typeof item.path === 'string' && typeof item.url === 'string')
            : [];

        galleryGrid.innerHTML = '';

        if (items.length === 0) {
            galleryGrid.hidden = true;
            galleryEmpty.hidden = false;
            return;
        }

        items.forEach((item, index) => {
            const card = document.createElement('article');
            card.className = 'epm-gallery-card';

            const img = document.createElement('img');
            img.src = item.url;
            img.alt = `Portfolio image ${index + 1}`;
            img.className = 'epm-gallery-thumb';
            img.loading = 'lazy';
            img.addEventListener('click', () => openImagePreview(item.url, img.alt, img));

            const footer = document.createElement('div');
            footer.className = 'epm-gallery-footer';

            const actions = document.createElement('div');
            actions.className = 'epm-gallery-actions';

            const previewBtn = document.createElement('button');
            previewBtn.type = 'button';
            previewBtn.className = 'eng-btn eng-btn--outline';
            previewBtn.textContent = 'Preview';
            previewBtn.addEventListener('click', () => openImagePreview(item.url, img.alt, previewBtn));

            const deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.className = 'eng-btn eng-btn--danger';
            deleteBtn.textContent = 'Delete';
            deleteBtn.addEventListener('click', () => openDeleteConfirmation(item.path, deleteBtn));

            actions.appendChild(previewBtn);
            actions.appendChild(deleteBtn);
            footer.appendChild(actions);
            card.appendChild(img);
            card.appendChild(footer);
            galleryGrid.appendChild(card);
        });

        galleryGrid.hidden = false;
        galleryEmpty.hidden = true;
    };

    const revokeSelectedUrls = () => {
        selectedItems.forEach((item) => {
            if (item.url) URL.revokeObjectURL(item.url);
        });
    };

    const renderSelectedImages = () => {
        if (!selectedGrid || !selectionBar || !selectionSummary || !uploadBtn) return;
        selectedGrid.innerHTML = '';

        if (selectedItems.length === 0) {
            selectionBar.hidden = true;
            selectedGrid.hidden = true;
            return;
        }

        const totalBytes = selectedItems.reduce((sum, item) => sum + item.file.size, 0);
        selectionSummary.textContent = `${selectedItems.length} image(s) selected • ${formatSize(totalBytes)}`;
        selectionBar.hidden = false;
        uploadBtn.disabled = isUploading;

        selectedItems.forEach((item) => {
            const card = document.createElement('article');
            card.className = 'epm-selected-card';

            const img = document.createElement('img');
            img.src = item.url;
            img.alt = item.file.name;
            img.className = 'epm-selected-thumb';
            img.addEventListener('click', () => openImagePreview(item.url, item.file.name, img));

            const footer = document.createElement('div');
            footer.className = 'epm-selected-footer';

            const meta = document.createElement('div');
            meta.className = 'epm-selected-meta';

            const nameEl = document.createElement('div');
            nameEl.className = 'epm-selected-name';
            nameEl.textContent = item.file.name;

            const sizeEl = document.createElement('div');
            sizeEl.className = 'epm-selected-size';
            sizeEl.textContent = formatSize(item.file.size);

            meta.appendChild(nameEl);
            meta.appendChild(sizeEl);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'eng-btn eng-btn--outline';
            removeBtn.textContent = 'Remove';
            removeBtn.disabled = isUploading;
            removeBtn.addEventListener('click', () => {
                if (item.url) URL.revokeObjectURL(item.url);
                selectedItems = selectedItems.filter((entry) => entry.id !== item.id);
                showUploadError('');
                renderSelectedImages();
            });

            footer.appendChild(meta);
            footer.appendChild(removeBtn);
            card.appendChild(img);
            card.appendChild(footer);
            selectedGrid.appendChild(card);
        });

        selectedGrid.hidden = false;
    };

    const validateSelectedFiles = (fileList) => {
        const files = Array.from(fileList || []);
        if (files.length === 0) return;

        const errors = [];
        const accepted = [];

        for (const file of files) {
            if (!ALLOWED_TYPES.has(file.type)) {
                errors.push(`${file.name}: unsupported format (use JPG, JPEG, PNG, or WEBP).`);
                continue;
            }
            if (file.size > MAX_BYTES) {
                errors.push(`${file.name}: exceeds the 5 MB (5120 KB) limit.`);
                continue;
            }
            accepted.push(file);
        }

        if (selectedItems.length + accepted.length > MAX_FILES_PER_UPLOAD) {
            errors.push(`Maximum ${MAX_FILES_PER_UPLOAD} images allowed per upload request.`);
            accepted.splice(Math.max(0, MAX_FILES_PER_UPLOAD - selectedItems.length));
        }

        accepted.forEach((file) => {
            selectedItems.push({
                id: `${Date.now()}-${Math.random().toString(36).slice(2)}`,
                file,
                url: URL.createObjectURL(file),
            });
        });

        showUploadError(errors.join(' '));
        renderSelectedImages();
    };

    browseImagesBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!isUploading) fileInput?.click();
    });

    dropzone?.addEventListener('click', (e) => {
        if (e.target.closest('#epmBrowseImagesBtn')) return;
        if (!isUploading) fileInput?.click();
    });

    dropzone?.addEventListener('keydown', (e) => {
        if ((e.key === 'Enter' || e.key === ' ') && !isUploading) {
            e.preventDefault();
            fileInput?.click();
        }
    });

    dropzone?.addEventListener('dragenter', (e) => {
        e.preventDefault();
        if (!isUploading) dropzone.classList.add('is-dragover');
    });

    dropzone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        if (!isUploading) dropzone.classList.add('is-dragover');
    });

    dropzone?.addEventListener('dragleave', (e) => {
        if (!dropzone.contains(e.relatedTarget)) {
            dropzone.classList.remove('is-dragover');
        }
    });

    dropzone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('is-dragover');
        if (!isUploading && e.dataTransfer?.files) {
            validateSelectedFiles(e.dataTransfer.files);
        }
    });

    emptyUploadCtaBtn?.addEventListener('click', () => {
        const targetSection = dropzone?.closest('.epm-card') || dropzone;
        targetSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        window.setTimeout(() => {
            browseImagesBtn?.focus({ preventScroll: true });
        }, 350);
    });

    fileInput?.addEventListener('change', () => {
        if (fileInput.files) {
            validateSelectedFiles(fileInput.files);
            fileInput.value = '';
        }
    });

    clearSelectionBtn?.addEventListener('click', () => {
        if (isUploading) return;
        revokeSelectedUrls();
        selectedItems = [];
        showUploadError('');
        renderSelectedImages();
    });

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

            if (!response.ok) {
                const errData = await response.json().catch(() => ({}));
                if (loadingState) loadingState.hidden = true;
                if (loadError) loadError.hidden = false;
                if (loadErrorText) {
                    loadErrorText.textContent = errData?.message || 'Unable to load portfolio data.';
                }
                if (loginLink) loginLink.hidden = response.status !== 401;
                return;
            }

            const data = await response.json();
            if (!data?.engineer) {
                if (loadingState) loadingState.hidden = true;
                if (loadError) loadError.hidden = false;
                if (loadErrorText) loadErrorText.textContent = 'Unexpected response format from server.';
                return;
            }

            renderEngineerInfo(data.engineer);
            renderPortfolioDescription(data.engineer);
            renderGallery(data.engineer);

            if (loadingState) loadingState.hidden = true;
            if (loadError) loadError.hidden = true;
            if (workspace) workspace.hidden = false;
        } catch (err) {
            if (loadingState) loadingState.hidden = true;
            if (loadError) loadError.hidden = false;
            if (loadErrorText) {
                loadErrorText.textContent = 'Network error while loading portfolio. Please retry.';
            }
        }
    };

    const savePortfolioDescription = async (e) => {
        e.preventDefault();
        if (isSavingDesc || !descInput) return;

        isSavingDesc = true;
        updateDescriptionState();
        if (descError) descError.textContent = '';
        clearFeedback();

        try {
            const response = await fetch(profileEndpoint, {
                method: 'PUT',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    portfolio_description: descInput.value,
                }),
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                if (response.status === 422 && data?.errors?.portfolio_description && descError) {
                    descError.textContent = data.errors.portfolio_description[0];
                }
                handleApiError(response.status, data, 'Unable to update portfolio description.');
                return;
            }

            savedDescription = descInput.value;
            showFeedback('success', data?.message || 'Portfolio description updated successfully.');
            await loadPortfolio();
        } catch (err) {
            showFeedback('error', 'Network error while saving description. Please try again.');
        } finally {
            isSavingDesc = false;
            updateDescriptionState();
        }
    };

    const uploadImages = async () => {
        if (isUploading) return;

        if (selectedItems.length === 0) {
            showUploadError('Please select at least one image before uploading.');
            return;
        }
        if (selectedItems.length > MAX_FILES_PER_UPLOAD) {
            showUploadError(`Maximum ${MAX_FILES_PER_UPLOAD} images allowed per upload.`);
            return;
        }

        isUploading = true;
        uploadBtn.disabled = true;
        clearSelectionBtn.disabled = true;
        showUploadError('');
        clearFeedback();

        if (uploadStatus) {
            uploadStatus.textContent = 'Uploading images...';
            uploadStatus.hidden = false;
        }

        const formData = new FormData();
        selectedItems.forEach((item) => {
            formData.append('images[]', item.file, item.file.name);
        });

        try {
            const response = await fetch(uploadEndpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData,
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                handleApiError(response.status, data, 'Image upload failed.');
                return;
            }

            revokeSelectedUrls();
            selectedItems = [];
            renderSelectedImages();
            showFeedback('success', data?.message || 'Portfolio images uploaded successfully.');
            await loadPortfolio();
        } catch (err) {
            showFeedback('error', 'Network error during upload. Please try again.');
        } finally {
            isUploading = false;
            clearSelectionBtn.disabled = false;
            if (uploadStatus) uploadStatus.hidden = true;
            renderSelectedImages();
        }
    };

    const deletePortfolioImage = async () => {
        if (isDeleting || !pendingDeletePath) return;

        isDeleting = true;
        confirmDeleteBtn.disabled = true;
        cancelDeleteBtn.disabled = true;
        clearFeedback();

        try {
            const response = await fetch(deleteEndpoint, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    image: pendingDeletePath,
                }),
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                handleApiError(response.status, data, 'Unable to delete image.');
                return;
            }

            closeDeleteConfirmation();
            showFeedback('success', data?.message || 'Portfolio image deleted successfully.');
            await loadPortfolio();
        } catch (err) {
            showFeedback('error', 'Network error while deleting image. Please try again.');
        } finally {
            isDeleting = false;
            confirmDeleteBtn.disabled = false;
            cancelDeleteBtn.disabled = false;
        }
    };

    descInput?.addEventListener('input', updateDescriptionState);
    descForm?.addEventListener('submit', savePortfolioDescription);
    resetDescBtn?.addEventListener('click', () => {
        if (descInput) {
            descInput.value = savedDescription;
            if (descError) descError.textContent = '';
            updateDescriptionState();
        }
    });

    uploadBtn?.addEventListener('click', uploadImages);
    confirmDeleteBtn?.addEventListener('click', deletePortfolioImage);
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