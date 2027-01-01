// =========================================================================
// ARCHORA — CREATE PROJECT STEP WIZARD & PROJECT BRIEF CONTROLLER
// =========================================================================

const STEP_META_EN = [
  { num: 1, code: '01', label: 'Property & Scope', coordinate: 'SECTION 01 // PROPERTY DETAILS' },
  { num: 2, code: '02', label: 'Services', coordinate: 'SECTION 02 // CHOOSE YOUR SERVICE' },
  { num: 3, code: '03', label: 'Style & Palette', coordinate: 'SECTION 03 // CHOOSE YOUR DESIGN STYLE' },
  { num: 4, code: '04', label: 'Summary', coordinate: 'SECTION 04 // REVIEW YOUR PROJECT' },
];

const STEP_META_AR = [
  { num: 1, code: '٠١', label: 'العقار والنطاق', coordinate: 'القسم ٠١ // المعايير المكانية والعقارية' },
  { num: 2, code: '٠٢', label: 'الخدمات', coordinate: 'القسم ٠٢ // الخدمات الاستشارية والتنفيذية' },
  { num: 3, code: '٠٣', label: 'الطراز والألوان', coordinate: 'القسم ٠٣ // التوجه الجمالي والمواد' },
  { num: 4, code: '٠٤', label: 'الملخص', coordinate: 'القسم ٠٤ // الملف المعماري والحفظ' },
];

const MAX_PROPERTY_PHOTOS = 4;
const SQFT_TO_M2 = 0.092903;
const AREA_EPSILON = 0.005;

const I18N_DICTIONARY = {
  en: {
    page_title: 'ARCHORA — Create Project | Architectural Consultation',
    brand_subtitle: 'Architectural Intelligence',
    dir_toggle_rtl: 'RTL',
    dir_toggle_ltr: 'LTR',
    ask_ai_assistant: 'Ask AI Assistant',
    redirect_eyebrow: 'Architectural Brief Saved',
    redirect_heading: 'Redirecting to Project Details',
    redirect_subtext:
      'Saving your spatial dimensions, room breakdown, and project specifications to your ARCHORA project record...',
    destination_ready_prefix: 'Destination Ready:',
    return_to_brief: 'Return to Project Brief',
    start_fresh: 'Start New Consultation',
    badge_required: 'Required',
    badge_optional: 'Optional',
    btn_next_step: 'Next Step',
    btn_back: 'Back',
    btn_edit: 'Edit',
    btn_save_project: 'Save Project',

    // Step 1 (Changes 04 & 05)
    s1_eyebrow: 'Property Details',
    s1_title: 'Property Details',
    s1_desc: 'Tell us about your property, rooms, location, and budget.',
    s1_g1_title: 'Spatial Dimensions & Site Location',
    s1_area_label: 'Total Property Area',
    s1_area_placeholder: 'e.g. 240',
    s1_unit_m2: 'm²',
    s1_unit_sqft: 'sq ft',
    s1_rooms_label: 'Number of Rooms',
    s1_rooms_placeholder: 'e.g. 5',
    s1_rooms_breakdown_title: 'Room-by-Room Spatial Breakdown',
    s1_rooms_total_area: 'Allocated Rooms Area',
    s1_area_summary_title: 'Area Allocation Summary',
    s1_area_total_property: 'Total Property Area',
    s1_area_allocated_rooms: 'Allocated Rooms Area',
    s1_area_remaining: 'Remaining Area',
    s1_room_card_label: 'Room',
    s1_room_type_label: 'Room Type',
    s1_room_type_placeholder: 'Select room type',
    s1_room_length_label: 'Length (m)',
    s1_room_length_placeholder: 'e.g. 5.5',
    s1_room_width_label: 'Width (m)',
    s1_room_width_placeholder: 'e.g. 4.2',
    s1_room_calc_area_label: 'Calculated Area',
    s1_room_calc_formula: 'Length × Width',
    s1_room_details_label: 'Room Notes & Details',
    s1_room_details_placeholder: 'Ceiling height, window exposure, layout notes...',
    s1_location_label: 'Site Location',
    s1_location_placeholder: 'Search city, neighborhood, or address...',
    s1_location_search_btn: 'Locate',
    s1_location_map_hint: 'Click anywhere on the map or drag the pin to set exact coordinates.',
    s1_location_coords_empty: 'Coordinates: Not pinned yet',

    s1_g2_title: 'Budget, Property Type & Vision',
    s1_budget_label: 'Estimated Budget',
    s1_budget_placeholder: 'e.g. 85000',
    s1_budget_currency: 'USD',
    s1_prop_type_label: 'Property Type',
    s1_prop_type_placeholder: 'Select property type',
    s1_goal_label: 'Project Goal & Vision',
    s1_goal_placeholder: 'Describe spatial flow, natural light priorities, functional goals...',

    s1_g3_title: 'Property Condition',
    s1_structural_section_title: 'Structural Condition',
    s1_finishing_section_title: 'Finishing Status',
    s1_upload_title: 'Upload Property Photos',
    s1_upload_sub: 'Up to 4 clear photos (JPG, PNG, WEBP)',
    s1_upload_drop_hint: 'Optional · Click or drag & drop · Up to 4 clear photos (JPG, PNG, WEBP)',
    s1_load_samples: 'Load Sample Photos',
    s1_replace_photo: 'Replace',
    s1_remove_photo_aria: 'Remove photo',

    // Property Types
    prop_apartment: 'Apartment',
    prop_villa: 'Villa',
    prop_townhouse: 'Townhouse',
    prop_penthouse: 'Penthouse',
    prop_studio: 'Studio',
    prop_duplex: 'Duplex',

    // Room Types
    room_living: 'Living Room',
    room_master_bedroom: 'Master Bedroom',
    room_bedroom: 'Bedroom',
    room_kitchen: 'Kitchen',
    room_dining: 'Dining Room',
    room_bathroom: 'Bathroom',
    room_office: 'Study / Office',
    room_hallway: 'Entrance / Hallway',

    // Property Conditions
    cond_new_house_title: 'New House',
    cond_new_house_desc: 'Newly constructed residence ready for interior spatial planning and material curation.',
    cond_needs_renovation_title: 'Needs Renovation',
    cond_needs_renovation_desc: 'Existing space requiring structural updates, layout reworking, or full modernization.',
    cond_shell_title: 'Shell',
    cond_shell_desc: 'Raw structural concrete or core walls without partitions, MEP finishes, or flooring.',
    cond_semi_finished_title: 'Semi Finished',
    cond_semi_finished_desc: 'Plastered walls and base installations in place; final flooring, fixtures, and finishes pending.',
    cond_finished_title: 'Finished',
    cond_finished_desc: 'Completed architectural finishes ready for styling, furnishing, or targeted refinement.',

    // Step 2 (Changes 06 & 07)
    s2_eyebrow: 'Choose Your Service',
    s2_title: 'Choose Your Service',
    s2_desc: 'Select the design or renovation service that best fits your project.',
    s2_helper_title: 'Tailored Atelier Scope',
    s2_helper_sub: 'Choose one core discipline to guide spatial modeling and specification depth.',
    s2_status_selected: 'Selected Scope',
    s2_status_select: 'Select Service',

    srv_full_design_tag: 'Comprehensive Architecture',
    srv_full_design_title: 'Full Design',
    srv_full_design_desc:
      'Complete architectural and interior design, from space planning and material selection to the final design concept.',

    srv_interior_design_tag: 'Spatial & Interior',
    srv_interior_design_title: 'Interior Design',
    srv_interior_design_desc:
      'Transform interior spaces through thoughtful layouts, lighting, colors, materials, and functional design solutions.',

    srv_exterior_design_tag: 'Facade & Landscape',
    srv_exterior_design_title: 'Exterior Design',
    srv_exterior_design_desc:
      "Enhance your property's exterior with facade design, outdoor spaces, entrances, and landscape coordination.",

    srv_painting_tag: 'Surface & Tone',
    srv_painting_title: 'Painting & Wall Finishes',
    srv_painting_desc:
      'Refresh your spaces with coordinated paint colors, wall finishes, textures, and decorative treatments.',

    srv_renovation_tag: 'Structural & Spatial',
    srv_renovation_title: 'Renovation & Remodeling',
    srv_renovation_desc:
      'Renovate and improve existing spaces through layout updates, modern finishes, and functional enhancements.',

    srv_furnishing_tag: 'FF&E & Styling',
    srv_furnishing_title: 'Furnishing & Styling',
    srv_furnishing_desc:
      'Complete your space with carefully selected furniture, lighting, textiles, accessories, and coordinated styling.',

    // Step 3 (Changes 09, 10 & 11)
    s3_eyebrow: 'Choose Your Design Style',
    s3_title: 'Choose Your Design Style',
    s3_desc: 'Explore architectural styles and color palettes to shape the look and feel of your home.',
    s3_g1_title: 'Select Your Architectural Style',
    s3_g2_title: 'Choose Your Color Palette',

    style_modern_title: 'Modern',
    style_modern_sub: 'Clean lines, open spaces, and a balanced blend of function and contemporary elegance.',
    style_luxury_title: 'Luxury',
    style_luxury_sub: 'Refined materials, elegant details, and sophisticated spaces designed for comfort and distinction.',
    style_minimal_title: 'Minimal',
    style_minimal_sub: 'Simple forms, uncluttered interiors, and thoughtful details that create calm, airy spaces.',
    style_classic_title: 'Classic',
    style_classic_sub: 'Timeless proportions, refined moldings, and enduring architectural elegance.',
    style_contemporary_title: 'Contemporary',
    style_contemporary_sub: 'Current design trends, flexible layouts, and a creative mix of materials and textures.',

    color_warm_title: 'Warm Colors',
    color_warm_sub: 'Inviting earthy tones, soft beiges, and natural finishes that create a welcoming atmosphere.',
    color_neutral_title: 'Neutral Colors',
    color_neutral_sub: 'Balanced shades of white, gray, and beige for a calm, versatile, and timeless look.',
    color_dark_title: 'Dark Colors',
    color_dark_sub: 'Rich charcoal, deep brown, and muted tones that bring depth and sophistication.',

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

    // Step 4 (Change 12)
    s4_eyebrow: 'Review Your Project',
    s4_title: 'Review Your Project',
    s4_desc: 'Review your property details, selected service, and design preferences before saving.',
    s4_banner_title: 'ARCHORA Project Specification Dossier',
    s4_banner_tag: 'READY TO SAVE PROJECT',
    s4_badge_verified: 'Brief Verified',
    s4_sec1_title: 'Property Details',
    s4_sec2_title: 'Selected Service',
    s4_sec3_title: 'Design Preferences',
    s4_dt_area: 'Total Area',
    s4_dt_rooms: 'Rooms Count',
    s4_dt_location: 'Site Location',
    s4_dt_coordinates: 'Map Coordinates',
    s4_dt_budget: 'Estimated Budget',
    s4_dt_prop_type: 'Property Type',
    s4_dt_condition: 'Structural Condition',
    s4_dt_finishing: 'Finishing Status',
    s4_dt_goal: 'Project Goal & Vision',
    s4_dt_rooms_breakdown: 'Room Details',
    s4_photos_prefix: 'Property Photos',
    s4_no_photos: 'No photos attached.',
    s4_no_service: 'No service selected.',
    s4_dt_style: 'Architectural Style',
    s4_dt_color: 'Color Palette',
    s4_not_provided: 'Not provided',

    // Validation & Toasts
    err_area_required: 'Please enter the total property area.',
    err_area_invalid: 'Enter a valid numeric area between 10 and 50,000.',
    err_rooms_required: 'Please enter the number of rooms.',
    err_rooms_numeric: 'Number of rooms must be a whole number between 1 and 40.',
    err_rooms_min: 'At least 1 room is required.',
    err_room_type_required: 'Select room type.',
    err_room_length_required: 'Enter length.',
    err_room_length_invalid: 'Length must be greater than 0.',
    err_room_width_required: 'Enter width.',
    err_room_width_invalid: 'Width must be greater than 0.',
    err_location_required: 'Please enter or select the site location.',
    err_budget_required: 'Please enter an estimated budget.',
    err_budget_numeric: 'Budget must be a valid number.',
    err_budget_positive: 'Budget must be greater than 0.',
    err_prop_type_required: 'Please select a property type.',
    err_goal_required: 'Please describe your project goal.',
    err_goal_min: 'Please provide at least 10 characters describing your goal.',
    err_condition_required: 'Please select the structural condition.',
    err_finishing_required: 'Please select the finishing status.',
    err_photo_max_exceeded: 'You can upload up to 4 property photos.',
    err_photo_type: 'Only JPG, PNG, and WEBP image formats are allowed.',
    err_service_required: 'Please select a consultation or execution service.',
    err_style_required: 'Please select a preferred architectural style.',
    err_color_required: 'Please select a color preference palette.',

    toast_incomplete_title: 'Incomplete Architectural Brief',
    toast_step1_incomplete: 'Please complete all required property, room, location, and condition fields.',
    toast_service_required_title: 'Service Required',
    toast_service_required_msg: 'Please select a service before proceeding.',
    toast_prefs_incomplete_title: 'Aesthetic Selection Required',
    toast_prefs_incomplete_msg: 'Please choose both a style and a color palette.',
    toast_unsupported_format_title: 'Unsupported File Format',
    toast_unsupported_format_msg: 'Please upload JPG, PNG, or WEBP files only.',
    toast_max_photos_title: 'Photo Limit Reached',
    toast_max_photos_msg: 'You can upload up to 4 property photos.',
    toast_sample_photos_title: 'Sample Photos Loaded',
    toast_sample_photos_msg: '3 reference property photos have been attached.',
    toast_location_not_found: 'Could not locate that address on the map. Try another search term or click the map.',
  },

  ar: {
    page_title: 'أركورا (ARCHORA) — إنشاء مشروع | الاستشارة المعمارية',
    brand_subtitle: 'مرسم التصميم والاستشارة المكانية بالذكاء الاصطناعي',
    dir_toggle_rtl: 'RTL',
    dir_toggle_ltr: 'LTR',
    ask_ai_assistant: 'اسأل مساعد الذكاء الاصطناعي',
    redirect_eyebrow: 'تم حفظ الموجز المعماري',
    redirect_heading: 'جارٍ الانتقال إلى تفاصيل المشروع',
    redirect_subtext:
      'يتم الآن حفظ الأبعاد المكانية وتفاصيل الغرف ومواصفات المشروع في سجل مشروعك على أركورا...',
    destination_ready_prefix: 'الوجهة جاهزة:',
    return_to_brief: 'العودة إلى موجز المشروع',
    start_fresh: 'بدء استشارة جديدة',
    badge_required: 'مطلوب',
    badge_optional: 'اختياري',
    btn_next_step: 'الخطوة التالية',
    btn_back: 'رجوع',
    btn_edit: 'تعديل',
    btn_save_project: 'حفظ المشروع',

    // Step 1
    s1_eyebrow: 'تفاصيل العقار',
    s1_title: 'Property Details',
    s1_desc: 'Tell us about your property, rooms, location, and budget.',
    s1_g1_title: 'الأبعاد المكانية وموقع العقار',
    s1_area_label: 'إجمالي مساحة العقار',
    s1_area_placeholder: 'مثال: 240',
    s1_unit_m2: 'م²',
    s1_unit_sqft: 'قدم²',
    s1_rooms_label: 'عدد الغرف',
    s1_rooms_placeholder: 'مثال: 5',
    s1_rooms_breakdown_title: 'تفصيل الغرف والأبعاد',
    s1_rooms_total_area: 'إجمالي مساحة الغرف المخصصة',
    s1_area_summary_title: 'ملخص توزيع المساحات',
    s1_area_total_property: 'إجمالي مساحة العقار',
    s1_area_allocated_rooms: 'مساحة الغرف المخصصة',
    s1_area_remaining: 'المساحة المتبقية',
    s1_room_card_label: 'غرفة',
    s1_room_type_label: 'نوع الغرفة',
    s1_room_type_placeholder: 'اختر نوع الغرفة',
    s1_room_length_label: 'الطول (متر)',
    s1_room_length_placeholder: 'مثال: 5.5',
    s1_room_width_label: 'العرض (متر)',
    s1_room_width_placeholder: 'مثال: 4.2',
    s1_room_calc_area_label: 'المساحة المحسوبة',
    s1_room_calc_formula: 'الطول × العرض',
    s1_room_details_label: 'ملاحظات وتفاصيل الغرفة',
    s1_room_details_placeholder: 'ارتفاع السقف، اتجاه الإضاءة الطبيعية، ملاحظات التوزيع...',
    s1_location_label: 'موقع العقار',
    s1_location_placeholder: 'ابحث عن المدينة أو الحي أو العنوان...',
    s1_location_search_btn: 'تحديد',
    s1_location_map_hint: 'انقر على الخريطة أو اسحب المؤشر لتحديد الإحداثيات بدقة.',
    s1_location_coords_empty: 'الإحداثيات: لم يتم التحديد بعد',

    s1_g2_title: 'الميزانية ونوع العقار والرؤية',
    s1_budget_label: 'الميزانية التقديرية',
    s1_budget_placeholder: 'مثال: 85000',
    s1_budget_currency: 'USD',
    s1_prop_type_label: 'نوع العقار',
    s1_prop_type_placeholder: 'اختر نوع العقار',
    s1_goal_label: 'هدف المشروع والرؤية',
    s1_goal_placeholder: 'صف انسيابية الفراغات، أولويات الإضاءة الطبيعية، والأهداف الوظيفية...',

    s1_g3_title: 'حالة العقار',
    s1_structural_section_title: 'الحالة الإنشائية',
    s1_finishing_section_title: 'حالة التشطيب',
    s1_upload_title: 'رفع صور العقار',
    s1_upload_sub: 'Up to 4 clear photos (JPG, PNG, WEBP)',
    s1_upload_drop_hint: 'اختياري · انقر أو اسحب وأفلت · Up to 4 clear photos (JPG, PNG, WEBP)',
    s1_load_samples: 'تحميل صور نموذجية',
    s1_replace_photo: 'استبدال',
    s1_remove_photo_aria: 'حذف الصورة',

    // Property Types
    prop_apartment: 'شقة',
    prop_villa: 'فيلا',
    prop_townhouse: 'تاون هاوس',
    prop_penthouse: 'بنتهاوس',
    prop_studio: 'استوديو',
    prop_duplex: 'دوبلكس',

    // Room Types
    room_living: 'غرفة معيشة',
    room_master_bedroom: 'غرفة نوم رئيسية',
    room_bedroom: 'غرفة نوم',
    room_kitchen: 'مطبخ',
    room_dining: 'غرفة طعام',
    room_bathroom: 'حمام',
    room_office: 'مكتب / دراسة',
    room_hallway: 'مدخل / ممر',

    // Property Conditions
    cond_new_house_title: 'منزل جديد',
    cond_new_house_desc: 'مسكن جديد جاهز للتخطيط المكاني الداخلي واختيار المواد.',
    cond_needs_renovation_title: 'يحتاج إلى تجديد',
    cond_needs_renovation_desc: 'مساحة قائمة تحتاج إلى تحديثات إنشائية أو إعادة توزيع أو تطوير شامل.',
    cond_shell_title: 'على الهيكل',
    cond_shell_desc: 'هيكل خرساني أو جدران أساسية دون قواطع أو تمديدات نهائية أو أرضيات.',
    cond_semi_finished_title: 'نصف مشطب',
    cond_semi_finished_desc: 'أعمال لياسة وتأسيس أولي منفذة؛ التشطيبات النهائية والأرضيات والتجهيزات بانتظار التنفيذ.',
    cond_finished_title: 'مكتمل التشطيب',
    cond_finished_desc: 'تشطيبات معمارية مكتملة وجاهزة للتنسيق والأثاث أو التحسين الموجه.',

    // Step 2
    s2_eyebrow: 'Choose Your Service',
    s2_title: 'Choose Your Service',
    s2_desc: 'Select the design or renovation service that best fits your project.',
    s2_helper_title: 'نطاق عمل مخصص للمشروع',
    s2_helper_sub: 'اختر مجالاً أساسياً واحداً لتوجيه النمذجة المكانية وعمق المواصفات.',
    s2_status_selected: 'النطاق المختار',
    s2_status_select: 'اختر الخدمة',

    srv_full_design_tag: 'تصميم معماري شامل',
    srv_full_design_title: 'تصميم متكامل',
    srv_full_design_desc: 'تخطيط معماري متكامل، تصميم داخلي، تحديد المواد، وتنسيق نهائي شامل.',

    srv_interior_design_tag: 'تصميم مكاني وداخلي',
    srv_interior_design_title: 'تصميم داخلي',
    srv_interior_design_desc: 'توزيع الفراغات، مفاهيم النجارة المخصصة، تدرج الإضاءة، ولوحات المواد.',

    srv_exterior_design_tag: 'واجهات ومناظر خارجية',
    srv_exterior_design_title: 'تصميم خارجي',
    srv_exterior_design_desc: 'صياغة الواجهات المعمارية، الجلسات الخارجية، المداخل، وتناغم المساحات الخارجية.',

    srv_painting_tag: 'أسطح وألوان',
    srv_painting_title: 'الدهان وتشطيبات الجدران',
    srv_painting_desc: 'دهانات الجير، التكسية المعدنية، جداول الألوان، وضبط اللمعان بين الغرف.',

    srv_renovation_tag: 'إنشائي وتطويري',
    srv_renovation_title: 'التجديد وإعادة التصميم',
    srv_renovation_desc: 'إعادة تشكيل القواطع، تطوير الفتحات، وتحديث العمارة الداخلية القائمة.',

    srv_furnishing_tag: 'أثاث وتنسيق',
    srv_furnishing_title: 'التأثيث والتنسيق',
    srv_furnishing_desc: 'انتقاء الأثاث والمنسوجات والسجاد ووحدات الإضاءة واللمسات النهائية.',

    // Step 3
    s3_eyebrow: 'Choose Your Design Style',
    s3_title: 'Choose Your Design Style',
    s3_desc: 'Explore architectural styles and color palettes to shape the look and feel of your home.',
    s3_g1_title: 'Select Your Architectural Style',
    s3_g2_title: 'Choose Your Color Palette',

    style_modern_title: 'حديث',
    style_modern_sub: 'خطوط أفقية نقية، نسب متوازنة، ووضوح معماري هادئ.',
    style_luxury_title: 'فاخر',
    style_luxury_sub: 'حجر طبيعي غني، لمسات برونزية دافئة، وحضور فراغي راقٍ.',
    style_minimal_title: 'بسيط',
    style_minimal_sub: 'أشكال جوهرية، أسطح هادئة، وتناغم مريح مع الضوء الطبيعي.',
    style_classic_title: 'كلاسيكي',
    style_classic_sub: 'تماثل أصيل، تفاصيل زخرفية متزنة، وطابع سكني عريق.',
    style_contemporary_title: 'معاصر',
    style_contemporary_sub: 'دفء عضوي معاصر، ملمس غني، وانسيابية مريحة للحياة اليومية.',

    color_warm_title: 'ألوان دافئة',
    color_warm_sub: 'درجات الرمل والترافرتين والبرونز المصقول والألوان الترابية الدافئة.',
    color_neutral_title: 'ألوان محايدة',
    color_neutral_sub: 'أبيض مرمر وحجر جيري وطين ناعم وحيادية متوازنة.',
    color_dark_title: 'ألوان داكنة',
    color_dark_sub: 'بلوط مدخن وأردواز داكن وبني عميق وتباين مدروس للظلال.',

    swatch_warm_linen: 'كتان دافئ',
    swatch_roman_travertine: 'ترافرتين روماني',
    swatch_brushed_bronze: 'برونز مصقول',
    swatch_smoked_terracotta: 'تيراكوتا مدخن',
    swatch_alabaster: 'مرمر أبيض',
    swatch_limestone: 'حجر جيري',
    swatch_warm_clay: 'طين دافئ',
    swatch_dove_slate: 'أردواز ناعم',
    swatch_umber_stone: 'حجر أمبر',
    swatch_smoked_oak: 'بلوط مدخن',
    swatch_charcoal_slate: 'أردواز فحمي',
    swatch_nero_marquina: 'نيرو ماركينا',

    // Step 4
    s4_eyebrow: 'Review Your Project',
    s4_title: 'Review Your Project',
    s4_desc: 'Review your property details, selected service, and design preferences before saving.',
    s4_banner_title: 'ملف مواصفات مشروع أركورا',
    s4_banner_tag: 'جاهز لحفظ المشروع',
    s4_badge_verified: 'تم التحقق من الموجز',
    s4_sec1_title: 'Property Details',
    s4_sec2_title: 'Selected Service',
    s4_sec3_title: 'Design Preferences',
    s4_dt_area: 'المساحة الإجمالية',
    s4_dt_rooms: 'عدد الغرف',
    s4_dt_location: 'موقع العقار',
    s4_dt_coordinates: 'إحداثيات الخريطة',
    s4_dt_budget: 'الميزانية التقديرية',
    s4_dt_prop_type: 'نوع العقار',
    s4_dt_condition: 'الحالة الإنشائية',
    s4_dt_finishing: 'حالة التشطيب',
    s4_dt_goal: 'هدف المشروع والرؤية',
    s4_dt_rooms_breakdown: 'Room Details',
    s4_photos_prefix: 'صور العقار',
    s4_no_photos: 'لا توجد صور مرفقة.',
    s4_no_service: 'لم يتم اختيار خدمة.',
    s4_dt_style: 'Architectural Style',
    s4_dt_color: 'Color Palette',
    s4_not_provided: 'Not provided',

    // Validation & Toasts
    err_area_required: 'يرجى إدخال إجمالي مساحة العقار.',
    err_area_invalid: 'أدخل مساحة رقمية صحيحة بين 10 و 50,000.',
    err_rooms_required: 'يرجى إدخال عدد الغرف.',
    err_rooms_numeric: 'يجب أن يكون عدد الغرف رقماً صحيحاً بين 1 و 40.',
    err_rooms_min: 'يجب إدخال غرفة واحدة على الأقل.',
    err_room_type_required: 'اختر نوع الغرفة.',
    err_room_length_required: 'أدخل الطول.',
    err_room_length_invalid: 'يجب أن يكون الطول أكبر من 0.',
    err_room_width_required: 'أدخل العرض.',
    err_room_width_invalid: 'يجب أن يكون العرض أكبر من 0.',
    err_location_required: 'يرجى إدخال أو تحديد موقع العقار.',
    err_budget_required: 'يرجى إدخال الميزانية التقديرية.',
    err_budget_numeric: 'يجب أن تكون الميزانية رقماً صحيحاً.',
    err_budget_positive: 'يجب أن تكون الميزانية أكبر من 0.',
    err_prop_type_required: 'يرجى اختيار نوع العقار.',
    err_goal_required: 'يرجى وصف هدف المشروع.',
    err_goal_min: 'يرجى كتابة 10 أحرف على الأقل لوصف هدف المشروع.',
    err_condition_required: 'يرجى اختيار الحالة الإنشائية للعقار.',
    err_finishing_required: 'يرجى اختيار حالة التشطيب للعقار.',
    err_photo_max_exceeded: 'You can upload up to 4 property photos.',
    err_photo_type: 'يُسمح فقط بملفات الصور من نوع JPG و PNG و WEBP.',
    err_service_required: 'يرجى اختيار خدمة استشارية أو تنفيذية.',
    err_style_required: 'يرجى اختيار الطراز المعماري المفضل.',
    err_color_required: 'يرجى اختيار لوحة الألوان المفضلة.',

    toast_incomplete_title: 'الموجز المعماري غير مكتمل',
    toast_step1_incomplete: 'يرجى إكمال جميع الحقول المطلوبة الخاصة بالعقار والغرف والموقع والحالة.',
    toast_service_required_title: 'اختيار الخدمة مطلوب',
    toast_service_required_msg: 'يرجى اختيار خدمة قبل الانتقال للخطوة التالية.',
    toast_prefs_incomplete_title: 'اختيار التوجه الجمالي مطلوب',
    toast_prefs_incomplete_msg: 'يرجى اختيار الطراز ولوحة الألوان معاً.',
    toast_unsupported_format_title: 'صيغة ملف غير مدعومة',
    toast_unsupported_format_msg: 'يرجى رفع صور بصيغة JPG أو PNG أو WEBP فقط.',
    toast_max_photos_title: 'تم الوصول للحد الأقصى للصور',
    toast_max_photos_msg: 'You can upload up to 4 property photos.',
    toast_sample_photos_title: 'تم تحميل الصور النموذجية',
    toast_sample_photos_msg: 'تم إرفاق 3 صور مرجعية للعقار.',
    toast_location_not_found: 'تعذر العثور على هذا العنوان على الخريطة. جرّب عبارة أخرى أو انقر على الخريطة.',
  },
};

function getInitialLang() {
  const savedLang = localStorage.getItem('archora_lang');
  if (savedLang === 'ar' || savedLang === 'en') return savedLang;
  const htmlLang = (document.documentElement.getAttribute('lang') || '').toLowerCase();
  return htmlLang.startsWith('ar') ? 'ar' : 'en';
}

function t(key) {
  const dict = I18N_DICTIONARY[projectState.lang] || I18N_DICTIONARY.en;
  return dict[key] !== undefined ? dict[key] : (I18N_DICTIONARY.en[key] ?? key);
}

function getStepMeta() {
  return projectState.lang === 'ar' ? STEP_META_AR : STEP_META_EN;
}

function getPropertyTypes() {
  return [
    { value: 'Apartment', label: t('prop_apartment') },
    { value: 'Villa', label: t('prop_villa') },
    { value: 'Townhouse', label: t('prop_townhouse') },
    { value: 'Penthouse', label: t('prop_penthouse') },
    { value: 'Studio', label: t('prop_studio') },
    { value: 'Duplex', label: t('prop_duplex') },
  ];
}

function getRoomTypeOptions() {
  return [
    { value: 'Living Room', label: t('room_living') },
    { value: 'Master Bedroom', label: t('room_master_bedroom') },
    { value: 'Bedroom', label: t('room_bedroom') },
    { value: 'Kitchen', label: t('room_kitchen') },
    { value: 'Dining Room', label: t('room_dining') },
    { value: 'Bathroom', label: t('room_bathroom') },
    { value: 'Study / Office', label: t('room_office') },
    { value: 'Entrance / Hallway', label: t('room_hallway') },
  ];
}

function getStructuralConditions() {
  return [
    {
      value: 'New House',
      title: t('cond_new_house_title'),
      description: t('cond_new_house_desc'),
    },
    {
      value: 'Needs Renovation',
      title: t('cond_needs_renovation_title'),
      description: t('cond_needs_renovation_desc'),
    },
  ];
}

function getFinishingStatuses() {
  return [
    {
      value: 'Shell',
      title: t('cond_shell_title'),
      description: t('cond_shell_desc'),
    },
    {
      value: 'Semi Finished',
      title: t('cond_semi_finished_title'),
      description: t('cond_semi_finished_desc'),
    },
    {
      value: 'Finished',
      title: t('cond_finished_title'),
      description: t('cond_finished_desc'),
    },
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
        <path d="M22 66V32L60 14L98 32V66" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="34" y="40" width="22" height="26" stroke="#4A3525" stroke-width="1.2"/>
        <rect x="64" y="40" width="22" height="16" stroke="#B28C67" stroke-width="1.2"/>
        <line x1="16" y1="66" x2="104" y2="66" stroke="#B28C67" stroke-width="1.2"/>
      </svg>`,
    },
    {
      id: 'Interior Design',
      title: t('srv_interior_design_title'),
      tag: t('srv_interior_design_tag'),
      description: t('srv_interior_design_desc'),
      svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
        <rect x="18" y="16" width="84" height="52" rx="2" stroke="#4A3525" stroke-width="1.2"/>
        <line x1="18" y1="54" x2="102" y2="54" stroke="#B28C67" stroke-width="1.2"/>
        <rect x="30" y="34" width="24" height="20" stroke="#4A3525" stroke-width="1.2"/>
        <circle cx="78" cy="36" r="10" stroke="#B28C67" stroke-width="1.2"/>
        <line x1="78" y1="46" x2="78" y2="54" stroke="#4A3525" stroke-width="1.2"/>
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

const SAMPLE_PROPERTY_PHOTOS = [
  {
    name: 'Living_Room_Elevation.jpg',
    url: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=400&q=75',
  },
  {
    name: 'Kitchen_Spatial_Layout.jpg',
    url: 'https://images.unsplash.com/photo-1556912173-3bb406ef7e77?auto=format&fit=crop&w=400&q=75',
  },
  {
    name: 'Primary_Room_Daylight.jpg',
    url: 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=400&q=75',
  },
];

const ALLOWED_IMAGE_MIMES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
const ALLOWED_IMAGE_EXT = /\.(jpe?g|png|webp)$/i;

function sanitizeDecimalInput(raw) {
  const cleaned = String(raw ?? '').replace(/[^0-9.]/g, '');
  const dotIdx = cleaned.indexOf('.');
  if (dotIdx === -1) return cleaned;
  return cleaned.slice(0, dotIdx + 1) + cleaned.slice(dotIdx + 1).replace(/\./g, '');
}

function createEmptyRoom(index) {
  return {
    room_number: index + 1,
    room_type: '',
    length_m: '',
    width_m: '',
    calculated_area_m2: null,
    details: '',
  };
}

function calculateRoomArea(lengthVal, widthVal) {
  const l = parseFloat(lengthVal);
  const w = parseFloat(widthVal);
  if (!Number.isFinite(l) || !Number.isFinite(w) || l <= 0 || w <= 0) {
    return null;
  }
  return Number((l * w).toFixed(2));
}

function getTotalPropertyAreaInM2() {
  const raw = parseFloat(projectState.houseArea);
  if (!Number.isFinite(raw) || raw <= 0) return null;
  const m2 = projectState.areaUnit === 'sq ft' ? raw * SQFT_TO_M2 : raw;
  return Number(m2.toFixed(2));
}

function getTotalRoomsAreaInM2() {
  const sum = (projectState.rooms || []).reduce((acc, room) => {
    const l = parseFloat(room.length_m);
    const w = parseFloat(room.width_m);
    if (!Number.isFinite(l) || !Number.isFinite(w) || l <= 0 || w <= 0) return acc;
    return acc + l * w;
  }, 0);
  return Number(sum.toFixed(2));
}

function getAreaAllocationState() {
  const totalPropertyM2 = getTotalPropertyAreaInM2();
  const totalRoomsM2 = getTotalRoomsAreaInM2();

  if (totalPropertyM2 === null) {
    return {
      hasPropertyArea: false,
      totalPropertyM2: 0,
      totalRoomsM2,
      remainingM2: null,
      exceeds: false,
      excessM2: 0,
      message: '',
    };
  }

  const diff = Number((totalPropertyM2 - totalRoomsM2).toFixed(2));
  const exceeds = diff < -AREA_EPSILON;
  const excessM2 = exceeds ? Number((totalRoomsM2 - totalPropertyM2).toFixed(2)) : 0;

  return {
    hasPropertyArea: true,
    totalPropertyM2,
    totalRoomsM2,
    remainingM2: exceeds ? 0 : Math.max(0, diff),
    exceeds,
    excessM2,
    message: exceeds
      ? `The combined room area exceeds the total property area by ${excessM2.toFixed(2)} m². Please adjust the room dimensions.`
      : '',
  };
}

function syncRoomsArrayWithCount(rawCount) {
  const count = parseInt(rawCount, 10);
  if (Number.isNaN(count) || count < 1) {
    projectState.rooms = [];
    return;
  }
  const capped = Math.min(count, 40);
  const current = Array.isArray(projectState.rooms) ? projectState.rooms : [];
  const nextRooms = [];
  for (let i = 0; i < capped; i++) {
    if (current[i]) {
      nextRooms.push({
        ...current[i],
        room_number: i + 1,
        calculated_area_m2: calculateRoomArea(current[i].length_m, current[i].width_m),
      });
    } else {
      nextRooms.push(createEmptyRoom(i));
    }
  }
  projectState.rooms = nextRooms;
}

const initialLang = getInitialLang();

const projectState = {
  lang: initialLang,
  dir: initialLang === 'ar' ? 'rtl' : 'ltr',
  currentStep: 1,
  houseArea: '',
  areaUnit: 'm²',
  numberOfRooms: '',
  rooms: [],
  location: '',
  latitude: null,
  longitude: null,
  budget: '',
  propertyCondition: '',
  finishingStatus: '',
  propertyType: '',
  projectGoal: '',
  uploadedPhotos: [],
  selectedService: '',
  preferredStyle: '',
  colorPreference: '',
  validationErrors: {},
};

let realUploadFiles = [];
let replacePhotoIndex = null;
let toastTimeout = null;
let leafletMap = null;
let leafletMarker = null;

// =========================================================================
// THEME, LANGUAGE (EN | عربي) & STEPPER CONTROLLERS
// =========================================================================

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
  const isArabic = lang === 'ar';
  const dir = isArabic ? 'rtl' : 'ltr';

  projectState.lang = isArabic ? 'ar' : 'en';
  projectState.dir = dir;

  localStorage.setItem('archora_lang', projectState.lang);
  localStorage.setItem('archora_dir', dir);
  localStorage.setItem('lang', projectState.lang);
  localStorage.setItem('dir', dir);
  if (persist && projectState.lang !== previous) {
    persistLocale(projectState.lang).catch((error) => {
      console.error('Unable to persist the selected locale.', error);
    });
  }

  document.documentElement.setAttribute('lang', projectState.lang);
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

  applyStaticTranslations();
}

function getArrows() {
  const isRtl = projectState.dir === 'rtl';
  return {
    next: isRtl ? '←' : '→',
    back: isRtl ? '→' : '←',
  };
}

// =========================================================================
// UTILITIES & VALIDATION
// =========================================================================

function showAtelierToast(title, message) {
  const toast = document.getElementById('atelier-toast');
  if (!toast) return;
  const titleEl = document.getElementById('toast-title');
  const msgEl = document.getElementById('toast-message');
  if (titleEl) titleEl.textContent = title;
  if (msgEl) msgEl.textContent = message;
  toast.classList.add('is-visible');
  clearTimeout(toastTimeout);
  toastTimeout = setTimeout(() => {
    toast.classList.remove('is-visible');
  }, 4200);
}

function escapeHtml(str) {
  if (!str) return '';
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function getPropertyTypeLabel(val) {
  const found = getPropertyTypes().find((opt) => opt.value === val);
  return found ? found.label : val;
}

function getPropertyConditionLabel(val) {
  const found = getStructuralConditions().find((opt) => opt.value === val);
  return found ? found.title : val;
}

function getFinishingStatusLabel(val) {
  const found = getFinishingStatuses().find((opt) => opt.value === val);
  return found ? found.title : val;
}

function getRoomTypeLabel(val) {
  const found = getRoomTypeOptions().find((opt) => opt.value === val);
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
  if (!Number.isFinite(num) || num < 10 || num > 50000) return t('err_area_invalid');
  return '';
}

function validateRoomsValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return t('err_rooms_required');
  if (!/^\d+$/.test(trimmed)) return t('err_rooms_numeric');
  const num = Number(trimmed);
  if (!Number.isFinite(num) || num < 1) return t('err_rooms_min');
  if (num > 40) return t('err_rooms_numeric');
  return '';
}

function validateRoomsBreakdown() {
  const roomErrors = {};
  projectState.rooms.forEach((room, idx) => {
    const singleErr = {};
    if (!room.room_type) {
      singleErr.room_type = t('err_room_type_required');
    }
    const lenStr = String(room.length_m ?? '').trim();
    const lenNum = Number(lenStr);
    if (!lenStr) {
      singleErr.length_m = t('err_room_length_required');
    } else if (!Number.isFinite(lenNum) || lenNum <= 0) {
      singleErr.length_m = t('err_room_length_invalid');
    }
    const widStr = String(room.width_m ?? '').trim();
    const widNum = Number(widStr);
    if (!widStr) {
      singleErr.width_m = t('err_room_width_required');
    } else if (!Number.isFinite(widNum) || widNum <= 0) {
      singleErr.width_m = t('err_room_width_invalid');
    }
    if (Object.keys(singleErr).length > 0) {
      roomErrors[idx] = singleErr;
    }
  });
  return roomErrors;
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
  if (!Number.isFinite(num) || num <= 0) return t('err_budget_positive');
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
  if (roomsErr) {
    errors.numberOfRooms = roomsErr;
  } else {
    syncRoomsArrayWithCount(projectState.numberOfRooms);
    const roomBreakdownErrs = validateRoomsBreakdown();
    if (Object.keys(roomBreakdownErrs).length > 0) {
      errors.roomsBreakdown = roomBreakdownErrs;
    }
  }

  const areaAlloc = getAreaAllocationState();
  if (areaAlloc.exceeds) {
    errors.areaAllocation = areaAlloc.message;
  }

  const locErr = validateLocationValue(projectState.location);
  if (locErr) errors.location = locErr;

  const budgetErr = validateBudgetValue(projectState.budget);
  if (budgetErr) errors.budget = budgetErr;

  if (!projectState.propertyType) errors.propertyType = t('err_prop_type_required');

  const goalErr = validateProjectGoalValue(projectState.projectGoal);
  if (goalErr) errors.projectGoal = goalErr;

  if (!projectState.propertyCondition) {
    errors.propertyCondition = t('err_condition_required');
  }

  if (!projectState.finishingStatus) {
    errors.finishingStatus = t('err_finishing_required');
  }

  if (projectState.uploadedPhotos.length > MAX_PROPERTY_PHOTOS) {
    errors.uploadedPhotos = t('err_photo_max_exceeded');
  }

  if (realUploadFiles.length > 0) {
    const invalidFile = realUploadFiles.some(
      (f) => f && !ALLOWED_IMAGE_MIMES.includes((f.type || '').toLowerCase()) && !ALLOWED_IMAGE_EXT.test(f.name)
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

function validateAllBeforeSave() {
  projectState.validationErrors = {};
  const s1 = validateStep1();
  const s2 = validateStep2();
  const s3 = validateStep3();

  if (!s1) {
    const areaAlloc = getAreaAllocationState();
    const message = areaAlloc.exceeds ? areaAlloc.message : t('toast_step1_incomplete');
    return { ok: false, step: 1, message };
  }
  if (!s2) return { ok: false, step: 2, message: t('err_service_required') };
  if (!s3) return { ok: false, step: 3, message: t('toast_prefs_incomplete_msg') };
  return { ok: true };
}

function buildStructuredRoomsPayload() {
  return projectState.rooms.map((room, idx) => {
    const lengthNum = room.length_m !== '' && Number.isFinite(Number(room.length_m)) ? Number(room.length_m) : null;
    const widthNum = room.width_m !== '' && Number.isFinite(Number(room.width_m)) ? Number(room.width_m) : null;
    const calcArea = calculateRoomArea(room.length_m, room.width_m);
    return {
      room_number: idx + 1,
      room_type: room.room_type || '',
      length_m: lengthNum,
      width_m: widthNum,
      calculated_area_m2: calcArea,
      details: (room.details || '').trim(),
    };
  });
}

function buildAiReadyPayload() {
  const structuredRooms = buildStructuredRoomsPayload();
  const areaAlloc = getAreaAllocationState();
  return {
    area: projectState.houseArea ? Number(projectState.houseArea) : null,
    area_unit: projectState.areaUnit,
    total_property_area_m2: areaAlloc.hasPropertyArea ? areaAlloc.totalPropertyM2 : null,
    total_rooms_area_m2: areaAlloc.totalRoomsM2,
    remaining_area_m2: areaAlloc.remainingM2,
    numberofrooms: projectState.numberOfRooms ? Number(projectState.numberOfRooms) : structuredRooms.length || null,
    rooms: structuredRooms,
    location: projectState.location.trim(),
    location_name: projectState.location.trim(),
    latitude: projectState.latitude,
    longitude: projectState.longitude,
    budget: projectState.budget ? Number(projectState.budget) : null,
    floor_type: projectState.propertyType,
    project_goal: projectState.projectGoal.trim(),
    property_condition: projectState.propertyCondition,
    finishing_status: projectState.finishingStatus,
    house_condition: projectState.propertyCondition,
    property_images_count: projectState.uploadedPhotos.length,
    property_images: projectState.uploadedPhotos.map((p, idx) => ({
      index: idx + 1,
      name: p.name,
      condition: projectState.propertyCondition || null,
      finishing_status: projectState.finishingStatus || null,
    })),
    service_type: projectState.selectedService,
    preferred_style: projectState.preferredStyle,
    preferredstyle: projectState.preferredStyle,
    color_preference: projectState.colorPreference,
  };
}

function syncBackendPayload() {
  const payload = buildAiReadyPayload();

  const payloadEl = document.getElementById('archoraPayloadInput');
  if (payloadEl) payloadEl.value = JSON.stringify(payload);

  const locNameEl = document.getElementById('archoraLocationNameInput');
  if (locNameEl) locNameEl.value = payload.location_name;

  const latEl = document.getElementById('archoraLatitudeInput');
  if (latEl) latEl.value = payload.latitude !== null ? String(payload.latitude) : '';

  const lngEl = document.getElementById('archoraLongitudeInput');
  if (lngEl) lngEl.value = payload.longitude !== null ? String(payload.longitude) : '';

  const roomsEl = document.getElementById('archoraRoomsBreakdownInput');
  if (roomsEl) roomsEl.value = JSON.stringify(payload.rooms);
}

// =========================================================================
// LEAFLET + OPENSTREETMAP INTERACTIVE LOCATION PICKER
// =========================================================================

function updateLocationMetaStrip() {
  const strip = document.getElementById('archoraCoordsDisplay');
  if (!strip) return;
  if (projectState.latitude !== null && projectState.longitude !== null) {
    strip.textContent = `LAT ${Number(projectState.latitude).toFixed(5)} · LNG ${Number(projectState.longitude).toFixed(5)}`;
  } else {
    strip.textContent = t('s1_location_coords_empty');
  }
}

function placeLeafletMarker(lat, lng, shouldPan = true) {
  if (!leafletMap || typeof window.L === 'undefined') return;
  projectState.latitude = Number(lat);
  projectState.longitude = Number(lng);

  if (!leafletMarker) {
    leafletMarker = window.L.marker([projectState.latitude, projectState.longitude], { draggable: true }).addTo(leafletMap);
    leafletMarker.on('dragend', async () => {
      const pos = leafletMarker.getLatLng();
      projectState.latitude = Number(pos.lat);
      projectState.longitude = Number(pos.lng);
      updateLocationMetaStrip();
      await reverseGeocodePoint(projectState.latitude, projectState.longitude);
      syncBackendPayload();
    });
  } else {
    leafletMarker.setLatLng([projectState.latitude, projectState.longitude]);
  }

  if (shouldPan) {
    leafletMap.setView([projectState.latitude, projectState.longitude], Math.max(leafletMap.getZoom(), 14));
  }

  updateLocationMetaStrip();
  syncBackendPayload();
}

async function reverseGeocodePoint(lat, lng) {
  try {
    const url = `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=${encodeURIComponent(projectState.lang)}&countrycodes=sy`;
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) return;
    const data = await res.json();
    const resolvedName = data.display_name || `${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
    projectState.location = resolvedName;
    delete projectState.validationErrors.location;

    const inputEl = document.getElementById('locationInput');
    if (inputEl) {
      inputEl.value = resolvedName;
      inputEl.classList.remove('has-error');
    }
    syncBackendPayload();
  } catch (_) {
    // Keep existing or coordinate fallback without breaking UI
  }
}

async function searchLocationOnMap(query) {
  const trimmed = String(query || '').trim();
  if (!trimmed) return;

  try {
    const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=sy&q=${encodeURIComponent(trimmed)}&accept-language=${encodeURIComponent(projectState.lang)}`;
    const res = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!res.ok) {
      showAtelierToast(t('toast_incomplete_title'), t('toast_location_not_found'));
      return;
    }
    const results = await res.json();
    if (Array.isArray(results) && results.length > 0) {
      const hit = results[0];
      const lat = parseFloat(hit.lat);
      const lng = parseFloat(hit.lon);
      projectState.location = hit.display_name || trimmed;
      delete projectState.validationErrors.location;

      const inputEl = document.getElementById('locationInput');
      if (inputEl) {
        inputEl.value = projectState.location;
        inputEl.classList.remove('has-error');
      }

      if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
        placeLeafletMarker(lat, lng, true);
      }
      syncBackendPayload();
    } else {
      showAtelierToast(t('toast_incomplete_title'), t('toast_location_not_found'));
    }
  } catch (_) {
    showAtelierToast(t('toast_incomplete_title'), t('toast_location_not_found'));
  }
}

function initLocationMap() {
  const mapEl = document.getElementById('archoraLocationMap');
  if (!mapEl || typeof window.L === 'undefined') return;

  if (leafletMap) {
    leafletMap.remove();
    leafletMap = null;
    leafletMarker = null;
  }

  const defaultLat = projectState.latitude !== null ? projectState.latitude : 34.8021;
  const defaultLng = projectState.longitude !== null ? projectState.longitude : 38.9968;
  const initialZoom = projectState.latitude !== null ? 14 : 7;

  leafletMap = window.L.map(mapEl, {
    center: [defaultLat, defaultLng],
    zoom: initialZoom,
    scrollWheelZoom: true,
  });

  window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors',
  }).addTo(leafletMap);

  if (projectState.latitude !== null && projectState.longitude !== null) {
    placeLeafletMarker(projectState.latitude, projectState.longitude, false);
  }

  leafletMap.on('click', async (e) => {
    placeLeafletMarker(e.latlng.lat, e.latlng.lng, false);
    await reverseGeocodePoint(e.latlng.lat, e.latlng.lng);
  });

  setTimeout(() => {
    leafletMap?.invalidateSize();
  }, 120);
}

// =========================================================================
// RENDERERS
// =========================================================================

function renderStepper() {
  const nav = document.getElementById('stepper-nav');
  const mobileNum = document.getElementById('mobile-step-num');
  const stepMeta = getStepMeta();

  const activeMeta = stepMeta.find((s) => s.num === projectState.currentStep);
  if (mobileNum && activeMeta) mobileNum.textContent = activeMeta.code;

  if (!nav) return;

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

function renderAreaAllocationSummaryCard() {
  const alloc = getAreaAllocationState();
  const explicitErr = projectState.validationErrors.areaAllocation || '';
  const showError = alloc.exceeds || Boolean(explicitErr);
  const errorMsg = alloc.message || explicitErr;

  const remainingText = alloc.hasPropertyArea
    ? `${alloc.remainingM2.toFixed(2)} m²`
    : '— m²';

  return `
    <div id="areaAllocationSummary" class="area-summary-card ${showError ? 'has-error' : (alloc.hasPropertyArea ? 'is-valid' : '')}">
      <div class="area-summary-grid">
        <div class="area-summary-item">
          <span class="area-summary-label">${t('s1_area_total_property')}</span>
          <span id="summaryTotalPropertyArea" class="area-summary-value">
            ${alloc.hasPropertyArea ? `${alloc.totalPropertyM2.toFixed(2)} m²` : '— m²'}
          </span>
        </div>
        <div class="area-summary-item">
          <span class="area-summary-label">${t('s1_area_allocated_rooms')}</span>
          <span id="summaryAllocatedRoomsArea" class="area-summary-value ${showError ? 'is-error' : ''}">
            ${alloc.totalRoomsM2.toFixed(2)} m²
          </span>
        </div>
        <div class="area-summary-item">
          <span class="area-summary-label">${t('s1_area_remaining')}</span>
          <span id="summaryRemainingArea" class="area-summary-value ${showError ? 'is-error' : (alloc.hasPropertyArea ? 'is-ok' : '')}">
            ${remainingText}
          </span>
        </div>
      </div>
      <div id="areaAllocationError" class="area-error-banner ${showError ? '' : 'hidden'}" role="alert">
        ${escapeHtml(errorMsg)}
      </div>
    </div>
  `;
}

function renderRoomsBreakdownSection() {
  if (!projectState.rooms || projectState.rooms.length === 0) return '';

  const roomTypes = getRoomTypeOptions();
  const roomErrors = projectState.validationErrors.roomsBreakdown || {};
  const totalCalculatedArea = getTotalRoomsAreaInM2();

  return `
    <div id="roomsBreakdownContainer" class="rooms-breakdown-wrap">
      <div class="rooms-breakdown-header">
        <h3 class="rooms-breakdown-title">${t('s1_rooms_breakdown_title')}</h3>
        <span id="roomsTotalAreaBadge" class="rooms-total-pill">
          ${t('s1_rooms_total_area')}: ${totalCalculatedArea.toFixed(2)} m²
        </span>
      </div>

      ${renderAreaAllocationSummaryCard()}

      ${projectState.rooms.map((room, idx) => {
        const rErr = roomErrors[idx] || {};
        const calcArea = calculateRoomArea(room.length_m, room.width_m);
        return `
          <div class="room-card" data-room-index="${idx}">
            <div class="room-card-top">
              <span class="room-card-index">${t('s1_room_card_label')} #${String(idx + 1).padStart(2, '0')}</span>
              <span class="room-calc-badge" data-room-badge="${idx}">
                ${calcArea !== null ? `${calcArea.toFixed(2)} m²` : '0.00 m²'}
              </span>
            </div>

            <div class="grid-3">
              <div>
                <label for="roomTypeSelect_${idx}" class="field-label">
                  ${t('s1_room_type_label')} <span class="required-star">*</span>
                </label>
                <select
                  id="roomTypeSelect_${idx}"
                  data-room-field="room_type"
                  data-room-index="${idx}"
                  class="field-select ${rErr.room_type ? 'has-error' : ''}"
                >
                  <option value="" disabled ${!room.room_type ? 'selected' : ''}>${t('s1_room_type_placeholder')}</option>
                  ${roomTypes.map((rt) => `<option value="${escapeHtml(rt.value)}" ${room.room_type === rt.value ? 'selected' : ''}>${escapeHtml(rt.label)}</option>`).join('')}
                </select>
                ${rErr.room_type ? `<p class="error-text">${rErr.room_type}</p>` : ''}
              </div>

              <div>
                <label for="roomLengthInput_${idx}" class="field-label">
                  ${t('s1_room_length_label')} <span class="required-star">*</span>
                </label>
                <input
                  id="roomLengthInput_${idx}"
                  data-room-field="length_m"
                  data-room-index="${idx}"
                  type="number"
                  min="0.1"
                  step="0.01"
                  inputmode="decimal"
                  placeholder="${escapeHtml(t('s1_room_length_placeholder'))}"
                  value="${escapeHtml(room.length_m)}"
                  class="field-input ${rErr.length_m ? 'has-error' : ''}"
                />
                ${rErr.length_m ? `<p class="error-text">${rErr.length_m}</p>` : ''}
              </div>

              <div>
                <label for="roomWidthInput_${idx}" class="field-label">
                  ${t('s1_room_width_label')} <span class="required-star">*</span>
                </label>
                <input
                  id="roomWidthInput_${idx}"
                  data-room-field="width_m"
                  data-room-index="${idx}"
                  type="number"
                  min="0.1"
                  step="0.01"
                  inputmode="decimal"
                  placeholder="${escapeHtml(t('s1_room_width_placeholder'))}"
                  value="${escapeHtml(room.width_m)}"
                  class="field-input ${rErr.width_m ? 'has-error' : ''}"
                />
                ${rErr.width_m ? `<p class="error-text">${rErr.width_m}</p>` : ''}
              </div>
            </div>

            <div class="grid-2">
              <div>
                <label class="field-label">${t('s1_room_calc_area_label')}</label>
                <div class="room-calc-readonly" data-room-area-display="${idx}" aria-readonly="true">
                  <span>${calcArea !== null ? `${calcArea.toFixed(2)} m²` : '— m²'}</span>
                  <span class="room-calc-formula">${t('s1_room_calc_formula')}</span>
                </div>
              </div>

              <div>
                <label for="roomDetailsTextarea_${idx}" class="field-label">
                  ${t('s1_room_details_label')}
                </label>
                <textarea
                  id="roomDetailsTextarea_${idx}"
                  data-room-field="details"
                  data-room-index="${idx}"
                  rows="2"
                  placeholder="${escapeHtml(t('s1_room_details_placeholder'))}"
                  class="field-input"
                >${escapeHtml(room.details)}</textarea>
              </div>
            </div>
          </div>
        `;
      }).join('')}
    </div>
  `;
}

function renderPropertyImagesSection() {
  const err = projectState.validationErrors;
  const photosCount = projectState.uploadedPhotos.length;
  const canAddMore = photosCount < MAX_PROPERTY_PHOTOS;

  return `
    <div id="propertyConditionUploadBox" class="renovation-upload-wrap">
      <div class="upload-header">
        <div>
          <h3 class="upload-title">
            ${t('s1_upload_title')}
            <span class="group-badge optional">${t('badge_optional')} · ${photosCount} / ${MAX_PROPERTY_PHOTOS}</span>
          </h3>
          <p class="upload-sub">${t('s1_upload_sub')}</p>
        </div>
        <button type="button" id="loadSamplePhotosBtn" class="sample-photos-btn">${t('s1_load_samples')}</button>
      </div>

      <input
        id="photoFileInput"
        name="house_photos[]"
        type="file"
        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        multiple
        class="hidden"
      />
      <input
        id="replacePhotoFileInput"
        type="file"
        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
        class="hidden"
      />

      ${canAddMore ? `
        <div id="dropzone-area" class="dropzone-area">
          <div class="dropzone-icon-wrap">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
              <polyline points="17 8 12 3 7 8" />
              <line x1="12" y1="3" x2="12" y2="15" />
            </svg>
          </div>
          <p class="dropzone-main">${t('s1_upload_title')} <span class="dropzone-browse">${t('s1_upload_drop_hint')}</span></p>
        </div>
      ` : `
        <p class="upload-limit-note">${photosCount} / ${MAX_PROPERTY_PHOTOS} · ${t('err_photo_max_exceeded')}</p>
      `}

      ${err.uploadedPhotos ? `<p class="upload-error-text" role="alert">${err.uploadedPhotos}</p>` : ''}

      ${photosCount > 0 ? `
        <div class="photos-grid">
          ${projectState.uploadedPhotos.map((p, idx) => `
            <div class="photo-thumb">
              <img src="${p.url}" alt="${escapeHtml(p.name)}" />
              <div class="photo-overlay"></div>
              <div class="photo-actions-top">
                <button type="button" data-replace-photo="${idx}" class="photo-replace-btn">${t('s1_replace_photo')}</button>
                <button type="button" data-remove-photo="${idx}" class="photo-remove-btn" aria-label="${escapeHtml(t('s1_remove_photo_aria'))}">×</button>
              </div>
              <span class="photo-name">${escapeHtml(p.name)}</span>
            </div>
          `).join('')}
        </div>
      ` : ''}
    </div>
  `;
}

function renderConditionCard(cond, isSelected, hasError, dataAttr) {
  return `
    <button
      type="button"
      ${dataAttr}="${escapeHtml(cond.value)}"
      class="condition-card ${isSelected ? 'is-active' : ''} ${hasError ? 'has-error' : ''}"
    >
      <div class="condition-icon-box">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
          <path d="M3 10.5L12 3L21 10.5V20C21 20.55 20.55 21 20 21H4C3.45 21 3 20.55 3 20V10.5Z" />
          <path d="M9 21V13H15V21" stroke="#B28C67" />
        </svg>
      </div>
      <div style="flex:1">
        <div class="condition-top">
          <span class="condition-title">${escapeHtml(cond.title)}</span>
          <span class="radio-ring ${isSelected ? 'is-active' : ''}">
            ${isSelected ? '<span class="radio-dot"></span>' : ''}
          </span>
        </div>
        <p class="condition-desc">${escapeHtml(cond.description)}</p>
      </div>
    </button>
  `;
}

function renderStep1() {
  const err = projectState.validationErrors;
  const arrows = getArrows();
  const propertyTypes = getPropertyTypes();
  const structuralConditions = getStructuralConditions();
  const finishingStatuses = getFinishingStatuses();

  return `
    <section class="animate-step">
      <div class="step-header">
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

          <div class="grid-2">
            <div>
              <label for="houseAreaInput" class="field-label">
                ${t('s1_area_label')} <span class="required-star">*</span>
              </label>
              <div class="area-box ${err.houseArea || err.areaAllocation ? 'has-error' : ''}">
                <input
                  id="houseAreaInput"
                  name="house_area"
                  type="text"
                  inputmode="decimal"
                  pattern="^[0-9]+(\\.[0-9]+)?$"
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
                max="40"
                step="1"
                inputmode="numeric"
                placeholder="${escapeHtml(t('s1_rooms_placeholder'))}"
                value="${escapeHtml(projectState.numberOfRooms)}"
                class="field-input ${err.numberOfRooms ? 'has-error' : ''}"
              />
              ${err.numberOfRooms ? `<p class="error-text">${err.numberOfRooms}</p>` : ''}
            </div>
          </div>

          ${renderRoomsBreakdownSection()}

          <div style="margin-top:1.5rem;">
            <label for="locationInput" class="field-label">
              ${t('s1_location_label')} <span class="required-star">*</span>
            </label>
            <div class="location-search-row">
              <input
                id="locationInput"
                name="location"
                type="text"
                placeholder="${escapeHtml(t('s1_location_placeholder'))}"
                value="${escapeHtml(projectState.location)}"
                class="field-input ${err.location ? 'has-error' : ''}"
              />
              <button type="button" id="locationSearchBtn" class="location-search-btn">
                ${t('s1_location_search_btn')}
              </button>
            </div>
            ${err.location ? `<p class="error-text">${err.location}</p>` : ''}

            <div id="archoraLocationMap" class="archora-map-frame" aria-label="Interactive Location Map"></div>

            <div class="location-meta-strip">
              <span>${t('s1_location_map_hint')}</span>
              <span id="archoraCoordsDisplay" class="location-coords-pill">
                ${projectState.latitude !== null && projectState.longitude !== null
                  ? `LAT ${Number(projectState.latitude).toFixed(5)} · LNG ${Number(projectState.longitude).toFixed(5)}`
                  : t('s1_location_coords_empty')}
              </span>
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

          <div class="condition-subsections">
            <div class="condition-subsection">
              <h3 class="condition-subsection-title">${t('s1_structural_section_title')}</h3>
              <div class="condition-grid-2">
                ${structuralConditions
                  .map((cond) =>
                    renderConditionCard(
                      cond,
                      projectState.propertyCondition === cond.value,
                      Boolean(err.propertyCondition),
                      'data-structural-condition'
                    )
                  )
                  .join('')}
              </div>
              <input type="hidden" name="property_condition" value="${escapeHtml(projectState.propertyCondition)}" />
              <input type="hidden" name="house_condition" value="${escapeHtml(projectState.propertyCondition)}" />
              ${err.propertyCondition ? `<p class="error-text">${err.propertyCondition}</p>` : ''}
            </div>

            <div class="condition-subsection">
              <h3 class="condition-subsection-title">${t('s1_finishing_section_title')}</h3>
              <div class="condition-grid-3">
                ${finishingStatuses
                  .map((cond) =>
                    renderConditionCard(
                      cond,
                      projectState.finishingStatus === cond.value,
                      Boolean(err.finishingStatus),
                      'data-finishing-status'
                    )
                  )
                  .join('')}
              </div>
              <input type="hidden" name="finishing_status" value="${escapeHtml(projectState.finishingStatus)}" />
              ${err.finishingStatus ? `<p class="error-text">${err.finishingStatus}</p>` : ''}
            </div>
          </div>

          ${renderPropertyImagesSection()}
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
  const propertyTypeLabel = getPropertyTypeLabel(projectState.propertyType);
  const conditionLabel = getPropertyConditionLabel(projectState.propertyCondition);
  const finishingLabel = getFinishingStatusLabel(projectState.finishingStatus);
  const serviceLabel = getServiceLabel(projectState.selectedService);
  const styleLabel = getStyleLabel(projectState.preferredStyle);
  const colorLabel = getColorPreferenceLabel(projectState.colorPreference);
  const alloc = getAreaAllocationState();

  const budgetDisplay = projectState.budget
    ? `${escapeHtml(projectState.budget)} ${t('s1_budget_currency')}`
    : t('s4_not_provided');

  const coordsDisplay =
    projectState.latitude !== null && projectState.longitude !== null
      ? `${Number(projectState.latitude).toFixed(5)}, ${Number(projectState.longitude).toFixed(5)}`
      : t('s4_not_provided');

  return `
    <section class="animate-step">
      <div class="step-header">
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
                <dd class="summary-dd-serif">${projectState.houseArea ? `${escapeHtml(projectState.houseArea)} ${escapeHtml(projectState.areaUnit)}` : t('s4_not_provided')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_rooms')}</dt>
                <dd class="summary-dd-serif">${projectState.numberOfRooms ? escapeHtml(projectState.numberOfRooms) : t('s4_not_provided')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_location')}</dt>
                <dd class="summary-dd-text">${projectState.location ? escapeHtml(projectState.location) : t('s4_not_provided')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_coordinates')}</dt>
                <dd class="summary-dd-text">${escapeHtml(coordsDisplay)}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_budget')}</dt>
                <dd class="summary-dd-serif">${budgetDisplay}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_prop_type')}</dt>
                <dd class="summary-dd-serif">${projectState.propertyType ? escapeHtml(propertyTypeLabel) : t('s4_not_provided')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_condition')}</dt>
                <dd class="summary-dd-serif">${projectState.propertyCondition ? escapeHtml(conditionLabel) : t('s4_not_provided')}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">${t('s4_dt_finishing')}</dt>
                <dd class="summary-dd-serif">${projectState.finishingStatus ? escapeHtml(finishingLabel) : t('s4_not_provided')}</dd>
              </div>
            </div>

            <div style="margin-top:1rem;">
              ${renderAreaAllocationSummaryCard()}
            </div>

            <div class="summary-tile" style="margin-top:1rem;">
              <dt class="summary-dt">${t('s4_dt_goal')}</dt>
              <dd class="summary-dd-text">${projectState.projectGoal ? escapeHtml(projectState.projectGoal) : t('s4_not_provided')}</dd>
            </div>

            ${projectState.rooms.length > 0 ? `
              <div style="margin-top:1rem;">
                <p class="summary-dt" style="margin-bottom:0.5rem;">${t('s4_dt_rooms_breakdown')} (${projectState.rooms.length})</p>
                <div class="grid-2" style="gap:0.75rem;">
                  ${projectState.rooms.map((rm, idx) => {
                    const calc = calculateRoomArea(rm.length_m, rm.width_m);
                    return `
                      <div class="summary-tile">
                        <p class="summary-dt">${t('s1_room_card_label')} #${idx + 1} · ${escapeHtml(getRoomTypeLabel(rm.room_type) || t('s4_not_provided'))}</p>
                        <p class="summary-dd-text">
                          ${rm.length_m || t('s4_not_provided')} m × ${rm.width_m || t('s4_not_provided')} m = <strong>${calc !== null ? `${calc.toFixed(2)} m²` : `— m²`}</strong>
                        </p>
                        ${rm.details ? `<p class="upload-sub" style="margin-top:0.35rem;">${escapeHtml(rm.details)}</p>` : ''}
                      </div>
                    `;
                  }).join('')}
                </div>
              </div>
            ` : ''}

            <div style="margin-top:1rem;">
              <p class="summary-dt" style="margin-bottom:0.5rem;">${t('s4_photos_prefix')} (${projectState.uploadedPhotos.length} / ${MAX_PROPERTY_PHOTOS})</p>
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
                  <dd class="summary-dd-serif">${projectState.preferredStyle ? escapeHtml(styleLabel) : t('s4_not_provided')}</dd>
                  ${selectedStyleObj ? `<p class="upload-sub">${escapeHtml(selectedStyleObj.subtitle)}</p>` : ''}
                </div>
              </div>

              <div class="pref-summary-card">
                <div>
                  <dt class="summary-dt">${t('s4_dt_color')}</dt>
                  <dd class="summary-dd-serif">${projectState.colorPreference ? escapeHtml(colorLabel) : t('s4_not_provided')}</dd>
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
        <button type="button" id="saveProjectBtn" class="btn-save btn-generate" ${alloc.exceeds ? 'aria-disabled="true"' : ''}>
          <span>${t('btn_save_project')}</span>
          <span>✓</span>
        </button>
      </div>
    </section>
  `;
}

function renderCurrentStep() {
  renderStepper();
  const container = document.getElementById('step-container');
  if (!container) return;
  if (projectState.currentStep === 1) container.innerHTML = renderStep1();
  if (projectState.currentStep === 2) container.innerHTML = renderStep2();
  if (projectState.currentStep === 3) container.innerHTML = renderStep3();
  if (projectState.currentStep === 4) container.innerHTML = renderStep4();
  attachStepListeners();
  if (projectState.currentStep === 1) {
    initLocationMap();
  }
  syncBackendPayload();
}

function goToStep(stepNum) {
  projectState.currentStep = stepNum;
  renderCurrentStep();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// =========================================================================
// STEP EVENT LISTENERS & LIVE AREA ALLOCATION SYNC
// =========================================================================

function updateAreaSummaryUI() {
  const alloc = getAreaAllocationState();

  const totalBadge = document.getElementById('roomsTotalAreaBadge');
  if (totalBadge) {
    totalBadge.textContent = `${t('s1_rooms_total_area')}: ${alloc.totalRoomsM2.toFixed(2)} m²`;
  }

  const totalPropEl = document.getElementById('summaryTotalPropertyArea');
  if (totalPropEl) {
    totalPropEl.textContent = alloc.hasPropertyArea ? `${alloc.totalPropertyM2.toFixed(2)} m²` : '— m²';
  }

  const allocRoomsEl = document.getElementById('summaryAllocatedRoomsArea');
  if (allocRoomsEl) {
    allocRoomsEl.textContent = `${alloc.totalRoomsM2.toFixed(2)} m²`;
    allocRoomsEl.classList.toggle('is-error', alloc.exceeds);
  }

  const remEl = document.getElementById('summaryRemainingArea');
  if (remEl) {
    remEl.textContent = alloc.hasPropertyArea ? `${alloc.remainingM2.toFixed(2)} m²` : '— m²';
    remEl.classList.toggle('is-error', alloc.exceeds);
    remEl.classList.toggle('is-ok', alloc.hasPropertyArea && !alloc.exceeds);
  }

  const cardEl = document.getElementById('areaAllocationSummary');
  if (cardEl) {
    cardEl.classList.toggle('has-error', alloc.exceeds);
    cardEl.classList.toggle('is-valid', alloc.hasPropertyArea && !alloc.exceeds);
  }

  const errBanner = document.getElementById('areaAllocationError');
  if (errBanner) {
    errBanner.textContent = alloc.message;
    errBanner.classList.toggle('hidden', !alloc.exceeds);
  }

  const areaBoxEl = document.getElementById('houseAreaInput')?.closest('.area-box');
  if (areaBoxEl) {
    areaBoxEl.classList.toggle('has-error', alloc.exceeds || Boolean(projectState.validationErrors.houseArea));
  }
}

function updateRoomCalculatedUI(idx) {
  const room = projectState.rooms[idx];
  if (!room) return;
  const calc = calculateRoomArea(room.length_m, room.width_m);
  room.calculated_area_m2 = calc;

  const badge = document.querySelector(`[data-room-badge="${idx}"]`);
  if (badge) {
    badge.textContent = calc !== null ? `${calc.toFixed(2)} m²` : '0.00 m²';
  }

  const displayEl = document.querySelector(`[data-room-area-display="${idx}"] span:first-child`);
  if (displayEl) {
    displayEl.textContent = calc !== null ? `${calc.toFixed(2)} m²` : '— m²';
  }

  updateAreaSummaryUI();
}

function handlePhotoFiles(fileList, targetReplaceIdx = null) {
  if (!fileList || !fileList.length) return;

  if (targetReplaceIdx !== null && targetReplaceIdx >= 0) {
    const file = fileList[0];
    const validMime = ALLOWED_IMAGE_MIMES.includes((file.type || '').toLowerCase());
    const validExt = ALLOWED_IMAGE_EXT.test(file.name);
    if (!validMime && !validExt) {
      projectState.validationErrors.uploadedPhotos = t('err_photo_type');
      showAtelierToast(t('toast_unsupported_format_title'), t('toast_unsupported_format_msg'));
      renderCurrentStep();
      return;
    }
    delete projectState.validationErrors.uploadedPhotos;
    realUploadFiles[targetReplaceIdx] = file;
    projectState.uploadedPhotos[targetReplaceIdx] = {
      name: file.name,
      url: URL.createObjectURL(file),
    };
    renderCurrentStep();
    return;
  }

  const remainingSlots = MAX_PROPERTY_PHOTOS - projectState.uploadedPhotos.length;
  if (remainingSlots <= 0) {
    projectState.validationErrors.uploadedPhotos = t('err_photo_max_exceeded');
    showAtelierToast(t('toast_max_photos_title'), t('toast_max_photos_msg'));
    renderCurrentStep();
    return;
  }

  const filesArray = Array.from(fileList);
  if (filesArray.length > remainingSlots) {
    projectState.validationErrors.uploadedPhotos = t('err_photo_max_exceeded');
    showAtelierToast(t('toast_max_photos_title'), t('toast_max_photos_msg'));
  }

  filesArray.slice(0, remainingSlots).forEach((file) => {
    const validMime = ALLOWED_IMAGE_MIMES.includes((file.type || '').toLowerCase());
    const validExt = ALLOWED_IMAGE_EXT.test(file.name);
    if (!validMime && !validExt) {
      projectState.validationErrors.uploadedPhotos = t('err_photo_type');
      showAtelierToast(t('toast_unsupported_format_title'), t('toast_unsupported_format_msg'));
      return;
    }
    if (filesArray.length <= remainingSlots) {
      delete projectState.validationErrors.uploadedPhotos;
    }
    realUploadFiles.push(file);
    projectState.uploadedPhotos.push({
      name: file.name,
      url: URL.createObjectURL(file),
    });
  });

  renderCurrentStep();
}

function buildProjectFormData(form) {
  const formData = new FormData();
  const payload = buildAiReadyPayload();

  const csrfFromMeta = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const csrfFromForm = form?.querySelector('input[name="_token"]')?.value || '';
  const csrfToken = csrfFromMeta || csrfFromForm;
  if (csrfToken) {
    formData.append('_token', csrfToken);
  }

  if (form) {
    form.querySelectorAll('input[name], select[name], textarea[name]').forEach((field) => {
      if (field.type === 'file' || field.name === '_token') return;
      if (field.value !== undefined && field.value !== null && field.value !== '') {
        formData.append(field.name, field.value);
      }
    });
  }

  formData.set('payload', JSON.stringify(payload));
  formData.set('area', payload.area !== null ? String(payload.area) : '');
  formData.set('house_area', payload.area !== null ? String(payload.area) : '');
  formData.set('area_unit', payload.area_unit || 'm²');
  formData.set('number_of_rooms', payload.numberofrooms !== null ? String(payload.numberofrooms) : '');
  formData.set('rooms', JSON.stringify(payload.rooms));
  formData.set('location', payload.location || '');
  formData.set('location_name', payload.location_name || '');
  if (payload.latitude !== null) formData.set('latitude', String(payload.latitude));
  if (payload.longitude !== null) formData.set('longitude', String(payload.longitude));
  formData.set('budget', payload.budget !== null ? String(payload.budget) : '');
  formData.set('property_type', payload.floor_type || '');
  formData.set('floor_type', payload.floor_type || '');
  formData.set('project_goal', payload.project_goal || '');
  formData.set('property_condition', payload.property_condition || '');
  formData.set('house_condition', payload.house_condition || '');
  formData.set('finishing_status', payload.finishing_status || '');
  formData.set('service_type', payload.service_type || '');
  formData.set('preferred_style', payload.preferred_style || '');
  formData.set('color_preference', payload.color_preference || '');

  const validFiles = realUploadFiles.filter((file) => file instanceof File).slice(0, MAX_PROPERTY_PHOTOS);
  validFiles.forEach((file) => {
    formData.append('house_photos[]', file, file.name);
  });

  return formData;
}

async function submitProjectToBackend() {
  const form = document.getElementById('archoraCreateProjectForm');
  const saveBtn = document.getElementById('saveProjectBtn');
  syncBackendPayload();

  const actionAttr = (form?.getAttribute('action') || '').trim();
  const targetUrl = actionAttr && actionAttr !== '#' ? actionAttr : (form?.dataset.generatedUrl || '');

  if (targetUrl) {
    if (saveBtn) saveBtn.disabled = true;

    try {
      const formData = buildProjectFormData(form);
      const response = await fetch(targetUrl, {
        method: (form?.getAttribute('method') || 'POST').toUpperCase(),
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: formData,
        credentials: 'same-origin',
      });

      const contentType = response.headers.get('content-type') || '';
      const responseData = contentType.includes('application/json')
        ? await response.json().catch(() => ({}))
        : {};

      if (!response.ok) {
        const firstValidationError =
          responseData?.errors && typeof responseData.errors === 'object'
            ? Object.values(responseData.errors).flat()[0]
            : null;
        throw new Error(firstValidationError || responseData?.message || `HTTP ${response.status}`);
      }

      const redirectTarget =
        responseData?.redirect_url ||
        responseData?.redirect ||
        responseData?.url ||
        (response.redirected ? response.url : null);

      if (redirectTarget) {
        window.location.assign(redirectTarget);
        return;
      }

      const overlay = document.getElementById('redirect-overlay');
      const bar = document.getElementById('synthesis-bar');
      const completeBox = document.getElementById('redirect-complete-box');
      const destLabel = document.getElementById('redirectDestinationLabel');
      const fallbackUrl = form?.dataset.generatedUrl || '/my-projects';

      if (destLabel) {
        destLabel.textContent = fallbackUrl;
      }

      overlay?.classList.remove('hidden');
      completeBox?.classList.add('hidden');
      if (bar) {
        bar.classList.remove('is-animating');
        void bar.offsetWidth;
        bar.classList.add('is-animating');
      }

      setTimeout(() => {
        completeBox?.classList.remove('hidden');
      }, 1400);
      return;
    } catch (err) {
      if (saveBtn) saveBtn.disabled = false;
      showAtelierToast(
        t('toast_incomplete_title'),
        err && err.message ? err.message : t('toast_step1_incomplete')
      );
      return;
    }
  }

  const overlay = document.getElementById('redirect-overlay');
  const bar = document.getElementById('synthesis-bar');
  const completeBox = document.getElementById('redirect-complete-box');
  const destLabel = document.getElementById('redirectDestinationLabel');
  const targetFallback = form?.dataset.generatedUrl || '/my-projects';

  if (destLabel) {
    destLabel.textContent = targetFallback;
  }

  overlay?.classList.remove('hidden');
  completeBox?.classList.add('hidden');
  if (bar) {
    bar.classList.remove('is-animating');
    void bar.offsetWidth;
    bar.classList.add('is-animating');
  }

  setTimeout(() => {
    completeBox?.classList.remove('hidden');
  }, 1400);
}

function attachStepListeners() {
  const houseAreaEl = document.getElementById('houseAreaInput');
  houseAreaEl?.addEventListener('keydown', (e) => {
    if (e.ctrlKey || e.metaKey || e.altKey) return;
    const allowedControlKeys = [
      'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
      'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End',
    ];
    if (allowedControlKeys.includes(e.key)) return;
    if (/^[0-9]$/.test(e.key)) return;
    if (e.key === '.' && !String(e.target.value || '').includes('.')) return;
    e.preventDefault();
  });

  houseAreaEl?.addEventListener('input', (e) => {
    const sanitized = sanitizeDecimalInput(e.target.value);
    if (e.target.value !== sanitized) {
      e.target.value = sanitized;
    }
    projectState.houseArea = sanitized;
    delete projectState.validationErrors.houseArea;
    delete projectState.validationErrors.areaAllocation;
    updateAreaSummaryUI();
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
    delete projectState.validationErrors.roomsBreakdown;
    delete projectState.validationErrors.areaAllocation;
    syncRoomsArrayWithCount(projectState.numberOfRooms);
    renderCurrentStep();
  });

  document.querySelectorAll('[data-room-field]').forEach((fieldEl) => {
    const idx = Number(fieldEl.dataset.roomIndex);
    const prop = fieldEl.dataset.roomField;
    const evtName = fieldEl.tagName === 'SELECT' ? 'change' : 'input';
    fieldEl.addEventListener(evtName, (e) => {
      if (!projectState.rooms[idx]) return;
      projectState.rooms[idx][prop] = e.target.value;
      if (projectState.validationErrors.roomsBreakdown && projectState.validationErrors.roomsBreakdown[idx]) {
        delete projectState.validationErrors.roomsBreakdown[idx][prop];
        fieldEl.classList.remove('has-error');
      }
      delete projectState.validationErrors.areaAllocation;
      if (prop === 'length_m' || prop === 'width_m') {
        updateRoomCalculatedUI(idx);
      }
      syncBackendPayload();
    });
  });

  document.getElementById('locationInput')?.addEventListener('input', (e) => {
    projectState.location = e.target.value;
    delete projectState.validationErrors.location;
    syncBackendPayload();
  });

  document.getElementById('locationInput')?.addEventListener('keydown', async (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      await searchLocationOnMap(e.target.value);
    }
  });

  document.getElementById('locationSearchBtn')?.addEventListener('click', async () => {
    const inputEl = document.getElementById('locationInput');
    await searchLocationOnMap(inputEl ? inputEl.value : projectState.location);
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

  document.querySelectorAll('[data-structural-condition]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.propertyCondition = btn.dataset.structuralCondition;
      delete projectState.validationErrors.propertyCondition;
      renderCurrentStep();
    });
  });

  document.querySelectorAll('[data-finishing-status]').forEach((btn) => {
    btn.addEventListener('click', () => {
      projectState.finishingStatus = btn.dataset.finishingStatus;
      delete projectState.validationErrors.finishingStatus;
      renderCurrentStep();
    });
  });

  const dropzone = document.getElementById('dropzone-area');
  const fileInput = document.getElementById('photoFileInput');
  const replaceInput = document.getElementById('replacePhotoFileInput');

  dropzone?.addEventListener('click', () => fileInput?.click());
  dropzone?.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropzone.classList.add('is-dragover');
  });
  dropzone?.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
  dropzone?.addEventListener('drop', (e) => {
    e.preventDefault();
    dropzone.classList.remove('is-dragover');
    handlePhotoFiles(e.dataTransfer.files, null);
  });
  fileInput?.addEventListener('change', (e) => handlePhotoFiles(e.target.files, null));

  document.querySelectorAll('[data-replace-photo]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      replacePhotoIndex = Number(btn.dataset.replacePhoto);
      if (replaceInput) {
        replaceInput.value = '';
        replaceInput.click();
      }
    });
  });

  replaceInput?.addEventListener('change', (e) => {
    if (replacePhotoIndex !== null && e.target.files && e.target.files.length) {
      handlePhotoFiles(e.target.files, replacePhotoIndex);
    }
    replacePhotoIndex = null;
  });

  document.querySelectorAll('[data-remove-photo]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const idx = Number(btn.dataset.removePhoto);
      projectState.uploadedPhotos.splice(idx, 1);
      if (idx >= 0 && idx < realUploadFiles.length) {
        realUploadFiles.splice(idx, 1);
      }
      delete projectState.validationErrors.uploadedPhotos;
      renderCurrentStep();
    });
  });

  document.getElementById('loadSamplePhotosBtn')?.addEventListener('click', () => {
    projectState.uploadedPhotos = [...SAMPLE_PROPERTY_PHOTOS];
    realUploadFiles = [];
    delete projectState.validationErrors.uploadedPhotos;
    renderCurrentStep();
    showAtelierToast(t('toast_sample_photos_title'), t('toast_sample_photos_msg'));
  });

  document.getElementById('step1NextBtn')?.addEventListener('click', () => {
    if (validateStep1()) {
      goToStep(2);
    } else {
      const alloc = getAreaAllocationState();
      renderCurrentStep();
      showAtelierToast(
        t('toast_incomplete_title'),
        alloc.exceeds ? alloc.message : t('toast_step1_incomplete')
      );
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
  document.getElementById('saveProjectBtn')?.addEventListener('click', () => {
    const check = validateAllBeforeSave();
    if (!check.ok) {
      showAtelierToast(t('toast_incomplete_title'), check.message);
      goToStep(check.step);
      return;
    }

    submitProjectToBackend();
  });
}

// =========================================================================
// GLOBAL INITIALIZATION & HEADER CONTROLS
// =========================================================================

document.addEventListener('DOMContentLoaded', () => {
  const serverLocale = document.documentElement.getAttribute('lang') === 'ar' ? 'ar' : 'en';
  applyLanguage(projectState.lang, projectState.lang !== serverLocale);

  document.getElementById('langSwitchEn')?.addEventListener('click', (e) => {
    e.stopPropagation();
    applyLanguage('en', true);
    renderCurrentStep();
  });

  document.getElementById('langSwitchAr')?.addEventListener('click', (e) => {
    e.stopPropagation();
    applyLanguage('ar', true);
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
