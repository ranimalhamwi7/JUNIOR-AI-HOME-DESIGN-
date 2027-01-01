(function () {
    'use strict';

    const STORAGE_KEYS = {
        theme: 'archora_theme',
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
            page_title: 'My Projects',
            page_subtitle: 'Your design projects, all in one place.',
            filter_all: 'All Projects',
            filter_pending: 'Pending',
            filter_in_progress: 'In Progress',
            filter_completed: 'Completed',
            search_placeholder: 'Search by project, location, service, or style...',
            new_project_btn: 'New Project',
            created_prefix: 'CREATED:',
            spec_location: 'Location',
            spec_service: 'Service Type',
            spec_style: 'Preferred Style',
            spec_area: 'Property Area',
            spec_rooms: 'Rooms',
            spec_budget: 'Estimated Budget',
            view_Details: 'View Details',
            empty_title: 'No projects yet',
            empty_desc: 'Start your first design project and bring your architectural vision to life.',
            no_match_title: 'No matching projects',
            no_match_desc: "Try adjusting your search or filters to find what you're looking for.",
            clear_filters: 'Clear Filters',
        },
        ar: {
            nav_dashboard: 'لوحة التحكم',
            nav_my_projects: 'مشاريعي',
            nav_ai_consultant: 'المستشار الذكي',
            nav_create_project: 'إنشاء مشروع',
            mobile_menu_btn: 'القائمة',
            client_portal: 'بوابة العميل',
            page_title: 'مشاريعي',
            page_subtitle: 'مشاريع التصميم الخاصة بك، جميعها في مكان واحد.',
            filter_all: 'جميع المشاريع',
            filter_pending: 'قيد الانتظار',
            filter_in_progress: 'قيد التنفيذ',
            filter_completed: 'مكتمل',
            search_placeholder: 'ابحث برقم المشروع أو الموقع أو الخدمة أو الطراز...',
            new_project_btn: 'مشروع جديد',
            created_prefix: 'تاريخ الإنشاء:',
            spec_location: 'الموقع',
            spec_service: 'نوع الخدمة',
            spec_style: 'الطراز المفضل',
            spec_area: 'مساحة العقار',
            spec_rooms: 'الغرف',
            spec_budget: 'الميزانية التقديرية',
            view_project: 'عرض المشروع',
            empty_title: 'لا توجد مشاريع بعد',
            empty_desc: 'ابدأ أول مشروع تصميم وحوّل رؤيتك المعمارية إلى واقع.',
            no_match_title: 'لا توجد مشاريع مطابقة',
            no_match_desc: 'جرّب تعديل البحث أو الفلاتر للعثور على ما تبحث عنه.',
            clear_filters: 'مسح الفلاتر',
        },
    };

    function applyTheme(theme) {
        const normalized = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', normalized);
        localStorage.setItem(STORAGE_KEYS.theme, normalized);

        const sunIcon = document.getElementById('themeIconSun');
        const moonIcon = document.getElementById('themeIconMoon');
        if (sunIcon && moonIcon) {
            if (normalized === 'dark') {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            } else {
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
            }
        }
    }

    function applyLanguage(lang) {
        const normalized = lang === 'ar' ? 'ar' : 'en';
        document.documentElement.setAttribute('lang', normalized);
        document.documentElement.setAttribute('dir', normalized === 'ar' ? 'rtl' : 'ltr');
        localStorage.setItem(STORAGE_KEYS.lang, normalized);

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
        applyTheme('light');

        const themeBtn = document.getElementById('themeToggleBtn');
        if (themeBtn) {
            themeBtn.addEventListener('click', () => {
                const current = document.documentElement.getAttribute('data-theme');
                applyTheme(current === 'dark' ? 'light' : 'dark');
            });
        }

        const savedLang = localStorage.getItem(STORAGE_KEYS.lang);
        applyLanguage(savedLang || document.documentElement.getAttribute('lang') || 'en');

        document.querySelectorAll('.lang-option').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyLanguage(btn.getAttribute('data-lang'));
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

    function initCoverImageFallbacks() {
        const coverImages = document.querySelectorAll('#projectsGrid .project-cover-image');
        coverImages.forEach((img) => {
            if (img.dataset.fallbackBound === 'true') return;
            img.dataset.fallbackBound = 'true';

            const showFallback = () => {
                img.classList.add('hidden');
                const fallback = img.parentElement?.querySelector('.project-cover-fallback');
                if (fallback) fallback.classList.remove('hidden');
            };

            img.addEventListener('error', showFallback, { once: true });

            if (img.complete && img.naturalWidth === 0) {
                showFallback();
            }
        });
    }

    function parseBudget(card) {
        const raw = card.getAttribute('data-budget');
        if (raw === null || raw === '') return null;
        const num = Number(raw);
        return Number.isFinite(num) ? num : null;
    }

    function parseTimestamp(card) {
        const raw = card.getAttribute('data-created-ts');
        if (raw === null || raw === '') return 0;
        const num = Number(raw);
        return Number.isFinite(num) ? num : 0;
    }

    function initPortfolioFilters() {
        const grid = document.getElementById('projectsGrid');
        const tabs = Array.from(document.querySelectorAll('.status-tab[data-status-filter]'));
        const searchInput = document.getElementById('projectSearchInput');
        const serviceSelect = document.getElementById('serviceFilterSelect');
        const sortSelect = document.getElementById('sortProjectsSelect');
        const clearFiltersBtn = document.getElementById('clearFiltersBtn');
        const resetBtn = document.getElementById('resetFiltersBtn');
        const resultsCountEl = document.getElementById('resultsCount');
        const filterEmpty = document.getElementById('filterEmptyState');

        if (!grid) return;

        const originalCards = Array.from(grid.querySelectorAll('.project-card'));
        if (!originalCards.length) return;

        let activeStatus = 'all';

        function updateResultsCount(visibleCount, totalCount) {
            if (!resultsCountEl) return;
            const noun = visibleCount === 1 ? 'project' : 'projects';
            resultsCountEl.textContent = `Showing ${visibleCount} of ${totalCount} ${noun}`;
        }

        function syncClearButtonState(query, serviceValue, sortValue) {
            if (!clearFiltersBtn) return;
            const isDefault =
                activeStatus === 'all' &&
                query === '' &&
                serviceValue === 'all' &&
                sortValue === 'newest';
            clearFiltersBtn.disabled = isDefault;
        }

        function compareCards(a, b, sortMode) {
            const budgetA = parseBudget(a);
            const budgetB = parseBudget(b);
            const timeA = parseTimestamp(a);
            const timeB = parseTimestamp(b);

            switch (sortMode) {
                case 'oldest':
                    return timeA - timeB;
                case 'budget_asc':
                    if (budgetA === null && budgetB === null) return timeB - timeA;
                    if (budgetA === null) return 1;
                    if (budgetB === null) return -1;
                    return budgetA - budgetB;
                case 'budget_desc':
                    if (budgetA === null && budgetB === null) return timeB - timeA;
                    if (budgetA === null) return 1;
                    if (budgetB === null) return -1;
                    return budgetB - budgetA;
                case 'newest':
                default:
                    return timeB - timeA;
            }
        }

        function applyFiltersAndSort() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const selectedService = (serviceSelect ? serviceSelect.value : 'all').trim().toLowerCase();
            const sortMode = (sortSelect ? sortSelect.value : 'newest').trim();

            const orderedCards = originalCards
                .slice()
                .sort((a, b) => compareCards(a, b, sortMode));

            const fragment = document.createDocumentFragment();
            let visibleCount = 0;

            orderedCards.forEach((card) => {
                const status = (card.getAttribute('data-status') || '').toLowerCase();
                const statusText = (card.getAttribute('data-status-text') || '').toLowerCase();
                const pid = (card.getAttribute('data-project-id') || '').toLowerCase();
                const loc = (card.getAttribute('data-location') || '').toLowerCase();
                const srv = (card.getAttribute('data-service') || '').toLowerCase();
                const style = (card.getAttribute('data-style') || '').toLowerCase();

                const matchesStatus = activeStatus === 'all' || status === activeStatus;
                const matchesService = selectedService === 'all' || srv === selectedService;
                const matchesQuery =
                    !query ||
                    pid.includes(query) ||
                    loc.includes(query) ||
                    srv.includes(query) ||
                    style.includes(query) ||
                    statusText.includes(query);

                const show = matchesStatus && matchesService && matchesQuery;
                card.classList.toggle('hidden', !show);
                if (show) visibleCount += 1;

                fragment.appendChild(card);
            });

            grid.appendChild(fragment);

            if (filterEmpty) {
                filterEmpty.classList.toggle('hidden', visibleCount > 0);
            }

            updateResultsCount(visibleCount, originalCards.length);
            syncClearButtonState(query, selectedService, sortMode);
        }

        function resetAllFilters() {
            activeStatus = 'all';
            if (searchInput) searchInput.value = '';
            if (serviceSelect) serviceSelect.value = 'all';
            if (sortSelect) sortSelect.value = 'newest';

            tabs.forEach((tab, idx) => {
                const isFirst = tab.getAttribute('data-status-filter') === 'all' || idx === 0;
                tab.classList.toggle('is-active', isFirst);
                tab.setAttribute('aria-selected', isFirst ? 'true' : 'false');
            });

            applyFiltersAndSort();
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeStatus = (tab.getAttribute('data-status-filter') || 'all').toLowerCase();
                tabs.forEach((t) => {
                    const isSelected = t === tab;
                    t.classList.toggle('is-active', isSelected);
                    t.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                });
                applyFiltersAndSort();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFiltersAndSort);
        }

        if (serviceSelect) {
            serviceSelect.addEventListener('change', applyFiltersAndSort);
        }

        if (sortSelect) {
            sortSelect.addEventListener('change', applyFiltersAndSort);
        }

        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', resetAllFilters);
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', resetAllFilters);
        }

        applyFiltersAndSort();
    }

    document.addEventListener('DOMContentLoaded', () => {
        initHeaderControls();
        initCoverImageFallbacks();
        initPortfolioFilters();
    });
})();