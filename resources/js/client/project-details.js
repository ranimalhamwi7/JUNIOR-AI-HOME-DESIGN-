/* ==========================================================================
   ARCHORA — Project Details Client Script
   Handles Theme Toggle (with Moon/Sun icons), EN | عربي Switch,
   Mobile Menu Drawer, Offer Accept/Reject Actions, and Vision Generation State
   ========================================================================== */

(function () {
    'use strict';

    const STORAGE_KEYS = {
        theme: 'archora_theme',
        lang: 'archora_lang',
    };

    const TRANSLATIONS = {
        en: {
            'brand.name': 'ARCHORA',
            'brand.tagline': 'ARCHITECTURAL STUDIO & CONSULTANCY',
            'nav.dashboard': 'Dashboard',
            'nav.myProjects': 'My Projects',
            'nav.aiConsultant': 'AI Consultant',
            'nav.account': 'Account',
            'controls.menu': 'Menu',
            'controls.darkMode': 'Dark',
            'controls.lightMode': 'Light',
            'page.titlePrefix': 'Project Details',
            'page.subtitle': 'Architectural specifications, rooms breakdown, vision generation, cost estimation, client request, and company offers.',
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
            'sec04Vision.designType': 'Design Type',
            'sec04Vision.generatedDate': 'Generated Date',
            'sec04Vision.view3dModel': 'View 3D Model →',
            'sec04Vision.emptyMessage': 'No vision has been generated yet.',
            'sec04Vision.emptyCaption': 'Use the action above to prepare an architectural vision dossier for this property.',
            'sec04Vision.previewLabel': 'Vision Preview Placeholder',
            'sec04Vision.previewBadge': 'AWAITING VISION RENDER',
            'sec04Vision.previewTitle': 'Vision Preview Placeholder',
            'sec04Vision.previewCaption': 'Generated architectural renders and spatial previews will appear here once enabled.',
            'sec04Vision.descriptionLabel': 'Vision Description',
            'sec04Vision.descriptionPlaceholder': 'Spatial atmosphere, daylighting composition, and architectural narrative will be presented here after vision generation.',
            'sec04Vision.materialsLabel': 'Recommended Materials',
            'sec04Vision.materialsPlaceholder': 'Curated stone, timber, wall finishes, and tactile surface recommendations will appear here once generated.',
            'sec05.title': 'COST ESTIMATION',
            'sec05.paintingCost': 'Painting Cost',
            'sec05.renovationCost': 'Renovation Cost',
            'sec05.furnishingCost': 'Furnishing Cost',
            'sec05.designCost': 'Design Cost',
            'sec05.totalCost': 'Total Cost',
            'sec05.emptyMessage': 'Cost estimation will appear after project analysis.',
            'sec06.title': 'CLIENT REQUEST',
            'sec06.publishDate': 'Publish Date',
            'sec06.noRequest': 'No client request available.',
            'sec07.title': 'COMPANY OFFERS',
            'sec07.offeredPrice': 'Offered Price',
            'sec07.executionDuration': 'Execution Duration',
            'sec07.offerStatus': 'Offer Status',
            'sec07.acceptOffer': 'Accept Offer',
            'sec07.rejectOffer': 'Reject Offer',
            'sec07.noOffers': 'No company offers available.',
            'sec07.noOffersCaption': 'Proposals submitted by architectural and contracting studios will be reviewed here once available.',
            'toast.offerAccepted': 'Offer accepted.',
            'toast.offerRejected': 'Offer rejected.',
            'toast.actionError': 'Unable to update offer status. Please try again.',
        },
        ar: {
            'brand.name': 'أركورا',
            'brand.tagline': 'استوديو العمارة والاستشارات التصميمية',
            'nav.dashboard': 'لوحة التحكم',
            'nav.myProjects': 'مشاريعي',
            'nav.aiConsultant': 'المستشار الذكي',
            'nav.account': 'الحساب',
            'controls.menu': 'القائمة',
            'controls.darkMode': 'داكن',
            'controls.lightMode': 'فاتح',
            'page.titlePrefix': 'تفاصيل المشروع',
            'page.subtitle': 'المواصفات المعمارية، تفصيل الغرف، توليد الرؤية، تقدير التكلفة، طلب العميل، وعروض الشركات.',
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
            'sec04Vision.designType': 'نوع التصميم',
            'sec04Vision.generatedDate': 'تاريخ التوليد',
            'sec04Vision.view3dModel': 'عرض النموذج ثلاثي الأبعاد ←',
            'sec04Vision.emptyMessage': 'لم يتم توليد أي رؤية بعد.',
            'sec04Vision.emptyCaption': 'استخدم الزر أعلاه لتجهيز ملف الرؤية المعمارية لهذا العقار.',
            'sec04Vision.previewLabel': 'مساحة معاينة الرؤية',
            'sec04Vision.previewBadge': 'بانتظار عرض الرؤية',
            'sec04Vision.previewTitle': 'مساحة معاينة الرؤية',
            'sec04Vision.previewCaption': 'ستظهر هنا الصور والمشاهد المعمارية المولّدة بمجرد تفعيلها.',
            'sec04Vision.descriptionLabel': 'وصف الرؤية',
            'sec04Vision.descriptionPlaceholder': 'سيُعرض هنا وصف الأجواء الفراغية وتوزيع الإضاءة الطبيعية والسرد المعماري بعد توليد الرؤية.',
            'sec04Vision.materialsLabel': 'المواد المقترحة',
            'sec04Vision.materialsPlaceholder': 'ستظهر هنا ترشيحات الأحجار والأخشاب وتشطيبات الجدران والأسطح الملمسية بعد التوليد.',
            'sec05.title': 'تقدير التكلفة',
            'sec05.paintingCost': 'تكلفة الدهان',
            'sec05.renovationCost': 'تكلفة التجديد',
            'sec05.furnishingCost': 'تكلفة التأثيث',
            'sec05.designCost': 'تكلفة التصميم',
            'sec05.totalCost': 'التكلفة الإجمالية',
            'sec05.emptyMessage': 'سيظهر تقدير التكلفة بعد تحليل المشروع.',
            'sec06.title': 'طلب العميل',
            'sec06.publishDate': 'تاريخ النشر',
            'sec06.noRequest': 'لا يوجد طلب عميل متاح.',
            'sec07.title': 'عروض الشركات',
            'sec07.offeredPrice': 'السعر المعروض',
            'sec07.executionDuration': 'مدة التنفيذ',
            'sec07.offerStatus': 'حالة العرض',
            'sec07.acceptOffer': 'قبول العرض',
            'sec07.rejectOffer': 'رفض العرض',
            'sec07.noOffers': 'لا توجد عروض شركات متاحة.',
            'sec07.noOffersCaption': 'ستظهر هنا عروض الاستوديوهات المعمارية وشركات التنفيذ فور توفرها.',
            'toast.offerAccepted': 'تم قبول العرض.',
            'toast.offerRejected': 'تم رفض العرض.',
            'toast.actionError': 'تعذر تحديث حالة العرض. يرجى المحاولة مرة أخرى.',
        },
    };

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function showToast(message) {
        const toast = document.getElementById('dossierToast');
        if (!toast) return;

        toast.textContent = message;
        toast.hidden = false;

        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => {
            toast.hidden = true;
        }, 3200);
    }

    /* ----------------------------------------------------------------------
       Theme Management (Light / Dark with Moon & Sun Icons)
       ---------------------------------------------------------------------- */
    function applyTheme(theme) {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', normalized);
        localStorage.setItem(STORAGE_KEYS.theme, normalized);

        const lang = document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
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
        const saved = localStorage.getItem(STORAGE_KEYS.theme);
        applyTheme(saved || 'light');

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
    function applyLanguage(lang) {
        const normalized = lang === 'ar' ? 'ar' : 'en';
        document.documentElement.setAttribute('lang', normalized);
        document.documentElement.setAttribute('dir', normalized === 'ar' ? 'rtl' : 'ltr');
        localStorage.setItem(STORAGE_KEYS.lang, normalized);

        const dict = TRANSLATIONS[normalized];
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
    }

    function initLanguage() {
        const saved = localStorage.getItem(STORAGE_KEYS.lang);
        const initial = saved || (document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en');
        applyLanguage(initial);

        document.querySelectorAll('.lang-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyLanguage(btn.getAttribute('data-lang'));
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
       Company Offers — Accept / Reject Actions
       ---------------------------------------------------------------------- */
    function updateOfferCardUI(card, nextStatusLabel) {
        const normalizedStatus = nextStatusLabel.toLowerCase();
        card.setAttribute('data-offer-status', normalizedStatus);
        card.classList.remove('offer-card--pending', 'offer-card--accepted', 'offer-card--rejected');
        card.classList.add(`offer-card--${normalizedStatus}`);

        const badge = card.querySelector('[data-offer-status-badge]');
        if (badge) {
            badge.textContent = nextStatusLabel;
            badge.classList.remove('offer-status--pending', 'offer-status--accepted', 'offer-status--rejected');
            badge.classList.add(`offer-status--${normalizedStatus}`);
        }

        const statusCell = card.querySelector('[data-offer-status-text]');
        if (statusCell) {
            statusCell.textContent = nextStatusLabel;
        }

        const actionsContainer = card.querySelector('[data-offer-actions]');
        if (actionsContainer) {
            actionsContainer.remove();
        }
    }

    function initOfferActions() {
        const offersStack = document.getElementById('offersStack');
        if (!offersStack) return;

        offersStack.addEventListener('click', async (event) => {
            const btn = event.target.closest('[data-offer-action]');
            if (!btn) return;

            const action = btn.getAttribute('data-offer-action');
            const actionUrl = btn.getAttribute('data-action-url');
            const card = btn.closest('.offer-card');
            if (!card || !actionUrl) return;

            const actionButtons = card.querySelectorAll('[data-offer-action]');
            actionButtons.forEach((b) => {
                b.disabled = true;
            });

            const lang = document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
            const dict = TRANSLATIONS[lang];
            const targetStatus = action === 'accept' ? 'Accepted' : 'Rejected';

            try {
                const response = await fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                    },
                    body: JSON.stringify({ status: targetStatus }),
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json().catch(() => ({}));
                const finalStatus = data.status || targetStatus;
                updateOfferCardUI(card, finalStatus);

                showToast(action === 'accept' ? dict['toast.offerAccepted'] : dict['toast.offerRejected']);
            } catch (_err) {
                actionButtons.forEach((b) => {
                    b.disabled = false;
                });
                showToast(dict['toast.actionError']);
            }
        });
    }

    /* ----------------------------------------------------------------------
       Generate Vision Button State
       ---------------------------------------------------------------------- */
    function initGenerateDesignForm() {
        const form = document.getElementById('generateDesignForm');
        const btn = document.getElementById('generateDesignBtn');
        if (!form || !btn) return;

        form.addEventListener('submit', () => {
            btn.disabled = true;
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initTheme();
        initLanguage();
        initMobileMenu();
        initOfferActions();
        initGenerateDesignForm();
    });
})();