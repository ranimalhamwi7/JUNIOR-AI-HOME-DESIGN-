(function () {
    'use strict';

    const LANG_STORAGE_KEY = 'archora_lang';
    const NAME_REGEX = /^[\p{L}\s]+$/u;
    const PHONE_REGEX = /^09[0-9]{8}$/;
    const ALLOWED_PHOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_PHOTO_BYTES = 5 * 1024 * 1024;

    const I18N = {
        en: {
            'ep.pageTitle': 'My Professional Profile — ARCHORA',
            'brand.name': 'ARCHORA',
            'brand.subtitle': 'Engineer workspace',
            'nav.ariaLabel': 'Engineer workspace navigation',
            'nav.dashboard': 'Dashboard',
            'nav.profile': 'My Profile',
            'nav.portfolio': 'Portfolio',
            'nav.managePortfolio': 'Manage Portfolio',
            'nav.messages': 'Messages',
            'lang.ariaLabel': 'Language switcher',
            'role.engineer': 'Engineer',
            'controls.signOut': 'Sign Out',
            'controls.menuToggle': 'Toggle navigation',
            'ep.breadcrumb': 'Workspace / Engineer Profile',
            'ep.title': 'My Professional Profile',
            'ep.subtitle': 'Manage your personal information and professional identity within ARCHORA.',
            'ep.loading': 'Loading profile...',
            'ep.loadError': 'Unable to load your profile.',
            'ep.signInAgain': 'Sign in again',
            'ep.heroAriaLabel': 'Engineer profile summary',
            'ep.photoOptionsAria': 'Profile photo options',
            'ep.uploadPhoto': 'Upload Photo',
            'ep.changePhoto': 'Change Photo',
            'ep.removePhoto': 'Remove Photo',
            'ep.eyebrow': 'ARCHORA ENGINEER',
            'ep.previewSelected': 'Preview selected',
            'ep.savePhoto': 'Save Photo',
            'ep.uploadingPhoto': 'Uploading...',
            'ep.confirmRemovePhoto': 'Remove current profile photo?',
            'ep.keepPhoto': 'Keep',
            'ep.confirmRemove': 'Confirm Remove',
            'ep.removingPhoto': 'Removing...',
            'ep.editProfile': 'Edit Profile',
            'ep.personalTitle': 'Personal Information',
            'ep.personalSub': 'Your account and contact details.',
            'ep.editPersonalSub': 'Update your name and phone number.',
            'ep.fullName': 'Full Name',
            'ep.email': 'Email Address',
            'ep.readOnly': 'Read-only',
            'ep.phone': 'Phone Number',
            'ep.profTitle': 'Professional Details',
            'ep.profSub': 'Your architectural expertise and experience.',
            'ep.editProfSub': 'Update your specialization, experience, and description.',
            'ep.specialization': 'Specialization',
            'ep.experience': 'Years of Experience',
            'ep.portfolioDesc': 'Portfolio Description',
            'ep.saveChanges': 'Save Changes',
            'ep.saving': 'Saving...',
            'ep.portfolioHighlights': 'Portfolio Highlights',
            'ep.portfolioSub': 'A preview of your architectural work.',
            'ep.emptyPortfolioTitle': 'No portfolio images yet',
            'ep.emptyPortfolioSub': 'Your architectural work will appear here once images are added to your portfolio.',
            'common.retry': 'Retry',
            'common.cancel': 'Cancel',
            'notSpecified': 'Not specified',
            'expNotSpecified': 'Experience not specified',
            'yearsSuffix': (n) => `${n} Years of Experience`,
            'yearsShort': (n) => `${n} years`,
            'noDesc': 'No portfolio description provided.',
            'previewPrefix': (name) => `Preview: ${name}`,
            'portfolioAlt': (name, idx) => `${name} portfolio ${idx}`,
            'sessionExpired': 'Your session has expired or you do not have permission.',
            'sessionShort': 'Session expired. Please sign in again.',
            'sessionUnauth': 'Session expired or unauthorized. Please sign in again.',
            'missingProfile': 'Engineer profile record was not found.',
            'profileNotFound': 'Engineer profile not found.',
            'networkLoadError': 'Network error while loading profile.',
            'invalidPhotoType': 'Invalid image format. Please select JPG, PNG, or WebP.',
            'photoTooLarge': 'Image must not exceed 5 MB.',
            'invalidPhotoFile': 'Invalid image file.',
            'uploadFailed': 'Unable to upload photo. Please try again.',
            'photoUpdated': 'Profile photo updated successfully.',
            'removePhotoFailed': 'Unable to remove photo. Please try again.',
            'photoRemoved': 'Profile photo removed successfully.',
            'fixFields': 'Please fix the highlighted fields before saving.',
            'validationFailed': 'Validation failed.',
            'saveFailed': 'Unexpected server error while saving changes.',
            'saveNetworkError': 'Network error while saving changes. Please retry.',
            'profileUpdated': 'Profile updated successfully.',
            'errNameRequired': 'Full name is required.',
            'errNameFormat': 'Full name may only contain letters and spaces (max 255).',
            'errPhoneRequired': 'Phone number is required.',
            'errPhoneFormat': 'Phone number must match 09XXXXXXXX.',
            'errSpecMax': 'Specialization may not exceed 255 characters.',
            'errExpInt': 'Experience years must be an integer of 0 or more.',
        },
        ar: {
            'ep.pageTitle': 'ملفي المهني — أركورا',
            'brand.name': 'أركورا',
            'brand.subtitle': 'مساحة عمل المهندس',
            'nav.ariaLabel': 'تنقل مساحة عمل المهندس',
            'nav.dashboard': 'لوحة التحكم',
            'nav.profile': 'ملفي الشخصي',
            'nav.portfolio': 'معرض الأعمال',
            'nav.managePortfolio': 'إدارة المعرض',
            'nav.messages': 'الرسائل',
            'lang.ariaLabel': 'مبدل اللغة',
            'role.engineer': 'مهندس',
            'controls.signOut': 'تسجيل الخروج',
            'controls.menuToggle': 'تبديل القائمة',
            'ep.breadcrumb': 'مساحة العمل / ملف المهندس',
            'ep.title': 'ملفي المهني',
            'ep.subtitle': 'إدارة معلوماتك الشخصية وهويتك المهنية داخل أركورا.',
            'ep.loading': 'جاري تحميل الملف الشخصي...',
            'ep.loadError': 'تعذر تحميل ملفك الشخصي.',
            'ep.signInAgain': 'تسجيل الدخول مرة أخرى',
            'ep.heroAriaLabel': 'ملخص ملف المهندس',
            'ep.photoOptionsAria': 'خيارات الصورة الشخصية',
            'ep.uploadPhoto': 'رفع صورة',
            'ep.changePhoto': 'تغيير الصورة',
            'ep.removePhoto': 'إزالة الصورة',
            'ep.eyebrow': 'مهندس أركورا',
            'ep.previewSelected': 'معاينة الصورة المحددة',
            'ep.savePhoto': 'حفظ الصورة',
            'ep.uploadingPhoto': 'جاري الرفع...',
            'ep.confirmRemovePhoto': 'إزالة الصورة الشخصية الحالية؟',
            'ep.keepPhoto': 'إبقاء',
            'ep.confirmRemove': 'تأكيد الإزالة',
            'ep.removingPhoto': 'جاري الإزالة...',
            'ep.editProfile': 'تعديل الملف',
            'ep.personalTitle': 'المعلومات الشخصية',
            'ep.personalSub': 'بيانات الحساب والتواصل الخاصة بك.',
            'ep.editPersonalSub': 'تحديث الاسم ورقم الهاتف.',
            'ep.fullName': 'الاسم الكامل',
            'ep.email': 'البريد الإلكتروني',
            'ep.readOnly': 'للقراءة فقط',
            'ep.phone': 'رقم الهاتف',
            'ep.profTitle': 'التفاصيل المهنية',
            'ep.profSub': 'خبرتك المعمارية وسنوات العمل.',
            'ep.editProfSub': 'تحديث التخصص والخبرة والوصف.',
            'ep.specialization': 'التخصص',
            'ep.experience': 'سنوات الخبرة',
            'ep.portfolioDesc': 'وصف المعرض',
            'ep.saveChanges': 'حفظ التغييرات',
            'ep.saving': 'جاري الحفظ...',
            'ep.portfolioHighlights': 'مقتطفات من المعرض',
            'ep.portfolioSub': 'معاينة لأعمالك المعمارية.',
            'ep.emptyPortfolioTitle': 'لا توجد صور في المعرض بعد',
            'ep.emptyPortfolioSub': 'ستظهر أعمالك المعمارية هنا بمجرد إضافة صور إلى معرضك.',
            'common.retry': 'إعادة المحاولة',
            'common.cancel': 'إلغاء',
            'notSpecified': 'غير محدد',
            'expNotSpecified': 'الخبرة غير محددة',
            'yearsSuffix': (n) => `${n} سنوات خبرة`,
            'yearsShort': (n) => `${n} سنوات`,
            'noDesc': 'لا يوجد وصف للمعرض.',
            'previewPrefix': (name) => `معاينة: ${name}`,
            'portfolioAlt': (name, idx) => `معرض ${name} ${idx}`,
            'sessionExpired': 'انتهت الجلسة أو لا تملك الصلاحية.',
            'sessionShort': 'انتهت الجلسة. يرجى تسجيل الدخول مرة أخرى.',
            'sessionUnauth': 'انتهت الجلسة أو غير مصرح. يرجى تسجيل الدخول مرة أخرى.',
            'missingProfile': 'لم يتم العثور على سجل ملف المهندس.',
            'profileNotFound': 'ملف المهندس غير موجود.',
            'networkLoadError': 'خطأ في الشبكة أثناء تحميل الملف الشخصي.',
            'invalidPhotoType': 'صيغة الصورة غير صالحة. يرجى اختيار JPG أو PNG أو WebP.',
            'photoTooLarge': 'يجب ألا يتجاوز حجم الصورة 5 ميجابايت.',
            'invalidPhotoFile': 'ملف الصورة غير صالح.',
            'uploadFailed': 'تعذر رفع الصورة. حاول مرة أخرى.',
            'photoUpdated': 'تم تحديث الصورة الشخصية بنجاح.',
            'removePhotoFailed': 'تعذر إزالة الصورة. حاول مرة أخرى.',
            'photoRemoved': 'تمت إزالة الصورة الشخصية بنجاح.',
            'fixFields': 'يرجى تصحيح الحقول المحددة قبل الحفظ.',
            'validationFailed': 'فشل التحقق من البيانات.',
            'saveFailed': 'خطأ غير متوقع في الخادم أثناء حفظ التغييرات.',
            'saveNetworkError': 'خطأ في الشبكة أثناء حفظ التغييرات. أعد المحاولة.',
            'profileUpdated': 'تم تحديث الملف الشخصي بنجاح.',
            'errNameRequired': 'الاسم الكامل مطلوب.',
            'errNameFormat': 'يجب أن يحتوي الاسم الكامل على أحرف ومسافات فقط (بحد أقصى 255).',
            'errPhoneRequired': 'رقم الهاتف مطلوب.',
            'errPhoneFormat': 'يجب أن يطابق رقم الهاتف الصيغة 09XXXXXXXX.',
            'errSpecMax': 'يجب ألا يتجاوز التخصص 255 حرفاً.',
            'errExpInt': 'يجب أن تكون سنوات الخبرة عدداً صحيحاً 0 أو أكثر.',
        },
    };

    function getSavedLang() {
        try {
            const saved = window.localStorage.getItem(LANG_STORAGE_KEY);
            if (saved === 'ar' || saved === 'en') return saved;
        } catch (_) {}
        return (document.documentElement.getAttribute('lang') || 'en').toLowerCase().startsWith('ar') ? 'ar' : 'en';
    }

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

        let currentLang = getSavedLang();
        let currentEngineer = null;
        let isSaving = false;
        let selectedPhotoFile = null;
        let previewObjectUrl = '';
        let isPhotoBusy = false;

        function t() {
            return I18N[currentLang] || I18N.en;
        }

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
            const dict = t();
            const hasPhoto = typeof photoPath === 'string' && photoPath.trim() !== '';
            if (choosePhotoBtn) {
                choosePhotoBtn.textContent = hasPhoto ? dict['ep.changePhoto'] : dict['ep.uploadPhoto'];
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
            const dict = t();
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
                img.alt = dict.portfolioAlt(name, idx + 1);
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
            const dict = t();
            const user = engineer?.user || {};
            const name = user.name || 'Engineer';
            const spec = engineer?.specialization || '';
            const years = engineer?.experience_years;
            const desc = engineer?.portfolio_description || '';

            document.getElementById('epSidebarName').textContent = name;
            document.getElementById('epSidebarSpec').textContent = spec || dict['role.engineer'];
            setAvatar(document.getElementById('epSidebarAvatar'), name, user.profile_photo_path);

            document.getElementById('epHeroName').textContent = name;
            const parts = [];
            if (spec) parts.push(spec);
            if (years !== null && years !== undefined && years !== '') {
                parts.push(dict.yearsSuffix(years));
            } else {
                parts.push(dict.expNotSpecified);
            }
            document.getElementById('epHeroSub').textContent = parts.join(' • ');
            setAvatar(document.getElementById('epHeroAvatar'), name, user.profile_photo_path);
            syncPhotoMenuActions(user.profile_photo_path);

            document.getElementById('epViewName').textContent = name;
            document.getElementById('epViewEmail').textContent = user.email || '—';
            document.getElementById('epViewPhone').textContent = user.phone || '—';
            document.getElementById('epViewSpec').textContent = spec || dict.notSpecified;
            document.getElementById('epViewExp').textContent =
                years !== null && years !== undefined && years !== '' ? dict.yearsShort(years) : dict.notSpecified;
            document.getElementById('epViewDesc').textContent = desc || dict.noDesc;

            renderPortfolioImages(engineer?.portfolio_images, name);
        }

        function applyStaticLang(lang) {
            currentLang = lang === 'ar' ? 'ar' : 'en';
            const dict = t();

            document.documentElement.setAttribute('lang', currentLang);
            document.documentElement.setAttribute('dir', currentLang === 'ar' ? 'rtl' : 'ltr');

            try {
                window.localStorage.setItem(LANG_STORAGE_KEY, currentLang);
            } catch (_) {}

            document.querySelectorAll('[data-i18n]').forEach((el) => {
                const key = el.getAttribute('data-i18n');
                if (key && typeof dict[key] === 'string') {
                    el.textContent = dict[key];
                }
            });

            document.querySelectorAll('[data-i18n-aria-label]').forEach((el) => {
                const key = el.getAttribute('data-i18n-aria-label');
                if (key && typeof dict[key] === 'string') {
                    el.setAttribute('aria-label', dict[key]);
                }
            });

            document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
                const active = btn.getAttribute('data-eng-lang') === currentLang;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            if (selectedPhotoFile && photoStageLabelEl) {
                photoStageLabelEl.textContent = dict.previewPrefix(selectedPhotoFile.name);
            }

            if (currentEngineer) {
                renderEngineer(currentEngineer);
            }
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
            const dict = t();
            const errors = {};
            if (!values.name) {
                errors.name = [dict.errNameRequired];
            } else if (values.name.length > 255 || !NAME_REGEX.test(values.name)) {
                errors.name = [dict.errNameFormat];
            }

            if (!values.phone) {
                errors.phone = [dict.errPhoneRequired];
            } else if (!PHONE_REGEX.test(values.phone)) {
                errors.phone = [dict.errPhoneFormat];
            }

            if (values.specialization && values.specialization.length > 255) {
                errors.specialization = [dict.errSpecMax];
            }

            if (values.experience_years !== null && (!Number.isInteger(values.experience_years) || values.experience_years < 0)) {
                errors.experience_years = [dict.errExpInt];
            }

            return errors;
        }

        async function loadProfile() {
            const dict = t();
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
                    loadErrorText.textContent = dict.sessionExpired;
                    loginLink.href = loginUrl;
                    loginLink.hidden = false;
                    loadErrorEl.hidden = false;
                    return;
                }

                if (!res.ok) {
                    loadingEl.hidden = true;
                    loadErrorText.textContent = dict['ep.loadError'];
                    loadErrorEl.hidden = false;
                    return;
                }

                const payload = await res.json();
                if (!payload?.engineer) {
                    loadingEl.hidden = true;
                    loadErrorText.textContent = dict.missingProfile;
                    loadErrorEl.hidden = false;
                    return;
                }

                renderEngineer(payload.engineer);
                loadingEl.hidden = true;
                workspaceEl.hidden = false;
            } catch (_err) {
                loadingEl.hidden = true;
                loadErrorText.textContent = dict.networkLoadError;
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
            const dict = t();
            const file = photoInputEl.files?.[0];
            if (!file) return;

            if (!ALLOWED_PHOTO_TYPES.includes(file.type)) {
                clearSelectedPhotoPreview();
                showFeedback(dict.invalidPhotoType, 'error');
                return;
            }
            if (file.size > MAX_PHOTO_BYTES) {
                clearSelectedPhotoPreview();
                showFeedback(dict.photoTooLarge, 'error');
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
            if (photoStageLabelEl) photoStageLabelEl.textContent = dict.previewPrefix(file.name);
            if (photoStageEl) photoStageEl.hidden = false;
        });

        cancelPhotoBtn?.addEventListener('click', () => {
            clearSelectedPhotoPreview();
            clearFeedback();
        });

        savePhotoBtn?.addEventListener('click', async () => {
            if (!selectedPhotoFile || isPhotoBusy) return;
            const dict = t();

            isPhotoBusy = true;
            savePhotoBtn.disabled = true;
            cancelPhotoBtn.disabled = true;
            savePhotoBtn.textContent = dict['ep.uploadingPhoto'];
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
                    showFeedback(dict.sessionShort, 'error');
                    return;
                }
                if (res.status === 422) {
                    showFeedback(data?.errors?.photo?.[0] || data?.message || dict.invalidPhotoFile, 'error');
                    return;
                }
                if (!res.ok) {
                    showFeedback(data?.message || dict.uploadFailed, 'error');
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
                showFeedback(data?.message || dict.photoUpdated, 'success');
            } catch (_err) {
                showFeedback(dict.uploadFailed, 'error');
            } finally {
                isPhotoBusy = false;
                savePhotoBtn.disabled = false;
                cancelPhotoBtn.disabled = false;
                savePhotoBtn.textContent = dict['ep.savePhoto'];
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
            const dict = t();

            isPhotoBusy = true;
            confirmDeleteBtn.disabled = true;
            cancelDeleteBtn.disabled = true;
            confirmDeleteBtn.textContent = dict['ep.removingPhoto'];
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
                    showFeedback(dict.sessionShort, 'error');
                    return;
                }
                if (!res.ok) {
                    showFeedback(data?.message || dict.removePhotoFailed, 'error');
                    return;
                }

                currentEngineer = {
                    ...currentEngineer,
                    user: { ...(currentEngineer?.user || {}), profile_photo_path: null },
                };
                if (photoConfirmEl) photoConfirmEl.hidden = true;
                applySyncedPhoto(null, null);
                showFeedback(data?.message || dict.photoRemoved, 'success');
            } catch (_err) {
                showFeedback(dict.removePhotoFailed, 'error');
            } finally {
                isPhotoBusy = false;
                confirmDeleteBtn.disabled = false;
                cancelDeleteBtn.disabled = false;
                confirmDeleteBtn.textContent = dict['ep.confirmRemove'];
            }
        });

        editFormEl?.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (isSaving) return;
            const dict = t();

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
                showFeedback(dict.fixFields, 'error');
                return;
            }

            isSaving = true;
            saveBtn.disabled = true;
            cancelBtn.disabled = true;
            saveBtn.textContent = dict['ep.saving'];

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
                    showFeedback(data?.message || dict.validationFailed, 'error');
                    return;
                }

                if (res.status === 401 || res.status === 403 || res.status === 419) {
                    showFeedback(dict.sessionUnauth, 'error');
                    return;
                }

                if (res.status === 404) {
                    showFeedback(dict.profileNotFound, 'error');
                    return;
                }

                if (!res.ok) {
                    showFeedback(dict.saveFailed, 'error');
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
                showFeedback(data?.message || dict.profileUpdated, 'success');
            } catch (_err) {
                showFeedback(dict.saveNetworkError, 'error');
            } finally {
                isSaving = false;
                saveBtn.disabled = false;
                cancelBtn.disabled = false;
                saveBtn.textContent = dict['ep.saveChanges'];
            }
        });

        document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyStaticLang(btn.getAttribute('data-eng-lang'));
            });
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

        applyStaticLang(currentLang);
        loadProfile();
    });
})();
