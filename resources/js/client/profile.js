(function () {
    'use strict';

    const LANG_KEY = 'archora_lang';
    const MAX_PHOTO_BYTES = 2 * 1024 * 1024;
    const ALLOWED_PHOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    const I18N = {
        en: {
            'nav.overview': 'Overview',
            'nav.houses': 'My Houses',
            'nav.projects': 'Projects & Costs',
            'nav.proposals': 'Proposals & Offers',
            'nav.messages': 'Messages & AI',
            'nav.notifications': 'Notifications',
            'nav.profile': 'Profile',
            'dashboard.sidebar.overview': 'Summary & stats',
            'dashboard.sidebar.houses': 'Property profiles',
            'dashboard.sidebar.projects': 'Budgets, designs & estimates',
            'dashboard.sidebar.proposals': 'Bids & execution terms',
            'dashboard.sidebar.messages': 'Chats & design assistant',
            'dashboard.sidebar.notifications': 'Activity updates',
            'dashboard.sidebar.profile': 'Account & preferences',
            'dashboard.pageHeading': 'Client Workspace',
            'dashboard.refresh': 'Refresh',
            'dashboard.landingPage': 'Landing Page',
            'dashboard.edit': 'Edit',
            'dashboard.signOut': 'Sign Out',
            'dashboard.signingOut': 'Signing out...',
            'header.breadcrumb': 'CLIENT SPACE / MY PROFILE',
            'overview.badge': 'CLIENT ACCOUNT',
            'overview.memberSince': 'Member Since',
            'actions.editProfile': 'Edit Profile',
            'actions.saveChanges': 'Save Changes',
            'actions.cancel': 'Cancel',
            'actions.changePassword': 'Change Password',
            'actions.updatePassword': 'Update Password',
            'photo.save': 'Save Photo',
            'photo.change': 'Change Photo',
            'photo.remove': 'Remove Photo',
            'photo.invalidType': 'Only JPEG, PNG, and WebP images are allowed.',
            'photo.tooLarge': 'Profile photo must not exceed 2MB.',
            'photo.confirmRemove': 'Are you sure you want to remove your profile photo?',
            'sec02.title': 'PERSONAL INFORMATION',
            'sec03.title': 'DESIGN PREFERENCES',
            'sec04.title': 'ACCOUNT SECURITY',
            'fields.name': 'Full Name',
            'fields.email': 'Email Address',
            'fields.phone': 'Phone Number',
            'fields.city': 'City',
            'fields.role': 'Account Role',
            'fields.preferredStyle': 'Preferred Architectural Style',
            'fields.password': 'Password',
            'security.protected': 'Your password is securely protected.',
            'hints.phone': 'Format: 09 followed by 8 digits (optional).',
            'hints.style': 'Single style only.',
            'passwordModal.title': 'Change Password',
            'passwordModal.current': 'Current Password',
            'passwordModal.new': 'New Password',
            'passwordModal.confirm': 'Confirm New Password',
        },
        ar: {
            'nav.overview': 'نظرة عامة',
            'nav.houses': 'منازلي',
            'nav.projects': 'المشاريع والتكاليف',
            'nav.proposals': 'العروض والمقترحات',
            'nav.messages': 'الرسائل والذكاء الاصطناعي',
            'nav.notifications': 'الإشعارات',
            'nav.profile': 'الملف الشخصي',
            'dashboard.sidebar.overview': 'ملخص وإحصاءات',
            'dashboard.sidebar.houses': 'ملفات العقارات',
            'dashboard.sidebar.projects': 'الميزانيات والتصاميم والتقديرات',
            'dashboard.sidebar.proposals': 'الطلبات وشروط التنفيذ',
            'dashboard.sidebar.messages': 'المحادثات ومساعد التصميم',
            'dashboard.sidebar.notifications': 'تحديثات النشاط',
            'dashboard.sidebar.profile': 'الحساب والتفضيلات',
            'dashboard.pageHeading': 'مساحة العميل',
            'dashboard.refresh': 'تحديث',
            'dashboard.landingPage': 'الصفحة الرئيسية',
            'dashboard.edit': 'تعديل',
            'dashboard.signOut': 'تسجيل الخروج',
            'dashboard.signingOut': 'جارٍ تسجيل الخروج...',
            'header.breadcrumb': 'مساحة العميل / ملفي الشخصي',
            'overview.badge': 'حساب عميل',
            'overview.memberSince': 'عضو منذ',
            'actions.editProfile': 'تعديل الملف',
            'actions.saveChanges': 'حفظ التغييرات',
            'actions.cancel': 'إلغاء',
            'actions.changePassword': 'تغيير كلمة المرور',
            'actions.updatePassword': 'تحديث كلمة المرور',
            'photo.save': 'حفظ الصورة',
            'photo.change': 'تغيير الصورة',
            'photo.remove': 'إزالة الصورة',
            'photo.invalidType': 'يُسمح فقط بصور JPEG و PNG و WebP.',
            'photo.tooLarge': 'يجب ألا يتجاوز حجم الصورة 2 ميجابايت.',
            'photo.confirmRemove': 'هل أنت متأكد من إزالة الصورة الشخصية؟',
            'sec02.title': 'المعلومات الشخصية',
            'sec03.title': 'تفضيلات التصميم',
            'sec04.title': 'أمان الحساب',
            'fields.name': 'الاسم الكامل',
            'fields.email': 'البريد الإلكتروني',
            'fields.phone': 'رقم الجوال',
            'fields.city': 'المدينة',
            'fields.role': 'نوع الحساب',
            'fields.preferredStyle': 'الطراز المعماري المفضل',
            'fields.password': 'كلمة المرور',
            'security.protected': 'كلمة المرور الخاصة بك محمية بأمان.',
            'hints.phone': 'الصيغة: 09 متبوعة بـ 8 أرقام (اختياري).',
            'hints.style': 'طراز واحد فقط.',
            'passwordModal.title': 'تغيير كلمة المرور',
            'passwordModal.current': 'كلمة المرور الحالية',
            'passwordModal.new': 'كلمة المرور الجديدة',
            'passwordModal.confirm': 'تأكيد كلمة المرور الجديدة',
        },
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function getCurrentLang() {
        return document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
    }

    async function persistLocale(locale) {
        const response = await fetch('/locale', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'text/html',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: new URLSearchParams({ locale }),
        });

        if (!response.ok) {
            throw new Error(`Locale update failed with status ${response.status}.`);
        }
    }

    function applyLang(lang) {
        const normalized = lang === 'ar' ? 'ar' : 'en';
        document.documentElement.setAttribute('lang', normalized);
        document.documentElement.setAttribute('dir', normalized === 'ar' ? 'rtl' : 'ltr');
        localStorage.setItem(LANG_KEY, normalized);
        persistLocale(normalized).catch((error) => {
            console.error('Unable to persist the selected locale.', error);
        });

        const dict = I18N[normalized];
        const pageHeading = document.querySelector('.dashboard-shell > div > header h1');
        if (pageHeading) pageHeading.dataset.i18n = 'dashboard.pageHeading';

        const landingLink = document.querySelector('.dashboard-shell > div > header a');
        if (landingLink) landingLink.dataset.i18n = 'dashboard.landingPage';

        document.querySelectorAll('[data-i18n]').forEach((el) => {
            const key = el.getAttribute('data-i18n');
            if (!key || !dict[key]) return;

            if (key === 'dashboard.landingPage') {
                const textNode = Array.from(el.childNodes).find((node) =>
                    node.nodeType === Node.TEXT_NODE && node.textContent.trim()
                );
                if (textNode) textNode.textContent = ` ${dict[key]} `;
                return;
            }

            el.textContent = dict[key];
        });

        document.querySelectorAll('.lang-btn').forEach((btn) => {
            btn.classList.toggle('is-active', btn.dataset.lang === normalized);
        });

    }

    function computeInitials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return parts.map((p) => p.charAt(0).toUpperCase()).join('') || 'A';
    }

    function clearErrors(container) {
        container.querySelectorAll('.field-error').forEach((el) => { el.textContent = ''; });
    }

    function setErrors(container, errors) {
        clearErrors(container);
        if (!errors) return;
        Object.entries(errors).forEach(([field, messages]) => {
            const el = container.querySelector(`[data-error-for="${field}"]`);
            if (el && Array.isArray(messages) && messages.length) {
                el.textContent = messages[0];
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        applyLang(localStorage.getItem(LANG_KEY) || document.documentElement.getAttribute('lang') || 'en');

        document.querySelectorAll('.lang-btn').forEach((btn) => {
            btn.addEventListener('click', () => applyLang(btn.dataset.lang));
        });

        const workspace = document.querySelector('.profile-workspace');
        const successBanner = document.getElementById('profileAlertSuccess');
        const errorBanner = document.getElementById('profileAlertError');

        // Profile Photo Upload, Removal & Lightbox Preview
        const photoInput = document.getElementById('profilePhotoInput');
        const changePhotoBtn = document.getElementById('changePhotoBtn');
        const stagedActions = document.getElementById('photoStagedActions');
        const savePhotoBtn = document.getElementById('savePhotoBtn');
        const cancelPhotoBtn = document.getElementById('cancelPhotoBtn');
        const removePhotoBtn = document.getElementById('removePhotoBtn');
        const photoErrorText = document.getElementById('photoErrorText');
        const avatarImg = document.getElementById('profileAvatarImg');
        const avatarInitials = document.getElementById('profileAvatarInitials');

        const lightboxModal = document.getElementById('photoLightboxModal');
        const lightboxImg = document.getElementById('photoLightboxImg');
        const lightboxBackdrop = document.getElementById('photoLightboxBackdrop');
        const closeLightboxBtn = document.getElementById('closePhotoLightboxBtn');
        const lightboxChangeBtn = document.getElementById('lightboxChangePhotoBtn');
        const lightboxRemoveBtn = document.getElementById('lightboxRemovePhotoBtn');

        let savedPhotoUrl = workspace?.dataset.savedPhotoUrl || '';
        let activePhotoUrl = savedPhotoUrl;
        let previewObjectUrl = null;
        let selectedFile = null;

        const revokePreview = () => {
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }
        };

        const syncLightboxState = (url) => {
            const hasPhoto = Boolean(url);
            if (avatarImg) avatarImg.classList.toggle('is-viewable', hasPhoto);
            if (lightboxImg) {
                if (hasPhoto) {
                    lightboxImg.src = url;
                    lightboxImg.hidden = false;
                } else {
                    lightboxImg.removeAttribute('src');
                    lightboxImg.hidden = true;
                }
            }
            if (lightboxRemoveBtn) lightboxRemoveBtn.hidden = !hasPhoto;
        };

        const renderAvatarState = (url) => {
            activePhotoUrl = url || '';
            if (activePhotoUrl) {
                if (avatarImg) {
                    avatarImg.src = activePhotoUrl;
                    avatarImg.hidden = false;
                }
                if (avatarInitials) avatarInitials.hidden = true;
                if (removePhotoBtn) removePhotoBtn.hidden = false;
            } else {
                if (avatarImg) {
                    avatarImg.removeAttribute('src');
                    avatarImg.hidden = true;
                }
                if (avatarInitials) avatarInitials.hidden = false;
                if (removePhotoBtn) removePhotoBtn.hidden = true;
            }
            syncLightboxState(activePhotoUrl);
        };

        const openLightbox = () => {
            if (!lightboxModal || !activePhotoUrl || avatarImg?.hidden) return;
            syncLightboxState(activePhotoUrl);
            lightboxModal.hidden = false;
            document.body.style.overflow = 'hidden';
            closeLightboxBtn?.focus();
        };

        const closeLightbox = (restoreFocus = false) => {
            if (!lightboxModal || lightboxModal.hidden) return;
            lightboxModal.hidden = true;
            document.body.style.overflow = '';
            if (restoreFocus && activePhotoUrl && avatarImg && !avatarImg.hidden) {
                avatarImg.focus();
            }
        };

        syncLightboxState(savedPhotoUrl);

        avatarImg?.addEventListener('click', openLightbox);
        avatarImg?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openLightbox();
            }
        });

        closeLightboxBtn?.addEventListener('click', () => closeLightbox(true));
        lightboxBackdrop?.addEventListener('click', () => closeLightbox(true));

        lightboxChangeBtn?.addEventListener('click', () => {
            closeLightbox(false);
            if (photoErrorText) photoErrorText.textContent = '';
            photoInput?.click();
        });

        lightboxRemoveBtn?.addEventListener('click', () => {
            closeLightbox(false);
            removePhotoBtn?.click();
        });

        changePhotoBtn?.addEventListener('click', () => {
            if (photoErrorText) photoErrorText.textContent = '';
            photoInput?.click();
        });

        photoInput?.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;

            const dict = I18N[getCurrentLang()];
            if (!ALLOWED_PHOTO_TYPES.includes(file.type)) {
                photoInput.value = '';
                selectedFile = null;
                if (photoErrorText) photoErrorText.textContent = dict['photo.invalidType'];
                return;
            }

            if (file.size > MAX_PHOTO_BYTES) {
                photoInput.value = '';
                selectedFile = null;
                if (photoErrorText) photoErrorText.textContent = dict['photo.tooLarge'];
                return;
            }

            revokePreview();
            selectedFile = file;
            previewObjectUrl = URL.createObjectURL(file);
            if (photoErrorText) photoErrorText.textContent = '';
            renderAvatarState(previewObjectUrl);
            if (stagedActions) stagedActions.hidden = false;
        });

        cancelPhotoBtn?.addEventListener('click', () => {
            selectedFile = null;
            if (photoInput) photoInput.value = '';
            if (photoErrorText) photoErrorText.textContent = '';
            revokePreview();
            renderAvatarState(savedPhotoUrl);
            if (stagedActions) stagedActions.hidden = true;
        });

        savePhotoBtn?.addEventListener('click', async () => {
            if (!selectedFile || savePhotoBtn.disabled) return;
            const uploadUrl = workspace?.dataset.photoUploadUrl;
            if (!uploadUrl) return;

            if (photoErrorText) photoErrorText.textContent = '';
            if (successBanner) successBanner.hidden = true;
            if (errorBanner) errorBanner.hidden = true;

            savePhotoBtn.disabled = true;
            if (cancelPhotoBtn) cancelPhotoBtn.disabled = true;
            if (changePhotoBtn) changePhotoBtn.disabled = true;
            if (lightboxChangeBtn) lightboxChangeBtn.disabled = true;
            if (lightboxRemoveBtn) lightboxRemoveBtn.disabled = true;

            try {
                const body = new FormData();
                body.append('photo', selectedFile);

                const res = await fetch(uploadUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body,
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const msg = data.errors?.photo?.[0] || data.message || 'Unable to upload profile photo.';
                    if (photoErrorText) photoErrorText.textContent = msg;
                    return;
                }

                savedPhotoUrl = data.photo_url || savedPhotoUrl;
                selectedFile = null;
                if (photoInput) photoInput.value = '';
                revokePreview();
                renderAvatarState(savedPhotoUrl);
                if (stagedActions) stagedActions.hidden = true;

                if (successBanner) {
                    successBanner.textContent = data.message || 'Profile photo updated successfully.';
                    successBanner.hidden = false;
                }
            } catch (_err) {
                if (photoErrorText) photoErrorText.textContent = 'Network error while uploading photo.';
            } finally {
                savePhotoBtn.disabled = false;
                if (cancelPhotoBtn) cancelPhotoBtn.disabled = false;
                if (changePhotoBtn) changePhotoBtn.disabled = false;
                if (lightboxChangeBtn) lightboxChangeBtn.disabled = false;
                if (lightboxRemoveBtn) lightboxRemoveBtn.disabled = false;
            }
        });

        removePhotoBtn?.addEventListener('click', async () => {
            if (removePhotoBtn.disabled) return;
            const destroyUrl = workspace?.dataset.photoDestroyUrl;
            if (!destroyUrl) return;

            const dict = I18N[getCurrentLang()];
            if (!window.confirm(dict['photo.confirmRemove'])) return;

            if (photoErrorText) photoErrorText.textContent = '';
            if (successBanner) successBanner.hidden = true;
            if (errorBanner) errorBanner.hidden = true;

            removePhotoBtn.disabled = true;
            if (changePhotoBtn) changePhotoBtn.disabled = true;
            if (lightboxChangeBtn) lightboxChangeBtn.disabled = true;
            if (lightboxRemoveBtn) lightboxRemoveBtn.disabled = true;

            try {
                const res = await fetch(destroyUrl, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    if (photoErrorText) photoErrorText.textContent = data.message || 'Unable to remove profile photo.';
                    return;
                }

                savedPhotoUrl = '';
                selectedFile = null;
                if (photoInput) photoInput.value = '';
                revokePreview();
                renderAvatarState('');
                if (stagedActions) stagedActions.hidden = true;

                if (successBanner) {
                    successBanner.textContent = data.message || 'Profile photo removed successfully.';
                    successBanner.hidden = false;
                }
            } catch (_err) {
                if (photoErrorText) photoErrorText.textContent = 'Network error while removing photo.';
            } finally {
                removePhotoBtn.disabled = false;
                if (changePhotoBtn) changePhotoBtn.disabled = false;
                if (lightboxChangeBtn) lightboxChangeBtn.disabled = false;
                if (lightboxRemoveBtn) lightboxRemoveBtn.disabled = false;
            }
        });

        // Existing Profile Form
        const form = document.getElementById('clientProfileForm');
        const editBtn = document.getElementById('editProfileBtn');
        const cancelBtn = document.getElementById('cancelEditBtn');
        const saveBtn = document.getElementById('saveProfileBtn');
        const actionsBar = document.getElementById('profileActionsBar');
        const styleInput = document.getElementById('preferredStyle');
        const presetButtons = Array.from(document.querySelectorAll('[data-style-preset]'));

        const editableInputs = [
            document.getElementById('profileName'),
            document.getElementById('profileEmail'),
            document.getElementById('profilePhone'),
            document.getElementById('profileCity'),
            styleInput,
        ].filter(Boolean);

        let snapshot = Object.fromEntries(editableInputs.map((i) => [i.name, i.value]));
        let isEditing = false;

        const syncPresets = () => {
            const currentVal = (styleInput?.value || '').trim().toLowerCase();
            presetButtons.forEach((btn) => {
                btn.classList.toggle('is-selected', currentVal !== '' && btn.dataset.stylePreset.toLowerCase() === currentVal);
            });
        };
        syncPresets();

        const setEditing = (editing) => {
            isEditing = editing;
            editableInputs.forEach((input) => { input.disabled = !editing; });
            presetButtons.forEach((btn) => { btn.disabled = !editing; });
            if (actionsBar) actionsBar.hidden = !editing;
            if (editBtn) editBtn.hidden = editing;
        };

        setEditing(false);

        editBtn?.addEventListener('click', () => {
            snapshot = Object.fromEntries(editableInputs.map((i) => [i.name, i.value]));
            clearErrors(form);
            setEditing(true);
        });

        cancelBtn?.addEventListener('click', () => {
            editableInputs.forEach((i) => {
                if (Object.prototype.hasOwnProperty.call(snapshot, i.name)) {
                    i.value = snapshot[i.name];
                }
            });
            clearErrors(form);
            syncPresets();
            setEditing(false);
        });

        presetButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!isEditing || !styleInput) return;
                styleInput.value = btn.dataset.stylePreset;
                syncPresets();
            });
        });

        styleInput?.addEventListener('input', syncPresets);

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!isEditing || saveBtn?.disabled) return;

            clearErrors(form);
            if (successBanner) successBanner.hidden = true;
            if (errorBanner) errorBanner.hidden = true;

            saveBtn.disabled = true;
            if (cancelBtn) cancelBtn.disabled = true;

            try {
                const payload = {
                    name: document.getElementById('profileName')?.value ?? '',
                    email: document.getElementById('profileEmail')?.value ?? '',
                    phone: document.getElementById('profilePhone')?.value ?? '',
                    city: document.getElementById('profileCity')?.value ?? '',
                    preferred_style: styleInput?.value ?? '',
                };

                const res = await fetch(form.action, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 422) {
                    setErrors(form, data.errors || {});
                    if (errorBanner) {
                        errorBanner.textContent = data.message || 'Please fix the highlighted fields.';
                        errorBanner.hidden = false;
                    }
                    return;
                }

                if (!res.ok) {
                    if (errorBanner) {
                        errorBanner.textContent = data.message || 'Unable to save profile changes.';
                        errorBanner.hidden = false;
                    }
                    return;
                }

                const profile = data.profile || payload;
                if (avatarInitials) avatarInitials.textContent = computeInitials(profile.name);

                const ovName = document.getElementById('overviewName');
                const ovEmail = document.getElementById('overviewEmail');
                const lbTitle = document.getElementById('photoLightboxTitle');
                const lbSubtitle = document.querySelector('.photo-lightbox-subtitle');
                if (ovName) ovName.textContent = profile.name;
                if (ovEmail) ovEmail.textContent = profile.email;
                if (lbTitle) lbTitle.textContent = profile.name;
                if (lbSubtitle) lbSubtitle.textContent = profile.email;

                editableInputs.forEach((input) => {
                    if (Object.prototype.hasOwnProperty.call(profile, input.name)) {
                        input.value = profile[input.name] ?? '';
                    }
                });
                snapshot = Object.fromEntries(editableInputs.map((i) => [i.name, i.value]));

                syncPresets();
                setEditing(false);

                if (successBanner) {
                    successBanner.textContent = data.message || 'Profile updated successfully.';
                    successBanner.hidden = false;
                }
            } catch (_err) {
                if (errorBanner) {
                    errorBanner.textContent = 'Network error while saving profile changes.';
                    errorBanner.hidden = false;
                }
            } finally {
                saveBtn.disabled = false;
                if (cancelBtn) cancelBtn.disabled = false;
            }
        });

        // Password Modal
        const pwModal = document.getElementById('passwordModal');
        const pwForm = document.getElementById('changePasswordForm');
        const pwError = document.getElementById('passwordModalError');
        const pwSaveBtn = document.getElementById('savePasswordBtn');

        const togglePwModal = (open) => {
            if (!pwModal) return;
            pwModal.hidden = !open;
            if (!open && pwForm) {
                pwForm.reset();
                clearErrors(pwForm);
                if (pwError) pwError.hidden = true;
            }
        };

        document.getElementById('openPasswordModalBtn')?.addEventListener('click', () => togglePwModal(true));
        document.getElementById('closePasswordModalBtn')?.addEventListener('click', () => togglePwModal(false));
        document.getElementById('cancelPasswordBtn')?.addEventListener('click', () => togglePwModal(false));
        document.getElementById('passwordModalBackdrop')?.addEventListener('click', () => togglePwModal(false));

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            if (lightboxModal && !lightboxModal.hidden) {
                closeLightbox(true);
                return;
            }
            if (pwModal && !pwModal.hidden) {
                togglePwModal(false);
            }
        });

        pwForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!pwSaveBtn || pwSaveBtn.disabled) return;

            clearErrors(pwForm);
            if (pwError) pwError.hidden = true;
            pwSaveBtn.disabled = true;

            try {
                const payload = {
                    current_password: document.getElementById('currentPassword')?.value ?? '',
                    password: document.getElementById('newPassword')?.value ?? '',
                    password_confirmation: document.getElementById('confirmNewPassword')?.value ?? '',
                };

                const res = await fetch(pwForm.action, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    setErrors(pwForm, data.errors || {});
                    if (pwError) {
                        pwError.textContent = data.message || 'Unable to update password.';
                        pwError.hidden = false;
                    }
                    return;
                }

                togglePwModal(false);
                if (successBanner) {
                    successBanner.textContent = data.message || 'Password updated successfully.';
                    successBanner.hidden = false;
                }
            } catch (_err) {
                if (pwError) {
                    pwError.textContent = 'Network error while updating password.';
                    pwError.hidden = false;
                }
            } finally {
                pwSaveBtn.disabled = false;
            }
        });
    });
})();