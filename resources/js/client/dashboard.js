(() => {
    'use strict';

    const LANG_KEY = 'archora_lang';
    const translations = {
        en: {
            'dashboard.refresh': 'Refresh',
            'dashboard.refreshing': 'Refreshing...',
            'dashboard.loading': 'Loading your workspace data...',
            'dashboard.refreshingData': 'Refreshing your workspace data...',
            'dashboard.model3d': '3D Model',
            'dashboard.visual2d': '2D Visual',
            'dashboard.generatedOn': 'Generated on',
            'dashboard.readyToReview': 'Ready to review',
            'dashboard.pageHeading': 'Client Workspace',
            'dashboard.landingPage': 'Landing Page',
            'dashboard.edit': 'Edit',
            'dashboard.signOut': 'Sign Out',
            'dashboard.signingOut': 'Signing out...',
            'dashboard.workspace': 'ARCHORA Client Workspace',
            'dashboard.welcome': 'Welcome back,',
            'dashboard.intro': 'Shape your home project, follow its progress, and review estimates and company offers.',
            'dashboard.createProject': 'Create Project',
            'dashboard.basedIn': 'Based in',
            'dashboard.dismiss': 'Dismiss',
            'dashboard.retry': 'Retry',
            'dashboard.tabs.overview': 'Overview',
            'dashboard.tabs.houses': 'My Houses',
            'dashboard.tabs.projects': 'Projects & Costs',
            'dashboard.tabs.proposals': 'Proposals & Offers',
            'dashboard.tabs.messages': 'Messages & AI',
            'dashboard.tabs.notifications': 'Notifications',
            'dashboard.tabs.profile': 'Profile',
            'dashboard.sidebar.overview': 'Summary & stats',
            'dashboard.sidebar.houses': 'Property profiles',
            'dashboard.sidebar.projects': 'Budgets, designs & estimates',
            'dashboard.sidebar.proposals': 'Bids & execution terms',
            'dashboard.sidebar.messages': 'Chats & design assistant',
            'dashboard.sidebar.notifications': 'Activity updates',
            'dashboard.sidebar.profile': 'Account & preferences',
            'dashboard.registeredHouses': 'Registered Houses',
            'dashboard.propertiesAdded': 'Properties added to your account',
            'dashboard.designProjects': 'Design & Renovation Projects',
            'dashboard.projectRequests': 'Project Requests',
            'dashboard.companyOffersReceived': 'company offers received',
            'dashboard.unreadUpdates': 'Unread Updates',
            'dashboard.unread': 'unread',
            'dashboard.designs': 'designs',
            'dashboard.estimates': 'estimates',
            'dashboard.estimatedBudget': 'Estimated Budget',
            'dashboard.notProvided': 'Not provided',
            'dashboard.notSpecified': 'Not specified',
            'dashboard.registeredProperty': 'Registered Property',
            'dashboard.inProgress': 'In Progress',
            'dashboard.projectExecutionRequest': 'Project Execution Request',
            'dashboard.pending': 'Pending',
            'dashboard.openThread': 'Open thread to view messages',
            'dashboard.designConsultation': 'Design Consultation',
            'dashboard.notifications': 'notifications',
            'dashboard.messages': 'messages',
            'dashboard.accountDetails': 'Account Details',
            'dashboard.client': 'Client',
            'dashboard.fullName': 'Full Name',
            'dashboard.email': 'Email',
            'dashboard.phone': 'Phone',
            'dashboard.city': 'City',
            'dashboard.preferredStyle': 'Preferred Style',
            'dashboard.manageProfile': 'Manage profile',
            'dashboard.recentProjects': 'Recent Projects',
            'dashboard.viewAllProjects': 'View all projects',
            'dashboard.noProjects': 'No projects yet',
            'dashboard.noProjectsDescription': 'Your project progress, budget, and recommendations will appear here after you create a brief.',
            'dashboard.myHouses': 'My Houses',
            'dashboard.housesDescription': 'Your registered properties, room layouts, finishing status, and architectural preferences.',
            'dashboard.noProperties': 'No properties added yet',
            'dashboard.propertiesCreated': 'Property profiles are created automatically when you start a project brief.',
            'dashboard.locationUnspecified': 'Location not specified',
            'dashboard.area': 'Area',
            'dashboard.rooms': 'Rooms',
            'dashboard.style': 'Style',
            'dashboard.condition': 'Condition',
            'dashboard.flooring': 'Flooring',
            'dashboard.orientation': 'Orientation',
            'dashboard.projects': 'Projects',
            'dashboard.projectsDescription': 'Active and completed design, renovation, and furnishing projects.',
            'dashboard.noProjectsBrief': 'You have no projects yet. Start a brief to define your goals, budget, and service needs.',
            'dashboard.projectGoal': 'Project Goal',
            'dashboard.serviceType': 'Service Type',
            'dashboard.property': 'Property',
            'dashboard.budget': 'Budget',
            'dashboard.status': 'Status',
            'dashboard.details': 'Details',
            'dashboard.viewDetails': 'View Details',
            'dashboard.generatedDesigns': 'Generated Designs',
            'dashboard.designsDescription': '2D concepts and 3D interior layouts created for your projects.',
            'dashboard.noDesigns': 'No designs have been generated for your projects yet.',
            'dashboard.costEstimations': 'Cost Estimations',
            'dashboard.costDescription': 'Detailed budget breakdown across painting, renovation, furnishing, and design.',
            'dashboard.noEstimations': 'No cost estimations calculated yet.',
            'dashboard.estimateProjectCost': 'Estimate Project Cost',
            'dashboard.estimatedBreakdown': 'Estimated Project Breakdown',
            'dashboard.total': 'Total:',
            'dashboard.painting': 'Painting',
            'dashboard.renovation': 'Renovation',
            'dashboard.furnishing': 'Furnishing',
            'dashboard.design': 'Design',
            'dashboard.projectOffers': 'Project Requests & Company Offers',
            'dashboard.reviewOffers': 'Review project requests and compare incoming company offers.',
            'dashboard.browseCompanies': 'Browse Companies',
            'dashboard.noRequests': 'No project requests yet',
            'dashboard.noOffersYet': 'Company offers for your projects will appear here when available.',
            'dashboard.viewMyProjects': 'View My Projects',
            'dashboard.targetBudget': 'Target Budget',
            'dashboard.duration': 'Duration',
            'dashboard.companyOffers': 'Company Offers',
            'dashboard.noCompanyOffers': 'No company offers submitted for this project yet.',
            'dashboard.acceptOffer': 'Accept Offer',
            'dashboard.decline': 'Decline',
            'dashboard.directConversations': 'Direct Conversations',
            'dashboard.conversationDescription': 'Chats with assigned engineers and execution companies.',
            'dashboard.noConversations': 'No direct conversations started yet.',
            'dashboard.aiAssistant': 'AI Design Assistant',
            'dashboard.aiDescription': 'Your saved interior design and renovation sessions.',
            'dashboard.openAiAssistant': 'Open AI Assistant',
            'dashboard.noAiSessions': 'No AI sessions yet. Open the assistant to explore layouts, palettes, and materials.',
            'dashboard.aiSession': 'AI Session',
            'dashboard.notificationsTitle': 'Notifications',
            'dashboard.notificationsDescription': 'Updates on your proposals, company offers, assigned engineers, and project activity.',
            'dashboard.markAllRead': 'Mark all as read',
            'dashboard.allCaughtUp': "You're all caught up — no notifications right now.",
            'dashboard.read': 'Read',
            'dashboard.new': 'New',
        },
        ar: {
            'dashboard.refresh': 'تحديث',
            'dashboard.refreshing': 'جارٍ التحديث...',
            'dashboard.loading': 'جارٍ تحميل بيانات مساحة العمل...',
            'dashboard.refreshingData': 'جارٍ تحديث بيانات مساحة العمل...',
            'dashboard.model3d': 'نموذج ثلاثي الأبعاد',
            'dashboard.visual2d': 'تصور ثنائي الأبعاد',
            'dashboard.generatedOn': 'تاريخ الإنشاء:',
            'dashboard.readyToReview': 'جاهز للمراجعة',
            'dashboard.pageHeading': 'مساحة العميل',
            'dashboard.landingPage': 'الصفحة الرئيسية',
            'dashboard.edit': 'تعديل',
            'dashboard.signOut': 'تسجيل الخروج',
            'dashboard.signingOut': 'جارٍ تسجيل الخروج...',
            'dashboard.workspace': 'مساحة عمل عميل ARCHORA',
            'dashboard.welcome': 'مرحبًا بعودتك،',
            'dashboard.intro': 'خطّط لمشروع منزلك، وتابع تقدمه، وراجع التقديرات وعروض الشركات.',
            'dashboard.createProject': 'إنشاء مشروع',
            'dashboard.basedIn': 'مقيم في',
            'dashboard.dismiss': 'إغلاق',
            'dashboard.retry': 'إعادة المحاولة',
            'dashboard.tabs.overview': 'نظرة عامة',
            'dashboard.tabs.houses': 'منازلي',
            'dashboard.tabs.projects': 'المشاريع والتكاليف',
            'dashboard.tabs.proposals': 'الطلبات والعروض',
            'dashboard.tabs.messages': 'الرسائل والذكاء الاصطناعي',
            'dashboard.tabs.notifications': 'الإشعارات',
            'dashboard.tabs.profile': 'الملف الشخصي',
            'dashboard.sidebar.overview': 'ملخص وإحصاءات',
            'dashboard.sidebar.houses': 'ملفات العقارات',
            'dashboard.sidebar.projects': 'الميزانيات والتصاميم والتقديرات',
            'dashboard.sidebar.proposals': 'الطلبات وشروط التنفيذ',
            'dashboard.sidebar.messages': 'المحادثات ومساعد التصميم',
            'dashboard.sidebar.notifications': 'تحديثات النشاط',
            'dashboard.sidebar.profile': 'الحساب والتفضيلات',
            'dashboard.registeredHouses': 'المنازل المسجلة',
            'dashboard.propertiesAdded': 'العقارات المضافة إلى حسابك',
            'dashboard.designProjects': 'مشاريع التصميم والتجديد',
            'dashboard.projectRequests': 'طلبات المشاريع',
            'dashboard.companyOffersReceived': 'عروض الشركات المستلمة',
            'dashboard.unreadUpdates': 'التحديثات غير المقروءة',
            'dashboard.unread': 'غير مقروء',
            'dashboard.designs': 'تصاميم',
            'dashboard.estimates': 'تقديرات',
            'dashboard.estimatedBudget': 'الميزانية المقدرة',
            'dashboard.notProvided': 'غير متوفر',
            'dashboard.notSpecified': 'غير محدد',
            'dashboard.registeredProperty': 'عقار مسجل',
            'dashboard.inProgress': 'قيد التنفيذ',
            'dashboard.projectExecutionRequest': 'طلب تنفيذ المشروع',
            'dashboard.pending': 'قيد الانتظار',
            'dashboard.openThread': 'افتح المحادثة لعرض الرسائل',
            'dashboard.designConsultation': 'استشارة تصميم',
            'dashboard.notifications': 'إشعارات',
            'dashboard.messages': 'رسائل',
            'dashboard.accountDetails': 'تفاصيل الحساب',
            'dashboard.client': 'عميل',
            'dashboard.fullName': 'الاسم الكامل',
            'dashboard.email': 'البريد الإلكتروني',
            'dashboard.phone': 'الهاتف',
            'dashboard.city': 'المدينة',
            'dashboard.preferredStyle': 'النمط المفضل',
            'dashboard.manageProfile': 'إدارة الملف الشخصي',
            'dashboard.recentProjects': 'المشاريع الأخيرة',
            'dashboard.viewAllProjects': 'عرض جميع المشاريع',
            'dashboard.noProjects': 'لا توجد مشاريع بعد',
            'dashboard.noProjectsDescription': 'ستظهر هنا تفاصيل تقدم مشروعك وميزانيته وتوصياته بعد إنشاء موجز المشروع.',
            'dashboard.myHouses': 'منازلي',
            'dashboard.housesDescription': 'العقارات المسجلة ومخططات الغرف وحالة التشطيب والتفضيلات المعمارية.',
            'dashboard.noProperties': 'لم تتم إضافة عقارات بعد',
            'dashboard.propertiesCreated': 'يتم إنشاء ملفات العقارات تلقائيًا عند بدء موجز مشروع.',
            'dashboard.locationUnspecified': 'الموقع غير محدد',
            'dashboard.area': 'المساحة',
            'dashboard.rooms': 'الغرف',
            'dashboard.style': 'النمط',
            'dashboard.condition': 'الحالة',
            'dashboard.flooring': 'الأرضيات',
            'dashboard.orientation': 'الاتجاه',
            'dashboard.projects': 'المشاريع',
            'dashboard.projectsDescription': 'مشاريع التصميم والتجديد والتأثيث النشطة والمكتملة.',
            'dashboard.noProjectsBrief': 'لا توجد مشاريع بعد. ابدأ موجزًا لتحديد أهدافك وميزانيتك والخدمات المطلوبة.',
            'dashboard.projectGoal': 'هدف المشروع',
            'dashboard.serviceType': 'نوع الخدمة',
            'dashboard.property': 'العقار',
            'dashboard.budget': 'الميزانية',
            'dashboard.status': 'الحالة',
            'dashboard.details': 'التفاصيل',
            'dashboard.viewDetails': 'عرض التفاصيل',
            'dashboard.generatedDesigns': 'التصاميم المُنشأة',
            'dashboard.designsDescription': 'مفاهيم ثنائية الأبعاد ومخططات داخلية ثلاثية الأبعاد لمشاريعك.',
            'dashboard.noDesigns': 'لم يتم إنشاء تصاميم لمشاريعك بعد.',
            'dashboard.costEstimations': 'تقديرات التكلفة',
            'dashboard.costDescription': 'تفصيل الميزانية حسب الدهان والتجديد والتأثيث والتصميم.',
            'dashboard.noEstimations': 'لم يتم حساب تقديرات التكلفة بعد.',
            'dashboard.estimateProjectCost': 'تقدير تكلفة المشروع',
            'dashboard.estimatedBreakdown': 'تفصيل تكلفة المشروع المقدرة',
            'dashboard.total': 'الإجمالي:',
            'dashboard.painting': 'الدهان',
            'dashboard.renovation': 'التجديد',
            'dashboard.furnishing': 'التأثيث',
            'dashboard.design': 'التصميم',
            'dashboard.projectOffers': 'طلبات المشاريع وعروض الشركات',
            'dashboard.reviewOffers': 'راجع طلبات المشاريع وقارن عروض الشركات الواردة.',
            'dashboard.browseCompanies': 'تصفح الشركات',
            'dashboard.noRequests': 'لا توجد طلبات مشاريع بعد',
            'dashboard.noOffersYet': 'ستظهر عروض الشركات لمشاريعك هنا عند توفرها.',
            'dashboard.viewMyProjects': 'عرض مشاريعي',
            'dashboard.targetBudget': 'الميزانية المستهدفة',
            'dashboard.duration': 'المدة',
            'dashboard.companyOffers': 'عروض الشركات',
            'dashboard.noCompanyOffers': 'لم تُقدّم عروض شركات لهذا المشروع بعد.',
            'dashboard.acceptOffer': 'قبول العرض',
            'dashboard.decline': 'رفض',
            'dashboard.directConversations': 'المحادثات المباشرة',
            'dashboard.conversationDescription': 'محادثات مع المهندسين المعينين وشركات التنفيذ.',
            'dashboard.noConversations': 'لم تبدأ أي محادثات مباشرة بعد.',
            'dashboard.aiAssistant': 'مساعد التصميم بالذكاء الاصطناعي',
            'dashboard.aiDescription': 'جلسات التصميم الداخلي والتجديد المحفوظة.',
            'dashboard.openAiAssistant': 'فتح مساعد الذكاء الاصطناعي',
            'dashboard.noAiSessions': 'لا توجد جلسات ذكاء اصطناعي بعد. افتح المساعد لاستكشاف المخططات والألوان والمواد.',
            'dashboard.aiSession': 'جلسة ذكاء اصطناعي',
            'dashboard.notificationsTitle': 'الإشعارات',
            'dashboard.notificationsDescription': 'تحديثات حول طلباتك وعروض الشركات والمهندسين المعينين ونشاط المشاريع.',
            'dashboard.markAllRead': 'تحديد الكل كمقروء',
            'dashboard.allCaughtUp': 'لا توجد إشعارات جديدة حاليًا.',
            'dashboard.read': 'مقروء',
            'dashboard.new': 'جديد',
        },
    };

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function translateWithin(root, dictionary) {
        const elements = [];
        if (root instanceof Element && root.matches('[data-i18n]')) elements.push(root);
        if (root.querySelectorAll) elements.push(...root.querySelectorAll('[data-i18n]'));

        elements.forEach((element) => {
            const translation = dictionary[element.dataset.i18n];
            if (translation !== undefined) element.textContent = translation;
        });
    }

    function translateTemplates(root, dictionary) {
        root.querySelectorAll('template').forEach((template) => {
            translateWithin(template.content, dictionary);
            translateTemplates(template.content, dictionary);
        });
    }

    function applyLocale(locale) {
        const normalized = locale === 'ar' ? 'ar' : 'en';
        document.documentElement.setAttribute('lang', normalized);
        document.documentElement.setAttribute('dir', normalized === 'ar' ? 'rtl' : 'ltr');
        localStorage.setItem(LANG_KEY, normalized);

        const dictionary = translations[normalized];
        prepareSharedShellTranslations();
        translateWithin(document, dictionary);
        translateTemplates(document, dictionary);

        document.querySelectorAll('.lang-toggle .lang-btn').forEach((button) => {
            button.classList.toggle('is-active', button.dataset.lang === normalized);
            button.setAttribute('aria-pressed', String(button.dataset.lang === normalized));
        });
    }

    function prepareSharedShellTranslations() {
        const sidebarKeys = {
            Overview: ['dashboard.tabs.overview', 'dashboard.sidebar.overview'],
            'My Houses': ['dashboard.tabs.houses', 'dashboard.sidebar.houses'],
            'Projects & Costs': ['dashboard.tabs.projects', 'dashboard.sidebar.projects'],
            'Proposals & Offers': ['dashboard.tabs.proposals', 'dashboard.sidebar.proposals'],
            'Messages & AI': ['dashboard.tabs.messages', 'dashboard.sidebar.messages'],
            Notifications: ['dashboard.tabs.notifications', 'dashboard.sidebar.notifications'],
            Profile: ['dashboard.tabs.profile', 'dashboard.sidebar.profile'],
        };
        const sidebar = document.querySelector('.dashboard-shell aside nav');

        sidebar?.querySelectorAll('button, a').forEach((item) => {
            const label = Array.from(item.querySelectorAll('div')).find((element) =>
                element.classList.contains('text-sm') && element.classList.contains('font-semibold')
            );
            const sourceLabel = label?.textContent.trim();
            const keys = sidebarKeys[sourceLabel];
            if (!label || !keys) return;

            label.dataset.i18n = keys[0];
            const subtitle = Array.from(item.querySelectorAll('div')).find((element) =>
                element.classList.contains('text-[11px]')
            );
            if (subtitle) subtitle.dataset.i18n = keys[1];
        });

        const pageHeading = document.querySelector('.dashboard-shell > div > header h1');
        if (pageHeading) pageHeading.dataset.i18n = 'dashboard.pageHeading';

        const landingLink = document.querySelector('.dashboard-shell > div > header a');
        if (landingLink?.textContent.trim() === 'Landing Page') {
            landingLink.dataset.i18n = 'dashboard.landingPage';
        }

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

    function selectLocale(locale) {
        const normalized = locale === 'ar' ? 'ar' : 'en';
        applyLocale(normalized);
        persistLocale(normalized).catch((error) => {
            console.error('Unable to persist the selected locale.', error);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialLocale = localStorage.getItem(LANG_KEY) || document.documentElement.getAttribute('lang') || 'en';
        selectLocale(initialLocale);

        document.querySelectorAll('.lang-toggle .lang-btn').forEach((button) => {
            button.addEventListener('click', () => selectLocale(button.dataset.lang));
        });
    });
})();
