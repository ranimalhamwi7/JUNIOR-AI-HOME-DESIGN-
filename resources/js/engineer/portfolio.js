document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('engineerPortfolioApp');
    if (!app) return;

    const LANG_STORAGE_KEY = 'archora_lang';

    const I18N = {
        en: {
            'epf.pageTitle': 'My Portfolio — ARCHORA',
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
            'epf.breadcrumb': 'Workspace / Engineer Portfolio',
            'epf.title': 'My Portfolio',
            'epf.subtitle': 'A curated showcase of your architectural work and professional design expertise.',
            'epf.loading': 'Loading portfolio...',
            'epf.loadError': 'Unable to load portfolio data.',
            'epf.signInAgain': 'Sign in again',
            'common.retry': 'Retry',
            'epf.heroAriaLabel': 'Portfolio summary',
            'epf.eyebrow': 'ARCHORA ENGINEER PORTFOLIO',
            'epf.summaryEyebrow': 'PROFILE SUMMARY',
            'epf.overviewTitle': 'Professional Overview',
            'epf.specialization': 'Specialization',
            'epf.experience': 'Years of Experience',
            'epf.description': 'Portfolio Description',
            'epf.galleryEyebrow': 'CURATED WORKS',
            'epf.galleryTitle': 'Portfolio Gallery',
            'epf.gallerySub': 'Explore your uploaded architectural work.',
            'epf.emptyTitle': 'No portfolio images yet',
            'epf.emptySub': 'Your architectural work will appear here once images are added to your portfolio.',
            'epf.previewTitle': 'Portfolio Image Preview',
            'epf.close': 'Close',
            'epf.previewAlt': 'Portfolio image preview',
            'defaultHeroMeta': 'ARCHORA Engineer',
            'noDesc': 'No portfolio description provided yet.',
            'previewAria': (idx) => `Preview portfolio image ${idx}`,
            'portfolioAlt': (name, idx) => `${name} portfolio work ${idx}`,
            'expMeta': (n) => `${n} ${Number(n) === 1 ? 'year' : 'years'} of experience`,
            'expValue': (n) => `${n} ${Number(n) === 1 ? 'year' : 'years'}`,
            'err401': 'Your session has expired. Please sign in again to view your portfolio.',
            'err403': 'You are not authorized to access the Engineer Portfolio.',
            'err404': 'Engineer profile was not found.',
            'errServer': 'Unable to load your portfolio right now. Please try again.',
            'errFormat': 'Unexpected response format from server.',
            'errNetwork': 'Network error while loading your portfolio. Please check your connection and retry.',
        },
        ar: {
            'epf.pageTitle': 'معرض أعمالي — أركورا',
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
            'epf.breadcrumb': 'مساحة العمل / معرض المهندس',
            'epf.title': 'معرض أعمالي',
            'epf.subtitle': 'عرض منسق لأعمالك المعمارية وخبراتك التصميمية المهنية.',
            'epf.loading': 'جاري تحميل المعرض...',
            'epf.loadError': 'تعذر تحميل بيانات المعرض.',
            'epf.signInAgain': 'تسجيل الدخول مرة أخرى',
            'common.retry': 'إعادة المحاولة',
            'epf.heroAriaLabel': 'ملخص المعرض',
            'epf.eyebrow': 'معرض أعمال مهندس أركورا',
            'epf.summaryEyebrow': 'ملخص الملف',
            'epf.overviewTitle': 'نظرة عامة مهنية',
            'epf.specialization': 'التخصص',
            'epf.experience': 'سنوات الخبرة',
            'epf.description': 'وصف المعرض',
            'epf.galleryEyebrow': 'أعمال مختارة',
            'epf.galleryTitle': 'معرض الصور',
            'epf.gallerySub': 'استعرض أعمالك المعمارية المرفوعة.',
            'epf.emptyTitle': 'لا توجد صور في المعرض بعد',
            'epf.emptySub': 'ستظهر أعمالك المعمارية هنا بمجرد إضافة صور إلى معرضك.',
            'epf.previewTitle': 'معاينة صورة المعرض',
            'epf.close': 'إغلاق',
            'epf.previewAlt': 'معاينة صورة المعرض',
            'defaultHeroMeta': 'مهندس أركورا',
            'noDesc': 'لم يتم تقديم وصف للمعرض بعد.',
            'previewAria': (idx) => `معاينة صورة المعرض ${idx}`,
            'portfolioAlt': (name, idx) => `عمل ${name} في المعرض ${idx}`,
            'expMeta': (n) => `${n} سنوات خبرة`,
            'expValue': (n) => `${n} سنوات`,
            'err401': 'انتهت الجلسة. يرجى تسجيل الدخول مرة أخرى لعرض معرضك.',
            'err403': 'غير مصرح لك بالوصول إلى معرض المهندس.',
            'err404': 'لم يتم العثور على ملف المهندس.',
            'errServer': 'تعذر تحميل معرضك حالياً. يرجى المحاولة مرة أخرى.',
            'errFormat': 'تنسيق استجابة غير متوقع من الخادم.',
            'errNetwork': 'خطأ في الشبكة أثناء تحميل المعرض. تحقق من الاتصال وأعد المحاولة.',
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
    let lastErrorStatus = null;
    let lastErrorKey = null;

    const t = () => I18N[currentLang] || I18N.en;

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
        previewImg.alt = alt || t()['epf.previewAlt'];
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
        const dict = t();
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
            btn.setAttribute('aria-label', dict.previewAria(idx + 1));

            const img = document.createElement('img');
            img.src = url;
            img.alt = dict.portfolioAlt(engineerName || 'Engineer', idx + 1);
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
        lastEngineer = engineer;
        const dict = t();
        const user = engineer?.user || {};
        const name = user.name || 'Engineer';
        const specialization = (engineer?.specialization || '').trim();
        const expYears = engineer?.experience_years;
        const description = (engineer?.portfolio_description || '').trim();

        if (sidebarName) sidebarName.textContent = name;
        if (sidebarSpec) sidebarSpec.textContent = specialization || dict['role.engineer'];
        renderAvatar(sidebarAvatar, name, user.profile_photo_path);

        if (heroName) heroName.textContent = name;
        renderAvatar(heroAvatar, name, user.profile_photo_path);

        const metaParts = [];
        if (specialization) metaParts.push(specialization);
        if (expYears !== null && expYears !== undefined && expYears !== '') {
            metaParts.push(dict.expMeta(expYears));
        }
        if (heroMeta) heroMeta.textContent = metaParts.join(' • ') || dict.defaultHeroMeta;

        if (specializationEl) specializationEl.textContent = specialization || '—';
        if (experienceEl) {
            experienceEl.textContent =
                expYears !== null && expYears !== undefined && expYears !== ''
                    ? dict.expValue(expYears)
                    : '—';
        }

        if (descriptionEl) {
            if (description) {
                descriptionEl.textContent = description;
                descriptionEl.classList.remove('is-empty');
            } else {
                descriptionEl.textContent = dict.noDesc;
                descriptionEl.classList.add('is-empty');
            }
        }

        renderGallery(engineer?.portfolio_images, name);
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

        if (lastErrorKey && loadError && !loadError.hidden) {
            showError(lastErrorStatus, lastErrorKey);
        }

        if (lastEngineer) {
            renderPortfolio(lastEngineer);
        }
    };

    const showError = (status, messageKey) => {
        const dict = t();
        lastErrorStatus = status;
        lastErrorKey = messageKey;
        if (loadingState) loadingState.hidden = true;
        if (workspace) workspace.hidden = true;
        if (loadError) loadError.hidden = false;
        if (loadErrorText) loadErrorText.textContent = dict[messageKey] || dict['epf.loadError'];
        if (loginLink) loginLink.hidden = status !== 401;
    };

    const loadPortfolio = async () => {
        if (!profileEndpoint) return;

        lastErrorStatus = null;
        lastErrorKey = null;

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
                showError(401, 'err401');
                return;
            }
            if (response.status === 403) {
                showError(403, 'err403');
                return;
            }
            if (response.status === 404) {
                showError(404, 'err404');
                return;
            }
            if (!response.ok) {
                showError(response.status, 'errServer');
                return;
            }

            const data = await response.json();
            if (!data?.engineer) {
                showError(500, 'errFormat');
                return;
            }

            renderPortfolio(data.engineer);

            if (loadingState) loadingState.hidden = true;
            if (loadError) loadError.hidden = true;
            if (workspace) workspace.hidden = false;
        } catch (_err) {
            showError(0, 'errNetwork');
        }
    };

    document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyStaticLang(btn.getAttribute('data-eng-lang'));
        });
    });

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
