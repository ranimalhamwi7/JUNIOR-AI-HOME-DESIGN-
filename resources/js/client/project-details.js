/* ==========================================================================
   ARCHORA — Project Details Client Script
   Handles Theme Toggle (with Moon/Sun icons), EN | عربي Switch,
   Mobile Menu Drawer, Accessible Image Preview Modal, Vision Generation
   Button State, and On-Demand Backend Recommendations
   ========================================================================== */

(function () {
    'use strict';

    const STORAGE_KEYS = {
        lang: 'archora_lang',
        theme: 'archora_theme',
    };

    const RECOMMENDATION_CONFIG = {
        products: {
            sectionSelector: '#section-05-recommended-products',
            containerId: 'recommendedProductsContent',
            buttonId: 'loadRecommendedProductsBtn',
            gridModifierClass: 'recommendations-grid--products',
            endpointBuilder: (projectId) => `/api/client/projects/${encodeURIComponent(projectId)}/recommended-products`,
        },
        companies: {
            sectionSelector: '#section-06-recommended-companies',
            containerId: 'recommendedCompaniesContent',
            buttonId: 'loadRecommendedCompaniesBtn',
            gridModifierClass: 'recommendations-grid--companies',
            endpointBuilder: (projectId) => `/api/client/projects/${encodeURIComponent(projectId)}/recommended-companies`,
        },
        engineers: {
            sectionSelector: '#section-07-recommended-engineers',
            containerId: 'recommendedEngineersContent',
            buttonId: 'loadRecommendedEngineersBtn',
            gridModifierClass: 'recommendations-grid--engineers',
            endpointBuilder: (projectId) => `/api/client/projects/${encodeURIComponent(projectId)}/recommended-engineers`,
        },
    };

    const TRANSLATIONS = {
        en: {
            'brand.name': 'ARCHORA',
            'brand.tagline': 'ARCHITECTURAL STUDIO & CONSULTANCY',
            'nav.dashboard': 'Dashboard',
            'nav.myProjects': 'My Projects',
            'nav.aiConsultant': 'AI Consultant',
            'nav.createProject': 'Create Project',
            'controls.menu': 'Menu',
            'page.titlePrefix': 'Project Details',
            'page.subtitle': 'Explore your project details, design vision, and recommendations.',
            'sec01.title': 'PROJECT OVERVIEW',
            'sec01.projectId': 'Project ID',
            'sec01.status': 'Status',
            'sec01.serviceType': 'Service Type',
            'sec01.budget': 'Budget',
            'sec01.createdDate': 'Created Date',
            'sec01.projectGoal': 'Project Goal',
            'sec01.emptyMessage': 'Project information will appear after backend integration.',
            'sec02.title': 'PROPERTY INFORMATION',
            'sec02.location': 'Location',
            'sec02.area': 'Area',
            'sec02.rooms': 'Number of Rooms',
            'sec02.condition': 'House Condition',
            'sec02.finishingStatus': 'Finishing Status',
            'sec02.preferredStyle': 'Preferred Style',
            'sec02.photosTitle': 'Property Photos',
            'sec02.emptyMessage': 'Property information will appear after backend integration.',
            'sec03Rooms.title': 'ROOMS BREAKDOWN',
            'sec03Rooms.roomLabel': 'Room',
            'sec03Rooms.roomType': 'Room Type',
            'sec03Rooms.length': 'Length',
            'sec03Rooms.width': 'Width',
            'sec03Rooms.calculatedArea': 'Calculated Area',
            'sec03Rooms.notes': 'Notes & Details',
            'sec03Rooms.emptyMessage': 'No room breakdown recorded for this project yet.',
            'sec04Vision.title': 'VISION GENERATION',
            'sec04Vision.generateVision': '✨ Generate Vision',
            'sec05RecProducts.title': 'RECOMMENDED PRODUCTS',
            'sec05RecProducts.loadAction': 'Load Recommended Products',
            'sec05RecProducts.loading': 'Loading recommended products...',
            'sec05RecProducts.emptyTitle': 'No recommended products available',
            'sec05RecProducts.emptyCaption': 'No matching product recommendations were returned for this project.',
            'sec06RecCompanies.title': 'RECOMMENDED COMPANIES',
            'sec06RecCompanies.loadAction': 'Load Recommended Companies',
            'sec06RecCompanies.loading': 'Loading recommended companies...',
            'sec06RecCompanies.emptyTitle': 'No recommended companies available',
            'sec06RecCompanies.emptyCaption': 'No matching company recommendations were returned for this project.',
            'sec07RecEngineers.title': 'RECOMMENDED ENGINEERS',
            'sec07RecEngineers.loadAction': 'Load Recommended Engineers',
            'sec07RecEngineers.loading': 'Loading recommended engineers...',
            'sec07RecEngineers.emptyTitle': 'No recommended engineers available',
            'sec07RecEngineers.emptyCaption': 'No matching engineer recommendations were returned for this project.',
            'rec.compatibility': 'Compatibility',
            'rec.company': 'Company',
            'rec.specialization': 'Specialization',
            'rec.experience': 'Experience',
            'rec.years': 'years',
            'rec.portfolio': 'Portfolio',
            'rec.reasons': 'Why This Matches',
            'rec.noImage': 'No image provided',
            'rec.retry': 'Try Again',
            'rec.missingProject': 'Project reference was not found on this page.',
            'rec.err401': 'Your session has expired. Please sign in again to view recommendations.',
            'rec.err403': 'You do not have permission to view recommendations for this project.',
            'rec.err404': 'The requested project or recommendation resource could not be found.',
            'rec.err422': 'Project details are incomplete for generating recommendations.',
            'rec.err429': 'Too many requests were sent. Please wait a moment and try again.',
            'rec.errServer': 'Recommendations are temporarily unavailable. Please try again shortly.',
            'rec.errNetwork': 'Unable to reach the server. Please check your connection and try again.',
        },
        ar: {
            'brand.name': 'أركورا',
            'brand.tagline': 'استوديو العمارة والاستشارات التصميمية',
            'nav.dashboard': 'لوحة التحكم',
            'nav.myProjects': 'مشاريعي',
            'nav.aiConsultant': 'المستشار الذكي',
            'nav.createProject': 'إنشاء مشروع',
            'controls.menu': 'القائمة',
            'page.titlePrefix': 'تفاصيل المشروع',
            'page.subtitle': 'استكشف تفاصيل مشروعك ورؤية التصميم والترشيحات الموصى بها.',
            'sec01.title': 'نظرة عامة على المشروع',
            'sec01.projectId': 'رقم المشروع',
            'sec01.status': 'الحالة',
            'sec01.serviceType': 'نوع الخدمة',
            'sec01.budget': 'الميزانية',
            'sec01.createdDate': 'تاريخ الإنشاء',
            'sec01.projectGoal': 'هدف المشروع',
            'sec01.emptyMessage': 'ستظهر معلومات المشروع بعد ربط الواجهة الخلفية.',
            'sec02.title': 'معلومات العقار',
            'sec02.location': 'الموقع',
            'sec02.area': 'المساحة',
            'sec02.rooms': 'عدد الغرف',
            'sec02.condition': 'حالة المنزل',
            'sec02.finishingStatus': 'حالة التشطيب',
            'sec02.preferredStyle': 'الطراز المفضل',
            'sec02.photosTitle': 'صور العقار',
            'sec02.emptyMessage': 'ستظهر معلومات العقار بعد ربط الواجهة الخلفية.',
            'sec03Rooms.title': 'تفصيل الغرف',
            'sec03Rooms.roomLabel': 'غرفة',
            'sec03Rooms.roomType': 'نوع الغرفة',
            'sec03Rooms.length': 'الطول',
            'sec03Rooms.width': 'العرض',
            'sec03Rooms.calculatedArea': 'المساحة المحسوبة',
            'sec03Rooms.notes': 'الملاحظات والتفاصيل',
            'sec03Rooms.emptyMessage': 'لا يوجد تفصيل غرف مسجل لهذا المشروع بعد.',
            'sec04Vision.title': 'توليد الرؤية',
            'sec04Vision.generateVision': '✨ توليد الرؤية',
            'sec05RecProducts.title': 'المنتجات الموصى بها',
            'sec05RecProducts.loadAction': 'تحميل المنتجات الموصى بها',
            'sec05RecProducts.loading': 'جاري تحميل المنتجات الموصى بها...',
            'sec05RecProducts.emptyTitle': 'لا توجد منتجات موصى بها حالياً',
            'sec05RecProducts.emptyCaption': 'لم يتم إرجاع ترشيحات منتجات مطابقة لهذا المشروع.',
            'sec06RecCompanies.title': 'الشركات الموصى بها',
            'sec06RecCompanies.loadAction': 'تحميل الشركات الموصى بها',
            'sec06RecCompanies.loading': 'جاري تحميل الشركات الموصى بها...',
            'sec06RecCompanies.emptyTitle': 'لا توجد شركات موصى بها حالياً',
            'sec06RecCompanies.emptyCaption': 'لم يتم إرجاع ترشيحات شركات مطابقة لهذا المشروع.',
            'sec07RecEngineers.title': 'المهندسون الموصى بهم',
            'sec07RecEngineers.loadAction': 'تحميل المهندسين الموصى بهم',
            'sec07RecEngineers.loading': 'جاري تحميل المهندسين الموصى بهم...',
            'sec07RecEngineers.emptyTitle': 'لا توجد ترشيحات مهندسين حالياً',
            'sec07RecEngineers.emptyCaption': 'لم يتم إرجاع ترشيحات مهندسين مطابقة لهذا المشروع.',
            'rec.compatibility': 'نسبة التوافق',
            'rec.company': 'الشركة',
            'rec.specialization': 'التخصص',
            'rec.experience': 'الخبرة',
            'rec.years': 'سنوات',
            'rec.portfolio': 'نبذة عن الأعمال',
            'rec.reasons': 'أسباب التوافق',
            'rec.noImage': 'لا توجد صورة متوفرة',
            'rec.retry': 'إعادة المحاولة',
            'rec.missingProject': 'تعذر تحديد رقم المشروع في هذه الصفحة.',
            'rec.err401': 'انتهت الجلسة. يرجى تسجيل الدخول مرة أخرى لعرض التوصيات.',
            'rec.err403': 'ليس لديك صلاحية لعرض توصيات هذا المشروع.',
            'rec.err404': 'تعذر العثور على المشروع أو مسار التوصيات المطلوب.',
            'rec.err422': 'بيانات المشروع غير مكتملة لإتمام الترشيح.',
            'rec.err429': 'تم إرسال عدد كبير من الطلبات. يرجى الانتظار قليلاً ثم المحاولة.',
            'rec.errServer': 'خدمة التوصيات غير متاحة مؤقتاً. يرجى المحاولة لاحقاً.',
            'rec.errNetwork': 'تعذر الاتصال بالخادم. يرجى التحقق من الاتصال والمحاولة مرة أخرى.',
        },
    };

    const recommendationState = {
        products: { inFlight: false, loaded: false, items: [], lastErrorCode: null },
        companies: { inFlight: false, loaded: false, items: [], lastErrorCode: null },
        engineers: { inFlight: false, loaded: false, items: [], lastErrorCode: null },
    };

    function getCurrentLang() {
        return document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
    }

    function getDict(lang = getCurrentLang()) {
        return TRANSLATIONS[lang] || TRANSLATIONS.en;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function resolveProjectId(sectionEl) {
        const fromSection = sectionEl ? sectionEl.getAttribute('data-project-id') : '';
        if (fromSection && fromSection.trim() !== '') {
            return fromSection.trim();
        }

        const container = document.querySelector('.dossier-container[data-project-id]');
        if (container && container.getAttribute('data-project-id').trim() !== '') {
            return container.getAttribute('data-project-id').trim();
        }

        const overviewIdEl = document.getElementById('overviewProjectId');
        if (overviewIdEl && overviewIdEl.textContent) {
            const cleaned = overviewIdEl.textContent.replace(/[^0-9A-Za-z_-]/g, '').trim();
            if (cleaned) return cleaned;
        }

        const headerCodeEl = document.getElementById('headerProjectCode');
        if (headerCodeEl && headerCodeEl.textContent) {
            const match = headerCodeEl.textContent.match(/#?([0-9A-Za-z_-]+)\s*$/);
            if (match && match[1]) return match[1].trim();
        }

        return '';
    }

    function normalizeReasons(reasons) {
        if (Array.isArray(reasons)) {
            return reasons
                .map((r) => (typeof r === 'string' ? r.trim() : ''))
                .filter(Boolean);
        }
        if (typeof reasons === 'string' && reasons.trim() !== '') {
            return [reasons.trim()];
        }
        return [];
    }

    function formatCompatibilityBadge(percentage, dict) {
        if (percentage === null || percentage === undefined || percentage === '') {
            return '';
        }
        const rawText = typeof percentage === 'number' ? `${percentage}%` : String(percentage).trim();
        if (!rawText) return '';
        const normalizedText = rawText.endsWith('%') ? rawText : `${rawText}%`;
        return `${escapeHtml(dict['rec.compatibility'])}: ${escapeHtml(normalizedText)}`;
    }

    function mapHttpErrorMessage(status, dict) {
        switch (status) {
            case 401:
                return dict['rec.err401'];
            case 403:
                return dict['rec.err403'];
            case 404:
                return dict['rec.err404'];
            case 422:
                return dict['rec.err422'];
            case 429:
                return dict['rec.err429'];
            case 500:
            case 503:
                return dict['rec.errServer'];
            default:
                return status ? dict['rec.errServer'] : dict['rec.errNetwork'];
        }
    }

    /* ----------------------------------------------------------------------
       Theme Management
       ---------------------------------------------------------------------- */
    function applyTheme(theme) {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', normalized);
        localStorage.setItem(STORAGE_KEYS.theme, normalized);

        const lang = getCurrentLang();
        const labelEl = document.getElementById('themeLabel');
        const moonIcon = document.getElementById('themeIconMoon');
        const sunIcon = document.getElementById('themeIconSun');

        if (labelEl) {
            const key = normalized === 'dark' ? 'controls.lightMode' : 'controls.darkMode';
            labelEl.textContent = TRANSLATIONS[lang][key] || TRANSLATIONS.en[key];
        }

        if (moonIcon && sunIcon) {
            if (normalized === 'dark') {
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }
    }

    function initTheme() {
        const savedTheme = localStorage.getItem(STORAGE_KEYS.theme);
        applyTheme(savedTheme || 'light');

        const toggleBtn = document.getElementById('themeToggleBtn');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                const current = document.documentElement.getAttribute('data-theme');
                applyTheme(current === 'dark' ? 'light' : 'dark');
            });
        }
    }

    /* ----------------------------------------------------------------------
       Language & RTL Switch (EN | عربي)
       ---------------------------------------------------------------------- */
    function rerenderLoadedRecommendations() {
        Object.keys(RECOMMENDATION_CONFIG).forEach((type) => {
            const st = recommendationState[type];
            if (st.loaded) {
                renderRecommendationResults(type, st.items);
            } else if (st.lastErrorCode !== null) {
                renderRecommendationError(type, st.lastErrorCode);
            }
        });
    }

    async function persistLocale(locale) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const isAuthenticated = document.querySelector('meta[name="auth-status"]')?.content === 'authenticated';
        if (!csrfToken || !isAuthenticated) return;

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

    function applyLanguage(lang, persist = false) {
        const previous = document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
        const normalized = lang === 'ar' ? 'ar' : 'en';
        document.documentElement.setAttribute('lang', normalized);
        const direction = normalized === 'ar' ? 'rtl' : 'ltr';
        document.documentElement.setAttribute('dir', direction);
        localStorage.setItem(STORAGE_KEYS.lang, normalized);
        localStorage.setItem('archora_dir', direction);
        localStorage.setItem('lang', normalized);
        localStorage.setItem('dir', direction);
        if (persist && normalized !== previous) {
            persistLocale(normalized).catch((error) => {
                console.error('Unable to persist the selected locale.', error);
            });
        }

        const dict = getDict(normalized);
        document.querySelectorAll('[data-i18n]').forEach((el) => {
            const key = el.getAttribute('data-i18n');
            if (key && dict[key]) {
                el.textContent = dict[key];
            }
        });

        document.querySelectorAll('.lang-btn').forEach((btn) => {
            btn.classList.toggle('is-active', btn.getAttribute('data-lang') === normalized);
        });

        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        applyTheme(currentTheme);
        rerenderLoadedRecommendations();
    }

    function initLanguage() {
        const saved = localStorage.getItem(STORAGE_KEYS.lang);
        const serverLang = document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
        const initial = saved || serverLang;
        applyLanguage(initial, initial !== serverLang);

        document.querySelectorAll('.lang-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyLanguage(btn.getAttribute('data-lang'), true);
            });
        });
    }

    /* ----------------------------------------------------------------------
       Mobile / Tablet Navigation Drawer
       ---------------------------------------------------------------------- */
    function initMobileMenu() {
        const menuBtn = document.getElementById('mobileMenuToggleBtn');
        const drawer = document.getElementById('mobileNavDrawer');
        if (!menuBtn || !drawer) return;

        function setOpen(isOpen) {
            menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            drawer.classList.toggle('is-open', isOpen);
            drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        }

        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
            setOpen(!isExpanded);
        });

        drawer.addEventListener('click', (e) => {
            if (e.target.closest('.mobile-nav-link')) {
                setOpen(false);
            }
        });

        document.addEventListener('click', (e) => {
            if (!drawer.classList.contains('is-open')) return;
            if (!drawer.contains(e.target) && !menuBtn.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
                setOpen(false);
                menuBtn.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 1024 && drawer.classList.contains('is-open')) {
                setOpen(false);
            }
        });
    }

    /* ----------------------------------------------------------------------
       Accessible Image Preview Modal (Changes 04 & 09)
       ---------------------------------------------------------------------- */
    function initImagePreviewModal() {
        const modal = document.getElementById('imagePreviewModal');
        const modalImg = document.getElementById('imagePreviewImg');
        const modalCaption = document.getElementById('imagePreviewCaption');
        const closeBtn = document.getElementById('imagePreviewCloseBtn');

        if (!modal || !modalImg || !closeBtn) return;

        let lastTriggerEl = null;

        function openModal(src, alt, triggerEl) {
            if (!src) return;
            lastTriggerEl = triggerEl || null;
            modalImg.src = src;
            modalImg.alt = alt || 'Preview image';
            if (modalCaption) {
                modalCaption.textContent = alt || '';
            }
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            closeBtn.focus();
        }

        function closeModal() {
            if (modal.hidden) return;
            modal.hidden = true;
            modalImg.src = '';
            modalImg.alt = '';
            if (modalCaption) modalCaption.textContent = '';
            document.body.style.overflow = '';
            if (lastTriggerEl && typeof lastTriggerEl.focus === 'function') {
                lastTriggerEl.focus();
            }
            lastTriggerEl = null;
        }

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-preview-src]');
            if (!trigger) return;
            const src = trigger.getAttribute('data-preview-src');
            const alt = trigger.getAttribute('data-preview-alt') || '';
            openModal(src, alt, trigger);
        });

        closeBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });

        document.querySelectorAll('.property-photo-img, .vision-room-image').forEach((img) => {
            const handleBroken = () => {
                const trigger = img.closest('[data-preview-src]');
                if (trigger) {
                    trigger.removeAttribute('data-preview-src');
                    trigger.style.cursor = 'default';
                }
                const frame = img.parentElement;
                if (frame) {
                    frame.style.opacity = '0.45';
                }
            };
            img.addEventListener('error', handleBroken, { once: true });
            if (img.complete && img.naturalWidth === 0) {
                handleBroken();
            }
        });
    }

    /* ----------------------------------------------------------------------
       Generate Vision Button State (Untouched Workflow)
       ---------------------------------------------------------------------- */
    function initGenerateDesignForm() {
        const form = document.getElementById('generateVisionForm');
        const btn = document.getElementById('generateVisionBtn');
        if (!form || !btn) return;

        form.addEventListener('submit', () => {
            if (btn.disabled) return;
            btn.disabled = true;
            btn.setAttribute('aria-busy', 'true');
        });
    }

    /* ----------------------------------------------------------------------
       Backend Recommendations — Rendering Helpers
       ---------------------------------------------------------------------- */
    function renderRecommendationLoading(type) {
        const cfg = RECOMMENDATION_CONFIG[type];
        const container = cfg ? document.getElementById(cfg.containerId) : null;
        if (!container) return;

        const dict = getDict();
        const loadingKeyMap = {
            products: 'sec05RecProducts.loading',
            companies: 'sec06RecCompanies.loading',
            engineers: 'sec07RecEngineers.loading',
        };
        const msg = dict[loadingKeyMap[type]] || 'Loading...';

        container.setAttribute('data-recommendation-state', 'loading');
        container.innerHTML = `
            <div class="recommendation-status-box" role="status" aria-live="polite">
                <span class="empty-state-rule" aria-hidden="true"></span>
                <p class="empty-state-title">${escapeHtml(msg)}</p>
            </div>
        `;
    }

    function renderRecommendationEmpty(type) {
        const cfg = RECOMMENDATION_CONFIG[type];
        const container = cfg ? document.getElementById(cfg.containerId) : null;
        if (!container) return;

        const dict = getDict();
        const titleKeyMap = {
            products: 'sec05RecProducts.emptyTitle',
            companies: 'sec06RecCompanies.emptyTitle',
            engineers: 'sec07RecEngineers.emptyTitle',
        };
        const captionKeyMap = {
            products: 'sec05RecProducts.emptyCaption',
            companies: 'sec06RecCompanies.emptyCaption',
            engineers: 'sec07RecEngineers.emptyCaption',
        };

        container.setAttribute('data-recommendation-state', 'empty');
        container.innerHTML = `
            <div class="empty-state-box">
                <span class="empty-state-rule" aria-hidden="true"></span>
                <p class="empty-state-title">${escapeHtml(dict[titleKeyMap[type]])}</p>
                <p class="empty-state-caption">${escapeHtml(dict[captionKeyMap[type]])}</p>
            </div>
        `;
    }

    function renderRecommendationError(type, httpStatus) {
        const cfg = RECOMMENDATION_CONFIG[type];
        const container = cfg ? document.getElementById(cfg.containerId) : null;
        if (!container) return;

        const dict = getDict();
        const message = httpStatus === 'MISSING_PROJECT'
            ? dict['rec.missingProject']
            : mapHttpErrorMessage(httpStatus, dict);

        container.setAttribute('data-recommendation-state', 'error');
        container.innerHTML = `
            <div class="recommendation-status-box recommendation-status-box--error" role="alert">
                <p class="empty-state-title">${escapeHtml(message)}</p>
                <button type="button" class="btn-atelier-outline" data-recommendation-retry="${escapeHtml(type)}">
                    ${escapeHtml(dict['rec.retry'])}
                </button>
            </div>
        `;
    }

    function renderReasonsBlock(reasons, dict) {
        const list = normalizeReasons(reasons);
        if (list.length === 0) return '';

        const itemsHtml = list.map((reason) => `<li>${escapeHtml(reason)}</li>`).join('');
        return `
            <div class="recommendation-reasons-block">
                <span class="spec-label">${escapeHtml(dict['rec.reasons'])}</span>
                <ul class="recommendation-reasons-list">
                    ${itemsHtml}
                </ul>
            </div>
        `;
    }

    function renderProductCard(item, dict) {
        const name = item?.product_name || '';
        const companyName = item?.company_name || '';
        const compatibilityBadge = formatCompatibilityBadge(item?.compatibility_percentage, dict);
        const reasonsHtml = renderReasonsBlock(item?.reasons, dict);

        return `
            <article class="recommendation-card" ${item?.product_id ? `data-product-id="${escapeHtml(item.product_id)}"` : ''}>
                <div class="recommendation-card-top">
                    <div class="recommendation-title-group">
                        ${companyName ? `<span class="recommendation-provider">${escapeHtml(companyName)}</span>` : ''}
                        ${name ? `<h3 class="recommendation-title">${escapeHtml(name)}</h3>` : ''}
                    </div>
                    ${compatibilityBadge ? `<span class="recommendation-match-pill">${compatibilityBadge}</span>` : ''}
                </div>
                ${reasonsHtml}
            </article>
        `;
    }

    function renderCompanyCard(item, dict) {
        const companyName = item?.company_name || '';
        const compatibilityBadge = formatCompatibilityBadge(item?.compatibility_percentage, dict);
        const reasonsHtml = renderReasonsBlock(item?.reasons, dict);

        return `
            <article class="recommendation-card" ${item?.company_id ? `data-company-id="${escapeHtml(item.company_id)}"` : ''}>
                <div class="recommendation-card-top">
                    <div class="recommendation-title-group">
                        ${companyName ? `<h3 class="recommendation-title">${escapeHtml(companyName)}</h3>` : ''}
                    </div>
                    ${compatibilityBadge ? `<span class="recommendation-match-pill">${compatibilityBadge}</span>` : ''}
                </div>
                ${reasonsHtml}
            </article>
        `;
    }

    function renderEngineerCard(item, dict) {
        const name = item?.name || '';
        const specialization = item?.specialization || '';
        const experienceYears = item?.experience_years;
        const portfolioDescription = item?.portfolio_description || '';
        const compatibilityBadge = formatCompatibilityBadge(item?.compatibility_percentage, dict);
        const reasonsHtml = renderReasonsBlock(item?.reasons, dict);

        const hasExperience = experienceYears !== null && experienceYears !== undefined && String(experienceYears).trim() !== '';
        const experienceText = hasExperience
            ? `${escapeHtml(experienceYears)} ${escapeHtml(dict['rec.years'])}`
            : '';

        const hasMetaCells = Boolean(specialization || experienceText);

        return `
            <article class="recommendation-card" ${item?.engineer_id ? `data-engineer-id="${escapeHtml(item.engineer_id)}"` : ''}>
                <div class="recommendation-card-top">
                    <div class="recommendation-title-group">
                        ${name ? `<h3 class="recommendation-title">${escapeHtml(name)}</h3>` : ''}
                    </div>
                    ${compatibilityBadge ? `<span class="recommendation-match-pill">${compatibilityBadge}</span>` : ''}
                </div>

                ${hasMetaCells ? `
                    <div class="recommendation-meta-grid">
                        ${specialization ? `
                            <div class="recommendation-meta-cell">
                                <span class="meta-label">${escapeHtml(dict['rec.specialization'])}</span>
                                <span class="meta-value">${escapeHtml(specialization)}</span>
                            </div>
                        ` : ''}
                        ${experienceText ? `
                            <div class="recommendation-meta-cell">
                                <span class="meta-label">${escapeHtml(dict['rec.experience'])}</span>
                                <span class="meta-value">${experienceText}</span>
                            </div>
                        ` : ''}
                    </div>
                ` : ''}

                ${portfolioDescription ? `
                    <div class="recommendation-portfolio-box">
                        <span class="spec-label">${escapeHtml(dict['rec.portfolio'])}</span>
                        <p class="recommendation-portfolio-text">${escapeHtml(portfolioDescription)}</p>
                    </div>
                ` : ''}

                ${reasonsHtml}
            </article>
        `;
    }

    function renderRecommendationResults(type, items) {
        const cfg = RECOMMENDATION_CONFIG[type];
        const container = cfg ? document.getElementById(cfg.containerId) : null;
        if (!container) return;

        const list = Array.isArray(items) ? items : [];
        if (list.length === 0) {
            renderRecommendationEmpty(type);
            return;
        }

        const dict = getDict();
        const cardsHtml = list.map((item) => {
            if (type === 'products') return renderProductCard(item, dict);
            if (type === 'companies') return renderCompanyCard(item, dict);
            return renderEngineerCard(item, dict);
        }).join('');

        const singleClass = type === 'engineers' && list.length === 1 ? 'recommendations-grid--single' : '';

        container.setAttribute('data-recommendation-state', 'loaded');
        container.innerHTML = `
            <div class="recommendations-grid ${escapeHtml(cfg.gridModifierClass)} ${singleClass}">
                ${cardsHtml}
            </div>
        `;
    }

    /* ----------------------------------------------------------------------
       Backend Recommendations — Focused Fetchers
       ---------------------------------------------------------------------- */
    async function loadRecommendationByType(type) {
        const cfg = RECOMMENDATION_CONFIG[type];
        const state = recommendationState[type];
        if (!cfg || !state || state.inFlight) return;

        const sectionEl = document.querySelector(cfg.sectionSelector);
        const btnEl = document.getElementById(cfg.buttonId);
        const projectId = resolveProjectId(sectionEl);

        if (!projectId) {
            state.lastErrorCode = 'MISSING_PROJECT';
            renderRecommendationError(type, 'MISSING_PROJECT');
            return;
        }

        state.inFlight = true;
        state.lastErrorCode = null;
        if (btnEl) btnEl.disabled = true;
        renderRecommendationLoading(type);

        try {
            const url = cfg.endpointBuilder(projectId);
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                state.loaded = false;
                state.lastErrorCode = response.status;
                renderRecommendationError(type, response.status);
                return;
            }

            const payload = await response.json();
            const recommendations = Array.isArray(payload?.recommendations) ? payload.recommendations : [];

            state.items = recommendations;
            state.loaded = true;
            state.lastErrorCode = null;
            renderRecommendationResults(type, recommendations);
        } catch (_error) {
            state.loaded = false;
            state.lastErrorCode = null;
            renderRecommendationError(type, null);
        } finally {
            state.inFlight = false;
            if (btnEl) btnEl.disabled = false;
        }
    }

    function initRecommendationsIntegration() {
        Object.entries(RECOMMENDATION_CONFIG).forEach(([type, cfg]) => {
            const btn = document.getElementById(cfg.buttonId);
            if (btn) {
                btn.addEventListener('click', () => {
                    loadRecommendationByType(type);
                });
            }

            const container = document.getElementById(cfg.containerId);
            if (container) {
                container.addEventListener('click', (event) => {
                    const retryBtn = event.target.closest('[data-recommendation-retry]');
                    if (!retryBtn) return;
                    const targetType = retryBtn.getAttribute('data-recommendation-retry') || type;
                    loadRecommendationByType(targetType);
                });
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initTheme();
        initLanguage();
        initMobileMenu();
        initImagePreviewModal();
        initGenerateDesignForm();
        initRecommendationsIntegration();
    });
})();