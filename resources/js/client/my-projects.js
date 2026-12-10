// =========================================================================
// ARCHORA MY PROJECTS — FILTERING, SEARCH, THEME & EN | عربي RTL SWITCH
// =========================================================================

const I18N_DICTIONARY = {
  en: {
    nav_portfolio: 'Portfolio',
    nav_my_projects: 'My Projects',
    nav_consultations: 'Consultations',
    nav_messages: 'Messages',
    nav_account: 'Account',
    client_portal: 'CLIENT PORTAL',
    page_eyebrow: 'SECTION 05 // CLIENT PROJECT PORTFOLIO',
    page_title: 'My Projects',
    page_subtitle: 'Review, manage, and monitor all your architectural consultation projects.',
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
    status_completed: 'COMPLETED',
    status_in_progress: 'IN PROGRESS',
    status_pending: 'PENDING',
  },
  ar: {
    nav_portfolio: 'معرض الأعمال',
    nav_my_projects: 'مشاريعي',
    nav_consultations: 'الاستشارات',
    nav_messages: 'الرسائل',
    nav_account: 'الحساب',
    client_portal: 'بوابة العميل',
    page_eyebrow: 'القسم 05 // محفظة مشاريع العميل',
    page_title: 'مشاريعي',
    page_subtitle: 'استعرض وأدر وتابع جميع مشاريع الاستشارات المعمارية الخاصة بك.',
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
    spec_condition: 'حالة العقار',
    spec_finishing: 'حالة التشطيب',
    spec_style: 'النمط المفضل',
    spec_service: 'نوع الخدمة',
    spec_budget: 'الميزانية التقديرية',
    view_details: 'عرض التفاصيل',
    empty_eyebrow: 'محفظة العميل',
    empty_title: 'لا توجد مشاريع معمارية بعد',
    empty_desc: 'ابدأ أول موجز استشارة معمارية للحصول على تخطيطات مكانية وتوصيات تصميم مخصصة.',
    no_match_eyebrow: 'تصفية المشاريع',
    no_match_title: 'لا توجد مشاريع مطابقة',
    no_match_desc: 'جرّب تغيير حالة التصفية أو البحث برقم المشروع أو الموقع أو نوع الخدمة.',
    reset_filters: 'إعادة ضبط البحث',
    status_completed: 'مكتمل',
    status_in_progress: 'قيد التنفيذ',
    status_pending: 'قيد الانتظار',
  },
};

const portfolioState = {
  theme: localStorage.getItem('archora_theme') || 'light',
  lang: localStorage.getItem('archora_lang') || (localStorage.getItem('archora_dir') === 'rtl' ? 'ar' : 'en'),
  activeStatus: 'all',
  searchQuery: '',
};

function applyTheme(theme) {
  portfolioState.theme = theme === 'dark' ? 'dark' : 'light';
  localStorage.setItem('archora_theme', portfolioState.theme);
  document.documentElement.setAttribute('data-theme', portfolioState.theme);

  const label = document.getElementById('themeToggleLabel');
  const sun = document.getElementById('themeIconSun');
  const moon = document.getElementById('themeIconMoon');
  const btn = document.getElementById('themeToggleBtn');

  if (portfolioState.theme === 'dark') {
    if (label) label.textContent = 'Light';
    sun?.classList.add('hidden');
    moon?.classList.remove('hidden');
    btn?.classList.add('is-active');
  } else {
    if (label) label.textContent = 'Dark';
    sun?.classList.remove('hidden');
    moon?.classList.add('hidden');
    btn?.classList.remove('is-active');
  }
}

function applyLanguage(lang) {
  const isArabic = lang === 'ar';
  const dir = isArabic ? 'rtl' : 'ltr';
  portfolioState.lang = isArabic ? 'ar' : 'en';

  localStorage.setItem('archora_lang', portfolioState.lang);
  localStorage.setItem('archora_dir', dir);

  document.documentElement.setAttribute('lang', portfolioState.lang);
  document.documentElement.setAttribute('dir', dir);

  const enBtn = document.getElementById('langSwitchEn');
  const arBtn = document.getElementById('langSwitchAr');

  if (enBtn) {
    enBtn.classList.toggle('is-active', !isArabic);
    enBtn.setAttribute('aria-pressed', String(!isArabic));
  }
  if (arBtn) {
    arBtn.classList.toggle('is-active', isArabic);
    arBtn.setAttribute('aria-pressed', String(isArabic));
  }

  const dict = I18N_DICTIONARY[portfolioState.lang];

  document.querySelectorAll('[data-i18n]').forEach((el) => {
    const key = el.dataset.i18n;
    if (dict[key]) {
      el.textContent = dict[key];
    }
  });

  document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
    const key = el.dataset.i18nPlaceholder;
    if (dict[key]) {
      el.setAttribute('placeholder', dict[key]);
    }
  });

  document.querySelectorAll('[data-status-badge]').forEach((badge) => {
    const st = badge.dataset.statusBadge;
    const statusKey = `status_${st}`;
    if (dict[statusKey]) {
      badge.textContent = dict[statusKey];
    }
  });

  document.querySelectorAll('.btn-arrow').forEach((arrow) => {
    arrow.textContent = isArabic ? '←' : '→';
  });
}

function filterAndSearchProjects() {
  const cards = Array.from(document.querySelectorAll('.project-card'));
  const noMatchBox = document.getElementById('filterEmptyState');
  if (!cards.length) return;

  const query = portfolioState.searchQuery.trim().toLowerCase();
  const status = portfolioState.activeStatus;
  let visibleCount = 0;

  cards.forEach((card) => {
    const cardStatus = card.dataset.status || '';
    const projectId = card.dataset.projectId || '';
    const location = card.dataset.location || '';
    const service = card.dataset.service || '';

    const matchesStatus = status === 'all' || cardStatus === status;
    const matchesSearch =
      !query ||
      projectId.includes(query) ||
      location.includes(query) ||
      service.includes(query);

    const isVisible = matchesStatus && matchesSearch;
    card.classList.toggle('hidden', !isVisible);
    if (isVisible) visibleCount += 1;
  });

  if (noMatchBox) {
    noMatchBox.classList.toggle('hidden', visibleCount > 0);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  applyTheme(portfolioState.theme);
  applyLanguage(portfolioState.lang);

  document.getElementById('themeToggleBtn')?.addEventListener('click', () => {
    applyTheme(portfolioState.theme === 'dark' ? 'light' : 'dark');
  });

  document.getElementById('langSwitchEn')?.addEventListener('click', () => {
    applyLanguage('en');
  });

  document.getElementById('langSwitchAr')?.addEventListener('click', () => {
    applyLanguage('ar');
  });

  document.querySelectorAll('[data-status-filter]').forEach((tab) => {
    tab.addEventListener('click', () => {
      portfolioState.activeStatus = tab.dataset.statusFilter || 'all';

      document.querySelectorAll('[data-status-filter]').forEach((btn) => {
        const isCurrent = btn === tab;
        btn.classList.toggle('is-active', isCurrent);
        btn.setAttribute('aria-selected', String(isCurrent));
      });

      filterAndSearchProjects();
    });
  });

  const searchInput = document.getElementById('projectSearchInput');
  const handleSearchChange = (e) => {
    portfolioState.searchQuery = e.target.value || '';
    filterAndSearchProjects();
  };
  searchInput?.addEventListener('input', handleSearchChange);
  searchInput?.addEventListener('search', handleSearchChange);

  document.getElementById('resetFiltersBtn')?.addEventListener('click', () => {
    portfolioState.activeStatus = 'all';
    portfolioState.searchQuery = '';

    if (searchInput) searchInput.value = '';

    document.querySelectorAll('[data-status-filter]').forEach((btn) => {
      const isAll = btn.dataset.statusFilter === 'all';
      btn.classList.toggle('is-active', isAll);
      btn.setAttribute('aria-selected', String(isAll));
    });

    filterAndSearchProjects();
  });
});