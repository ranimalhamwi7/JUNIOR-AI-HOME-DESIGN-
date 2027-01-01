document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('engineerPortfolioManageApp');
    if (!app) return;

    const LANG_STORAGE_KEY = 'archora_lang';

    const I18N = {
        en: {
            'epm.pageTitle': 'Manage Portfolio — ARCHORA',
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
            'epm.breadcrumb': 'Workspace / Manage Portfolio',
            'epm.title': 'Manage Portfolio',
            'epm.subtitle': 'Curate your architectural work and keep your professional portfolio up to date.',
            'epm.loading': 'Loading portfolio management workspace...',
            'epm.loadError': 'Unable to load portfolio data.',
            'epm.signInAgain': 'Sign in again',
            'common.retry': 'Retry',
            'common.cancel': 'Cancel',
            'epm.viewPortfolio': 'View My Portfolio',
            'epm.overviewAriaLabel': 'Portfolio overview',
            'epm.statEngineer': 'ENGINEER',
            'epm.statSpec': 'SPECIALIZATION',
            'epm.statImages': 'PORTFOLIO IMAGES',
            'epm.descEyebrow': 'OVERVIEW COPY',
            'epm.descTitle': 'Portfolio Description',
            'epm.descLabel': 'Description',
            'epm.resetChanges': 'Reset Changes',
            'epm.saveChanges': 'Save Changes',
            'epm.uploadEyebrow': 'MEDIA UPLOAD',
            'epm.uploadTitle': 'Upload Portfolio Images',
            'epm.uploadSub': 'JPG, JPEG, PNG, or WEBP • Up to 5 MB per image • Maximum 10 images per upload.',
            'epm.dropzoneAria': 'Select or drop portfolio images',
            'epm.dropzoneTitle': 'Drag and drop images here, or click to browse',
            'epm.dropzoneSub': 'Files are validated before upload and only sent when you click Upload Images.',
            'epm.browseImages': 'Browse Images',
            'epm.clearSelection': 'Clear Selection',
            'epm.uploadImages': 'Upload Images',
            'epm.galleryEyebrow': 'PUBLISHED GALLERY',
            'epm.galleryTitle': 'Existing Portfolio Images',
            'epm.emptyTitle': 'No portfolio images yet',
            'epm.emptySub': 'Upload your architectural work to start building your professional portfolio.',
            'epm.emptyCta': 'Upload Your First Images',
            'epm.previewTitle': 'Portfolio Image Preview',
            'epm.close': 'Close',
            'epm.previewAlt': 'Portfolio image preview',
            'epm.deleteTitle': 'Delete this image?',
            'epm.deleteCopy': 'This image will be permanently removed from your portfolio.',
            'epm.deleteImage': 'Delete Image',
            'preview': 'Preview',
            'delete': 'Delete',
            'remove': 'Remove',
            'uploading': 'Uploading images...',
            'galleryAlt': (idx) => `Portfolio image ${idx}`,
            'selectedSummary': (count, size) => `${count} image(s) selected • ${size}`,
            'unsupportedFormat': (name) => `${name}: unsupported format (use JPG, JPEG, PNG, or WEBP).`,
            'fileTooLarge': (name) => `${name}: exceeds the 5 MB (5120 KB) limit.`,
            'maxFilesExceeded': (max) => `Maximum ${max} images allowed per upload request.`,
            'selectAtLeastOne': 'Please select at least one image before uploading.',
            'maxUploadLimit': (max) => `Maximum ${max} images allowed per upload.`,
            'err401': 'Your session has expired. Please sign in again.',
            'err403': 'Access denied for this engineer resource.',
            'err404': 'Requested engineer profile or image was not found.',
            'err419': 'Your CSRF token or session expired. Refresh the page and try again.',
            'err422': 'Validation failed.',
            'errFormat': 'Unexpected response format from server.',
            'errLoadNet': 'Network error while loading portfolio. Please retry.',
            'errSaveDesc': 'Unable to update portfolio description.',
            'savedDesc': 'Portfolio description updated successfully.',
            'errSaveNet': 'Network error while saving description. Please try again.',
            'errUpload': 'Image upload failed.',
            'uploadedOk': 'Portfolio images uploaded successfully.',
            'errUploadNet': 'Network error during upload. Please try again.',
            'errDelete': 'Unable to delete image.',
            'deletedOk': 'Portfolio image deleted successfully.',
            'errDeleteNet': 'Network error while deleting image. Please try again.',
        },
        ar: {
            'epm.pageTitle': 'إدارة المعرض — أركورا',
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
            'epm.breadcrumb': 'مساحة العمل / إدارة المعرض',
            'epm.title': 'إدارة المعرض',
            'epm.subtitle': 'نسّق أعمالك المعمارية وحافظ على تحديث معرضك المهني.',
            'epm.loading': 'جاري تحميل مساحة إدارة المعرض...',
            'epm.loadError': 'تعذر تحميل بيانات المعرض.',
            'epm.signInAgain': 'تسجيل الدخول مرة أخرى',
            'common.retry': 'إعادة المحاولة',
            'common.cancel': 'إلغاء',
            'epm.viewPortfolio': 'عرض معرضي',
            'epm.overviewAriaLabel': 'نظرة عامة على المعرض',
            'epm.statEngineer': 'المهندس',
            'epm.statSpec': 'التخصص',
            'epm.statImages': 'صور المعرض',
            'epm.descEyebrow': 'نص الوصف',
            'epm.descTitle': 'وصف المعرض',
            'epm.descLabel': 'الوصف',
            'epm.resetChanges': 'إعادة التعيين',
            'epm.saveChanges': 'حفظ التغييرات',
            'epm.uploadEyebrow': 'رفع الوسائط',
            'epm.uploadTitle': 'رفع صور المعرض',
            'epm.uploadSub': 'JPG أو JPEG أو PNG أو WEBP • حتى 5 ميجابايت للصورة • بحد أقصى 10 صور لكل رفع.',
            'epm.dropzoneAria': 'اختر أو اسحب صور المعرض',
            'epm.dropzoneTitle': 'اسحب وأفلت الصور هنا، أو انقر للتصفح',
            'epm.dropzoneSub': 'يتم التحقق من الملفات قبل الرفع ولا تُرسل إلا عند النقر على رفع الصور.',
            'epm.browseImages': 'تصفح الصور',
            'epm.clearSelection': 'مسح التحديد',
            'epm.uploadImages': 'رفع الصور',
            'epm.galleryEyebrow': 'المعرض المنشور',
            'epm.galleryTitle': 'صور المعرض الحالية',
            'epm.emptyTitle': 'لا توجد صور في المعرض بعد',
            'epm.emptySub': 'ارفع أعمالك المعمارية لبدء بناء معرضك المهني.',
            'epm.emptyCta': 'ارفع صورك الأولى',
            'epm.previewTitle': 'معاينة صورة المعرض',
            'epm.close': 'إغلاق',
            'epm.previewAlt': 'معاينة صورة المعرض',
            'epm.deleteTitle': 'حذف هذه الصورة؟',
            'epm.deleteCopy': 'ستتم إزالة هذه الصورة نهائياً من معرضك.',
            'epm.deleteImage': 'حذف الصورة',
            'preview': 'معاينة',
            'delete': 'حذف',
            'remove': 'إزالة',
            'uploading': 'جاري رفع الصور...',
            'galleryAlt': (idx) => `صورة المعرض ${idx}`,
            'selectedSummary': (count, size) => `تم تحديد ${count} صورة • ${size}`,
            'unsupportedFormat': (name) => `${name}: صيغة غير مدعومة (استخدم JPG أو JPEG أو PNG أو WEBP).`,
            'fileTooLarge': (name) => `${name}: يتجاوز الحد المسموح 5 ميجابايت (5120 KB).`,
            'maxFilesExceeded': (max) => `الحد الأقصى ${max} صور مسموح بها لكل طلب رفع.`,
            'selectAtLeastOne': 'يرجى تحديد صورة واحدة على الأقل قبل الرفع.',
            'maxUploadLimit': (max) => `الحد الأقصى ${max} صور مسموح بها لكل رفع.`,
            'err401': 'انتهت الجلسة. يرجى تسجيل الدخول مرة أخرى.',
            'err403': 'تم رفض الوصول إلى مورد المهندس.',
            'err404': 'لم يتم العثور على ملف المهندس أو الصورة المطلوبة.',
            'err419': 'انتهت صلاحية رمز CSRF أو الجلسة. حدّث الصفحة وحاول مرة أخرى.',
            'err422': 'فشل التحقق من البيانات.',
            'errFormat': 'تنسيق استجابة غير متوقع من الخادم.',
            'errLoadNet': 'خطأ في الشبكة أثناء تحميل المعرض. أعد المحاولة.',
            'errSaveDesc': 'تعذر تحديث وصف المعرض.',
            'savedDesc': 'تم تحديث وصف المعرض بنجاح.',
            'errSaveNet': 'خطأ في الشبكة أثناء حفظ الوصف. حاول مرة أخرى.',
            'errUpload': 'فشل رفع الصور.',
            'uploadedOk': 'تم رفع صور المعرض بنجاح.',
            'errUploadNet': 'خطأ في الشبكة أثناء الرفع. حاول مرة أخرى.',
            'errDelete': 'تعذر حذف الصورة.',
            'deletedOk': 'تم حذف صورة المعرض بنجاح.',
            'errDeleteNet': 'خطأ في الشبكة أثناء حذف الصورة. حاول مرة أخرى.',
        },
    };

    const getSavedLang = () => {
        try {
            const saved = window.localStorage.getItem(LANG_STORAGE_KEY);
            if (saved === 'ar' || saved === 'en') return saved;
        } catch (_) {}
        return (document.documentElement.getAttribute('lang') || 'en').toLowerCase().startsWith('ar') ? 'ar' : 'en';
    };

    let currentLang = getSavedLang();
    let lastEngineer = null;
    const t = () => I18N[currentLang] || I18N.en;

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
        const dict = t();
        if (status === 401) {
            showFeedback('error', dict.err401);
            if (loginLink) loginLink.hidden = false;
            return;
        }
        if (status === 403) {
            showFeedback('error', dict.err403);
            return;
        }
        if (status === 404) {
            showFeedback('error', data?.message || dict.err404);
            return;
        }
        if (status === 419) {
            showFeedback('error', dict.err419);
            return;
        }
        if (status === 422) {
            const firstError = data?.errors
                ? Object.values(data.errors).flat().find(Boolean)
                : null;
            showFeedback('error', firstError || data?.message || dict.err422);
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
        const dict = t();
        const user = engineer?.user || {};
        const name = user.name || 'Engineer';
        const specialization = (engineer?.specialization || '').trim();
        const items = Array.isArray(engineer?.portfolio_image_items)
            ? engineer.portfolio_image_items
            : [];

        if (sidebarName) sidebarName.textContent = name;
        if (sidebarSpec) sidebarSpec.textContent = specialization || dict['role.engineer'];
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
        previewImg.alt = alt || t()['epm.previewAlt'];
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
        const dict = t();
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
            img.alt = dict.galleryAlt(index + 1);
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
            previewBtn.textContent = dict.preview;
            previewBtn.addEventListener('click', () => openImagePreview(item.url, img.alt, previewBtn));

            const deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.className = 'eng-btn eng-btn--danger';
            deleteBtn.textContent = dict.delete;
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
        const dict = t();
        selectedGrid.innerHTML = '';

        if (selectedItems.length === 0) {
            selectionBar.hidden = true;
            selectedGrid.hidden = true;
            return;
        }

        const totalBytes = selectedItems.reduce((sum, item) => sum + item.file.size, 0);
        selectionSummary.textContent = dict.selectedSummary(selectedItems.length, formatSize(totalBytes));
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
            removeBtn.textContent = dict.remove;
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

    const applyStaticLang = (lang) => {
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

        document.querySelectorAll('[data-i18n-alt]').forEach((el) => {
            const key = el.getAttribute('data-i18n-alt');
            if (key && typeof dict[key] === 'string') {
                el.setAttribute('alt', dict[key]);
            }
        });

        document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
            const active = btn.getAttribute('data-eng-lang') === currentLang;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (uploadStatus && !uploadStatus.hidden) {
            uploadStatus.textContent = dict.uploading;
        }

        if (lastEngineer) {
            renderEngineerInfo(lastEngineer);
            renderGallery(lastEngineer);
        }

        renderSelectedImages();
    };

    const validateSelectedFiles = (fileList) => {
        const dict = t();
        const files = Array.from(fileList || []);
        if (files.length === 0) return;

        const errors = [];
        const accepted = [];

        for (const file of files) {
            if (!ALLOWED_TYPES.has(file.type)) {
                errors.push(dict.unsupportedFormat(file.name));
                continue;
            }
            if (file.size > MAX_BYTES) {
                errors.push(dict.fileTooLarge(file.name));
                continue;
            }
            accepted.push(file);
        }

        if (selectedItems.length + accepted.length > MAX_FILES_PER_UPLOAD) {
            errors.push(dict.maxFilesExceeded(MAX_FILES_PER_UPLOAD));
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
        const dict = t();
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
                    loadErrorText.textContent = errData?.message || dict['epm.loadError'];
                }
                if (loginLink) loginLink.hidden = response.status !== 401;
                return;
            }

            const data = await response.json();
            if (!data?.engineer) {
                if (loadingState) loadingState.hidden = true;
                if (loadError) loadError.hidden = false;
                if (loadErrorText) loadErrorText.textContent = dict.errFormat;
                return;
            }

            lastEngineer = data.engineer;
            renderEngineerInfo(data.engineer);
            renderPortfolioDescription(data.engineer);
            renderGallery(data.engineer);

            if (loadingState) loadingState.hidden = true;
            if (loadError) loadError.hidden = true;
            if (workspace) workspace.hidden = false;
        } catch (_err) {
            if (loadingState) loadingState.hidden = true;
            if (loadError) loadError.hidden = false;
            if (loadErrorText) {
                loadErrorText.textContent = dict.errLoadNet;
            }
        }
    };

    const savePortfolioDescription = async (e) => {
        e.preventDefault();
        if (isSavingDesc || !descInput) return;
        const dict = t();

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
                handleApiError(response.status, data, dict.errSaveDesc);
                return;
            }

            savedDescription = descInput.value;
            showFeedback('success', data?.message || dict.savedDesc);
            await loadPortfolio();
        } catch (_err) {
            showFeedback('error', dict.errSaveNet);
        } finally {
            isSavingDesc = false;
            updateDescriptionState();
        }
    };

    const uploadImages = async () => {
        if (isUploading) return;
        const dict = t();

        if (selectedItems.length === 0) {
            showUploadError(dict.selectAtLeastOne);
            return;
        }
        if (selectedItems.length > MAX_FILES_PER_UPLOAD) {
            showUploadError(dict.maxUploadLimit(MAX_FILES_PER_UPLOAD));
            return;
        }

        isUploading = true;
        uploadBtn.disabled = true;
        clearSelectionBtn.disabled = true;
        showUploadError('');
        clearFeedback();

        if (uploadStatus) {
            uploadStatus.textContent = dict.uploading;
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
                handleApiError(response.status, data, dict.errUpload);
                return;
            }

            revokeSelectedUrls();
            selectedItems = [];
            renderSelectedImages();
            showFeedback('success', data?.message || dict.uploadedOk);
            await loadPortfolio();
        } catch (_err) {
            showFeedback('error', dict.errUploadNet);
        } finally {
            isUploading = false;
            clearSelectionBtn.disabled = false;
            if (uploadStatus) uploadStatus.hidden = true;
            renderSelectedImages();
        }
    };

    const deletePortfolioImage = async () => {
        if (isDeleting || !pendingDeletePath) return;
        const dict = t();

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
                handleApiError(response.status, data, dict.errDelete);
                return;
            }

            closeDeleteConfirmation();
            showFeedback('success', data?.message || dict.deletedOk);
            await loadPortfolio();
        } catch (_err) {
            showFeedback('error', dict.errDeleteNet);
        } finally {
            isDeleting = false;
            confirmDeleteBtn.disabled = false;
            cancelDeleteBtn.disabled = false;
        }
    };

    document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyStaticLang(btn.getAttribute('data-eng-lang'));
        });
    });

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

    applyStaticLang(currentLang);
    loadPortfolio();
});
