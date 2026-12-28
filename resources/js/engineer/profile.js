(function () {
    'use strict';

    const NAME_REGEX = /^[\p{L}\s]+$/u;
    const PHONE_REGEX = /^09[0-9]{8}$/;
    const ALLOWED_PHOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_PHOTO_BYTES = 5 * 1024 * 1024;

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function toStorageUrl(path, base) {
        if (typeof path !== 'string' || !path.trim()) return '';
        const trimmed = path.trim();
        if (/^https?:\/\//i.test(trimmed)) return trimmed;
        const cleanPath = trimmed.replace(/^\/+/, '').replace(/^storage\//, '');
        return `${base}/${cleanPath}`;
    }

    function initialsFrom(name) {
        const parts = String(name || 'E').trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return parts.map((p) => p[0].toUpperCase()).join('') || 'E';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = document.getElementById('engineerProfileApp');
        if (!app) return;

        const profileEndpoint = app.dataset.profileEndpoint;
        const photoEndpoint = app.dataset.photoEndpoint || `${profileEndpoint}/photo`;
        const logoutEndpoint = app.dataset.logoutEndpoint || '/logout';
        const loginUrl = app.dataset.loginUrl || '/login';
        const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');

        const sidebar = document.getElementById('engSidebar');
        const backdrop = document.getElementById('engSidebarBackdrop');
        const menuBtn = document.getElementById('engMenuBtn');
        const signOutBtn = document.getElementById('epSignOutBtn');

        const loadingEl = document.getElementById('epLoadingState');
        const loadErrorEl = document.getElementById('epLoadError');
        const loadErrorText = document.getElementById('epLoadErrorText');
        const loginLink = document.getElementById('epLoginLink');
        const retryBtn = document.getElementById('epRetryBtn');
        const workspaceEl = document.getElementById('epWorkspace');

        const viewCardsEl = document.getElementById('epViewCards');
        const editFormEl = document.getElementById('epEditForm');
        const editBtn = document.getElementById('epEditBtn');
        const cancelBtn = document.getElementById('epCancelBtn');
        const saveBtn = document.getElementById('epSaveBtn');
        const feedbackEl = document.getElementById('epFeedback');

        const photoMenuBtn = document.getElementById('epPhotoMenuBtn');
        const photoMenuEl = document.getElementById('epPhotoMenu');
        const choosePhotoBtn = document.getElementById('epChoosePhotoBtn');
        const removePhotoTriggerBtn = document.getElementById('epRemovePhotoTriggerBtn');
        const photoInputEl = document.getElementById('epPhotoInput');
        const photoStageEl = document.getElementById('epPhotoStage');
        const photoStageLabelEl = document.getElementById('epPhotoStageLabel');
        const savePhotoBtn = document.getElementById('epSavePhotoBtn');
        const cancelPhotoBtn = document.getElementById('epCancelPhotoBtn');
        const photoConfirmEl = document.getElementById('epPhotoConfirm');
        const cancelDeleteBtn = document.getElementById('epCancelDeleteBtn');
        const confirmDeleteBtn = document.getElementById('epConfirmDeleteBtn');

        let currentEngineer = null;
        let isSaving = false;
        let selectedPhotoFile = null;
        let previewObjectUrl = '';
        let isPhotoBusy = false;

        function setAvatar(el, name, photoPath) {
            if (!el) return;
            const initials = initialsFrom(name);
            const url = toStorageUrl(photoPath, storageBase);
            el.innerHTML = '';
            if (url) {
                const img = document.createElement('img');
                img.src = url;
                img.alt = name || 'Engineer';
                img.addEventListener('error', () => {
                    el.innerHTML = `<span>${initials}</span>`;
                });
                el.appendChild(img);
            } else {
                el.innerHTML = `<span>${initials}</span>`;
            }
        }

        function showFeedback(message, type) {
            feedbackEl.textContent = message;
            feedbackEl.className = `ep-feedback is-${type}`;
            feedbackEl.hidden = false;
        }

        function clearFeedback() {
            feedbackEl.hidden = true;
            feedbackEl.textContent = '';
        }

        function clearFieldErrors() {
            editFormEl.querySelectorAll('.ep-field-error').forEach((el) => {
                el.textContent = '';
            });
        }

        function applyFieldErrors(errors) {
            clearFieldErrors();
            if (!errors || typeof errors !== 'object') return;
            Object.entries(errors).forEach(([field, messages]) => {
                const target = editFormEl.querySelector(`[data-error-for="${field}"]`);
                if (target && Array.isArray(messages) && messages.length) {
                    target.textContent = messages[0];
                }
            });
        }

        function closePhotoMenu() {
            if (!photoMenuEl || !photoMenuBtn) return;
            photoMenuEl.hidden = true;
            photoMenuBtn.setAttribute('aria-expanded', 'false');
        }

        function clearSelectedPhotoPreview() {
            selectedPhotoFile = null;
            if (photoInputEl) photoInputEl.value = '';
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = '';
            }
            if (photoStageEl) photoStageEl.hidden = true;
            if (currentEngineer) {
                const u = currentEngineer.user || {};
                setAvatar(document.getElementById('epHeroAvatar'), u.name, u.profile_photo_path);
                setAvatar(document.getElementById('epSidebarAvatar'), u.name, u.profile_photo_path);
            }
        }

        function syncPhotoMenuActions(photoPath) {
            const hasPhoto = typeof photoPath === 'string' && photoPath.trim() !== '';
            if (choosePhotoBtn) {
                choosePhotoBtn.textContent = hasPhoto ? 'Change Photo' : 'Upload Photo';
            }
            if (removePhotoTriggerBtn) {
                removePhotoTriggerBtn.hidden = !hasPhoto;
            }
        }

        function applySyncedPhoto(photoPath, explicitUrl) {
            const name = currentEngineer?.user?.name || 'Engineer';
            const baseUrl = explicitUrl || toStorageUrl(photoPath, storageBase);
            const bustedUrl = baseUrl
                ? `${baseUrl}${baseUrl.includes('?') ? '&' : '?'}t=${Date.now()}`
                : '';

            setAvatar(document.getElementById('epHeroAvatar'), name, bustedUrl);
            setAvatar(document.getElementById('epSidebarAvatar'), name, bustedUrl);
            syncPhotoMenuActions(photoPath);
        }

        function renderPortfolioImages(images, name) {
            const gallery = document.getElementById('epPortfolioGallery');
            const empty = document.getElementById('epPortfolioEmpty');
            const list = Array.isArray(images) ? images : [];

            gallery.innerHTML = '';
            const validUrls = list
                .map((item) => {
                    if (typeof item === 'string') return toStorageUrl(item, storageBase);
                    if (item && typeof item.path === 'string') return toStorageUrl(item.path, storageBase);
                    return '';
                })
                .filter(Boolean);

            if (validUrls.length === 0) {
                gallery.hidden = true;
                empty.hidden = false;
                return;
            }

            validUrls.forEach((url, idx) => {
                const img = document.createElement('img');
                img.src = url;
                img.alt = `${name} portfolio ${idx + 1}`;
                img.loading = 'lazy';
                img.addEventListener('error', () => {
                    img.remove();
                    if (!gallery.children.length) {
                        gallery.hidden = true;
                        empty.hidden = false;
                    }
                });
                gallery.appendChild(img);
            });

            empty.hidden = true;
            gallery.hidden = false;
        }

        function renderEngineer(engineer) {
            currentEngineer = engineer;
            const user = engineer?.user || {};
            const name = user.name || 'Engineer';
            const spec = engineer?.specialization || '';
            const years = engineer?.experience_years;
            const desc = engineer?.portfolio_description || '';

            document.getElementById('epSidebarName').textContent = name;
            document.getElementById('epSidebarSpec').textContent = spec || (user.role || 'Engineer');
            setAvatar(document.getElementById('epSidebarAvatar'), name, user.profile_photo_path);

            document.getElementById('epHeroName').textContent = name;
            const parts = [];
            if (spec) parts.push(spec);
            if (years !== null && years !== undefined && years !== '') {
                parts.push(`${years} Years of Experience`);
            } else {
                parts.push('Experience not specified');
            }
            document.getElementById('epHeroSub').textContent = parts.join(' • ');
            setAvatar(document.getElementById('epHeroAvatar'), name, user.profile_photo_path);
            syncPhotoMenuActions(user.profile_photo_path);

            document.getElementById('epViewName').textContent = name;
            document.getElementById('epViewEmail').textContent = user.email || '—';
            document.getElementById('epViewPhone').textContent = user.phone || '—';
            document.getElementById('epViewSpec').textContent = spec || 'Not specified';
            document.getElementById('epViewExp').textContent =
                years !== null && years !== undefined && years !== '' ? `${years} years` : 'Not specified';
            document.getElementById('epViewDesc').textContent = desc || 'No portfolio description provided.';

            renderPortfolioImages(engineer?.portfolio_images, name);
        }

        function enterEditMode() {
            if (!currentEngineer) return;
            clearFeedback();
            clearFieldErrors();

            const user = currentEngineer.user || {};
            document.getElementById('epInputName').value = user.name || '';
            document.getElementById('epInputEmail').value = user.email || '';
            document.getElementById('epInputPhone').value = user.phone || '';
            document.getElementById('epInputSpec').value = currentEngineer.specialization || '';
            document.getElementById('epInputExp').value =
                currentEngineer.experience_years !== null && currentEngineer.experience_years !== undefined
                    ? String(currentEngineer.experience_years)
                    : '';
            document.getElementById('epInputDesc').value = currentEngineer.portfolio_description || '';

            viewCardsEl.hidden = true;
            editFormEl.hidden = false;
            editBtn.hidden = true;
        }

        function exitEditMode() {
            clearFieldErrors();
            editFormEl.hidden = true;
            viewCardsEl.hidden = false;
            editBtn.hidden = false;
        }

        function validateForm(values) {
            const errors = {};
            if (!values.name) {
                errors.name = ['Full name is required.'];
            } else if (values.name.length > 255 || !NAME_REGEX.test(values.name)) {
                errors.name = ['Full name may only contain letters and spaces (max 255).'];
            }

            if (!values.phone) {
                errors.phone = ['Phone number is required.'];
            } else if (!PHONE_REGEX.test(values.phone)) {
                errors.phone = ['Phone number must match 09XXXXXXXX.'];
            }

            if (values.specialization && values.specialization.length > 255) {
                errors.specialization = ['Specialization may not exceed 255 characters.'];
            }

            if (values.experience_years !== null && (!Number.isInteger(values.experience_years) || values.experience_years < 0)) {
                errors.experience_years = ['Experience years must be an integer of 0 or more.'];
            }

            return errors;
        }

        async function loadProfile() {
            loadingEl.hidden = false;
            loadErrorEl.hidden = true;
            loginLink.hidden = true;
            workspaceEl.hidden = true;

            try {
                const res = await fetch(profileEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                if (res.status === 401 || res.status === 403 || res.status === 419) {
                    loadingEl.hidden = true;
                    loadErrorText.textContent = 'Your session has expired or you do not have permission.';
                    loginLink.href = loginUrl;
                    loginLink.hidden = false;
                    loadErrorEl.hidden = false;
                    return;
                }

                if (!res.ok) {
                    loadingEl.hidden = true;
                    loadErrorText.textContent = 'Unable to load engineer profile.';
                    loadErrorEl.hidden = false;
                    return;
                }

                const payload = await res.json();
                if (!payload?.engineer) {
                    loadingEl.hidden = true;
                    loadErrorText.textContent = 'Engineer profile record was not found.';
                    loadErrorEl.hidden = false;
                    return;
                }

                renderEngineer(payload.engineer);
                loadingEl.hidden = true;
                workspaceEl.hidden = false;
            } catch (_err) {
                loadingEl.hidden = true;
                loadErrorText.textContent = 'Network error while loading profile.';
                loadErrorEl.hidden = false;
            }
        }

        photoMenuBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            if (isPhotoBusy || !photoMenuEl) return;
            const willOpen = photoMenuEl.hidden;
            photoMenuEl.hidden = !willOpen;
            photoMenuBtn.setAttribute('aria-expanded', String(willOpen));
        });

        document.addEventListener('click', (e) => {
            if (photoMenuEl && !photoMenuEl.hidden && !photoMenuEl.contains(e.target) && e.target !== photoMenuBtn) {
                closePhotoMenu();
            }
        });

        choosePhotoBtn?.addEventListener('click', () => {
            closePhotoMenu();
            if (photoConfirmEl) photoConfirmEl.hidden = true;
            photoInputEl?.click();
        });

        photoInputEl?.addEventListener('change', () => {
            const file = photoInputEl.files?.[0];
            if (!file) return;

            if (!ALLOWED_PHOTO_TYPES.includes(file.type)) {
                clearSelectedPhotoPreview();
                showFeedback('Invalid image format. Please select JPG, PNG, or WebP.', 'error');
                return;
            }
            if (file.size > MAX_PHOTO_BYTES) {
                clearSelectedPhotoPreview();
                showFeedback('Image must not exceed 5 MB.', 'error');
                return;
            }

            if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
            selectedPhotoFile = file;
            previewObjectUrl = URL.createObjectURL(file);
            clearFeedback();

            const heroAvatar = document.getElementById('epHeroAvatar');
            if (heroAvatar) {
                heroAvatar.innerHTML = `<img src="${previewObjectUrl}" alt="Selected photo preview">`;
            }
            if (photoStageLabelEl) photoStageLabelEl.textContent = `Preview: ${file.name}`;
            if (photoStageEl) photoStageEl.hidden = false;
        });

        cancelPhotoBtn?.addEventListener('click', () => {
            clearSelectedPhotoPreview();
            clearFeedback();
        });

        savePhotoBtn?.addEventListener('click', async () => {
            if (!selectedPhotoFile || isPhotoBusy) return;

            isPhotoBusy = true;
            savePhotoBtn.disabled = true;
            cancelPhotoBtn.disabled = true;
            savePhotoBtn.textContent = 'Uploading...';
            clearFeedback();

            try {
                const formData = new FormData();
                formData.append('photo', selectedPhotoFile);

                const headers = { Accept: 'application/json' };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(photoEndpoint, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers,
                    body: formData,
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 401 || res.status === 403 || res.status === 419) {
                    showFeedback('Session expired. Please sign in again.', 'error');
                    return;
                }
                if (res.status === 422) {
                    showFeedback(data?.errors?.photo?.[0] || data?.message || 'Invalid image file.', 'error');
                    return;
                }
                if (!res.ok) {
                    showFeedback(data?.message || 'Unable to upload photo. Please try again.', 'error');
                    return;
                }

                const nextPath = data?.profile_photo_path ?? null;
                currentEngineer = {
                    ...currentEngineer,
                    user: { ...(currentEngineer?.user || {}), profile_photo_path: nextPath },
                };

                if (previewObjectUrl) {
                    URL.revokeObjectURL(previewObjectUrl);
                    previewObjectUrl = '';
                }
                selectedPhotoFile = null;
                if (photoInputEl) photoInputEl.value = '';
                if (photoStageEl) photoStageEl.hidden = true;

                applySyncedPhoto(nextPath, data?.profile_photo_url);
                showFeedback(data?.message || 'Profile photo updated successfully.', 'success');
            } catch (_err) {
                showFeedback('Unable to upload photo. Please try again.', 'error');
            } finally {
                isPhotoBusy = false;
                savePhotoBtn.disabled = false;
                cancelPhotoBtn.disabled = false;
                savePhotoBtn.textContent = 'Save Photo';
            }
        });

        removePhotoTriggerBtn?.addEventListener('click', () => {
            closePhotoMenu();
            clearSelectedPhotoPreview();
            if (photoConfirmEl) photoConfirmEl.hidden = false;
        });

        cancelDeleteBtn?.addEventListener('click', () => {
            if (photoConfirmEl) photoConfirmEl.hidden = true;
        });

        confirmDeleteBtn?.addEventListener('click', async () => {
            if (isPhotoBusy) return;

            isPhotoBusy = true;
            confirmDeleteBtn.disabled = true;
            cancelDeleteBtn.disabled = true;
            confirmDeleteBtn.textContent = 'Removing...';
            clearFeedback();

            try {
                const headers = { Accept: 'application/json' };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(photoEndpoint, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers,
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 401 || res.status === 403 || res.status === 419) {
                    showFeedback('Session expired. Please sign in again.', 'error');
                    return;
                }
                if (!res.ok) {
                    showFeedback(data?.message || 'Unable to remove photo. Please try again.', 'error');
                    return;
                }

                currentEngineer = {
                    ...currentEngineer,
                    user: { ...(currentEngineer?.user || {}), profile_photo_path: null },
                };
                if (photoConfirmEl) photoConfirmEl.hidden = true;
                applySyncedPhoto(null, null);
                showFeedback(data?.message || 'Profile photo removed successfully.', 'success');
            } catch (_err) {
                showFeedback('Unable to remove photo. Please try again.', 'error');
            } finally {
                isPhotoBusy = false;
                confirmDeleteBtn.disabled = false;
                cancelDeleteBtn.disabled = false;
                confirmDeleteBtn.textContent = 'Confirm Remove';
            }
        });

        editFormEl?.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (isSaving) return;

            clearFeedback();
            clearFieldErrors();

            const rawExp = document.getElementById('epInputExp').value.trim();
            const rawSpec = document.getElementById('epInputSpec').value.trim();
            const rawDesc = document.getElementById('epInputDesc').value;

            const payload = {
                name: document.getElementById('epInputName').value.trim(),
                phone: document.getElementById('epInputPhone').value.trim(),
                specialization: rawSpec === '' ? null : rawSpec,
                experience_years: rawExp === '' ? null : Number(rawExp),
                portfolio_description: rawDesc.trim() === '' ? null : rawDesc.trim(),
            };

            const clientErrors = validateForm(payload);
            if (Object.keys(clientErrors).length > 0) {
                applyFieldErrors(clientErrors);
                showFeedback('Please fix the highlighted fields before saving.', 'error');
                return;
            }

            isSaving = true;
            saveBtn.disabled = true;
            cancelBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            try {
                const headers = {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(profileEndpoint, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify(payload),
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 422) {
                    applyFieldErrors(data?.errors);
                    showFeedback(data?.message || 'Validation failed.', 'error');
                    return;
                }

                if (res.status === 401 || res.status === 403 || res.status === 419) {
                    showFeedback('Session expired or unauthorized. Please sign in again.', 'error');
                    return;
                }

                if (res.status === 404) {
                    showFeedback('Engineer profile not found.', 'error');
                    return;
                }

                if (!res.ok) {
                    showFeedback('Unexpected server error while saving changes.', 'error');
                    return;
                }

                const refreshed = data?.engineer || {
                    ...currentEngineer,
                    specialization: payload.specialization,
                    experience_years: payload.experience_years,
                    portfolio_description: payload.portfolio_description,
                    user: {
                        ...(currentEngineer?.user || {}),
                        name: payload.name,
                        phone: payload.phone,
                    },
                };

                renderEngineer(refreshed);
                exitEditMode();
                showFeedback(data?.message || 'Profile updated successfully.', 'success');
            } catch (_err) {
                showFeedback('Network error while saving changes. Please retry.', 'error');
            } finally {
                isSaving = false;
                saveBtn.disabled = false;
                cancelBtn.disabled = false;
                saveBtn.textContent = 'Save Changes';
            }
        });

        editBtn?.addEventListener('click', enterEditMode);
        cancelBtn?.addEventListener('click', () => {
            clearFeedback();
            exitEditMode();
        });
        retryBtn?.addEventListener('click', loadProfile);

        menuBtn?.addEventListener('click', () => {
            const open = !sidebar?.classList.contains('is-open');
            sidebar?.classList.toggle('is-open', open);
            if (backdrop) backdrop.hidden = !open;
        });
        backdrop?.addEventListener('click', () => {
            sidebar?.classList.remove('is-open');
            backdrop.hidden = true;
        });

        signOutBtn?.addEventListener('click', async () => {
            try {
                const headers = { Accept: 'application/json' };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;
                await fetch(logoutEndpoint, { method: 'POST', credentials: 'same-origin', headers });
            } finally {
                window.location.href = loginUrl;
            }
        });

        loadProfile();
    });
})();