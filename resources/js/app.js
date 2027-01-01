import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

const guestTranslations = {
    en: {
        'guest.brand.tagline': 'Architectural Intelligence',
        'guest.nav.home': 'Home',
        'guest.nav.services': 'Services',
        'guest.nav.projects': 'Projects',
        'guest.nav.companies': 'Company Services',
        'guest.nav.engineers': 'Engineer Services',
        'guest.nav.dashboard': 'Dashboard',
        'guest.nav.signOut': 'Sign Out',
        'guest.nav.login': 'Login',
        'guest.nav.register': 'Register',
        'guest.nav.toggle': 'Toggle navigation menu',
        'guest.nav.primary': 'Primary Navigation',
        'guest.nav.mobile': 'Mobile Navigation',
        'guest.language.label': 'Language',
        'guest.footer.description': 'An architectural consultancy and AI-powered renovation platform uniting spatial visualization, material curation, cost estimation, vetted contracting studios, and licensed structural engineers.',
        'guest.footer.tagline': 'Unified Architectural Intelligence',
        'guest.footer.platform': 'Platform',
        'guest.footer.consultancy': 'Consultancy Suite',
        'guest.footer.service1': 'AI Spatial & Interior Visualization',
        'guest.footer.service2': 'Parametric Renovation Costing',
        'guest.footer.service3': 'Verified Contractor Tenders',
        'guest.footer.service4': 'Licensed Engineer Advisory',
        'guest.footer.access': 'Client Access',
        'guest.footer.signIn': 'Sign In to Portal',
        'guest.footer.createBrief': 'Create Residence Brief',
        'guest.footer.copyright': 'ARCHORA Architectural Platform. All rights reserved.',
        'guest.landing.hero.eyebrow': 'Architectural Consultancy & Spatial Planning',
        'guest.landing.hero.imageAlt': 'Sunlit limestone living room with arched windows and warm oak furnishings',
        'guest.landing.hero.title': 'Design Smarter.',
        'guest.landing.hero.titleAccent': 'Build Better.',
        'guest.landing.hero.description': 'Transform your house into a fully planned renovation project using AI-assisted design recommendations, cost estimation, contractor matching, and engineer consultation.',
        'guest.landing.startProject': 'Start Your Project',
        'guest.landing.exploreWork': 'Explore Work',
        'guest.landing.hero.stat1': 'Spatial & material direction',
        'guest.landing.hero.stat2': 'Structured cost clarity',
        'guest.landing.hero.stat3': 'Vetted execution & review',
        'guest.landing.hero.plate': 'Interior concept preview',
        'guest.landing.hero.materials': 'Warm Stone & Timber',
        'guest.landing.hero.caption': 'Proportion, Light & Form',
        'guest.landing.hero.paletteLabel': 'Palette',
        'guest.landing.hero.palette': 'Sand & Bronze',
        'guest.landing.hero.scopeLabel': 'Scope',
        'guest.landing.hero.scope': 'Design & Fit-Out',
        'guest.landing.hero.advisoryLabel': 'Advisory',
        'guest.landing.hero.advisory': 'Eng. & Build',
        'guest.landing.services.eyebrow': 'Core Services',
        'guest.landing.services.title': 'Thoughtful Architecture Across Every Stage',
        'guest.landing.services.description': 'From early spatial concepts and material curation to cost clarity, contractor proposals, and licensed engineering guidance.',
        'guest.landing.services.ai.title': 'AI Design Recommendations',
        'guest.landing.services.ai.description': 'Explore cohesive room layouts, interior furnishing directions, and curated material pairings tailored to your home.',
        'guest.landing.services.ai.tag': 'Spatial & Material Curation',
        'guest.landing.services.cost.title': 'Cost Estimation',
        'guest.landing.services.cost.description': 'Build realistic renovation and furnishing budget expectations before committing to construction or contracting.',
        'guest.landing.services.cost.tag': 'Transparent Budget Planning',
        'guest.landing.services.company.title': 'Company Recommendations',
        'guest.landing.services.company.description': 'Connect with fitting renovation and contracting companies and compare structured offers with calm confidence.',
        'guest.landing.services.company.tag': 'Curated Matching & Offers',
        'guest.landing.services.engineer.title': 'Engineer Consultation',
        'guest.landing.services.engineer.description': 'Consult qualified engineers for technical feasibility, structural insight, and sound architectural decisions.',
        'guest.landing.services.engineer.tag': 'Technical & Engineering Guidance',
        'guest.landing.steps.eyebrow': 'How ARCHORA Works',
        'guest.landing.steps.title': 'A Calm, Structured Path From Concept to Build',
        'guest.landing.steps.description': 'Four clear steps designed to replace guesswork with informed architectural planning.',
        'guest.landing.steps.step1.label': 'Step 1',
        'guest.landing.steps.step1.title': 'Create Project',
        'guest.landing.steps.step1.description': 'Define your space, renovation goals, style preferences, and timeline in a guided project brief.',
        'guest.landing.steps.step2.label': 'Step 2',
        'guest.landing.steps.step2.title': 'Generate Recommendations',
        'guest.landing.steps.step2.description': 'Receive AI-assisted design concepts, material pairings, cost estimates, and specialist matches.',
        'guest.landing.steps.step3.label': 'Step 3',
        'guest.landing.steps.step3.title': 'Compare Offers',
        'guest.landing.steps.step3.description': 'Review proposals from recommended companies side by side and consult engineers before deciding.',
        'guest.landing.steps.step4.label': 'Step 4',
        'guest.landing.steps.step4.title': 'Start Renovation',
        'guest.landing.steps.step4.description': 'Move forward into execution with organized milestones, clear deliverables, and ongoing project tracking.',
        'guest.landing.why.eyebrow': 'Why ARCHORA',
        'guest.landing.why.title': 'Architectural Discipline Meets Intelligent Clarity',
        'guest.landing.why.description': 'Home renovations often stall between fragmented advice, unclear pricing, and disconnected professionals. ARCHORA brings design direction, engineering rigor, and execution together under one composed roof.',
        'guest.landing.why.ai.title': 'AI Assistance',
        'guest.landing.why.ai.description': 'Accelerate early exploration with intelligent design directions, material guidance, and structured cost visibility.',
        'guest.landing.why.companies.title': 'Trusted Companies',
        'guest.landing.why.companies.description': 'Work with vetted renovation and contracting firms whose proposals and capabilities can be evaluated clearly.',
        'guest.landing.why.engineers.title': 'Professional Engineers',
        'guest.landing.why.engineers.description': 'Gain practical engineering perspective early so aesthetic ambitions align seamlessly with structural realities.',
        'guest.landing.why.management.title': 'Centralized Project Management',
        'guest.landing.why.management.description': 'Keep designs, estimates, offers, consultations, and renovation progress organized in a single workspace.',
        'guest.landing.projects.eyebrow': 'Illustrative design previews',
        'guest.landing.projects.title': 'Residential design concepts',
        'guest.landing.projects.description': 'These illustrative previews show design directions, not completed client projects.',
        'guest.landing.projects.card1.label': 'Illustrative concept 1',
        'guest.landing.projects.card1.imageAlt': 'Limestone courtyard residence living and dining interior',
        'guest.landing.projects.card1.room': 'Living & Dining',
        'guest.landing.projects.card1.title': 'The Limestone Courtyard Residence',
        'guest.landing.projects.card1.description': 'Full interior reconfiguration emphasizing natural daylight, warm stone surfaces, and bespoke joinery.',
        'guest.landing.projects.card2.label': 'Illustrative concept 2',
        'guest.landing.projects.card2.imageAlt': 'Warm oak kitchen and dining interior with natural light',
        'guest.landing.projects.card2.room': 'Kitchen & Hearth',
        'guest.landing.projects.card2.title': 'Atelier Oak & Bronze Apartment',
        'guest.landing.projects.card2.description': 'Thoughtful space planning, warm oak cabinetry, and balanced lighting for modern urban living.',
        'guest.landing.projects.card3.label': 'Illustrative concept 3',
        'guest.landing.projects.card3.imageAlt': 'Quiet horizon villa bedroom with stone wall and natural finishes',
        'guest.landing.projects.card3.room': 'Private Suite',
        'guest.landing.projects.card3.title': 'Quiet Horizon Villa Renovation',
        'guest.landing.projects.card3.description': 'Cohesive renovation and furnishing plan uniting tactile textiles, calm tones, and refined spatial flow.',
        'guest.landing.projects.similar': 'Start a similar project',
        'guest.landing.cta.eyebrow': 'Begin With Clarity',
        'guest.landing.cta.title': 'Start Planning Your Home Today',
        'guest.landing.cta.description': 'Create your project brief, explore design and cost insights, and connect with trusted professionals on ARCHORA.',
        'guest.landing.cta.createBrief': 'Create Project Brief',
        'guest.landing.cta.myProjects': 'My Projects',
        'guest.landing.cta.howItWorks': 'How ARCHORA Works',
        'guest.login.eyebrow': 'Account Access',
        'guest.login.heroTitle': 'Welcome Back to',
        'guest.login.heroDescription': 'Access your renovation briefs, spatial design directions, cost estimates, contractor offers, and engineering consultations in one structured workspace.',
        'guest.login.benefit1': 'Continue planning rooms, budgets, and property specifications seamlessly.',
        'guest.login.benefit2': 'Review proposals, compare company quotes, and communicate with professionals.',
        'guest.login.formEyebrow': 'Account Sign In',
        'guest.login.formTitle': 'Sign In to Your Account',
        'guest.login.formDescription': 'Enter your email address and password to continue.',
        'guest.auth.email': 'Email Address',
        'guest.auth.password': 'Password',
        'guest.login.passwordPlaceholder': 'Enter your password',
        'guest.login.emailPlaceholder': 'name@example.com',
        'guest.auth.hidePassword': 'Hide password',
        'guest.auth.showPassword': 'Show password',
        'guest.login.submit': 'Sign In',
        'guest.login.submitting': 'Signing In...',
        'guest.login.registerLink': 'New to ARCHORA? Create an Account',
        'guest.feedback.emailRequired': 'Email address is required.',
        'guest.feedback.emailInvalid': 'Please enter a valid email address.',
        'guest.feedback.passwordRequired': 'Password is required.',
        'guest.feedback.checkLoginFields': 'Please check the highlighted fields.',
        'guest.feedback.invalidCredentials': 'The email address or password is incorrect.',
        'guest.feedback.loginFailed': 'Sign in could not be completed. Please try again.',
        'guest.feedback.incompleteLogin': 'The server returned an incomplete sign-in response. Please try again.',
        'guest.feedback.loginSuccess': 'Signed in successfully',
        'guest.feedback.loginConnection': 'Sign in could not be completed. Check your connection and try again.',
        'guest.feedback.nameRequired': 'Name is required.',
        'guest.feedback.nameTooLong': 'Name cannot exceed 255 characters.',
        'guest.feedback.lettersOnly': 'This field must contain letters only.',
        'guest.feedback.emailTooLong': 'Email address cannot exceed 255 characters.',
        'guest.feedback.phoneRequired': 'Phone number is required.',
        'guest.feedback.phoneFormat': 'Phone number must start with 09 and contain exactly 10 digits.',
        'guest.feedback.cityTooLong': 'City cannot exceed 255 characters.',
        'guest.feedback.styleTooLong': 'Preferred style cannot exceed 255 characters.',
        'guest.feedback.passwordTooShort': 'Password must be at least 8 characters long.',
        'guest.feedback.confirmPassword': 'Please confirm your password.',
        'guest.feedback.passwordMismatch': 'Password confirmation does not match.',
        'guest.feedback.checkRegisterFields': 'Please review the highlighted registration fields.',
        'guest.feedback.registrationFailed': 'Unable to complete registration. Please try again.',
        'guest.feedback.incompleteRegistration': 'The server returned an incomplete registration response. Please try again.',
        'guest.feedback.registrationSuccess': 'Account created successfully',
        'guest.feedback.registrationConnection': 'Registration could not be completed. Check your connection and try again.',
        'guest.register.eyebrow': 'Client Account',
        'guest.register.heroTitle': 'Begin Your Home Vision with',
        'guest.register.heroDescription': 'Create your account to structure home renovation details, explore design styles, estimate costs, and compare offers from verified companies.',
        'guest.register.benefit1': 'Set your city and preferred architectural style to tailor your experience from day one.',
        'guest.register.benefit2': 'Create projects, upload room photos, and move smoothly into proposals and quotes.',
        'guest.register.formEyebrow': 'Client Registration',
        'guest.register.formTitle': 'Create Your Account',
        'guest.register.formDescription': 'Fill in your details below.',
        'guest.register.phoneHelper': 'Starts with 09 (10 digits)',
        'guest.auth.fullName': 'Full Name',
        'guest.auth.phone': 'Phone Number',
        'guest.auth.city': 'City',
        'guest.auth.preferredStyle': 'Preferred Style',
        'guest.auth.confirmPassword': 'Confirm Password',
        'guest.register.phonePlaceholder': '0912345678',
        'guest.register.cityPlaceholder': 'e.g. Damascus',
        'guest.register.stylePlaceholder': 'e.g. Modern',
        'guest.register.style.modern': 'Modern',
        'guest.register.style.luxury': 'Luxury',
        'guest.register.style.minimal': 'Minimal',
        'guest.register.style.classic': 'Classic',
        'guest.register.style.contemporary': 'Contemporary',
        'guest.register.passwordPlaceholder': 'At least 8 characters',
        'guest.register.confirmPasswordPlaceholder': 'Re-enter your password',
        'guest.register.submit': 'Create Account',
        'guest.register.submitting': 'Creating Account...',
        'guest.register.loginPrompt': 'Already have an ARCHORA account?',
    },
    ar: {
        'guest.brand.tagline': 'ذكاء معماري',
        'guest.nav.home': 'الرئيسية',
        'guest.nav.services': 'الخدمات',
        'guest.nav.projects': 'المشاريع',
        'guest.nav.companies': 'خدمات الشركات',
        'guest.nav.engineers': 'خدمات المهندسين',
        'guest.nav.dashboard': 'لوحة التحكم',
        'guest.nav.signOut': 'تسجيل الخروج',
        'guest.nav.login': 'تسجيل الدخول',
        'guest.nav.register': 'إنشاء حساب',
        'guest.nav.toggle': 'فتح قائمة التنقل',
        'guest.nav.primary': 'التنقل الرئيسي',
        'guest.nav.mobile': 'تنقل الهاتف المحمول',
        'guest.language.label': 'اللغة',
        'guest.footer.description': 'استشارات معمارية ومنصة تجديد مدعومة بالذكاء الاصطناعي تجمع التصور المكاني واختيار المواد وتقدير التكاليف وشركات التنفيذ المعتمدة والمهندسين الإنشائيين المرخصين.',
        'guest.footer.tagline': 'ذكاء معماري موحد',
        'guest.footer.platform': 'المنصة',
        'guest.footer.consultancy': 'الخدمات الاستشارية',
        'guest.footer.service1': 'التصور المكاني والداخلي بالذكاء الاصطناعي',
        'guest.footer.service2': 'تقدير تكاليف التجديد',
        'guest.footer.service3': 'عروض شركات التنفيذ المعتمدة',
        'guest.footer.service4': 'استشارات المهندسين المرخصين',
        'guest.footer.access': 'دخول العملاء',
        'guest.footer.signIn': 'تسجيل الدخول إلى البوابة',
        'guest.footer.createBrief': 'إنشاء موجز السكن',
        'guest.footer.copyright': 'منصة ARCHORA المعمارية. جميع الحقوق محفوظة.',
        'guest.landing.hero.eyebrow': 'استشارات معمارية وتخطيط مكاني',
        'guest.landing.hero.imageAlt': 'غرفة معيشة مضاءة بالحجر الجيري ونوافذ مقوسة وأثاث من خشب البلوط الدافئ',
        'guest.landing.hero.title': 'صمّم بذكاء.',
        'guest.landing.hero.titleAccent': 'وابنِ بشكل أفضل.',
        'guest.landing.hero.description': 'حوّل منزلك إلى مشروع تجديد متكامل التخطيط باستخدام توصيات التصميم المدعومة بالذكاء الاصطناعي وتقدير التكاليف ومطابقة المقاولين واستشارات المهندسين.',
        'guest.landing.startProject': 'ابدأ مشروعك',
        'guest.landing.exploreWork': 'استكشف الأعمال',
        'guest.landing.hero.stat1': 'توجيه مكاني واختيار المواد',
        'guest.landing.hero.stat2': 'وضوح منظم للتكاليف',
        'guest.landing.hero.stat3': 'تنفيذ ومراجعة موثوقان',
        'guest.landing.hero.plate': 'تصور لمفهوم التصميم الداخلي',
        'guest.landing.hero.materials': 'حجر دافئ وخشب',
        'guest.landing.hero.caption': 'التناسب والضوء والشكل',
        'guest.landing.hero.paletteLabel': 'الألوان',
        'guest.landing.hero.palette': 'رملي وبرونزي',
        'guest.landing.hero.scopeLabel': 'النطاق',
        'guest.landing.hero.scope': 'تصميم وتجهيز',
        'guest.landing.hero.advisoryLabel': 'الاستشارة',
        'guest.landing.hero.advisory': 'هندسة وبناء',
        'guest.landing.services.eyebrow': 'الخدمات الأساسية',
        'guest.landing.services.title': 'عمارة مدروسة في كل مرحلة',
        'guest.landing.services.description': 'من المفاهيم المكانية الأولية واختيار المواد إلى وضوح التكاليف وعروض المقاولين والإرشاد الهندسي المرخص.',
        'guest.landing.services.ai.title': 'توصيات التصميم بالذكاء الاصطناعي',
        'guest.landing.services.ai.description': 'استكشف مخططات غرف متناسقة وتوجهات للأثاث واختيارات مواد منسقة تناسب منزلك.',
        'guest.landing.services.ai.tag': 'تنسيق مكاني واختيار المواد',
        'guest.landing.services.cost.title': 'تقدير التكاليف',
        'guest.landing.services.cost.description': 'ضع توقعات واقعية لميزانية التجديد والتأثيث قبل الالتزام بالبناء أو التعاقد.',
        'guest.landing.services.cost.tag': 'تخطيط شفاف للميزانية',
        'guest.landing.services.company.title': 'توصيات الشركات',
        'guest.landing.services.company.description': 'تواصل مع شركات التجديد والمقاولات المناسبة وقارن عروضًا منظمة بثقة.',
        'guest.landing.services.company.tag': 'مطابقة وعروض منسقة',
        'guest.landing.services.engineer.title': 'استشارات المهندسين',
        'guest.landing.services.engineer.description': 'استشر مهندسين مؤهلين حول الجدوى الفنية والرؤية الإنشائية والقرارات المعمارية السليمة.',
        'guest.landing.services.engineer.tag': 'إرشاد فني وهندسي',
        'guest.landing.steps.eyebrow': 'كيف تعمل ARCHORA',
        'guest.landing.steps.title': 'مسار هادئ ومنظم من الفكرة إلى التنفيذ',
        'guest.landing.steps.description': 'أربع خطوات واضحة تستبدل التخمين بتخطيط معماري مدروس.',
        'guest.landing.steps.step1.label': 'الخطوة 1',
        'guest.landing.steps.step1.title': 'أنشئ مشروعًا',
        'guest.landing.steps.step1.description': 'حدّد مساحتك وأهداف التجديد وتفضيلات الأسلوب والجدول الزمني ضمن موجز مشروع موجه.',
        'guest.landing.steps.step2.label': 'الخطوة 2',
        'guest.landing.steps.step2.title': 'أنشئ التوصيات',
        'guest.landing.steps.step2.description': 'احصل على أفكار تصميم مدعومة بالذكاء الاصطناعي وتنسيقات للمواد وتقديرات للتكلفة ومطابقة للمتخصصين.',
        'guest.landing.steps.step3.label': 'الخطوة 3',
        'guest.landing.steps.step3.title': 'قارن العروض',
        'guest.landing.steps.step3.description': 'راجع عروض الشركات الموصى بها جنبًا إلى جنب واستشر المهندسين قبل اتخاذ القرار.',
        'guest.landing.steps.step4.label': 'الخطوة 4',
        'guest.landing.steps.step4.title': 'ابدأ التجديد',
        'guest.landing.steps.step4.description': 'انتقل إلى التنفيذ بمراحل منظمة ومخرجات واضحة ومتابعة مستمرة للمشروع.',
        'guest.landing.why.eyebrow': 'لماذا ARCHORA',
        'guest.landing.why.title': 'انضباط معماري ووضوح ذكي',
        'guest.landing.why.description': 'غالبًا ما تتعثر تجديدات المنازل بين النصائح المتفرقة والأسعار غير الواضحة والمهنيين غير المترابطين. تجمع ARCHORA التوجيه التصميمي والدقة الهندسية والتنفيذ ضمن مساحة واحدة متكاملة.',
        'guest.landing.why.ai.title': 'مساعدة الذكاء الاصطناعي',
        'guest.landing.why.ai.description': 'ابدأ الاستكشاف بسرعة عبر توجهات تصميم ذكية وإرشادات للمواد ووضوح منظم للتكاليف.',
        'guest.landing.why.companies.title': 'شركات موثوقة',
        'guest.landing.why.companies.description': 'تعامل مع شركات تجديد ومقاولات معتمدة يمكن تقييم عروضها وقدراتها بوضوح.',
        'guest.landing.why.engineers.title': 'مهندسون محترفون',
        'guest.landing.why.engineers.description': 'استفد مبكرًا من الرؤية الهندسية العملية لمواءمة طموحات التصميم مع الواقع الإنشائي.',
        'guest.landing.why.management.title': 'إدارة مركزية للمشاريع',
        'guest.landing.why.management.description': 'نظّم التصاميم والتقديرات والعروض والاستشارات وتقدم التجديد في مساحة عمل واحدة.',
        'guest.landing.projects.eyebrow': 'تصورات تصميمية توضيحية',
        'guest.landing.projects.title': 'تصورات تصميمية للمنازل',
        'guest.landing.projects.description': 'تعرض هذه الأمثلة التوضيحية توجهات تصميمية، وليست مشاريع مكتملة لعملاء.',
        'guest.landing.projects.card1.label': 'تصور توضيحي 1',
        'guest.landing.projects.card1.imageAlt': 'مسكن بفناء حجري ومساحة معيشة وطعام داخلية',
        'guest.landing.projects.card1.room': 'المعيشة والطعام',
        'guest.landing.projects.card1.title': 'مسكن الفناء الحجري',
        'guest.landing.projects.card1.description': 'إعادة تنظيم كاملة للداخل تبرز ضوء النهار الطبيعي والأسطح الحجرية الدافئة والنجارة المصممة خصيصًا.',
        'guest.landing.projects.card2.label': 'تصور توضيحي 2',
        'guest.landing.projects.card2.imageAlt': 'مطبخ وطعام بخشب البلوط الدافئ مع ضوء طبيعي',
        'guest.landing.projects.card2.room': 'المطبخ والمدفأة',
        'guest.landing.projects.card2.title': 'شقة الأوك والبرونز',
        'guest.landing.projects.card2.description': 'تخطيط مدروس للمساحات وخزائن من خشب الأوك الدافئ وإضاءة متوازنة للحياة الحضرية الحديثة.',
        'guest.landing.projects.card3.label': 'تصور توضيحي 3',
        'guest.landing.projects.card3.imageAlt': 'غرفة نوم فيلا هادئة بجدار حجري وتشطيبات طبيعية',
        'guest.landing.projects.card3.room': 'جناح خاص',
        'guest.landing.projects.card3.title': 'تجديد فيلا الأفق الهادئ',
        'guest.landing.projects.card3.description': 'خطة متكاملة للتجديد والتأثيث تجمع الأقمشة الغنية والدرجات الهادئة والانسيابية المكانية الراقية.',
        'guest.landing.projects.similar': 'ابدأ مشروعًا مشابهًا',
        'guest.landing.cta.eyebrow': 'ابدأ بوضوح',
        'guest.landing.cta.title': 'ابدأ تخطيط منزلك اليوم',
        'guest.landing.cta.description': 'أنشئ موجز مشروعك واستكشف رؤى التصميم والتكلفة وتواصل مع مهنيين موثوقين عبر ARCHORA.',
        'guest.landing.cta.createBrief': 'أنشئ موجز المشروع',
        'guest.landing.cta.myProjects': 'مشاريعي',
        'guest.landing.cta.howItWorks': 'كيف تعمل ARCHORA',
        'guest.login.eyebrow': 'بوابة الحساب',
        'guest.login.heroTitle': 'مرحبًا بعودتك إلى',
        'guest.login.heroDescription': 'تابع موجزات التجديد وتوجهات التصميم المكاني وتقديرات التكلفة وعروض المقاولين واستشارات الهندسة ضمن مساحة عمل منظمة.',
        'guest.login.benefit1': 'تابع تخطيط الغرف والميزانيات ومواصفات العقار بسهولة.',
        'guest.login.benefit2': 'راجع المقترحات وقارن عروض الشركات وتواصل مع المهنيين.',
        'guest.login.formEyebrow': 'تسجيل الدخول',
        'guest.login.formTitle': 'سجّل الدخول إلى حسابك',
        'guest.login.formDescription': 'أدخل بريدك الإلكتروني وكلمة المرور للمتابعة.',
        'guest.auth.email': 'البريد الإلكتروني',
        'guest.auth.password': 'كلمة المرور',
        'guest.login.passwordPlaceholder': 'أدخل كلمة المرور',
        'guest.login.emailPlaceholder': 'name@example.com',
        'guest.auth.hidePassword': 'إخفاء كلمة المرور',
        'guest.auth.showPassword': 'إظهار كلمة المرور',
        'guest.login.submit': 'تسجيل الدخول',
        'guest.login.submitting': 'جارٍ تسجيل الدخول...',
        'guest.login.registerLink': 'جديد في ARCHORA؟ أنشئ حسابًا',
        'guest.feedback.emailRequired': 'البريد الإلكتروني مطلوب.',
        'guest.feedback.emailInvalid': 'يرجى إدخال عنوان بريد إلكتروني صالح.',
        'guest.feedback.passwordRequired': 'كلمة المرور مطلوبة.',
        'guest.feedback.checkLoginFields': 'يرجى مراجعة الحقول المحددة.',
        'guest.feedback.invalidCredentials': 'عنوان البريد الإلكتروني أو كلمة المرور غير صحيح.',
        'guest.feedback.loginFailed': 'تعذر تسجيل الدخول. يرجى المحاولة مرة أخرى.',
        'guest.feedback.incompleteLogin': 'أعاد الخادم استجابة تسجيل دخول غير مكتملة. يرجى المحاولة مرة أخرى.',
        'guest.feedback.loginSuccess': 'تم تسجيل الدخول بنجاح',
        'guest.feedback.loginConnection': 'تعذر تسجيل الدخول. تحقق من اتصالك وحاول مرة أخرى.',
        'guest.feedback.nameRequired': 'الاسم مطلوب.',
        'guest.feedback.nameTooLong': 'يجب ألا يتجاوز الاسم 255 حرفًا.',
        'guest.feedback.lettersOnly': 'يجب أن يحتوي هذا الحقل على أحرف فقط.',
        'guest.feedback.emailTooLong': 'يجب ألا يتجاوز البريد الإلكتروني 255 حرفًا.',
        'guest.feedback.phoneRequired': 'رقم الهاتف مطلوب.',
        'guest.feedback.phoneFormat': 'يجب أن يبدأ رقم الهاتف بـ 09 وأن يتكون من 10 أرقام بالضبط.',
        'guest.feedback.cityTooLong': 'يجب ألا تتجاوز المدينة 255 حرفًا.',
        'guest.feedback.styleTooLong': 'يجب ألا يتجاوز الطراز المفضل 255 حرفًا.',
        'guest.feedback.passwordTooShort': 'يجب أن تتكون كلمة المرور من 8 أحرف على الأقل.',
        'guest.feedback.confirmPassword': 'يرجى تأكيد كلمة المرور.',
        'guest.feedback.passwordMismatch': 'تأكيد كلمة المرور غير مطابق.',
        'guest.feedback.checkRegisterFields': 'يرجى مراجعة حقول التسجيل المحددة.',
        'guest.feedback.registrationFailed': 'تعذر إكمال التسجيل. يرجى المحاولة مرة أخرى.',
        'guest.feedback.incompleteRegistration': 'أعاد الخادم استجابة تسجيل غير مكتملة. يرجى المحاولة مرة أخرى.',
        'guest.feedback.registrationSuccess': 'تم إنشاء الحساب بنجاح',
        'guest.feedback.registrationConnection': 'تعذر إكمال التسجيل. تحقق من اتصالك وحاول مرة أخرى.',
        'guest.register.eyebrow': 'حساب عميل جديد',
        'guest.register.heroTitle': 'ابدأ رؤيتك لمنزلك مع',
        'guest.register.heroDescription': 'أنشئ حسابك لتنظيم تفاصيل تجديد المنزل واستكشاف أنماط التصميم وتقدير التكاليف ومقارنة عروض الشركات المعتمدة.',
        'guest.register.benefit1': 'أضف مدينتك والطراز المعماري المفضل لتخصيص تجربتك من البداية.',
        'guest.register.benefit2': 'أنشئ المشاريع وارفع صور الغرف وانتقل بسهولة إلى المقترحات والعروض.',
        'guest.register.formEyebrow': 'تسجيل عميل جديد',
        'guest.register.formTitle': 'أنشئ حسابك',
        'guest.register.formDescription': 'أدخل بياناتك أدناه.',
        'guest.register.phoneHelper': 'يبدأ بـ 09 (10 أرقام)',
        'guest.auth.fullName': 'الاسم الكامل',
        'guest.auth.phone': 'رقم الهاتف',
        'guest.auth.city': 'المدينة',
        'guest.auth.preferredStyle': 'الطراز المفضل',
        'guest.auth.confirmPassword': 'تأكيد كلمة المرور',
        'guest.register.phonePlaceholder': '0912345678',
        'guest.register.cityPlaceholder': 'مثال: دمشق',
        'guest.register.stylePlaceholder': 'مثال: عصري',
        'guest.register.style.modern': 'عصري',
        'guest.register.style.luxury': 'فاخر',
        'guest.register.style.minimal': 'بسيط',
        'guest.register.style.classic': 'كلاسيكي',
        'guest.register.style.contemporary': 'معاصر',
        'guest.register.passwordPlaceholder': '8 أحرف على الأقل',
        'guest.register.confirmPasswordPlaceholder': 'أعد إدخال كلمة المرور',
        'guest.register.submit': 'إنشاء حساب',
        'guest.register.submitting': 'جارٍ إنشاء الحساب...',
        'guest.register.loginPrompt': 'لديك حساب في ARCHORA بالفعل؟',
    },
};

function translateTree(root, locale) {
    const dictionary = guestTranslations[locale];
    const elements = [];

    if (root instanceof Element && root.matches('[data-i18n], [data-i18n-attr]')) {
        elements.push(root);
    }

    if (root.querySelectorAll) {
        elements.push(...root.querySelectorAll('[data-i18n], [data-i18n-attr]'));
        root.querySelectorAll('template').forEach((template) => {
            translateTree(template.content, locale);
        });
    }

    elements.forEach((element) => {
        const key = element.dataset.i18n;
        if (key && dictionary[key] !== undefined) {
            element.textContent = dictionary[key];
        }

        const attributes = element.dataset.i18nAttr;
        if (!attributes) return;

        attributes.split(';').forEach((pair) => {
            const [attribute, translationKey] = pair.split(':').map((part) => part.trim());
            if (attribute && translationKey && dictionary[translationKey] !== undefined) {
                element.setAttribute(attribute, dictionary[translationKey]);
            }
        });
    });
}

function applyGuestLocale(locale, persist = false) {
    const normalized = locale === 'ar' ? 'ar' : 'en';
    const html = document.documentElement;
    html.lang = normalized;
    html.dir = normalized === 'ar' ? 'rtl' : 'ltr';
    localStorage.setItem('archora_lang', normalized);
    translateTree(document, normalized);

    if (document.querySelector('[x-data="archoraLoginForm()"]')) {
        document.title = normalized === 'ar' ? 'تسجيل الدخول — ARCHORA' : 'Sign In — ARCHORA';
    } else if (document.querySelector('[x-data="archoraRegisterForm()"]')) {
        document.title = normalized === 'ar' ? 'إنشاء حساب — ARCHORA' : 'Create Account — ARCHORA';
    }

    document.querySelectorAll('.lang-toggle .lang-btn').forEach((button) => {
        button.classList.toggle('is-active', button.dataset.lang === normalized);
        button.setAttribute('aria-pressed', String(button.dataset.lang === normalized));
    });

    if (persist) {
        fetch('/locale', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'text/html',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            },
            body: new URLSearchParams({ locale: normalized }),
        }).then((response) => {
            if (!response.ok) throw new Error(`Locale update failed with status ${response.status}.`);
        }).catch((error) => {
            console.error('Unable to persist the selected locale.', error);
        });
    }
}

window.archoraTranslate = (key) => guestTranslations[document.documentElement.lang === 'ar' ? 'ar' : 'en'][key] || key;

function initializeGuestNavigation() {
    const links = [...document.querySelectorAll('[data-guest-nav-link]')];
    if (!links.length) return;

    const header = document.querySelector('.archora-guest-layout > header');
    const sections = new Map(
        ['services', 'projects']
            .map((key) => [key, document.getElementById(key)])
            .filter(([, section]) => section)
    );
    const isLandingPage = sections.size === 2;
    let scrollFrame = 0;
    let scrollTargetKey = null;
    let scrollTargetTimeout = 0;
    let initialLandingState = true;

    const setActiveLink = (activeKey) => {
        links.forEach((link) => {
            const active = link.dataset.guestNavLink === activeKey;
            link.classList.toggle('is-active', active);
            if (active) {
                link.setAttribute('aria-current', isLandingPage ? 'location' : 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const activeSectionAtScroll = () => {
        if (window.scrollY < 120) {
            setActiveLink('home');
            return;
        }

        const scrollPosition = window.scrollY + (header?.offsetHeight || 0) + 24;
        let activeKey = 'home';

        sections.forEach((section, key) => {
            if (section.getBoundingClientRect().top + window.scrollY <= scrollPosition) {
                activeKey = key;
            }
        });

        if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 8) {
            activeKey = 'projects';
        }

        setActiveLink(activeKey);
    };

    const scrollTargetReached = (key) => {
        if (key === 'home') return window.scrollY < 120;
        const section = sections.get(key);
        return section && section.getBoundingClientRect().top <= (header?.offsetHeight || 0) + 24;
    };

    const updateFromScroll = () => {
        if (scrollTargetKey) {
            if (!scrollTargetReached(scrollTargetKey)) {
                setActiveLink(scrollTargetKey);
                return;
            }
            scrollTargetKey = null;
            window.clearTimeout(scrollTargetTimeout);
        }

        activeSectionAtScroll();
    };

    const setScrollTarget = (key) => {
        scrollTargetKey = key;
        window.clearTimeout(scrollTargetTimeout);
        scrollTargetTimeout = window.setTimeout(() => {
            scrollTargetKey = null;
            activeSectionAtScroll();
        }, 2000);
    };

    const syncHash = () => {
        const key = window.location.hash.slice(1);
        if (isLandingPage && sections.has(key)) {
            setScrollTarget(key);
            setActiveLink(key);
        } else if (isLandingPage) {
            scrollTargetKey = null;
            activeSectionAtScroll();
        }
    };

    if (!isLandingPage) {
        const routeActive = links.find((link) => link.dataset.routeActive === 'true');
        if (routeActive) setActiveLink(routeActive.dataset.guestNavLink);
        return;
    }

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            const destination = new URL(link.href, window.location.href);
            const key = link.dataset.guestNavLink;
            const section = sections.get(key);

            if (
                destination.origin !== window.location.origin ||
                (key !== 'home' && !section)
            ) {
                return;
            }

            event.preventDefault();
            const nextHash = key === 'home' ? '' : `#${key}`;
            if (window.location.hash !== nextHash) {
                window.history.pushState(null, '', `${window.location.pathname}${window.location.search}${nextHash}`);
            }
            setScrollTarget(key);
            setActiveLink(key);

            const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
            if (key === 'home') {
                window.scrollTo({ top: 0, behavior });
            } else {
                section.scrollIntoView({ behavior, block: 'start' });
            }
        });
    });

    window.addEventListener('scroll', () => {
        if (initialLandingState) return;
        if (scrollFrame) return;
        scrollFrame = window.requestAnimationFrame(() => {
            scrollFrame = 0;
            updateFromScroll();
        });
    }, { passive: true });
    window.addEventListener('hashchange', syncHash);
    window.addEventListener('popstate', syncHash);
    window.addEventListener('scrollend', updateFromScroll);
    window.addEventListener('pageshow', () => {
        initialLandingState = false;
        if (!window.location.hash || window.scrollY < 120) {
            setActiveLink('home');
        } else {
            syncHash();
        }
    }, { once: true });

    if (window.location.hash && window.scrollY >= 120) {
        syncHash();
    } else {
        setActiveLink('home');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const serverLocale = document.documentElement.lang === 'ar' ? 'ar' : 'en';
    const storedLocale = localStorage.getItem('archora_lang');
    const selectedLocale = storedLocale === 'en' || storedLocale === 'ar' ? storedLocale : serverLocale;
    applyGuestLocale(selectedLocale, selectedLocale !== serverLocale);
    initializeGuestNavigation();
    document.querySelectorAll('.lang-toggle .lang-btn').forEach((button) => {
        button.addEventListener('click', () => {
            const localeChanged = document.documentElement.lang !== button.dataset.lang;
            applyGuestLocale(button.dataset.lang, localeChanged);
        }, true);
    });

    initializeScrollReveals();

    const observer = new MutationObserver((records) => {
        const locale = document.documentElement.lang === 'ar' ? 'ar' : 'en';
        records.forEach((record) => record.addedNodes.forEach((node) => {
            if (node.nodeType === Node.ELEMENT_NODE) translateTree(node, locale);
        }));
    });

    function initializeScrollReveals() {
        const targets = document.querySelectorAll('[data-reveal]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!targets.length || reducedMotion || !('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                entry.target.classList.remove('archora-reveal-pending');
                entry.target.classList.add('archora-reveal-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

        targets.forEach((target) => {
            target.classList.add('archora-reveal-pending');
            observer.observe(target);
        });

        window.setTimeout(() => {
            targets.forEach((target) => {
                target.classList.remove('archora-reveal-pending');
                target.classList.add('archora-reveal-visible');
            });
            observer.disconnect();
        }, 2500);
    }
    observer.observe(document.body, { childList: true, subtree: true });
});

Alpine.start();
