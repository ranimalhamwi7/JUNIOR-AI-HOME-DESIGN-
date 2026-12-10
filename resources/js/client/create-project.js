// =========================================================================
// ARCHORA CREATE PROJECT — CONSULTATION, VALIDATION & FINISHING STATUS
// =========================================================================

const I18N_DICTIONARY = {
  en: {
    page_title: 'ARCHORA — Create Project | Architectural Consultation',
    brand_subtitle: 'Atelier & AI Spatial Consultation',
    dir_toggle_rtl: 'RTL',
    theme_dark: 'Dark',
    theme_light: 'Light',
    dossier_ref: 'DOSSIER REF: ARC-2026-84',
    private_client_onboarding: 'PRIVATE CLIENT ONBOARDING',
    ask_ai_assistant: 'Ask AI Assistant',

    toast_incomplete_title: 'Incomplete Architectural Brief',
    toast_incomplete_message: 'Please complete all required specifications to proceed.',
    toast_step1_incomplete: 'Please complete all required fields in Step 01.',
    toast_service_required_title: 'Service Selection Required',
    toast_service_required_msg: 'Please select one service.',
    toast_prefs_incomplete_title: 'Preferences Incomplete',
    toast_prefs_incomplete_msg: 'Please choose a design style and color preference.',
    toast_unsupported_format_title: 'Unsupported File Format',
    toast_unsupported_format_msg: 'Please upload only JPG, JPEG, PNG, or WEBP images.',
    toast_sample_photos_title: 'Sample Photos Added',
    toast_sample_photos_msg: '3 architectural reference photos attached to your renovation brief.',

    redirect_eyebrow: 'Architectural Brief Registered',
    redirect_heading: 'Redirecting to Generated Design Page',
    redirect_subtext: 'Transferring your spatial dimensions, material preferences, and project specifications to the ARCHORA Synthesis Studio...',
    destination_ready_prefix: 'Destination Ready:',
    return_to_brief: 'Return to Project Brief',
    start_fresh: 'Start New Consultation',

    step_1_label: 'Home Information',
    step_1_coord: 'SECTION 01 // SPATIAL & PROPERTY PARAMETERS',
    step_2_label: 'Project Service',
    step_2_coord: 'SECTION 02 // ARCHITECTURAL SCOPE & DISCIPLINES',
    step_3_label: 'Design Preferences',
    step_3_coord: 'SECTION 03 // AESTHETIC LANGUAGE & CHROMATIC PALETTE',
    step_4_label: 'Project Summary',
    step_4_coord: 'SECTION 04 // FINAL ARCHITECTURAL DOSSIER REVIEW',

    prop_apartment: 'Apartment',
    prop_villa: 'Villa',
    prop_duplex: 'Duplex',
    prop_townhouse: 'Townhouse',
    prop_penthouse: 'Penthouse',

    finishing_shell_title: 'Shell',
    finishing_shell_desc: 'Structural shell only with no interior finishing.',
    finishing_semi_title: 'Semi Finished',
    finishing_semi_desc: 'Partially completed finishing works.',
    finishing_finished_title: 'Finished',
    finishing_finished_desc: 'Ready for occupancy with completed finishes.',

    dir_north: 'North',
    dir_north_east: 'North-East',
    dir_east: 'East',
    dir_south_east: 'South-East',
    dir_south: 'South',
    dir_south_west: 'South-West',
    dir_west: 'West',
    dir_north_west: 'North-West',

    srv_full_design_title: 'Full Design',
    srv_full_design_tag: 'Complete Package',
    srv_full_design_desc: 'Complete design package including Interior Design, Exterior Design, Furnishing, Materials, and Space Planning.',
    srv_interior_design_title: 'Interior Design',
    srv_interior_design_tag: 'Spatial Curation',
    srv_interior_design_desc: 'Tailored interior architecture, custom millwork, surface textures, acoustic balance, and cohesive room-to-room flow.',
    srv_exterior_design_title: 'Exterior Design',
    srv_exterior_design_tag: 'Facade & Outdoors',
    srv_exterior_design_desc: 'Facade design, outdoor spaces, landscaping, garden planning, terraces, and exterior architectural appearance.',
    srv_painting_title: 'Painting',
    srv_painting_tag: 'Mineral & Chromatic Finishes',
    srv_painting_desc: 'Artisanal limewash, Venetian plaster, matte architectural emulsions, and natural light-responsive pigment curation.',
    srv_renovation_title: 'Renovation',
    srv_renovation_tag: 'Structural & Surface Renewal',
    srv_renovation_desc: 'Layout reconfiguration, partition removal, flooring replacement, wet-room modernization, and heritage restoration.',
    srv_furnishing_title: 'Furnishing',
    srv_furnishing_tag: 'Objects & Tactile Styling',
    srv_furnishing_desc: 'Curated collectible furniture, bespoke upholstered pieces, sculptural lighting, rugs, and architectural drapery.',

    style_modern_title: 'Modern',
    style_modern_sub: 'Clean horizontal planes, expansive glazing & warm timber',
    style_luxury_title: 'Luxury',
    style_luxury_sub: 'Bookmatched marble, brushed bronze & bespoke millwork',
    style_minimal_title: 'Minimal',
    style_minimal_sub: 'Monolithic stone, serene negative space & pure daylight',
    style_classic_title: 'Classic',
    style_classic_sub: 'Heritage proportions, herringbone parquet & refined moldings',
    style_contemporary_title: 'Contemporary',
    style_contemporary_sub: 'Sculptural silhouettes, tactile bouclé & organic warmth',

    color_warm_title: 'Warm Colors',
    color_warm_sub: 'Travertine, sunlit oak, raw sand & brushed bronze',
    color_neutral_title: 'Neutral Colors',
    color_neutral_sub: 'Limestone, chalk plaster, alabaster & dove grey',
    color_dark_title: 'Dark Colors',
    color_dark_sub: 'Nero Marquina, charred oak, obsidian & aged brass',

    swatch_warm_linen: 'Warm Linen',
    swatch_roman_travertine: 'Roman Travertine',
    swatch_brushed_bronze: 'Brushed Bronze',
    swatch_smoked_terracotta: 'Smoked Terracotta',
    swatch_alabaster: 'Alabaster',
    swatch_limestone: 'Limestone',
    swatch_warm_clay: 'Warm Clay',
    swatch_dove_slate: 'Dove Slate',
    swatch_umber_stone: 'Umber Stone',
    swatch_smoked_oak: 'Smoked Oak',
    swatch_charcoal_slate: 'Charcoal Slate',
    swatch_nero_marquina: 'Nero Marquina',

    badge_required: 'Required',
    badge_optional: 'Optional',
    badge_single_selection: 'Single Selection',
    btn_back: 'Back',
    btn_next_step: 'Next Step',
    btn_generate_design: 'Generate Design',
    btn_edit: 'Edit',

    s1_eyebrow: 'Step 01 — Property Foundation',
    s1_title: 'Tell us about your home',
    s1_desc: 'Help us understand your project so our AI can generate accurate recommendations.',
    s1_g1_title: '01. Spatial Dimensions & Location',
    s1_area_label: 'House Area',
    s1_area_placeholder: 'e.g. 240 (10 – 50,000)',
    s1_unit_m2: 'm²',
    s1_unit_sqft: 'sq ft',
    s1_rooms_label: 'Number of Rooms',
    s1_rooms_placeholder: 'e.g. 4',
    s1_location_label: 'Location',
    s1_location_placeholder: 'Damascus, Syria · Amsterdam, Netherlands · Naaldwijk, Netherlands',

    s1_g2_title: '02. Investment & Architectural Baseline',
    s1_budget_label: 'Estimated Budget',
    s1_budget_placeholder: '85000',
    s1_budget_currency: 'USD',
    s1_prop_type_label: 'Property Type',
    s1_prop_type_placeholder: 'Select property type',
    s1_goal_label: 'Project Goal',
    s1_goal_placeholder: 'Describe your vision and project goals…',

    s1_g3_title: '03. Structural Condition',
    s1_cond_new_title: 'New House',
    s1_cond_new_desc: 'Newly constructed architectural shell or blank canvas ready for bespoke layout and finishes.',
    s1_cond_reno_title: 'Needs Renovation',
    s1_cond_reno_desc: 'Existing structure requiring spatial reconfiguration, surface restoration, or modernization.',

    s1_finishing_title: 'Finishing Status',
    s1_finishing_desc: 'Specify the current completion level of the property.',

    s1_upload_title: 'Upload existing property photos',
    s1_upload_sub: 'JPG, JPEG, PNG or WEBP · Drag & drop or click to select',
    s1_load_samples: 'Load Sample Photos',
    s1_remove_photo_aria: 'Remove photo',

    s1_g4_title: '04. Solar Orientation & Aspect',

    err_area_required: 'House Area is required',
    err_area_invalid: 'Please enter a valid house area.',
    err_rooms_required: 'Number of Rooms is required.',
    err_rooms_numeric: 'Please enter numbers only for rooms.',
    err_rooms_min: 'Number of rooms must be at least 1.',
    err_location_required: 'Location is required.',
    err_budget_required: 'Estimated Budget is required.',
    err_budget_numeric: 'Estimated Budget must be a valid number.',
    err_budget_positive: 'Estimated Budget must be greater than 0.',
    err_prop_type_required: 'Property Type is required.',
    err_goal_required: 'Project Vision is required.',
    err_goal_min: 'Please enter at least 10 characters describing your project vision.',
    err_condition_required: 'Please select House Condition.',
    err_photo_type: 'Only JPG, JPEG, PNG, and WEBP images are allowed.',
    err_service_required: 'Please select one service.',
    err_style_required: 'Please choose a design style',
    err_color_required: 'Please select a color preference',

    s2_eyebrow: 'Step 02 — Scope of Consultation',
    s2_title: 'Select your project service',
    s2_desc: "Tailor the architectural and interior discipline to match your home's needs.",
    s2_helper_title: 'Select one service',
    s2_helper_sub: 'Choose the primary architectural discipline for this consultation brief.',
    s2_status_selected: 'Selected',
    s2_status_select: 'Select',

    s3_eyebrow: 'Step 03 — Aesthetic Direction',
    s3_title: 'Design style & color palette',
    s3_desc: 'Define the visual language and material atmosphere for your home.',
    s3_g1_title: '01. Architectural & Interior Style',
    s3_g2_title: '02. Color & Material Preference',

    s4_eyebrow: 'Step 04 — Final Review',
    s4_title: 'Review your project summary',
    s4_desc: 'Confirm your home details, selected service, and design preferences before generating your design.',
    s4_banner_title: 'Architectural Consultation Brief',
    s4_banner_tag: 'Ready for AI Spatial & Aesthetic Synthesis',
    s4_badge_verified: 'Verified Dossier',
    s4_sec1_title: 'Home Information',
    s4_dt_area: 'House Area',
    s4_dt_rooms: 'Number of Rooms',
    s4_dt_location: 'Location',
    s4_dt_budget: 'Estimated Budget',
    s4_dt_prop_type: 'Property Type',
    s4_dt_condition: 'House Condition',
    s4_dt_finishing: 'Finishing Status',
    s4_dt_direction: 'House Direction',
    s4_dt_goal: 'Project Goal',
    s4_not_specified: 'Not specified',
    s4_photos_prefix: 'Uploaded House Photos',
    s4_no_photos: 'No renovation photos uploaded (optional).',
    s4_sec2_title: 'Selected Service',
    s4_no_service: 'No service selected.',
    s4_sec3_title: 'Design Preferences',
    s4_dt_style: 'Preferred Style',
    s4_dt_color: 'Color Preference',
  },
  ar: {
    page_title: 'ARCHORA — إنشاء مشروع | الاستشارة المعمارية',
    brand_subtitle: 'مرسم التصميم والاستشارة المكانية بالذكاء الاصطناعي',
    dir_toggle_rtl: 'من اليمين إلى اليسار',
    theme_dark: 'داكن',
    theme_light: 'فاتح',
    dossier_ref: 'مرجع الملف: ARC-2026-84',
    private_client_onboarding: 'بوابة تسجيل العملاء الخاصة',
    ask_ai_assistant: 'اسأل المساعد الذكي',

    toast_incomplete_title: 'الموجز المعماري غير مكتمل',
    toast_incomplete_message: 'يرجى استكمال جميع المواصفات المطلوبة للمتابعة.',
    toast_step1_incomplete: 'يرجى استكمال جميع الحقول المطلوبة في الخطوة 01.',
    toast_service_required_title: 'اختيار الخدمة مطلوب',
    toast_service_required_msg: 'يرجى اختيار خدمة واحدة.',
    toast_prefs_incomplete_title: 'التفضيلات غير مكتملة',
    toast_prefs_incomplete_msg: 'يرجى اختيار نمط التصميم وتفضيل الألوان.',
    toast_unsupported_format_title: 'صيغة ملف غير مدعومة',
    toast_unsupported_format_msg: 'يرجى رفع صور بصيغة JPG أو JPEG أو PNG أو WEBP فقط.',
    toast_sample_photos_title: 'تمت إضافة صور نموذجية',
    toast_sample_photos_msg: 'تم إرفاق 3 صور مرجعية معمارية بموجز التجديد الخاص بك.',

    redirect_eyebrow: 'تم تسجيل الموجز المعماري',
    redirect_heading: 'جارٍ التوجيه إلى صفحة التصميم المولّد',
    redirect_subtext: 'جارٍ نقل الأبعاد المكانية وتفضيلات المواد ومواصفات المشروع إلى استوديو التوليد في ARCHORA...',
    destination_ready_prefix: 'الوجهة جاهزة:',
    return_to_brief: 'العودة إلى موجز المشروع',
    start_fresh: 'بدء استشارة جديدة',

    step_1_label: 'معلومات المنزل',
    step_1_coord: 'القسم 01 // المعايير المكانية وخصائص العقار',
    step_2_label: 'خدمة المشروع',
    step_2_coord: 'القسم 02 // النطاق المعماري والتخصصات',
    step_3_label: 'تفضيلات التصميم',
    step_3_coord: 'القسم 03 // اللغة الجمالية ولوحة الألوان',
    step_4_label: 'ملخص المشروع',
    step_4_coord: 'القسم 04 // المراجعة النهائية للملف المعماري',

    prop_apartment: 'شقة',
    prop_villa: 'فيلا',
    prop_duplex: 'دوبلكس',
    prop_townhouse: 'تاون هاوس',
    prop_penthouse: 'بنتهاوس',

    finishing_shell_title: 'عظم (هيكل إنشائي)',
    finishing_shell_desc: 'هيكل إنشائي فقط بدون أي أعمال تشطيب داخلية.',
    finishing_semi_title: 'نصف تشطيب',
    finishing_semi_desc: 'أعمال تشطيب مكتملة جزئيًا.',
    finishing_finished_title: 'مُشطّب بالكامل',
    finishing_finished_desc: 'جاهز للسكن مع تشطيبات مكتملة.',

    dir_north: 'الشمال',
    dir_north_east: 'الشمال الشرقي',
    dir_east: 'الشرق',
    dir_south_east: 'الجنوب الشرقي',
    dir_south: 'الجنوب',
    dir_south_west: 'الجنوب الغربي',
    dir_west: 'الغرب',
    dir_north_west: 'الشمال الغربي',

    srv_full_design_title: 'تصميم شامل',
    srv_full_design_tag: 'باقة متكاملة',
    srv_full_design_desc: 'باقة تصميم متكاملة تشمل التصميم الداخلي، والتصميم الخارجي، والتأثيث، والمواد، وتخطيط المساحات.',
    srv_interior_design_title: 'تصميم داخلي',
    srv_interior_design_tag: 'تنسيق المساحات',
    srv_interior_design_desc: 'عمارة داخلية مخصصة، وأعمال نجارة تفصيلية، وملمس الأسطح، والتوازن الصوتي، وانسيابية الحركة بين الغرف.',
    srv_exterior_design_title: 'تصميم خارجي',
    srv_exterior_design_tag: 'الواجهات والمساحات الخارجية',
    srv_exterior_design_desc: 'تصميم الواجهات والمساحات الخارجية وتنسيق الحدائق والتراسات والمظهر المعماري الخارجي.',
    srv_painting_title: 'دهانات وتشطيبات جدارية',
    srv_painting_tag: 'تشطيبات معدنية ولونية',
    srv_painting_desc: 'طلاء جيري حرفي، وجص فينيسي، ومستحلبات معمارية غير لامعة، وتنسيق ألوان متجاوبة مع الضوء الطبيعي.',
    srv_renovation_title: 'تجديد وإعادة تأهيل',
    srv_renovation_tag: 'تجديد إنشائي وسطحي',
    srv_renovation_desc: 'إعادة توزيع المخططات، وإزالة القواطع، واستبدال الأرضيات، وتحديث الحمامات، والترميم.',
    srv_furnishing_title: 'تأثيث وتنسيق أثاث',
    srv_furnishing_tag: 'قطع أثاث ولمسات ملمسية',
    srv_furnishing_desc: 'قطع أثاث مختارة، ومفروشات منجدة حسب الطلب، وإضاءات نحتية، وسجاد، وستائر معمارية.',

    style_modern_title: 'مودرن (Modern)',
    style_modern_sub: 'خطوط أفقية نظيفة، زجاج واسع وخشب دافئ',
    style_luxury_title: 'فاخر (Luxury)',
    style_luxury_sub: 'رخام متناظر، برونز مصقول وأعمال نجارة فاخرة',
    style_minimal_title: 'مينيمال (Minimal)',
    style_minimal_sub: 'حجر متجانس، فراغ هادئ وضوء نهاري نقي',
    style_classic_title: 'كلاسيكي (Classic)',
    style_classic_sub: 'نسب تراثية، باركيه متشابك وتفاصيل كورنيش راقية',
    style_contemporary_title: 'معاصر (Contemporary)',
    style_contemporary_sub: 'أشكال نحتية، أقمشة بوكليه ملمسية ودفء عضوي',

    color_warm_title: 'ألوان دافئة',
    color_warm_sub: 'ترافرتين، بلوط مشمس، رمال طبيعية وبرونز مصقول',
    color_neutral_title: 'ألوان محايدة',
    color_neutral_sub: 'حجر جيري، جبس طباشيري، ألباستر ورمادي ناعم',
    color_dark_title: 'ألوان داكنة',
    color_dark_sub: 'نيرو ماركوينا، بلوط مدخن، أسود عميق ونحاس عتيق',

    swatch_warm_linen: 'كتان دافئ',
    swatch_roman_travertine: 'ترافرتين روماني',
    swatch_brushed_bronze: 'برونز مصقول',
    swatch_smoked_terracotta: 'تيراكوتا مدخن',
    swatch_alabaster: 'ألباستر',
    swatch_limestone: 'حجر جيري',
    swatch_warm_clay: 'طين دافئ',
    swatch_dove_slate: 'رمادي حمامي',
    swatch_umber_stone: 'حجر أمبر',
    swatch_smoked_oak: 'بلوط مدخن',
    swatch_charcoal_slate: 'أردوازي فحمي',
    swatch_nero_marquina: 'نيرو ماركوينا',

    badge_required: 'مطلوب',
    badge_optional: 'اختياري',
    badge_single_selection: 'اختيار فردي',
    btn_back: 'رجوع',
    btn_next_step: 'الخطوة التالية',
    btn_generate_design: 'توليد التصميم',
    btn_edit: 'تعديل',

    s1_eyebrow: 'الخطوة 01 — أساس العقار',
    s1_title: 'أخبرنا عن منزلك',
    s1_desc: 'ساعدنا على فهم مشروعك ليتمكن الذكاء الاصطناعي من تقديم توصيات دقيقة.',
    s1_g1_title: '01. الأبعاد المكانية والموقع',
    s1_area_label: 'مساحة المنزل',
    s1_area_placeholder: 'مثال: 240 (10 – 50,000)',
    s1_unit_m2: 'م²',
    s1_unit_sqft: 'قدم²',
    s1_rooms_label: 'عدد الغرف',
    s1_rooms_placeholder: 'مثال: 4',
    s1_location_label: 'الموقع',
    s1_location_placeholder: 'دمشق، سوريا · أمستردام، هولندا · نالدفايك، هولندا',

    s1_g2_title: '02. الميزانية والأساس المعماري',
    s1_budget_label: 'الميزانية التقديرية',
    s1_budget_placeholder: '85000',
    s1_budget_currency: 'USD',
    s1_prop_type_label: 'نوع العقار',
    s1_prop_type_placeholder: 'اختر نوع العقار',
    s1_goal_label: 'هدف المشروع',
    s1_goal_placeholder: 'صف رؤيتك وأهداف مشروعك…',

    s1_g3_title: '03. الحالة الإنشائية',
    s1_cond_new_title: 'منزل جديد',
    s1_cond_new_desc: 'هيكل معماري جديد أو مساحة أولية جاهزة للتخطيط والتشطيب المخصص.',
    s1_cond_reno_title: 'يحتاج إلى تجديد',
    s1_cond_reno_desc: 'مبنى قائم يتطلب إعادة توزيع للمساحات أو ترميم الأسطح أو تحديثًا.',

    s1_finishing_title: 'حالة التشطيب',
    s1_finishing_desc: 'حدد مستوى الإنجاز الحالي للعقار.',

    s1_upload_title: 'رفع صور العقار الحالية',
    s1_upload_sub: 'JPG أو JPEG أو PNG أو WEBP · اسحب وأفلت أو انقر للاختيار',
    s1_load_samples: 'تحميل صور نموذجية',
    s1_remove_photo_aria: 'إزالة الصورة',

    s1_g4_title: '04. التوجه الشمسي والواجهة',

    err_area_required: 'مساحة المنزل مطلوبة.',
    err_area_invalid: 'يرجى إدخال مساحة منزل صحيحة.',
    err_rooms_required: 'عدد الغرف مطلوب.',
    err_rooms_numeric: 'يرجى إدخال أرقام فقط لعدد الغرف.',
    err_rooms_min: 'يجب أن يكون عدد الغرف 1 على الأقل.',
    err_location_required: 'الموقع مطلوب.',
    err_budget_required: 'الميزانية التقديرية مطلوبة.',
    err_budget_numeric: 'يجب أن تكون الميزانية التقديرية رقمًا صحيحًا.',
    err_budget_positive: 'يجب أن تكون الميزانية التقديرية أكبر من 0.',
    err_prop_type_required: 'نوع العقار مطلوب.',
    err_goal_required: 'رؤية المشروع مطلوبة.',
    err_goal_min: 'يرجى إدخال 10 أحرف على الأقل لوصف رؤية المشروع.',
    err_condition_required: 'يرجى اختيار حالة المنزل.',
    err_photo_type: 'يُسمح فقط بصور JPG وJPEG وPNG وWEBP.',
    err_service_required: 'يرجى اختيار خدمة واحدة.',
    err_style_required: 'يرجى اختيار نمط تصميم.',
    err_color_required: 'يرجى اختيار تفضيل ألوان.',

    s2_eyebrow: 'الخطوة 02 — نطاق الاستشارة',
    s2_title: 'اختر خدمة المشروع',
    s2_desc: 'خصّص التخصص المعماري والتصميم الداخلي بما يتناسب مع احتياجات منزلك.',
    s2_helper_title: 'اختر خدمة واحدة',
    s2_helper_sub: 'اختر التخصص المعماري الرئيسي لهذا الموجز الاستشاري.',
    s2_status_selected: 'محدد',
    s2_status_select: 'اختيار',

    s3_eyebrow: 'الخطوة 03 — التوجه الجمالي',
    s3_title: 'نمط التصميم ولوحة الألوان',
    s3_desc: 'حدد اللغة البصرية وطابع المواد والأجواء الملائمة لمنزلك.',
    s3_g1_title: '01. النمط المعماري والداخلي',
    s3_g2_title: '02. تفضيل الألوان والمواد',

    s4_eyebrow: 'الخطوة 04 — المراجعة النهائية',
    s4_title: 'راجع ملخص مشروعك',
    s4_desc: 'أكّد تفاصيل منزلك والخدمة المختارة وتفضيلات التصميم قبل توليد التصميم.',
    s4_banner_title: 'موجز الاستشارة المعمارية',
    s4_banner_tag: 'جاهز لتوليد التصميم المكاني والجمالي بالذكاء الاصطناعي',
    s4_badge_verified: 'ملف معتمد',
    s4_sec1_title: 'معلومات المنزل',
    s4_dt_area: 'مساحة المنزل',
    s4_dt_rooms: 'عدد الغرف',
    s4_dt_location: 'الموقع',
    s4_dt_budget: 'الميزانية التقديرية',
    s4_dt_prop_type: 'نوع العقار',
    s4_dt_condition: 'حالة المنزل',
    s4_dt_finishing: 'حالة التشطيب',
    s4_dt_direction: 'اتجاه المنزل',
    s4_dt_goal: 'هدف المشروع',
    s4_not_specified: 'غير محدد',
    s4_photos_prefix: 'صور المنزل المرفوعة',
    s4_no_photos: 'لم يتم رفع صور تجديد (اختياري).',
    s4_sec2_title: 'الخدمة المختارة',
    s4_no_service: 'لم يتم اختيار خدمة.',
    s4_sec3_title: 'تفضيلات التصميم',
    s4_dt_style: 'النمط المفضل',
    s4_dt_color: 'تفضيل الألوان',
  },
};

function getInitialLang() {
  const savedLang = localStorage.getItem('archora_lang');
  if (savedLang === 'ar' || savedLang === 'en') return savedLang;
  const savedDir = localStorage.getItem('archora_dir');
  return savedDir === 'rtl' ? 'ar' : 'en';
}

function t(key) {
  const lang = projectState.lang || 'en';
  const dict = I18N_DICTIONARY[lang] || I18N_DICTIONARY.en;
  return dict[key] ?? I18N_DICTIONARY.en[key] ?? '';
}

function getStepMeta() {
  return [
    { num: 1, code: '01', label: t('step_1_label'), coordinate: t('step_1_coord') },
    { num: 2, code: '02', label: t('step_2_label'), coordinate: t('step_2_coord') },
    { num: 3, code: '03', label: t('step_3_label'), coordinate: t('step_3_coord') },
    { num: 4, code: '04', label: t('step_4_label'), coordinate: t('step_4_coord') },
  ];
}

function getPropertyTypes() {
  return [
    { value: 'Apartment', label: t('prop_apartment') },
    { value: 'Villa', label: t('prop_villa') },
    { value: 'Duplex', label: t('prop_duplex') },
    { value: 'Townhouse', label: t('prop_townhouse') },
    { value: 'Penthouse', label: t('prop_penthouse') },
  ];
}

function getFinishingStatusOptions() {
  return [
    {
      value: 'shell',
      title: t('finishing_shell_title'),
      description: t('finishing_shell_desc'),
    },
    {
      value: 'semi_finished',
      title: t('finishing_semi_title'),
      description: t('finishing_semi_desc'),
    },
    {
      value: 'finished',
      title: t('finishing_finished_title'),
      description: t('finishing_finished_desc'),
    },
  ];
}

function getHouseDirections() {
  return [
    { value: 'North', label: t('dir_north') },
    { value: 'North-East', label: t('dir_north_east') },
    { value: 'East', label: t('dir_east') },
    { value: 'South-East', label: t('dir_south_east') },
    { value: 'South', label: t('dir_south') },
    { value: 'South-West', label: t('dir_south_west') },
    { value: 'West', label: t('dir_west') },
    { value: 'North-West', label: t('dir_north_west') },
  ];
}

function getServicesData() {
  return [
    {
      id: 'Full Design',
      title: t('srv_full_design_title'),
      tag: t('srv_full_design_tag'),
      description: t('srv_full_design_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <rect x="14" y="14" width="92" height="56" rx="2" stroke="#4A3525" stroke-width="1.2"/>
        <line x1="14" y1="36" x2="62" y2="36" stroke="#4A3525" stroke-width="1.2"/>
        <line x1="62" y1="14" x2="62" y2="52" stroke="#4A3525" stroke-width="1.2"/>
        <path d="M62 52C71 52 78 45 78 36" stroke="#B28C67" stroke-width="1.2" stroke-dasharray="2 2"/>
        <line x1="42" y1="36" x2="42" y2="70" stroke="#4A3525" stroke-width="1.2"/>
        <circle cx="84" cy="25" r="4" stroke="#B28C67" stroke-width="1.2"/>
      </svg>`,
    },
    {
      id: 'Interior Design',
      title: t('srv_interior_design_title'),
      tag: t('srv_interior_design_tag'),
      description: t('srv_interior_design_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <line x1="12" y1="68" x2="108" y2="68" stroke="#4A3525" stroke-width="1.2"/>
        <path d="M36 14V30" stroke="#B28C67" stroke-width="1.2"/>
        <path d="M27 36C27 31.0294 31.0294 27 36 27C40.9706 27 45 31.0294 45 36H27Z" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="66" y="22" width="26" height="34" rx="13" stroke="#B28C67" stroke-width="1.2"/>
        <path d="M24 54H54V68H24V54Z" stroke="#4A3525" stroke-width="1.2"/>
      </svg>`,
    },
    {
      id: 'Exterior Design',
      title: t('srv_exterior_design_title'),
      tag: t('srv_exterior_design_tag'),
      description: t('srv_exterior_design_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <path d="M20 58L44 30L68 58" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="26" y="42" width="36" height="16" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="39" y="47" width="10" height="11" stroke="#B28C67" stroke-width="1.2"/>
        <line x1="74" y1="58" x2="104" y2="58" stroke="#B28C67" stroke-width="1.2"/>
        <circle cx="86" cy="40" r="7" stroke="#4A3525" stroke-width="1.2"/>
        <line x1="86" y1="47" x2="86" y2="58" stroke="#4A3525" stroke-width="1.2"/>
        <path d="M96 45C99 45 101 49 101 58" stroke="#B28C67" stroke-width="1.2"/>
      </svg>`,
    },
    {
      id: 'Painting',
      title: t('srv_painting_title'),
      tag: t('srv_painting_tag'),
      description: t('srv_painting_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <rect x="24" y="16" width="32" height="52" rx="2" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="44" y="22" width="32" height="46" rx="2" fill="none" stroke="#B28C67" stroke-width="1.2"/>
        <rect x="64" y="28" width="32" height="40" rx="2" fill="none" stroke="#4A3525" stroke-width="1.2"/>
        <circle cx="80" cy="58" r="2.5" fill="#B28C67"/>
      </svg>`,
    },
    {
      id: 'Renovation',
      title: t('srv_renovation_title'),
      tag: t('srv_renovation_tag'),
      description: t('srv_renovation_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <path d="M22 68V28L60 14L98 28V68" stroke="#4A3525" stroke-width="1.2"/>
        <path d="M44 68V42C44 33.1634 51.1634 26 60 26C68.8366 26 76 33.1634 76 42V68" stroke="#B28C67" stroke-width="1.2"/>
        <line x1="16" y1="68" x2="104" y2="68" stroke="#4A3525" stroke-width="1.2"/>
      </svg>`,
    },
    {
      id: 'Furnishing',
      title: t('srv_furnishing_title'),
      tag: t('srv_furnishing_tag'),
      description: t('srv_furnishing_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <path d="M32 46C32 34.9543 40.9543 26 52 26H68C79.0457 26 88 34.9543 88 46V54H32V46Z" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="26" y="54" width="68" height="8" rx="4" stroke="#B28C67" stroke-width="1.2"/>
        <line x1="38" y1="62" x2="35" y2="70" stroke="#4A3525" stroke-width="1.2"/>
        <line x1="82" y1="62" x2="85" y2="70" stroke="#4A3525" stroke-width="1.2"/>
      </svg>`,
    },
  ];
}

function getStylesData() {
  return [
    {
      id: 'Modern',
      title: t('style_modern_title'),
      subtitle: t('style_modern_sub'),
      image: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80',
    },
    {
      id: 'Luxury',
      title: t('style_luxury_title'),
      subtitle: t('style_luxury_sub'),
      image: 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80',
    },
    {
      id: 'Minimal',
      title: t('style_minimal_title'),
      subtitle: t('style_minimal_sub'),
      image: 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=900&q=80',
    },
    {
      id: 'Classic',
      title: t('style_classic_title'),
      subtitle: t('style_classic_sub'),
      image: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=80',
    },
    {
      id: 'Contemporary',
      title: t('style_contemporary_title'),
      subtitle: t('style_contemporary_sub'),
      image: 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=900&q=80',
    },
  ];
}

function getColorPreferences() {
  return [
    {
      id: 'Warm Colors',
      title: t('color_warm_title'),
      subtitle: t('color_warm_sub'),
      swatches: [
        { hex: '#E9E1D6', name: t('swatch_warm_linen') },
        { hex: '#D2B99E', name: t('swatch_roman_travertine') },
        { hex: '#B28C67', name: t('swatch_brushed_bronze') },
        { hex: '#8B6240', name: t('swatch_smoked_terracotta') },
      ],
    },
    {
      id: 'Neutral Colors',
      title: t('color_neutral_title'),
      subtitle: t('color_neutral_sub'),
      swatches: [
        { hex: '#F8F6F2', name: t('swatch_alabaster') },
        { hex: '#E3DFD7', name: t('swatch_limestone') },
        { hex: '#C6C0B6', name: t('swatch_warm_clay') },
        { hex: '#8A847C', name: t('swatch_dove_slate') },
      ],
    },
    {
      id: 'Dark Colors',
      title: t('color_dark_title'),
      subtitle: t('color_dark_sub'),
      swatches: [
        { hex: '#5A534A', name: t('swatch_umber_stone') },
        { hex: '#3A3631', name: t('swatch_smoked_oak') },
        { hex: '#2D2A26', name: t('swatch_charcoal_slate') },
        { hex: '#1B1917', name: t('swatch_nero_marquina') },
      ],
    },
  ];
}

const SAMPLE_RENOVATION_PHOTOS = [
  { name: 'Living_Room_South_Elevation.jpg', url: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=400&q=75' },
  { name: 'Kitchen_Existing_Layout.jpg', url: 'https://images.unsplash.com/photo-1556912173-3bb406ef7e77?auto=format&fit=crop&w=400&q=75' },
  { name: 'Primary_Suite_Window_Wall.jpg', url: 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=400&q=75' },
];

const ALLOWED_IMAGE_MIMES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
const ALLOWED_IMAGE_EXT = /\.(jpe?g|png|webp)$/i;

const initialLang = getInitialLang();

const projectState = {
  theme: localStorage.getItem('archora_theme') || 'light',
  lang: initialLang,
  dir: initialLang === 'ar' ? 'rtl' : 'ltr',
  currentStep: 1,
  houseArea: '',
  areaUnit: 'm²',
  numberOfRooms: '',
  location: '',
  budget: '',
  houseCondition: '',
  finishingStatus: '',
  propertyType: '',
  projectGoal: '',
  houseDirection: '',
  uploadedPhotos: [],
  selectedService: '',
  preferredStyle: '',
  colorPreference: '',
  validationErrors: {},
};

let realUploadFiles = [];
let toastTimeout = null;

// =========================================================================
// DARK / LIGHT MODE, LANGUAGE SWITCH (EN | عربي) & STEPPER CONTROLLERS
// =========================================================================

function applyTheme(theme) {
  projectState.theme = theme === 'dark' ? 'dark' : 'light';
  localStorage.setItem('archora_theme', projectState.theme);
  document.documentElement.setAttribute('data-theme', projectState.theme);

  const label = document.getElementById('themeToggleLabel');
  const moon = document.getElementById('themeIconMoon');
  const sun = document.getElementById('themeIconSun');
  const btn = document.getElementById('themeToggleBtn');

  if (projectState.theme === 'dark') {
    if (label) label.textContent = t('theme_light');
    moon?.classList.add('hidden');
    sun?.classList.remove('hidden');
    btn?.classList.add('is-active');
  } else {
    if (label) label.textContent = t('theme_dark');
    moon?.classList.remove('hidden');
    sun?.classList.add('hidden');
    btn?.classList.remove('is-active');
  }
}

function applyStaticTranslations() {
  const dict = I18N_DICTIONARY[projectState.lang] || I18N_DICTIONARY.en;

  document.title = dict.page_title || document.title;

  document.querySelectorAll('[data-i18n]').forEach((el) => {
    const key = el.dataset.i18n;
    if (key && dict[key] !== undefined) {
      el.textContent = dict[key];
    }
  });

  document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
    const key = el.dataset.i18nPlaceholder;
    if (key && dict[key] !== undefined) {
      el.setAttribute('placeholder', dict[key]);
    }
  });

  document.querySelectorAll('[data-i18n-aria-label]').forEach((el) => {
    const key = el.dataset.i18nAriaLabel;
    if (key && dict[key] !== undefined) {
      el.setAttribute('aria-label', dict[key]);
    }
  });

  applyTheme(projectState.theme);
}

function applyLanguage(lang) {
  const isArabic = lang === 'ar';
  const dir = isArabic ? 'rtl' : 'ltr';

  projectState.lang = isArabic ? 'ar' : 'en';
  projectState.dir = dir;

  localStorage.setItem('archora_lang', projectState.lang);
  localStorage.setItem('archora_dir', dir);

  document.documentElement.setAttribute('lang', projectState.lang);
  document.documentElement.setAttribute('dir', dir);

  const label = document.getElementById('dirToggleLabel');
  const btn = document.getElementById('dirToggleBtn');
  const enBtn = document.getElementById('langSwitchEn');
  const arBtn = document.getElementById('langSwitchAr');

  if (label) {
    label.textContent = isArabic ? 'عربي' : 'EN';
  }

  if (btn) {
    btn.classList.toggle('is-active', isArabic);
  }

  if (enBtn) {
    enBtn.classList.toggle('is-active', !isArabic);
    enBtn.setAttribute('aria-pressed', String(!isArabic));
  }

  if (arBtn) {
    arBtn.classList.toggle('is-active', isArabic);
    arBtn.setAttribute('aria-pressed', String(isArabic));
  }

  applyStaticTranslations();
}

function applyDirection(dir) {
  applyLanguage(dir === 'rtl' ? 'ar' : 'en');
}

function getArrows() {
  const isRtl = projectState.dir === 'rtl';
  return {
    next: isRtl ? '←' : '→',
    back: isRtl ? '→' : '←',
  };
}

// =========================================================================
// UTILITIES & VALIDATION (TRIGGERED ONLY ON NEXT STEP / GENERATE DESIGN)
// =========================================================================

function showAtelierToast(title, message) {
  const toast = document.getElementById('atelier-toast');
  document.getElementById('toast-title').textContent = title;
  document.getElementById('toast-message').textContent = message;
  toast.classList.add('is-visible');
  clearTimeout(toastTimeout);
  toastTimeout = setTimeout(() => {
    toast.classList.remove('is-visible');
  }, 4000);
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function getFinishingLabel(val) {
  const found = getFinishingStatusOptions().find((opt) => opt.value === val);
  return found ? found.title : '';
}

function getPropertyTypeLabel(val) {
  const found = getPropertyTypes().find((opt) => opt.value === val);
  return found ? found.label : val;
}

function getHouseDirectionLabel(val) {
  const found = getHouseDirections().find((opt) => opt.value === val);
  return found ? found.label : val;
}

function getServiceLabel(id) {
  const found = getServicesData().find((s) => s.id === id);
  return found ? found.title : id;
}

function getStyleLabel(id) {
  const found = getStylesData().find((s) => s.id === id);
  return found ? found.title : id;
}

function getColorPreferenceLabel(id) {
  const found = getColorPreferences().find((c) => c.id === id);
  return found ? found.title : id;
}

function validateHouseAreaValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return t('err_area_required');
  if (!/^\d+(\.\d+)?$/.test(trimmed)) return t('err_area_invalid');
  const num = Number(trimmed);
  if (Number.isNaN(num) || num < 10 || num > 50000) return t('err_area_invalid');
  return '';
}

function validateRoomsValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return t('err_rooms_required');
  if (!/^\d+$/.test(trimmed)) return t('err_rooms_numeric');
  const num = Number(trimmed);
  if (Number.isNaN(num) || num < 1) return t('err_rooms_min');
  return '';
}

function validateLocationValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return t('err_location_required');
  return '';
}

function validateBudgetValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return t('err_budget_required');
  if (!/^\d+(\.\d+)?$/.test(trimmed)) return t('err_budget_numeric');
  const num = Number(trimmed);
  if (Number.isNaN(num) || num <= 0) return t('err_budget_positive');
  return '';
}

function validateProjectGoalValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return t('err_goal_required');
  if (trimmed.length < 10) return t('err_goal_min');
  return '';
}

function validateStep1() {
  const errors = {};

  const areaErr = validateHouseAreaValue(projectState.houseArea);
  if (areaErr) errors.houseArea = areaErr;

  const roomsErr = validateRoomsValue(projectState.numberOfRooms);
  if (roomsErr) errors.numberOfRooms = roomsErr;

  const locErr = validateLocationValue(projectState.location);
  if (locErr) errors.location = locErr;

  const budgetErr = validateBudgetValue(projectState.budget);
  if (budgetErr) errors.budget = budgetErr;

  if (!projectState.propertyType) errors.propertyType = t('err_prop_type_required');

  const goalErr = validateProjectGoalValue(projectState.projectGoal);
  if (goalErr) errors.projectGoal = goalErr;

  if (!projectState.houseCondition) errors.houseCondition = t('err_condition_required');

  if (realUploadFiles.length > 0) {
    const invalidFile = realUploadFiles.some(
      (f) => !ALLOWED_IMAGE_MIMES.includes((f.type || '').toLowerCase()) && !ALLOWED_IMAGE_EXT.test(f.name)
    );
    if (invalidFile) {
      errors.uploadedPhotos = t('err_photo_type');
    }
  }

  projectState.validationErrors = errors;
  return Object.keys(errors).length === 0;
}

function validateStep2() {
  if (!projectState.selectedService) {
    projectState.validationErrors.selectedService = t('err_service_required');
    return false;
  }
  delete projectState.validationErrors.selectedService;
  return true;
}

function validateStep3() {
  let valid = true;
  if (!projectState.preferredStyle) {
    projectState.validationErrors.preferredStyle = t('err_style_required');
    valid = false;
  } else {
    delete projectState.validationErrors.preferredStyle;
  }

  if (!projectState.colorPreference) {
    projectState.validationErrors.colorPreference = t('err_color_required');
    valid = false;
  } else {
    delete projectState.validationErrors.colorPreference;
  }
  return valid;
}

function validateAllBeforeGenerate() {
  projectState.validationErrors = {};
  const s1 = validateStep1();
  const s2 = validateStep2();
  const s3 = validateStep3();

  if (!s1) return { ok: false, step: 1, message: t('toast_step1_incomplete') };
  if (!s2) return { ok: false, step: 2, message: t('err_service_required') };
  if (!s3) return { ok: false, step: 3, message: t('toast_prefs_incomplete_msg') };
  return { ok: true };
}

function syncBackendPayload() {
  const payloadEl = document.getElementById('archoraPayloadInput');
  if (!payloadEl) return;

  payloadEl.value = JSON.stringify({
    area: projectState.houseArea ? Number(projectState.houseArea) : null,
    area_unit: projectState.areaUnit,
    numberofrooms: projectState.numberOfRooms ? Number(projectState.numberOfRooms) : null,
    location: projectState.location.trim(),
    budget: projectState.budget ? Number(projectState.budget) : null,
    floor_type: projectState.propertyType,
    project_goal: projectState.projectGoal.trim(),
    house_condition: projectState.houseCondition,
    finishing_status: projectState.finishingStatus || null,
    house_direction: projectState.houseDirection,
    service_type: projectState.selectedService,
    preferred_style: projectState.preferredStyle,
    preferredstyle: projectState.preferredStyle,
    color_preference: projectState.colorPreference,
  });
}

// =========================================================================
// RENDERERS
// =========================================================================

function renderStepper() {
  const nav = document.getElementById('stepper-nav');
  const mobileNum = document.getElementById('mobile-step-num');
  const coordEl = document.getElementById('section-coordinate');
  const stepMeta = getStepMeta();

  const activeMeta = stepMeta.find((s) => s.num === projectState.currentStep);
  if (mobileNum) mobileNum.textContent = activeMeta.code;
  if (coordEl) coordEl.textContent = activeMeta.coordinate;

  nav.innerHTML = stepMeta.map((step, idx) => {
    const isActive = step.num === projectState.currentStep;
    const isCompleted = step.num < projectState.currentStep;

    return `
      <li class="stepper-item">
        <button
          type="button"
          data-jump-step="${step.num}"
          ${isCompleted ? '' : 'disabled'}
          class="stepper-btn ${isActive ? 'is-active-step' : ''} ${isCompleted ? 'can-jump' : ''}"
        >
          <span class="step-circle ${isActive ? 'is-active' : isCompleted ? 'is-completed' : ''}">
            ${isCompleted
              ? `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>`
              : step.code}
          </span>
          <span class="step-text ${isActive ? 'is-active' : isCompleted ? 'is-completed' : ''}">
            ${step.label}
          </span>
        </button>
        ${idx < stepMeta.length - 1 ? `<div class="step-connector ${isCompleted ? 'is-completed' : ''}"></div>` : ''}
      </li>
    `;
  }).join('');
}

function renderStep1() {
  const err = projectState.validationErrors;
  const arrows = getArrows();
  const isRenovation = projectState.houseCondition === 'Needs Renovation';
  const propertyTypes = getPropertyTypes();
  const finishingOptions = getFinishingStatusOptions();
  const houseDirections = getHouseDirections();

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">${t('s1_eyebrow')}</span>
        <h1 class="step-main-title">${t('s1_title')}</h1>
        <p class="step-description">
          ${t('s1_desc')}
        </p>
      </div>

      <div class="atelier-panel step1-stack">
        <div>
          <div class="group-header">
            <h2 class="group-title">${t('s1_g1_title')}</h2>
            <span class="group-badge">${t('badge_required')}</span>
          </div>

          <div class="grid-3">
            <div>
              <label for="houseAreaInput" class="field-label">
                ${t('s1_area_label')} <span class="required-star">*</span>
              </label>
              <div class="area-box ${err.houseArea ? 'has-error' : ''}">
                <input
                  id="houseAreaInput"
                  name="house_area"
                  type="text"
                  inputmode="decimal"
                  placeholder="${escapeHtml(t('s1_area_placeholder'))}"
                  value="${escapeHtml(projectState.houseArea)}"
                  class="area-input"
                />
                <div class="unit-switch">
                  <button type="button" data-unit="m²" class="unit-btn ${projectState.areaUnit === 'm²' ? 'is-active' : ''}">${t('s1_unit_m2')}</button>
                  <button type="button" data-unit="sq ft" class="unit-btn ${projectState.areaUnit === 'sq ft' ? 'is-active' : ''}">${t('s1_unit_sqft')}</button>
                </div>
              </div>
              <input type="hidden" name="area_unit" value="${escapeHtml(projectState.areaUnit)}" />
              ${err.houseArea ? `<p class="error-text">${err.houseArea}</p>` : ''}
            </div>

            <div>
              <label for="roomsInput" class="field-label">
                ${t('s1_rooms_label')} <span class="required-star">*</span>
              </label>
              <input
                id="roomsInput"
                name="number_of_rooms"
                type="number"
                min="1"
                step="1"
                inputmode="numeric"
                placeholder="${escapeHtml(t('s1_rooms_placeholder'))}"
                value="${escapeHtml(projectState.numberOfRooms)}"
                class="field-input ${err.numberOfRooms ? 'has-error' : ''}"
              />
              ${err.numberOfRooms ? `<p class="error-text">${err.numberOfRooms}</p>` : ''}
            </div>

            <div>
              <label for="locationInput" class="field-label">
                ${t('s1_location_label')} <span class="required-star">*</span>
              </label>
              <input
                id="locationInput"
                name="location"
                type="text"
                placeholder="${escapeHtml(t('s1_location_placeholder'))}"
                value="${escapeHtml(projectState.location)}"
                class="field-input ${err.location ? 'has-error' : ''}"
              />
              ${err.location ? `<p class="error-text">${err.location}</p>` : ''}
            </div>
          </div>
        </div>

        <div>
          <div class="group-header">
            <h2 class="group-title">${t('s1_g2_title')}</h2>
            <span class="group-badge">${t('badge_required')}</span>
          </div>

          <div class="grid-3">
            <div>
              <label for="budgetInput" class="field-label">
                ${t('s1_budget_label')} <span class="required-star">*</span>
              </label>
              <div class="area-box ${err.budget ? 'has-error' : ''}">
                <input
                  id="budgetInput"
                  name="budget"
                  type="number"
                  min="1"
                  step="any"
                  inputmode="decimal"
                  placeholder="${escapeHtml(t('s1_budget_placeholder'))}"
                  value="${escapeHtml(projectState.budget)}"
                  class="area-input"
                />
                <div class="unit-switch">
                  <span class="budget-fixed-unit" aria-hidden="true">${t('s1_budget_currency')}</span>
                </div>
              </div>
              ${err.budget ? `<p class="error-text">${err.budget}</p>` : ''}
            </div>

            <div>
              <label for="propertyTypeSelect" class="field-label">
                ${t('s1_prop_type_label')} <span class="required-star">*</span>
              </label>
              <select id="propertyTypeSelect" name="property_type" class="field-select ${err.propertyType ? 'has-error' : ''}">
                <option value="" disabled ${!projectState.propertyType ? 'selected' : ''}>${t('s1_prop_type_placeholder')}</option>
                ${propertyTypes.map((p) => `<option value="${escapeHtml(p.value)}" ${projectState.propertyType === p.value ? 'selected' : ''}>${escapeHtml(p.label)}</option>`).join('')}
              </select>
              ${err.propertyType ? `<p class="error-text">${err.propertyType}</p>` : ''}
            </div>

            <div>
              <label for="goalTextarea" class="field-label">
                ${t('s1_goal_label')} <span class="required-star">*</span>
              </label>
              <textarea
                id="goalTextarea"
                name="project_goal"
                rows="3"
                placeholder="${escapeHtml(t('s1_goal_placeholder'))}"
                class="field-input ${err.projectGoal ? 'has-error' : ''}"
              >${escapeHtml(projectState.projectGoal)}</textarea>
              ${err.projectGoal ? `<p class="error-text">${err.projectGoal}</p>` : ''}
            </div>
          </div>
        </div>

        <div>
          <div class="group-header">
            <h2 class="group-title">${t('s1_g3_title')}</h2>
            <span class="group-badge">${t('badge_required')}</span>
          </div>

          <div class="grid-2">
            <button
              type="button"
              data-condition="New House"
              class="condition-card ${projectState.houseCondition === 'New House' ? 'is-active' : ''} ${err.houseCondition ? 'has-error' : ''}"
            >
              <div class="condition-icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                  <path d="M3 10.5L12 3L21 10.5V20C21 20.55 20.55 21 20 21H4C3.45 21 3 20.55 3 20V10.5Z" />
                  <path d="M9 21V13H15V21" stroke="#B28C67" />
                </svg>
              </div>
              <div style="flex:1">
                <div class="condition-top">
                  <span class="condition-title">${t('s1_cond_new_title')}</span>
                  <span class="radio-ring ${projectState.houseCondition === 'New House' ? 'is-active' : ''}">
                    ${projectState.houseCondition === 'New House' ? '<span class="radio-dot"></span>' : ''}
                  </span>
                </div>
                <p class="condition-desc">${t('s1_cond_new_desc')}</p>
              </div>
            </button>

            <button
              type="button"
              data-condition="Needs Renovation"
              class="condition-card ${projectState.houseCondition === 'Needs Renovation' ? 'is-active' : ''} ${err.houseCondition ? 'has-error' : ''}"
            >
              <div class="condition-icon-box">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                  <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                </svg>
              </div>
              <div style="flex:1">
                <div class="condition-top">
                  <span class="condition-title">${t('s1_cond_reno_title')}</span>
                  <span class="radio-ring ${projectState.houseCondition === 'Needs Renovation' ? 'is-active' : ''}">
                    ${projectState.houseCondition === 'Needs Renovation' ? '<span class="radio-dot"></span>' : ''}
                  </span>
                </div>
                <p class="condition-desc">${t('s1_cond_reno_desc')}</p>
              </div>
            </button>
          </div>
          <input type="hidden" name="house_condition" value="${escapeHtml(projectState.houseCondition)}" />
          ${err.houseCondition ? `<p class="error-text">${err.houseCondition}</p>` : ''}

          <div class="finishing-subgroup">
            <div class="finishing-header">
              <h3 class="finishing-title">${t('s1_finishing_title')}</h3>
              <span class="group-badge optional">${t('badge_single_selection')}</span>
            </div>
            <p class="finishing-desc">${t('s1_finishing_desc')}</p>

            <div class="grid-3">
              ${finishingOptions.map((opt) => {
                const isSelected = projectState.finishingStatus === opt.value;
                return `
                  <button
                    type="button"
                    data-finishing="${escapeHtml(opt.value)}"
                    class="condition-card ${isSelected ? 'is-active' : ''}"
                  >
                    <div class="condition-icon-box">
                      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M3 10h18" stroke="#B28C67" />
                      </svg>
                    </div>
                    <div style="flex:1">
                      <div class="condition-top">
                        <span class="condition-title">${escapeHtml(opt.title)}</span>
                        <span class="radio-ring ${isSelected ? 'is-active' : ''}">
                          ${isSelected ? '<span class="radio-dot"></span>' : ''}
                        </span>
                      </div>
                      <p class="condition-desc">${escapeHtml(opt.description)}</p>
                    </div>
                  </button>
                `;
              }).join('')}
            </div>
            <input type="hidden" name="finishing_status" value="${escapeHtml(projectState.finishingStatus)}" />
          </div>

          ${isRenovation ? `
            <div class="renovation-upload-box" style="margin-top:1rem;">
              <div id="dropzone-area" class="dropzone-area">
                <input id="photoFileInput" name="house_photos[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple class="hidden" />
                <p class="upload-title">${t('s1_upload_title')}</p>
                <p class="upload-sub">${t('s1_upload_sub')}</p>
                <button type="button" id="loadSamplePhotosBtn" class="btn-outline-sm" style="margin-top:0.5rem;">${t('s1_load_samples')}</button>
              </div>
              ${err.uploadedPhotos ? `<p class="error-text">${err.uploadedPhotos}</p>` : ''}
              ${projectState.uploadedPhotos.length > 0 ? `
                <div class="photos-grid" style="margin-top:0.75rem;">
                  ${projectState.uploadedPhotos.map((p, idx) => `
                    <div class="photo-thumb">
                      <img src="${p.url}" alt="${escapeHtml(p.name)}" />
                      <button type="button" data-remove-photo="${idx}" class="photo-remove-btn" aria-label="${escapeHtml(t('s1_remove_photo_aria'))}">×</button>
                    </div>
                  `).join('')}
                </div>
              ` : ''}
            </div>
          ` : ''}
        </div>

        <div>
          <div class="group-header">
            <h2 class="group-title">${t('s1_g4_title')}</h2>
            <span class="group-badge optional">${t('badge_optional')}</span>
          </div>
          <div class="directions-row">
            ${houseDirections.map((dir) => `
              <button type="button" data-direction="${escapeHtml(dir.value)}" class="direction-btn ${projectState.houseDirection === dir.value ? 'is-active' : ''}">
                ${escapeHtml(dir.label)}
              </button>
            `).join('')}
          </div>
          <input type="hidden" name="house_direction" value="${escapeHtml(projectState.houseDirection)}" />
        </div>
      </div>

      <div class="actions-bar end-aligned">
        <button type="button" id="step1NextBtn" class="btn-next">
          <span>${t('btn_next_step')}</span>
          <span>${arrows.next}</span>
        </button>
      </div>
    </section>
  `;
}

function renderStep2() {
  const err = projectState.validationErrors;
  const arrows = getArrows();
  const servicesData = getServicesData();

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">${t('s2_eyebrow')}</span>
        <h1 class="step-main-title">${t('s2_title')}</h1>
        <p class="step-description">
          ${t('s2_desc')}
        </p>
      </div>

      <div class="services-helper-box">
        <p class="services-helper-title">${t('s2_helper_title')}</p>
        <p class="services-helper-sub">${t('s2_helper_sub')}</p>
      </div>

      <div class="services-grid">
        ${servicesData.map((srv) => {
          const isSelected = projectState.selectedService === srv.id;
          return `
            <button
              type="button"
              data-service="${escapeHtml(srv.id)}"
              class="service-card ${isSelected ? 'is-active' : ''}"
            >
              <div>
                <div class="service-top">
                  <span class="service-tag">${escapeHtml(srv.tag)}</span>
                  <span class="check-circle ${isSelected ? 'is-active' : ''}">
                    ${isSelected
                      ? `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`
                      : ''}
                  </span>
                </div>
                <div class="service-illustration">${srv.svg}</div>
                <h2 class="service-title">${escapeHtml(srv.title)}</h2>
                <p class="service-desc">${escapeHtml(srv.description)}</p>
              </div>
              <div class="service-footer">
                <span class="service-status ${isSelected ? 'is-active' : ''}">
                  ${isSelected ? t('s2_status_selected') : t('s2_status_select')}
                </span>
                <span>${arrows.next}</span>
              </div>
            </button>
          `;
        }).join('')}
      </div>

      <input type="hidden" name="service_type" value="${escapeHtml(projectState.selectedService)}" />
      ${err.selectedService ? `<p class="error-text" style="margin-top:0.75rem">${err.selectedService}</p>` : ''}

      <div class="actions-bar">
        <button type="button" id="step2BackBtn" class="btn-back">
          <span>${arrows.back}</span>
          <span>${t('btn_back')}</span>
        </button>
        <button type="button" id="step2NextBtn" class="btn-next">
          <span>${t('btn_next_step')}</span>
          <span>${arrows.next}</span>
        </button>
      </div>
    </section>
  `;
}

function renderStep3() {
  const err = projectState.validationErrors;
  const arrows = getArrows();
  const stylesData = getStylesData();
  const colorPreferences = getColorPreferences();

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">${t('s3_eyebrow')}</span>
        <h1 class="step-main-title">${t('s3_title')}</h1>
        <p class="step-description">
          ${t('s3_desc')}
        </p>
      </div>

      <div class="styles-section">
        <div class="section-subbar">
          <h2 class="group-title">${t('s3_g1_title')}</h2>
          <span class="group-badge">${t('badge_required')}</span>
        </div>

        <div class="styles-grid">
          ${stylesData.map((style) => {
            const isSelected = projectState.preferredStyle === style.id;
            return `
              <button
                type="button"
                data-style="${escapeHtml(style.id)}"
                class="style-card ${isSelected ? 'is-active' : ''}"
              >
                <div class="style-media">
                  <img src="${style.image}" alt="${escapeHtml(style.title)}" loading="lazy" />
                  <div class="style-scrim"></div>
                  <div class="style-check ${isSelected ? 'is-active' : ''}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                  </div>
                  <div class="style-caption">
                    <h3 class="style-title">${escapeHtml(style.title)}</h3>
                    <p class="style-sub">${escapeHtml(style.subtitle)}</p>
                  </div>
                </div>
              </button>
            `;
          }).join('')}
        </div>
        <input type="hidden" name="preferred_style" value="${escapeHtml(projectState.preferredStyle)}" />
        ${err.preferredStyle ? `<p class="error-text" style="margin-top:0.5rem">${err.preferredStyle}</p>` : ''}
      </div>

      <div class="atelier-panel">
        <div class="section-subbar">
          <h2 class="group-title">${t('s3_g2_title')}</h2>
          <span class="group-badge">${t('badge_required')}</span>
        </div>

        <div class="swatches-grid">
          ${colorPreferences.map((pref) => {
            const isSelected = projectState.colorPreference === pref.id;
            return `
              <button
                type="button"
                data-color-pref="${escapeHtml(pref.id)}"
                class="swatch-card ${isSelected ? 'is-active' : ''}"
              >
                <div class="swatch-top">
                  <div class="swatch-dots">
                    ${pref.swatches.map((sw) => `<span class="swatch-dot" style="background-color:${sw.hex}" title="${escapeHtml(sw.name)}"></span>`).join('')}
                  </div>
                  <span class="radio-ring ${isSelected ? 'is-active' : ''}">
                    ${isSelected ? '<span class="radio-dot"></span>' : ''}
                  </span>
                </div>
                <h3 class="swatch-title">${escapeHtml(pref.title)}</h3>
                <p class="swatch-sub">${escapeHtml(pref.subtitle)}</p>
                <div class="swatch-tags">
                  ${pref.swatches.map((sw) => `<span class="swatch-tag">${escapeHtml(sw.name)}</span>`).join('')}
                </div>
              </button>
            `;
          }).join('')}
        </div>
        <input type="hidden" name="color_preference" value="${escapeHtml(projectState.colorPreference)}" />
        ${err.colorPreference ? `<p class="error-text" style="margin-top:0.5rem">${err.colorPreference}</p>` : ''}
      </div>

      <div class="actions-bar">
        <button type="button" id="step3BackBtn" class="btn-back">
          <span>${arrows.back}</span>
          <span>${t('btn_back')}</span>
        </button>
        <button type="button" id="step3NextBtn" class="btn-next">
          <span>${t('btn_next_step')}</span>
          <span>${arrows.next}</span>
        </button>
      </div>
    </section>
  `;
}

function renderStep4() {
  const arrows = getArrows();
  const selectedPalette = getColorPreferences().find((c) => c.id === projectState.colorPreference);
  const selectedStyleObj = getStylesData().find((s) => s.id === projectState.preferredStyle);
  const finishingLabel = getFinishingLabel(projectState.finishingStatus);
  const propertyTypeLabel = getPropertyTypeLabel(projectState.propertyType);
  const houseDirectionLabel = getHouseDirectionLabel(projectState.houseDirection);
  const serviceLabel = getServiceLabel(projectState.selectedService);
  const styleLabel = getStyleLabel(projectState.preferredStyle);
  const colorLabel = getColorPreferenceLabel(projectState.colorPreference);

  const budgetDisplay = projectState.budget
    ? `${escapeHtml(projectState.budget)} ${t('s1_budget_currency')}`
    : '—';

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">${t('s4_eyebrow')}</span>
        <h1 class="step-main-title">${t('s4_title')}</h1>
        <p class="step-description">
          ${t('s4_desc')}
        </p>
      </div>

      <div class="dossier-card">
        <div class="dossier-banner">
          <div>
            <p class="dossier-banner-title">${t('s4_banner_title')}</p>
            <p class="dossier-banner-tag">${t('s4_banner_tag')}</p>
          </div>
          <span class="group-badge optional">${t('s4_badge_verified')}</span>
        </div>

        <div class="dossier-body">
          <div>
            <div class="dossier-sec-header">
              <h2 class="dossier-sec-title">${t('s4_sec1_title')}</h2>
              <button type="button" data-edit-step="1" class="edit-sec-btn">${t('btn_edit')}</button>
            </div>

            <div class="grid-3" style="gap:1rem;">
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_area')}</dt>
                <dd class="summary-dd-serif">${projectState.houseArea ? `${escapeHtml(projectState.houseArea)} ${escapeHtml(projectState.areaUnit)}` : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_rooms')}</dt>
                <dd class="summary-dd-serif">${projectState.numberOfRooms ? escapeHtml(projectState.numberOfRooms) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_location')}</dt>
                <dd class="summary-dd-serif">${projectState.location ? escapeHtml(projectState.location) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_budget')}</dt>
                <dd class="summary-dd-serif">${budgetDisplay}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_prop_type')}</dt>
                <dd class="summary-dd-serif">${projectState.propertyType ? escapeHtml(propertyTypeLabel) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_condition')}</dt>
                <dd class="summary-dd-serif">${projectState.houseCondition ? escapeHtml(projectState.houseCondition) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_finishing')}</dt>
                <dd class="summary-dd-serif">${finishingLabel ? escapeHtml(finishingLabel) : t('s4_not_specified')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_direction')}</dt>
                <dd class="summary-dd-serif">${projectState.houseDirection ? escapeHtml(houseDirectionLabel) : t('s4_not_specified')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_goal')}</dt>
                <dd class="summary-dd-text">${projectState.projectGoal ? escapeHtml(projectState.projectGoal) : '—'}</dd>
              </div>
            </div>

            ${projectState.houseCondition === 'Needs Renovation' ? `
              <div style="margin-top:1rem;">
                <p class="summary-dt" style="margin-bottom:0.5rem;">${t('s4_photos_prefix')} (${projectState.uploadedPhotos.length})</p>
                ${projectState.uploadedPhotos.length > 0 ? `
                  <div class="photos-grid">
                    ${projectState.uploadedPhotos.map((p) => `
                      <div class="photo-thumb">
                        <img src="${p.url}" alt="${escapeHtml(p.name)}" />
                        <div class="photo-overlay"></div>
                        <span class="photo-name">${escapeHtml(p.name)}</span>
                      </div>
                    `).join('')}
                  </div>
                ` : `<p class="upload-sub">${t('s4_no_photos')}</p>`}
              </div>
            ` : ''}
          </div>

          <div>
            <div class="dossier-sec-header">
              <h2 class="dossier-sec-title">${t('s4_sec2_title')}</h2>
              <button type="button" data-edit-step="2" class="edit-sec-btn">${t('btn_edit')}</button>
            </div>
            ${projectState.selectedService ? `
              <div class="service-chips">
                <span class="service-chip">
                  <span class="meta-dot"></span>
                  <span>${escapeHtml(serviceLabel)}</span>
                </span>
              </div>
            ` : `<p class="error-text">${t('s4_no_service')}</p>`}
          </div>

          <div>
            <div class="dossier-sec-header">
              <h2 class="dossier-sec-title">${t('s4_sec3_title')}</h2>
              <button type="button" data-edit-step="3" class="edit-sec-btn">${t('btn_edit')}</button>
            </div>

            <div class="grid-2" style="gap:1rem;">
              <div class="pref-summary-card">
                <div>
                  <dt class="summary-dt">${t('s4_dt_style')}</dt>
                  <dd class="summary-dd-serif">${projectState.preferredStyle ? escapeHtml(styleLabel) : '—'}</dd>
                  ${selectedStyleObj ? `<p class="upload-sub">${escapeHtml(selectedStyleObj.subtitle)}</p>` : ''}
                </div>
              </div>

              <div class="pref-summary-card">
                <div>
                  <dt class="summary-dt">${t('s4_dt_color')}</dt>
                  <dd class="summary-dd-serif">${projectState.colorPreference ? escapeHtml(colorLabel) : '—'}</dd>
                  ${selectedPalette ? `<p class="upload-sub">${escapeHtml(selectedPalette.subtitle)}</p>` : ''}
                </div>
                ${selectedPalette ? `
                  <div class="mini-swatches">
                    ${selectedPalette.swatches.map((sw) => `<span class="mini-swatch" style="background-color:${sw.hex}" title="${escapeHtml(sw.name)}"></span>`).join('')}
                  </div>
                ` : ''}
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="actions-bar">
        <button type="button" id="step4BackBtn" class="btn-back">
          <span>${arrows.back}</span>
          <span>${t('btn_back')}</span>
        </button>
        <button type="button" id="generateDesignBtn" class="btn-generate">
          <span>${t('btn_generate_design')}</span>
          <span>✦</span>
        </button>
      </div>
    </section>
  `;
}

function renderCurrentStep() {
  renderStepper();
  const container = document.getElementById('step-container');
  if (projectState.currentStep === 1) container.innerHTML = renderStep1();
  if (projectState.currentStep === 2) container.innerHTML = renderStep2();
  if (projectState.currentStep === 3) container.innerHTML = renderStep3();
  if (projectState.currentStep === 4) container.innerHTML = renderStep4();
  attachStepListeners();
  syncBackendPayload();
}

function goToStep(stepNum) {
  projectState.currentStep = stepNum;
  renderCurrentStep();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// =========================================================================
// STEP EVENT LISTENERS
// =========================================================================

function handlePhotoFiles(fileList) {
  if (!fileList || !fileList.length) return;
  Array.from(fileList).forEach((file) => {
    const validMime = ALLOWED_IMAGE_MIMES.includes((file.type || '').toLowerCase());
    const validExt = ALLOWED_IMAGE_EXT.test(file.name);
    if (!validMime && !validExt) {
      projectState.validationErrors.uploadedPhotos = t('err_photo_type');
      showAtelierToast(t('toast_unsupported_format_title'), t('toast_unsupported_format_msg'));
      return;
    }
    delete projectState.validationErrors.uploadedPhotos;
    realUploadFiles.push(file);
    projectState.uploadedPhotos.push({
      name: file.name,
      url: URL.createObjectURL(file),
    });
  });
  renderCurrentStep();
}

function attachStepListeners() {
  document.getElementById('houseAreaInput')?.addEventListener('input', (e) => {
    projectState.houseArea = e.target.value;
    delete projectState.validationErrors.houseArea;
    syncBackendPayload();
  });

  document.querySelectorAll('[data-unit]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.areaUnit = btn.dataset.unit;
      renderCurrentStep();
    });
  });

  document.getElementById('roomsInput')?.addEventListener('input', (e) => {
    projectState.numberOfRooms = e.target.value;
    delete projectState.validationErrors.numberOfRooms;
    syncBackendPayload();
  });

  document.getElementById('locationInput')?.addEventListener('input', (e) => {
    projectState.location = e.target.value;
    delete projectState.validationErrors.location;
    syncBackendPayload();
  });

  document.getElementById('budgetInput')?.addEventListener('input', (e) => {
    projectState.budget = e.target.value;
    delete projectState.validationErrors.budget;
    syncBackendPayload();
  });

  document.getElementById('propertyTypeSelect')?.addEventListener('change', (e) => {
    projectState.propertyType = e.target.value;
    delete projectState.validationErrors.propertyType;
    syncBackendPayload();
  });

  document.getElementById('goalTextarea')?.addEventListener('input', (e) => {
    projectState.projectGoal = e.target.value;
    delete projectState.validationErrors.projectGoal;
    syncBackendPayload();
  });

  document.querySelectorAll('[data-condition]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.houseCondition = btn.dataset.condition;
      delete projectState.validationErrors.houseCondition;
      renderCurrentStep();
    });
  });

  document.querySelectorAll('[data-finishing]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const val = btn.dataset.finishing;
      projectState.finishingStatus = projectState.finishingStatus === val ? '' : val;
      renderCurrentStep();
    });
  });

  const dropzone = document.getElementById('dropzone-area');
  const fileInput = document.getElementById('photoFileInput');

  dropzone?.addEventListener('click', () => fileInput?.click());
  dropzone?.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropzone.classList.add('is-dragover');
  });
  dropzone?.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
  dropzone?.addEventListener('drop', (e) => {
    e.preventDefault();
    dropzone.classList.remove('is-dragover');
    handlePhotoFiles(e.dataTransfer.files);
  });
  fileInput?.addEventListener('change', (e) => handlePhotoFiles(e.target.files));

  document.querySelectorAll('[data-trigger-file]').forEach((el) => {
    el.addEventListener('click', () => fileInput?.click());
  });

  document.querySelectorAll('[data-remove-photo]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const idx = Number(btn.dataset.removePhoto);
      projectState.uploadedPhotos.splice(idx, 1);
      if (realUploadFiles[idx]) realUploadFiles.splice(idx, 1);
      renderCurrentStep();
    });
  });

  document.getElementById('loadSamplePhotosBtn')?.addEventListener('click', () => {
    projectState.uploadedPhotos = [...SAMPLE_RENOVATION_PHOTOS];
    delete projectState.validationErrors.uploadedPhotos;
    renderCurrentStep();
    showAtelierToast(t('toast_sample_photos_title'), t('toast_sample_photos_msg'));
  });

  document.querySelectorAll('[data-direction]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.houseDirection = projectState.houseDirection === btn.dataset.direction ? '' : btn.dataset.direction;
      renderCurrentStep();
    });
  });

  document.getElementById('step1NextBtn')?.addEventListener('click', () => {
    if (validateStep1()) {
      goToStep(2);
    } else {
      renderCurrentStep();
      showAtelierToast(t('toast_incomplete_title'), t('toast_step1_incomplete'));
    }
  });

  document.querySelectorAll('[data-service]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.selectedService = btn.dataset.service;
      delete projectState.validationErrors.selectedService;
      renderCurrentStep();
    });
  });

  document.getElementById('step2BackBtn')?.addEventListener('click', () => goToStep(1));
  document.getElementById('step2NextBtn')?.addEventListener('click', () => {
    if (validateStep2()) {
      goToStep(3);
    } else {
      renderCurrentStep();
      showAtelierToast(t('toast_service_required_title'), t('toast_service_required_msg'));
    }
  });

  document.querySelectorAll('[data-style]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.preferredStyle = btn.dataset.style;
      delete projectState.validationErrors.preferredStyle;
      renderCurrentStep();
    });
  });

  document.querySelectorAll('[data-color-pref]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.colorPreference = btn.dataset.colorPref;
      delete projectState.validationErrors.colorPreference;
      renderCurrentStep();
    });
  });

  document.getElementById('step3BackBtn')?.addEventListener('click', () => goToStep(2));
  document.getElementById('step3NextBtn')?.addEventListener('click', () => {
    if (validateStep3()) {
      goToStep(4);
    } else {
      renderCurrentStep();
      showAtelierToast(t('toast_prefs_incomplete_title'), t('toast_prefs_incomplete_msg'));
    }
  });

  document.querySelectorAll('[data-edit-step]').forEach((btn) => {
    btn.addEventListener('click', () => goToStep(Number(btn.dataset.editStep)));
  });

  document.getElementById('step4BackBtn')?.addEventListener('click', () => goToStep(3));
  document.getElementById('generateDesignBtn')?.addEventListener('click', () => {
    const check = validateAllBeforeGenerate();
    if (!check.ok) {
      showAtelierToast(t('toast_incomplete_title'), check.message);
      goToStep(check.step);
      return;
    }

    syncBackendPayload();

    const overlay = document.getElementById('redirect-overlay');
    const bar = document.getElementById('synthesis-bar');
    const completeBox = document.getElementById('redirect-complete-box');

    overlay?.classList.remove('hidden');
    completeBox?.classList.add('hidden');
    if (bar) {
      bar.classList.remove('is-animating');
      void bar.offsetWidth;
      bar.classList.add('is-animating');
    }

    setTimeout(() => {
      completeBox?.classList.remove('hidden');
    }, 2800);
  });
}

// =========================================================================
// GLOBAL INITIALIZATION & HEADER CONTROLS
// =========================================================================

document.addEventListener('DOMContentLoaded', () => {
  applyLanguage(projectState.lang);
  applyTheme(projectState.theme);

  document.getElementById('themeToggleBtn')?.addEventListener('click', () => {
    applyTheme(projectState.theme === 'dark' ? 'light' : 'dark');
  });

  document.getElementById('dirToggleBtn')?.addEventListener('click', () => {
    applyLanguage(projectState.lang === 'ar' ? 'en' : 'ar');
    renderCurrentStep();
  });

  document.getElementById('langSwitchEn')?.addEventListener('click', (e) => {
    e.stopPropagation();
    applyLanguage('en');
    renderCurrentStep();
  });

  document.getElementById('langSwitchAr')?.addEventListener('click', (e) => {
    e.stopPropagation();
    applyLanguage('ar');
    renderCurrentStep();
  });

  document.getElementById('stepper-nav')?.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-jump-step]');
    if (btn && !btn.disabled) {
      goToStep(Number(btn.dataset.jumpStep));
    }
  });

  document.getElementById('brandResetLink')?.addEventListener('click', (e) => {
    e.preventDefault();
    goToStep(1);
  });

  document.getElementById('returnToBriefBtn')?.addEventListener('click', () => {
    document.getElementById('redirect-overlay')?.classList.add('hidden');
  });

  document.getElementById('startFreshBtn')?.addEventListener('click', () => {
    window.location.reload();
  });

  renderCurrentStep();
});