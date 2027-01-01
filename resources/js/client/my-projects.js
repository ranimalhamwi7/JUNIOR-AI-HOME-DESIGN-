(function () {
    'use strict';

    const STORAGE_KEYS = {
        lang: 'archora_lang',
    };

    const TRANSLATIONS = {
        en: {
            nav_dashboard: 'Dashboard',
            nav_my_projects: 'My Projects',
            nav_ai_consultant: 'AI Consultant',
            nav_create_project: 'Create Project',
            mobile_menu_btn: 'Menu',
            client_portal: 'CLIENT PORTAL',
            page_eyebrow: 'SECTION 05 // CLIENT PROJECT PORTFOLIO',
            page_title: 'My Projects',
            page_subtitle: 'Review, manage, and monitor your architectural consultation projects.',
            filter_all: 'All Projects',
            filter_pending: 'Pending',
            filter_in_progress: 'In Progress',
            filter_completed: 'Completed',
            search_placeholder: 'Search projects...',
            new_project_btn: 'New Project',
            created_prefix: 'CREATED:',
            spec_location: 'Location',
            spec_area: 'Area',
            spec_rooms: 'Number of Rooms',
            spec_condition: 'House Condition',
            spec_finishing: 'Finishing Status',
            spec_style: 'Preferred Style',
            spec_service: 'Service Type',
            spec_budget: 'Estimated Budget',
            view_details: 'View Details',
            empty_eyebrow: 'CLIENT PORTFOLIO',
            empty_title: 'No architectural projects yet',
            empty_desc: 'Initiate your first consultation brief to generate tailored spatial plans, style directions, and material specifications.',
            no_match_eyebrow: 'PORTFOLIO FILTER',
            no_match_title: 'No matching projects found',
            no_match_desc: 'Adjust your status filter or search by Project ID, Location, or Service Type.',
            reset_filters: 'Reset Filters',
        },
        ar: {
            nav_dashboard: 'لوحة التحكم',
            nav_my_projects: 'مشاريعي',
            nav_ai_consultant: 'المستشار الذكي',
            nav_create_project: 'إنشاء مشروع',
            mobile_menu_btn: 'القائمة',
            client_portal: 'بوابة العميل',
            page_eyebrow: 'القسم 05 // محفظة مشاريع العميل',
            page_title: 'مشاريعي',
            page_subtitle: 'استعرض وأدر وتابع مشاريع الاستشارات المعمارية الخاصة بك.',
            filter_all: 'جميع المشاريع',
            filter_pending: 'قيد الانتظار',
            filter_in_progress: 'قيد التنفيذ',
            filter_completed: 'مكتمل',
            search_placeholder: 'ابحث في المشاريع...',
            new_project_btn: 'مشروع جديد',
            created_prefix: 'تاريخ الإنشاء:',
            spec_location: 'الموقع',
            spec_area: 'المساحة',
            spec_rooms: 'عدد الغرف',
            spec_condition: 'حالة المنزل',
            spec_finishing: 'حالة التشطيب',
            spec_style: 'الطراز المفضل',
            spec_service: 'نوع الخدمة',
            spec_budget: 'الميزانية التقديرية',
            view_details: 'عرض التفاصيل',
            empty_eyebrow: 'محفظة العميل',
            empty_title: 'لا توجد مشاريع معمارية بعد',
            empty_desc: 'ابدأ أول طلب استشارة لإنشاء مخططات وتوجهات تصميمية ومواصفات مواد مخصصة.',
            no_match_eyebrow: 'تصفية المحفظة',
            no_match_title: 'لا توجد مشاريع مطابقة',
            no_match_desc: 'عدّل فلتر الحالة أو ابحث برقم المشروع أو الموقع أو نوع الخدمة.',
            reset_filters: 'إعادة ضبط الفلاتر',
        },
    };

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
        document.documentElement.setAttribute('dir', normalized === 'ar' ? 'rtl' : 'ltr');
        localStorage.setItem(STORAGE_KEYS.lang, normalized);
        if (persist && normalized !== previous) {
            persistLocale(normalized).catch((error) => {
                console.error('Unable to persist the selected locale.', error);
            });
        }

        const dict = TRANSLATIONS[normalized] || TRANSLATIONS.en;

        document.querySelectorAll('[data-i18n]').forEach((el) => {
            const key = el.getAttribute('data-i18n');
            if (key && dict[key]) {
                el.textContent = dict[key];
            }
        });

        document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
            const key = el.getAttribute('data-i18n-placeholder');
            if (key && dict[key]) {
                el.setAttribute('placeholder', dict[key]);
            }
        });

        document.querySelectorAll('.lang-option').forEach((btn) => {
            const isMatch = btn.getAttribute('data-lang') === normalized;
            btn.classList.toggle('is-active', isMatch);
            btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
        });
    }

    function initHeaderControls() {
        const savedLang = localStorage.getItem(STORAGE_KEYS.lang);
        const serverLang = document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
        const initialLang = savedLang || serverLang;
        applyLanguage(initialLang, initialLang !== serverLang);

        document.querySelectorAll('.lang-option').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyLanguage(btn.getAttribute('data-lang'), true);
            });
        });

        const menuBtn = document.getElementById('mobileMenuToggleBtn');
        const drawer = document.getElementById('mobileNavDrawer');

        function setMobileMenuOpen(isOpen) {
            if (!menuBtn || !drawer) return;
            menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            drawer.classList.toggle('is-open', isOpen);
            drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        }

        if (menuBtn && drawer) {
            menuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
                setMobileMenuOpen(!isExpanded);
            });

            drawer.addEventListener('click', (e) => {
                const link = e.target.closest('.mobile-nav-link');
                if (link) {
                    setMobileMenuOpen(false);
                }
            });

            document.addEventListener('click', (e) => {
                if (!drawer.classList.contains('is-open')) return;
                if (!drawer.contains(e.target) && !menuBtn.contains(e.target)) {
                    setMobileMenuOpen(false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
                    setMobileMenuOpen(false);
                    menuBtn.focus();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 960 && drawer.classList.contains('is-open')) {
                    setMobileMenuOpen(false);
                }
            });
        }
    }

    function initPortfolioFilters() {
        const tabs = document.querySelectorAll('.status-tab[data-status-filter]');
        const searchInput = document.getElementById('projectSearchInput');
        const cards = Array.from(document.querySelectorAll('#projectsGrid .project-card'));
        const filterEmpty = document.getElementById('filterEmptyState');
        const resetBtn = document.getElementById('resetFiltersBtn');

        if (!cards.length) return;

        let activeStatus = 'all';

        function runFilter() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            cards.forEach((card) => {
                const status = (card.getAttribute('data-status') || '').toLowerCase();
                const pid = card.getAttribute('data-project-id') || '';
                const loc = card.getAttribute('data-location') || '';
                const srv = card.getAttribute('data-service') || '';

                const matchesStatus = activeStatus === 'all' || status === activeStatus;
                const matchesQuery = !query || pid.includes(query) || loc.includes(query) || srv.includes(query);

                const show = matchesStatus && matchesQuery;
                card.classList.toggle('hidden', !show);
                if (show) visibleCount += 1;
            });

            if (filterEmpty) {
                filterEmpty.classList.toggle('hidden', visibleCount > 0);
            }
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeStatus = tab.getAttribute('data-status-filter') || 'all';
                tabs.forEach((t) => {
                    const isSelected = t === tab;
                    t.classList.toggle('is-active', isSelected);
                    t.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                });
                runFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', runFilter);
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                activeStatus = 'all';
                if (searchInput) searchInput.value = '';
                tabs.forEach((t, idx) => {
                    const isFirst = idx === 0;
                    t.classList.toggle('is-active', isFirst);
                    t.setAttribute('aria-selected', isFirst ? 'true' : 'false');
                });
                runFilter();
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        initHeaderControls();
        initPortfolioFilters();
    });
})();