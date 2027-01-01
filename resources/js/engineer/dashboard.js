(function () {
    'use strict';

    const LANG_STORAGE_KEY = 'archora_lang';
    const ALLOWED_STATUSES = ['pending', 'in_progress', 'completed'];

    const I18N = {
        en: {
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
            'dash.breadcrumb': 'Workspace / Engineer Dashboard',
            'dash.title': 'Engineer Dashboard',
            'dash.subtitle': 'Manage your assigned projects and professional workspace.',
            'dash.eyebrow': 'YOUR ARCHITECTURAL WORKSPACE',
            'dash.welcomeSub': 'Your projects, progress, and professional journey in one refined workspace.',
            'dash.statAssigned': 'ASSIGNED PROJECTS',
            'dash.statPending': 'PENDING',
            'dash.statInProgress': 'IN PROGRESS',
            'dash.statCompleted': 'COMPLETED',
            'dash.projectsEyebrow': 'PROJECT MANAGEMENT',
            'dash.projectsTitle': 'Your Assigned Projects',
            'dash.projectsSub': 'Review project details and keep progress updated.',
            'dash.emptyTitle': 'No projects assigned yet.',
            'dash.emptySub': 'Your assigned residential projects will appear here.',
            'dash.profileError': 'Unable to load engineer profile.',
            'dash.projectsError': 'Unable to load assigned projects.',
            'common.retry': 'Retry',
            'common.loading': 'Loading...',
            status: { pending: 'Pending', in_progress: 'In Progress', completed: 'Completed', notSet: 'Not Set' },
            welcome: (name) => `Welcome back, ${name}.`,
            projectTitle: (id) => `Project #${id}`,
            service: (val) => `Service: ${val}`,
            budget: (val) => `Budget: ${val}`,
            goalLabel: 'Project Goal',
            viewDetails: 'View Details',
            details: {
                area: 'Area',
                city: 'City',
                location: 'Location',
                condition: 'Condition',
                finishing: 'Finishing',
                style: 'Style',
            },
            updateStatus: 'Update Status',
            updating: 'Updating...',
            confirmPrompt: (label) => `Confirm changing status to ${label}?`,
            cancel: 'Cancel',
            confirm: 'Confirm',
            saving: 'Saving...',
            statusUpdated: (label) => `Status updated to ${label}.`,
            authProfileError: 'Authentication required to load engineer profile.',
            missingProfileError: 'Engineer profile is missing.',
            authProjectsError: 'Authentication required to load assigned projects.',
            err401: 'Unauthorized or forbidden action.',
            err404: 'Project not assigned or not found.',
            err422: 'Invalid status value.',
            err500: 'Unexpected server error. Please try again.',
            errNet: 'Network error. Please try again.',
            stats: {
                noProjects: 'No assigned projects yet',
                awaiting: (n) => `${n} awaiting status`,
                allSet: 'All statuses set',
                pendingSome: (n) => `${n} pending`,
                pendingNone: 'No pending projects',
                activeSome: (n) => `${n} active`,
                activeNone: 'No active projects',
                doneSome: (n) => `${n} completed`,
                doneNone: 'No completed projects',
            },
        },
        ar: {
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
            'dash.breadcrumb': 'مساحة العمل / لوحة تحكم المهندس',
            'dash.title': 'لوحة تحكم المهندس',
            'dash.subtitle': 'إدارة المشاريع المسندة إليك ومساحة العمل المهنية.',
            'dash.eyebrow': 'مساحة عملك المعمارية',
            'dash.welcomeSub': 'مشاريعك وتقدمك ومسيرتك المهنية في مساحة عمل واحدة متكاملة.',
            'dash.statAssigned': 'المشاريع المسندة',
            'dash.statPending': 'قيد الانتظار',
            'dash.statInProgress': 'قيد التنفيذ',
            'dash.statCompleted': 'مكتملة',
            'dash.projectsEyebrow': 'إدارة المشاريع',
            'dash.projectsTitle': 'المشاريع المسندة إليك',
            'dash.projectsSub': 'راجع تفاصيل المشاريع وحدث التقدم باستمرار.',
            'dash.emptyTitle': 'لا توجد مشاريع مسندة بعد.',
            'dash.emptySub': 'ستظهر المشاريع السكنية المسندة إليك هنا.',
            'dash.profileError': 'تعذر تحميل ملف المهندس.',
            'dash.projectsError': 'تعذر تحميل المشاريع المسندة.',
            'common.retry': 'إعادة المحاولة',
            'common.loading': 'جاري التحميل...',
            status: { pending: 'قيد الانتظار', in_progress: 'قيد التنفيذ', completed: 'مكتمل', notSet: 'غير محدد' },
            welcome: (name) => `مرحباً بعودتك، ${name}.`,
            projectTitle: (id) => `مشروع #${id}`,
            service: (val) => `الخدمة: ${val}`,
            budget: (val) => `الميزانية: ${val}`,
            goalLabel: 'هدف المشروع',
            viewDetails: 'عرض التفاصيل',
            details: {
                area: 'المساحة',
                city: 'المدينة',
                location: 'الموقع',
                condition: 'الحالة',
                finishing: 'التشطيب',
                style: 'الطراز',
            },
            updateStatus: 'تحديث الحالة',
            updating: 'جاري التحديث...',
            confirmPrompt: (label) => `تأكيد تغيير الحالة إلى ${label}؟`,
            cancel: 'إلغاء',
            confirm: 'تأكيد',
            saving: 'جاري الحفظ...',
            statusUpdated: (label) => `تم تحديث الحالة إلى ${label}.`,
            authProfileError: 'يلزم تسجيل الدخول لتحميل ملف المهندس.',
            missingProfileError: 'ملف المهندس غير متوفر.',
            authProjectsError: 'يلزم تسجيل الدخول لتحميل المشاريع المسندة.',
            err401: 'غير مصرح بهذا الإجراء.',
            err404: 'المشروع غير مسند أو غير موجود.',
            err422: 'قيمة الحالة غير صالحة.',
            err500: 'خطأ غير متوقع في الخادم. حاول مرة أخرى.',
            errNet: 'خطأ في الشبكة. حاول مرة أخرى.',
            stats: {
                noProjects: 'لا توجد مشاريع مسندة بعد',
                awaiting: (n) => `${n} بانتظار الحالة`,
                allSet: 'جميع الحالات محددة',
                pendingSome: (n) => `${n} قيد الانتظار`,
                pendingNone: 'لا توجد مشاريع معلقة',
                activeSome: (n) => `${n} نشط`,
                activeNone: 'لا توجد مشاريع نشطة',
                doneSome: (n) => `${n} مكتمل`,
                doneNone: 'لا توجد مشاريع مكتملة',
            },
        },
    };

    function getSavedLang() {
        try {
            const saved = window.localStorage.getItem(LANG_STORAGE_KEY);
            if (saved === 'ar' || saved === 'en') return saved;
        } catch (_) {}
        return (document.documentElement.getAttribute('lang') || 'en').toLowerCase().startsWith('ar') ? 'ar' : 'en';
    }

    function hasArabic(text) {
        return /[\u0600-\u06FF]/.test(String(text || ''));
    }

    function formatBudget(val) {
        if (val === null || val === undefined || val === '') return null;
        const num = Number(val);
        return Number.isFinite(num) ? num.toLocaleString('en-US') : String(val);
    }

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const app = document.getElementById('engineerDashboardApp');
        if (!app) return;

        const profileEndpoint = app.dataset.profileEndpoint;
        const projectsEndpoint = app.dataset.projectsEndpoint;
        const statusUrlTemplate = app.dataset.statusUrlTemplate || '';
        const logoutEndpoint = app.dataset.logoutEndpoint || '/logout';
        const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');

        const sidebar = document.getElementById('engSidebar');
        const backdrop = document.getElementById('engSidebarBackdrop');
        const menuBtn = document.getElementById('engMenuBtn');
        const signOutBtn = document.getElementById('engSignOutBtn');

        const profileErrorEl = document.getElementById('engProfileError');
        const profileErrorText = document.getElementById('engProfileErrorText');
        const profileRetryBtn = document.getElementById('engProfileRetryBtn');

        const projectsLoadingEl = document.getElementById('engProjectsLoading');
        const projectsEmptyEl = document.getElementById('engProjectsEmpty');
        const projectsErrorEl = document.getElementById('engProjectsError');
        const projectsErrorText = document.getElementById('engProjectsErrorText');
        const projectsRetryBtn = document.getElementById('engProjectsRetryBtn');
        const projectsGridEl = document.getElementById('engProjectsGrid');

        let currentLang = getSavedLang();
        let lastEngineer = null;
        let projectsState = [];
        const draftStatuses = new Map();
        const pendingConfirmations = new Set();
        const submittingIds = new Set();
        const feedbackMap = new Map();

        function t() {
            return I18N[currentLang] || I18N.en;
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

            if (lastEngineer) {
                renderProfile(lastEngineer);
            }
            renderProjects();
        }

        function toggleSidebar(open) {
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('is-open', open);
            backdrop.hidden = !open;
        }

        function computeStats(projects) {
            const dict = t();
            const total = projects.length;
            let pending = 0;
            let inProgress = 0;
            let completed = 0;
            let awaiting = 0;

            projects.forEach((p) => {
                const st = p?.status;
                if (st === 'pending') pending += 1;
                else if (st === 'in_progress') inProgress += 1;
                else if (st === 'completed') completed += 1;
                else awaiting += 1;
            });

            document.getElementById('statAssigned').textContent = String(total);
            document.getElementById('statPending').textContent = String(pending);
            document.getElementById('statInProgress').textContent = String(inProgress);
            document.getElementById('statCompleted').textContent = String(completed);

            document.getElementById('statAwaitingNote').textContent =
                total === 0 ? dict.stats.noProjects : awaiting > 0 ? dict.stats.awaiting(awaiting) : dict.stats.allSet;

            document.getElementById('statPendingSub').textContent =
                pending > 0 ? dict.stats.pendingSome(pending) : dict.stats.pendingNone;
            document.getElementById('statInProgressSub').textContent =
                inProgress > 0 ? dict.stats.activeSome(inProgress) : dict.stats.activeNone;
            document.getElementById('statCompletedSub').textContent =
                completed > 0 ? dict.stats.doneSome(completed) : dict.stats.doneNone;
        }

        function renderProfile(engineer) {
            lastEngineer = engineer;
            const dict = t();
            const name = engineer?.user?.name || 'Engineer';
            const spec = engineer?.specialization || dict['role.engineer'];
            const photoPath = engineer?.user?.profile_photo_path;

            document.getElementById('engSidebarName').textContent = name;
            document.getElementById('engSidebarSpec').textContent = spec;
            document.getElementById('engWelcomeTitle').textContent = dict.welcome(name);

            const avatarEl = document.getElementById('engSidebarAvatar');
            if (avatarEl && typeof photoPath === 'string' && photoPath.trim()) {
                const url = /^https?:\/\//i.test(photoPath)
                    ? photoPath
                    : `${storageBase}/${photoPath.replace(/^\/+/, '')}`;
                const img = document.createElement('img');
                img.src = url;
                img.alt = name;
                img.addEventListener('error', () => img.remove());
                avatarEl.innerHTML = '';
                avatarEl.appendChild(img);
            }
        }

        function buildHouseDetails(house) {
            if (!house || typeof house !== 'object') return null;
            const dict = t();
            const rows = [
                [dict.details.area, house.area],
                [dict.details.city, house.city],
                [dict.details.location, house.location],
                [dict.details.condition, house.house_condition],
                [dict.details.finishing, house.finishing_status],
                [dict.details.style, house.preferred_style],
            ].filter(([, v]) => v !== null && v !== undefined && String(v).trim() !== '');

            if (rows.length === 0) return null;

            const details = document.createElement('details');
            details.className = 'eng-details-panel';
            const summary = document.createElement('summary');
            summary.textContent = dict.viewDetails;
            details.appendChild(summary);

            const dl = document.createElement('dl');
            dl.className = 'eng-details-list';
            rows.forEach(([label, value]) => {
                const dt = document.createElement('dt');
                dt.textContent = label;
                const dd = document.createElement('dd');
                dd.style.margin = '0';
                dd.textContent = String(value);
                dl.append(dt, dd);
            });
            details.appendChild(dl);
            return details;
        }

        function renderProjects() {
            const dict = t();
            computeStats(projectsState);
            projectsLoadingEl.hidden = true;
            projectsErrorEl.hidden = true;

            if (projectsState.length === 0) {
                projectsGridEl.hidden = true;
                projectsEmptyEl.hidden = false;
                return;
            }

            projectsEmptyEl.hidden = true;
            projectsGridEl.innerHTML = '';

            projectsState.forEach((project) => {
                const id = project?.project_id ?? project?.id;
                const currentStatus = project?.status ?? null;
                const draftStatus = draftStatuses.has(id) ? draftStatuses.get(id) : currentStatus;
                const isSubmitting = submittingIds.has(id);
                const awaitingConfirm = pendingConfirmations.has(id);

                const card = document.createElement('article');
                card.className = 'eng-project-card';

                const head = document.createElement('div');
                head.className = 'eng-project-head';

                const title = document.createElement('h3');
                title.className = 'eng-project-title';
                title.textContent = project?.title || dict.projectTitle(id);

                const pill = document.createElement('span');
                pill.className = 'eng-status-pill';
                pill.textContent = currentStatus ? (dict.status[currentStatus] || currentStatus) : dict.status.notSet;

                head.append(title, pill);
                card.appendChild(head);

                const meta = document.createElement('div');
                meta.className = 'eng-meta-row';
                if (project?.service_type) {
                    const s = document.createElement('span');
                    s.textContent = dict.service(project.service_type);
                    meta.appendChild(s);
                }
                const budgetText = formatBudget(project?.budget);
                if (budgetText) {
                    const b = document.createElement('span');
                    b.textContent = dict.budget(budgetText);
                    meta.appendChild(b);
                }
                card.appendChild(meta);

                if (project?.project_goal) {
                    const goalBox = document.createElement('div');
                    goalBox.className = 'eng-goal-box';
                    const goalLabel = document.createElement('div');
                    goalLabel.className = 'eng-goal-label';
                    goalLabel.textContent = dict.goalLabel;
                    const goalText = document.createElement('div');
                    goalText.className = 'eng-goal-text';
                    goalText.dir = hasArabic(project.project_goal) ? 'rtl' : 'ltr';
                    goalText.textContent = project.project_goal;
                    goalBox.append(goalLabel, goalText);
                    card.appendChild(goalBox);
                }

                const houseDetails = buildHouseDetails(project?.house);
                if (houseDetails) card.appendChild(houseDetails);

                const controls = document.createElement('div');
                controls.className = 'eng-status-controls';

                const chips = document.createElement('div');
                chips.className = 'eng-status-options';

                ALLOWED_STATUSES.forEach((st) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'eng-status-chip' + (draftStatus === st ? ' is-selected' : '');
                    btn.textContent = dict.status[st];
                    btn.disabled = isSubmitting;
                    btn.addEventListener('click', () => {
                        draftStatuses.set(id, st);
                        pendingConfirmations.delete(id);
                        feedbackMap.delete(id);
                        renderProjects();
                    });
                    chips.appendChild(btn);
                });

                const updateBtn = document.createElement('button');
                updateBtn.type = 'button';
                updateBtn.className = 'eng-btn eng-btn--primary';
                updateBtn.textContent = isSubmitting ? dict.updating : dict.updateStatus;
                updateBtn.disabled = isSubmitting || !draftStatus || draftStatus === currentStatus;
                updateBtn.addEventListener('click', () => {
                    pendingConfirmations.add(id);
                    renderProjects();
                });

                controls.append(chips, updateBtn);
                card.appendChild(controls);

                if (awaitingConfirm && draftStatus) {
                    const strip = document.createElement('div');
                    strip.className = 'eng-confirm-strip';
                    const msg = document.createElement('span');
                    msg.textContent = dict.confirmPrompt(dict.status[draftStatus] || draftStatus);

                    const actions = document.createElement('div');
                    actions.style.display = 'flex';
                    actions.style.gap = '8px';

                    const cancelBtn = document.createElement('button');
                    cancelBtn.type = 'button';
                    cancelBtn.className = 'eng-btn eng-btn--outline';
                    cancelBtn.textContent = dict.cancel;
                    cancelBtn.disabled = isSubmitting;
                    cancelBtn.addEventListener('click', () => {
                        pendingConfirmations.delete(id);
                        renderProjects();
                    });

                    const confirmBtn = document.createElement('button');
                    confirmBtn.type = 'button';
                    confirmBtn.className = 'eng-btn eng-btn--primary';
                    confirmBtn.textContent = isSubmitting ? dict.saving : dict.confirm;
                    confirmBtn.disabled = isSubmitting;
                    confirmBtn.addEventListener('click', () => submitStatusUpdate(id, draftStatus));

                    actions.append(cancelBtn, confirmBtn);
                    strip.append(msg, actions);
                    card.appendChild(strip);
                }

                const fb = feedbackMap.get(id);
                if (fb) {
                    const fbEl = document.createElement('div');
                    fbEl.className = `eng-feedback eng-feedback--${fb.type}`;
                    fbEl.textContent = fb.text;
                    card.appendChild(fbEl);
                }

                projectsGridEl.appendChild(card);
            });

            projectsGridEl.hidden = false;
        }

        async function submitStatusUpdate(projectId, nextStatus) {
            if (submittingIds.has(projectId)) return;
            submittingIds.add(projectId);
            renderProjects();

            const dict = t();

            try {
                const url = statusUrlTemplate.replace('__PROJECT_ID__', encodeURIComponent(projectId));
                const headers = {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                const res = await fetch(url, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers,
                    body: JSON.stringify({ status: nextStatus }),
                });

                const data = await res.json().catch(() => ({}));

                if (res.status === 401 || res.status === 403) {
                    feedbackMap.set(projectId, { type: 'error', text: dict.err401 });
                    return;
                }
                if (res.status === 404) {
                    feedbackMap.set(projectId, { type: 'error', text: dict.err404 });
                    return;
                }
                if (res.status === 422) {
                    feedbackMap.set(projectId, { type: 'error', text: data?.message || dict.err422 });
                    return;
                }
                if (!res.ok) {
                    feedbackMap.set(projectId, { type: 'error', text: dict.err500 });
                    return;
                }

                projectsState = projectsState.map((p) => {
                    const pid = p?.project_id ?? p?.id;
                    return pid === projectId ? { ...p, status: nextStatus } : p;
                });
                draftStatuses.delete(projectId);
                pendingConfirmations.delete(projectId);
                feedbackMap.set(projectId, {
                    type: 'success',
                    text: data?.message || dict.statusUpdated(dict.status[nextStatus] || nextStatus),
                });
            } catch (_err) {
                feedbackMap.set(projectId, { type: 'error', text: dict.errNet });
            } finally {
                submittingIds.delete(projectId);
                renderProjects();
            }
        }

        async function loadProfile() {
            profileErrorEl.hidden = true;
            const dict = t();
            try {
                const res = await fetch(profileEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) {
                    profileErrorText.textContent =
                        res.status === 401 || res.status === 403
                            ? dict.authProfileError
                            : dict['dash.profileError'];
                    profileErrorEl.hidden = false;
                    return;
                }
                const payload = await res.json();
                if (!payload?.engineer) {
                    profileErrorText.textContent = dict.missingProfileError;
                    profileErrorEl.hidden = false;
                    return;
                }
                renderProfile(payload.engineer);
            } catch (_err) {
                profileErrorText.textContent = dict['dash.profileError'];
                profileErrorEl.hidden = false;
            }
        }

        async function loadProjects() {
            projectsLoadingEl.hidden = false;
            projectsErrorEl.hidden = true;
            projectsEmptyEl.hidden = true;
            projectsGridEl.hidden = true;
            const dict = t();

            try {
                const res = await fetch(projectsEndpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) {
                    projectsLoadingEl.hidden = true;
                    projectsErrorText.textContent =
                        res.status === 401 || res.status === 403
                            ? dict.authProjectsError
                            : dict['dash.projectsError'];
                    projectsErrorEl.hidden = false;
                    return;
                }
                const payload = await res.json();
                projectsState = Array.isArray(payload?.projects) ? payload.projects : [];
                renderProjects();
            } catch (_err) {
                projectsLoadingEl.hidden = true;
                projectsErrorText.textContent = dict['dash.projectsError'];
                projectsErrorEl.hidden = false;
            }
        }

        document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyStaticLang(btn.getAttribute('data-eng-lang'));
            });
        });

        menuBtn?.addEventListener('click', () => toggleSidebar(!sidebar?.classList.contains('is-open')));
        backdrop?.addEventListener('click', () => toggleSidebar(false));
        profileRetryBtn?.addEventListener('click', loadProfile);
        projectsRetryBtn?.addEventListener('click', loadProjects);

        signOutBtn?.addEventListener('click', async () => {
            try {
                const headers = { Accept: 'application/json' };
                const csrf = getCsrfToken();
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;
                await fetch(logoutEndpoint, { method: 'POST', credentials: 'same-origin', headers });
            } finally {
                window.location.href = '/';
            }
        });

        applyStaticLang(currentLang);
        loadProfile();
        loadProjects();
    });
})();

