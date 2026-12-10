// ARCHORA CREATE PROJECT — CONSULTATION, VALIDATION & FINISHING STATUS
// =========================================================================

const STEP_META = [
  { num: 1, code: '01', label: 'Home Information', coordinate: 'SECTION 01 // SPATIAL & PROPERTY PARAMETERS' },
  { num: 2, code: '02', label: 'Project Service', coordinate: 'SECTION 02 // ARCHITECTURAL SCOPE & DISCIPLINES' },
  { num: 3, code: '03', label: 'Design Preferences', coordinate: 'SECTION 03 // AESTHETIC LANGUAGE & CHROMATIC PALETTE' },
  { num: 4, code: '04', label: 'Project Summary', coordinate: 'SECTION 04 // FINAL ARCHITECTURAL DOSSIER REVIEW' },
];

const PROPERTY_TYPES = [
  'Apartment',
  'Villa',
  'Duplex',
  'Townhouse',
  'Penthouse',
];

const FINISHING_STATUS_OPTIONS = [
  {
    value: 'shell',
    title: 'Shell',
    description: 'Structural shell only with no interior finishing.',
  },
  {
    value: 'semi_finished',
    title: 'Semi Finished',
    description: 'Partially completed finishing works.',
  },
  {
    value: 'finished',
    title: 'Finished',
    description: 'Ready for occupancy with completed finishes.',
  },
];

const HOUSE_DIRECTIONS = [
  'North', 'North-East', 'East', 'South-East',
  'South', 'South-West', 'West', 'North-West',
];

const SERVICES_DATA = [
  {
    id: 'Full Design',
    title: 'Full Design',
    tag: 'Complete Package',
    description: 'Complete design package including Interior Design, Exterior Design, Furnishing, Materials, and Space Planning.',
    svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
      <rect x="14" y="14" width="92" height="56" rx="2" stroke="#2D2A26" stroke-width="1.2"/>
      <line x1="14" y1="36" x2="62" y2="36" stroke="#2D2A26" stroke-width="1.2"/>
      <line x1="62" y1="14" x2="62" y2="52" stroke="#2D2A26" stroke-width="1.2"/>
      <path d="M62 52C71 52 78 45 78 36" stroke="#B28C67" stroke-width="1.2" stroke-dasharray="2 2"/>
      <line x1="42" y1="36" x2="42" y2="70" stroke="#2D2A26" stroke-width="1.2"/>
      <circle cx="84" cy="25" r="4" stroke="#B28C67" stroke-width="1.2"/>
    </svg>`,
  },
  {
    id: 'Interior Design',
    title: 'Interior Design',
    tag: 'Spatial Curation',
    description: 'Tailored interior architecture, custom millwork, surface textures, acoustic balance, and cohesive room-to-room flow.',
    svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
      <line x1="12" y1="68" x2="108" y2="68" stroke="#2D2A26" stroke-width="1.2"/>
      <path d="M36 14V30" stroke="#B28C67" stroke-width="1.2"/>
      <path d="M27 36C27 31.0294 31.0294 27 36 27C40.9706 27 45 31.0294 45 36H27Z" stroke="#2D2A26" stroke-width="1.2"/>
      <rect x="66" y="22" width="26" height="34" rx="13" stroke="#B28C67" stroke-width="1.2"/>
      <path d="M24 54H54V68H24V54Z" stroke="#2D2A26" stroke-width="1.2"/>
    </svg>`,
  },
  {
    id: 'Exterior Design',
    title: 'Exterior Design',
    tag: 'Facade & Outdoors',
    description: 'Facade design, outdoor spaces, landscaping, garden planning, terraces, and exterior architectural appearance.',
    svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
      <path d="M20 58L44 30L68 58" stroke="#2D2A26" stroke-width="1.2"/>
      <rect x="26" y="42" width="36" height="16" stroke="#2D2A26" stroke-width="1.2"/>
      <rect x="39" y="47" width="10" height="11" stroke="#B28C67" stroke-width="1.2"/>
      <line x1="74" y1="58" x2="104" y2="58" stroke="#B28C67" stroke-width="1.2"/>
      <circle cx="86" cy="40" r="7" stroke="#2D2A26" stroke-width="1.2"/>
      <line x1="86" y1="47" x2="86" y2="58" stroke="#2D2A26" stroke-width="1.2"/>
      <path d="M96 45C99 45 101 49 101 58" stroke="#B28C67" stroke-width="1.2"/>
    </svg>`,
  },
  {
    id: 'Painting',
    title: 'Painting',
    tag: 'Mineral & Chromatic Finishes',
    description: 'Artisanal limewash, Venetian plaster, matte architectural emulsions, and natural light-responsive pigment curation.',
    svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
      <rect x="24" y="16" width="32" height="52" rx="2" stroke="#2D2A26" stroke-width="1.2"/>
      <rect x="44" y="22" width="32" height="46" rx="2" fill="none" stroke="#B28C67" stroke-width="1.2"/>
      <rect x="64" y="28" width="32" height="40" rx="2" fill="none" stroke="#2D2A26" stroke-width="1.2"/>
      <circle cx="80" cy="58" r="2.5" fill="#B28C67"/>
    </svg>`,
  },
  {
    id: 'Renovation',
    title: 'Renovation',
    tag: 'Structural & Surface Renewal',
    description: 'Layout reconfiguration, partition removal, flooring replacement, wet-room modernization, and heritage restoration.',
    svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
      <path d="M22 68V28L60 14L98 28V68" stroke="#2D2A26" stroke-width="1.2"/>
      <path d="M44 68V42C44 33.1634 51.1634 26 60 26C68.8366 26 76 33.1634 76 42V68" stroke="#B28C67" stroke-width="1.2"/>
      <line x1="16" y1="68" x2="104" y2="68" stroke="#2D2A26" stroke-width="1.2"/>
    </svg>`,
  },
  {
    id: 'Furnishing',
    title: 'Furnishing',
    tag: 'Objects & Tactile Styling',
    description: 'Curated collectible furniture, bespoke upholstered pieces, sculptural lighting, rugs, and architectural drapery.',
    svg: `<svg viewBox="0 0 120 84" fill="none" style="width:100%;height:100%">
      <path d="M32 46C32 34.9543 40.9543 26 52 26H68C79.0457 26 88 34.9543 88 46V54H32V46Z" stroke="#2D2A26" stroke-width="1.2"/>
      <rect x="26" y="54" width="68" height="8" rx="4" stroke="#B28C67" stroke-width="1.2"/>
      <line x1="38" y1="62" x2="35" y2="70" stroke="#2D2A26" stroke-width="1.2"/>
      <line x1="82" y1="62" x2="85" y2="70" stroke="#2D2A26" stroke-width="1.2"/>
    </svg>`,
  },
];

const STYLES_DATA = [
  { id: 'Modern', title: 'Modern', subtitle: 'Clean horizontal planes, expansive glazing & warm timber', image: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=80' },
  { id: 'Luxury', title: 'Luxury', subtitle: 'Bookmatched marble, brushed bronze & bespoke millwork', image: 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=900&q=80' },
  { id: 'Minimal', title: 'Minimal', subtitle: 'Monolithic stone, serene negative space & pure daylight', image: 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=900&q=80' },
  { id: 'Classic', title: 'Classic', subtitle: 'Heritage proportions, herringbone parquet & refined moldings', image: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=80' },
  { id: 'Contemporary', title: 'Contemporary', subtitle: 'Sculptural silhouettes, tactile bouclé & organic warmth', image: 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=900&q=80' },
];

const COLOR_PREFERENCES = [
  {
    id: 'Warm Colors',
    title: 'Warm Colors',
    subtitle: 'Travertine, sunlit oak, raw sand & brushed bronze',
    swatches: [
      { hex: '#E9E1D6', name: 'Warm Linen' },
      { hex: '#D2B99E', name: 'Roman Travertine' },
      { hex: '#B28C67', name: 'Brushed Bronze' },
      { hex: '#8B6240', name: 'Smoked Terracotta' },
    ],
  },
  {
    id: 'Neutral Colors',
    title: 'Neutral Colors',
    subtitle: 'Limestone, chalk plaster, alabaster & dove grey',
    swatches: [
      { hex: '#F8F6F2', name: 'Alabaster' },
      { hex: '#E3DFD7', name: 'Limestone' },
      { hex: '#C6C0B6', name: 'Warm Clay' },
      { hex: '#8A847C', name: 'Dove Slate' },
    ],
  },
  {
    id: 'Dark Colors',
    title: 'Dark Colors',
    subtitle: 'Nero Marquina, charred oak, obsidian & aged brass',
    swatches: [
      { hex: '#5A534A', name: 'Umber Stone' },
      { hex: '#3A3631', name: 'Smoked Oak' },
      { hex: '#2D2A26', name: 'Charcoal Slate' },
      { hex: '#1B1917', name: 'Nero Marquina' },
    ],
  },
];

const SAMPLE_RENOVATION_PHOTOS = [
  { name: 'Living_Room_South_Elevation.jpg', url: 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=400&q=75' },
  { name: 'Kitchen_Existing_Layout.jpg', url: 'https://images.unsplash.com/photo-1556912173-3bb406ef7e77?auto=format&fit=crop&w=400&q=75' },
  { name: 'Primary_Suite_Window_Wall.jpg', url: 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=400&q=75' },
];

const ALLOWED_IMAGE_MIMES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
const ALLOWED_IMAGE_EXT = /\.(jpe?g|png|webp)$/i;

const projectState = {
  theme: localStorage.getItem('archora_theme') || 'light',
  dir: localStorage.getItem('archora_dir') || 'ltr',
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
    if (label) label.textContent = 'Light';
    moon?.classList.add('hidden');
    sun?.classList.remove('hidden');
    btn?.classList.add('is-active');
  } else {
    if (label) label.textContent = 'Dark';
    moon?.classList.remove('hidden');
    sun?.classList.add('hidden');
    btn?.classList.remove('is-active');
  }
}

function applyDirection(dir) {
  const isRtl = dir === 'rtl';
  projectState.dir = isRtl ? 'rtl' : 'ltr';
  localStorage.setItem('archora_dir', projectState.dir);
  document.documentElement.setAttribute('dir', projectState.dir);
  document.documentElement.setAttribute('lang', isRtl ? 'ar' : 'en');

  const label = document.getElementById('dirToggleLabel');
  const btn = document.getElementById('dirToggleBtn');
  const enBtn = document.getElementById('langSwitchEn');
  const arBtn = document.getElementById('langSwitchAr');

  if (label) {
    label.textContent = isRtl ? 'عربي' : 'EN';
  }

  if (btn) {
    btn.classList.toggle('is-active', isRtl);
  }

  if (enBtn) {
    const isEnActive = !isRtl;
    enBtn.classList.toggle('is-active', isEnActive);
    enBtn.setAttribute('aria-pressed', String(isEnActive));
  }

  if (arBtn) {
    arBtn.classList.toggle('is-active', isRtl);
    arBtn.setAttribute('aria-pressed', String(isRtl));
  }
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
  const found = FINISHING_STATUS_OPTIONS.find((opt) => opt.value === val);
  return found ? found.title : '';
}

function validateHouseAreaValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return 'House Area is required';
  if (!/^\d+(\.\d+)?$/.test(trimmed)) return 'Please enter a valid house area.';
  const num = Number(trimmed);
  if (Number.isNaN(num) || num < 10 || num > 50000) return 'Please enter a valid house area.';
  return '';
}

function validateRoomsValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return 'Number of Rooms is required.';
  if (!/^\d+$/.test(trimmed)) return 'Please enter numbers only for rooms.';
  const num = Number(trimmed);
  if (Number.isNaN(num) || num < 1) return 'Number of rooms must be at least 1.';
  return '';
}

function validateLocationValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return 'Location is required.';
  return '';
}

function validateBudgetValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return 'Estimated Budget is required.';
  if (!/^\d+(\.\d+)?$/.test(trimmed)) return 'Estimated Budget must be a valid number.';
  const num = Number(trimmed);
  if (Number.isNaN(num) || num <= 0) return 'Estimated Budget must be greater than 0.';
  return '';
}

function validateProjectGoalValue(val) {
  const trimmed = String(val ?? '').trim();
  if (!trimmed) return 'Project Vision is required.';
  if (trimmed.length < 10) return 'Please enter at least 10 characters describing your project vision.';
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

  if (!projectState.propertyType) errors.propertyType = 'Property Type is required.';

  const goalErr = validateProjectGoalValue(projectState.projectGoal);
  if (goalErr) errors.projectGoal = goalErr;

  if (!projectState.houseCondition) errors.houseCondition = 'Please select House Condition.';

  if (realUploadFiles.length > 0) {
    const invalidFile = realUploadFiles.some(
      (f) => !ALLOWED_IMAGE_MIMES.includes((f.type || '').toLowerCase()) && !ALLOWED_IMAGE_EXT.test(f.name)
    );
    if (invalidFile) {
      errors.uploadedPhotos = 'Only JPG, JPEG, PNG, and WEBP images are allowed.';
    }
  }

  projectState.validationErrors = errors;
  return Object.keys(errors).length === 0;
}

function validateStep2() {
  if (!projectState.selectedService) {
    projectState.validationErrors.selectedService = 'Please select one service.';
    return false;
  }
  delete projectState.validationErrors.selectedService;
  return true;
}

function validateStep3() {
  let valid = true;
  if (!projectState.preferredStyle) {
    projectState.validationErrors.preferredStyle = 'Please choose a design style';
    valid = false;
  } else {
    delete projectState.validationErrors.preferredStyle;
  }

  if (!projectState.colorPreference) {
    projectState.validationErrors.colorPreference = 'Please select a color preference';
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

  if (!s1) return { ok: false, step: 1, message: 'Please review the required fields in Step 01.' };
  if (!s2) return { ok: false, step: 2, message: 'Please select one service.' };
  if (!s3) return { ok: false, step: 3, message: 'Please choose a design style and color preference.' };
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

  const activeMeta = STEP_META.find((s) => s.num === projectState.currentStep);
  if (mobileNum) mobileNum.textContent = activeMeta.code;
  if (coordEl) coordEl.textContent = activeMeta.coordinate;

  nav.innerHTML = STEP_META.map((step, idx) => {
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
        ${idx < STEP_META.length - 1 ? `<div class="step-connector ${isCompleted ? 'is-completed' : ''}"></div>` : ''}
      </li>
    `;
  }).join('');
}

function renderStep1() {
  const err = projectState.validationErrors;
  const arrows = getArrows();
  const isRenovation = projectState.houseCondition === 'Needs Renovation';

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">Step 01 — Property Foundation</span>
        <h1 class="step-main-title">Tell us about your home</h1>
        <p class="step-description">
          Help us understand your project so our AI can generate accurate recommendations.
        </p>
      </div>

      <div class="atelier-panel step1-stack">
        <div>
          <div class="group-header">
            <h2 class="group-title">01. Spatial Dimensions &amp; Location</h2>
            <span class="group-badge">Required</span>
          </div>

          <div class="grid-3">
            <div>
              <label for="houseAreaInput" class="field-label">
                House Area <span class="required-star">*</span>
              </label>
              <div class="area-box ${err.houseArea ? 'has-error' : ''}">
                <input
                  id="houseAreaInput"
                  name="house_area"
                  type="text"
                  inputmode="decimal"
                  placeholder="e.g. 240 (10 – 50,000)"
                  value="${escapeHtml(projectState.houseArea)}"
                  class="area-input"
                />
                <div class="unit-switch">
                  <button type="button" data-unit="m²" class="unit-btn ${projectState.areaUnit === 'm²' ? 'is-active' : ''}">m²</button>
                  <button type="button" data-unit="sq ft" class="unit-btn ${projectState.areaUnit === 'sq ft' ? 'is-active' : ''}">sq ft</button>
                </div>
              </div>
              <input type="hidden" name="area_unit" value="${escapeHtml(projectState.areaUnit)}" />
              ${err.houseArea ? `<p class="error-text">${err.houseArea}</p>` : ''}
            </div>

            <div>
              <label for="roomsInput" class="field-label">
                Number of Rooms <span class="required-star">*</span>
              </label>
              <input
                id="roomsInput"
                name="number_of_rooms"
                type="number"
                min="1"
                step="1"
                inputmode="numeric"
                placeholder="e.g. 4"
                value="${escapeHtml(projectState.numberOfRooms)}"
                class="field-input ${err.numberOfRooms ? 'has-error' : ''}"
              />
              ${err.numberOfRooms ? `<p class="error-text">${err.numberOfRooms}</p>` : ''}
            </div>

            <div>
              <label for="locationInput" class="field-label">
                Location <span class="required-star">*</span>
              </label>
              <input
                id="locationInput"
                name="location"
                type="text"
                placeholder="Damascus, Syria · Amsterdam, Netherlands · Naaldwijk, Netherlands"
                value="${escapeHtml(projectState.location)}"
                class="field-input ${err.location ? 'has-error' : ''}"
              />
              ${err.location ? `<p class="error-text">${err.location}</p>` : ''}
            </div>
          </div>
        </div>

        <div>
          <div class="group-header">
            <h2 class="group-title">02. Investment &amp; Architectural Baseline</h2>
            <span class="group-badge">Required</span>
          </div>

          <div class="grid-3">
            <div>
              <label for="budgetInput" class="field-label">
                Estimated Budget <span class="required-star">*</span>
              </label>
              <div class="area-box ${err.budget ? 'has-error' : ''}">
                <input
                  id="budgetInput"
                  name="budget"
                  type="number"
                  min="1"
                  step="any"
                  inputmode="decimal"
                  placeholder="85000"
                  value="${escapeHtml(projectState.budget)}"
                  class="area-input"
                />
                <div class="unit-switch">
                  <span class="budget-fixed-unit" aria-hidden="true">USD</span>
                </div>
              </div>
              ${err.budget ? `<p class="error-text">${err.budget}</p>` : ''}
            </div>

            <div>
              <label for="propertyTypeSelect" class="field-label">
                Property Type <span class="required-star">*</span>
              </label>
              <select id="propertyTypeSelect" name="property_type" class="field-select ${err.propertyType ? 'has-error' : ''}">
                <option value="" disabled ${!projectState.propertyType ? 'selected' : ''}>Select property type</option>
                ${PROPERTY_TYPES.map((p) => `<option value="${p}" ${projectState.propertyType === p ? 'selected' : ''}>${p}</option>`).join('')}
              </select>
              ${err.propertyType ? `<p class="error-text">${err.propertyType}</p>` : ''}
            </div>

            <div>
              <label for="goalTextarea" class="field-label">
                Project Goal <span class="required-star">*</span>
              </label>
              <textarea
                id="goalTextarea"
                name="project_goal"
                rows="3"
                placeholder="Describe your vision and project goals…"
                class="field-input ${err.projectGoal ? 'has-error' : ''}"
              >${escapeHtml(projectState.projectGoal)}</textarea>
              ${err.projectGoal ? `<p class="error-text">${err.projectGoal}</p>` : ''}
            </div>
          </div>
        </div>

        <div>
          <div class="group-header">
            <h2 class="group-title">03. Structural Condition</h2>
            <span class="group-badge">Required</span>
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
                  <span class="condition-title">New House</span>
                  <span class="radio-ring ${projectState.houseCondition === 'New House' ? 'is-active' : ''}">
                    ${projectState.houseCondition === 'New House' ? '<span class="radio-dot"></span>' : ''}
                  </span>
                </div>
                <p class="condition-desc">Newly constructed architectural shell or blank canvas ready for bespoke layout and finishes.</p>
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
                  <span class="condition-title">Needs Renovation</span>
                  <span class="radio-ring ${projectState.houseCondition === 'Needs Renovation' ? 'is-active' : ''}">
                    ${projectState.houseCondition === 'Needs Renovation' ? '<span class="radio-dot"></span>' : ''}
                  </span>
                </div>
                <p class="condition-desc">Existing structure requiring spatial reconfiguration, surface restoration, or modernization.</p>
              </div>
            </button>
          </div>
          <input type="hidden" name="house_condition" value="${escapeHtml(projectState.houseCondition)}" />
          ${err.houseCondition ? `<p class="error-text">${err.houseCondition}</p>` : ''}

          <div class="finishing-subgroup">
            <div class="finishing-header">
              <h3 class="finishing-title">Finishing Status</h3>
              <span class="group-badge optional">Single Selection</span>
            </div>
            <p class="finishing-desc">Specify the current completion level of the property.</p>

            <div class="grid-3">
              ${FINISHING_STATUS_OPTIONS.map((opt) => {
                const isSelected = projectState.finishingStatus === opt.value;
                return `
                  <button
                    type="button"
                    data-finishing="${opt.value}"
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
                        <span class="condition-title">${opt.title}</span>
                        <span class="radio-ring ${isSelected ? 'is-active' : ''}">
                          ${isSelected ? '<span class="radio-dot"></span>' : ''}
                        </span>
                      </div>
                      <p class="condition-desc">${opt.description}</p>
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
                <p class="upload-title">Upload existing property photos</p>
                <p class="upload-sub">JPG, JPEG, PNG or WEBP · Drag &amp; drop or click to select</p>
                <button type="button" id="loadSamplePhotosBtn" class="btn-outline-sm" style="margin-top:0.5rem;">Load Sample Photos</button>
              </div>
              ${err.uploadedPhotos ? `<p class="error-text">${err.uploadedPhotos}</p>` : ''}
              ${projectState.uploadedPhotos.length > 0 ? `
                <div class="photos-grid" style="margin-top:0.75rem;">
                  ${projectState.uploadedPhotos.map((p, idx) => `
                    <div class="photo-thumb">
                      <img src="${p.url}" alt="${escapeHtml(p.name)}" />
                      <button type="button" data-remove-photo="${idx}" class="photo-remove-btn" aria-label="Remove photo">×</button>
                    </div>
                  `).join('')}
                </div>
              ` : ''}
            </div>
          ` : ''}
        </div>

        <div>
          <div class="group-header">
            <h2 class="group-title">04. Solar Orientation &amp; Aspect</h2>
            <span class="group-badge optional">Optional</span>
          </div>
          <div class="directions-row">
            ${HOUSE_DIRECTIONS.map((dir) => `
              <button type="button" data-direction="${dir}" class="direction-btn ${projectState.houseDirection === dir ? 'is-active' : ''}">
                ${dir}
              </button>
            `).join('')}
          </div>
          <input type="hidden" name="house_direction" value="${escapeHtml(projectState.houseDirection)}" />
        </div>
      </div>

      <div class="actions-bar end-aligned">
        <button type="button" id="step1NextBtn" class="btn-next">
          <span>Next Step</span>
          <span>${arrows.next}</span>
        </button>
      </div>
    </section>
  `;
}

function renderStep2() {
  const err = projectState.validationErrors;
  const arrows = getArrows();

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">Step 02 — Scope of Consultation</span>
        <h1 class="step-main-title">Select your project service</h1>
        <p class="step-description">
          Tailor the architectural and interior discipline to match your home's needs.
        </p>
      </div>

      <div class="services-helper-box">
        <p class="services-helper-title">Select one service</p>
        <p class="services-helper-sub">Choose the primary service that best matches your project.</p>
      </div>

      <div class="services-grid">
        ${SERVICES_DATA.map((service) => {
          const isSelected = projectState.selectedService === service.id;
          return `
            <button
              type="button"
              data-service="${service.id}"
              class="service-card ${isSelected ? 'is-active' : ''}"
            >
              <div>
                <div class="service-top">
                  <span class="service-tag">${service.tag}</span>
                  <span class="check-circle ${isSelected ? 'is-active' : ''}">
                    ${isSelected
                      ? `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`
                      : ''}
                  </span>
                </div>

                <div class="service-illustration">
                  ${service.svg}
                </div>

                <h3 class="service-title">${service.title}</h3>
                <p class="service-desc">${service.description}</p>
              </div>

              <div class="service-footer">
                <span class="service-status ${isSelected ? 'is-active' : ''}">
                  ${isSelected ? 'Selected' : 'Select Discipline'}
                </span>
                <span>${isSelected ? '✓' : '+'}</span>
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
          <span>Back</span>
        </button>
        <button type="button" id="step2NextBtn" class="btn-next">
          <span>Next Step</span>
          <span>${arrows.next}</span>
        </button>
      </div>
    </section>
  `;
}

function renderStep3() {
  const err = projectState.validationErrors;
  const arrows = getArrows();

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">Step 03 — Aesthetic Direction</span>
        <h1 class="step-main-title">Design style &amp; color palette</h1>
        <p class="step-description">
          Define the visual language and material atmosphere for your home.
        </p>
      </div>

      <div class="styles-section">
        <div class="section-subbar">
          <h2 class="group-title">01. Architectural &amp; Interior Style</h2>
          <span class="group-badge">Required</span>
        </div>

        <div class="styles-grid">
          ${STYLES_DATA.map((style) => {
            const isSelected = projectState.preferredStyle === style.id;
            return `
              <button
                type="button"
                data-style="${style.id}"
                class="style-card ${isSelected ? 'is-active' : ''}"
              >
                <div class="style-media">
                  <img src="${style.image}" alt="${style.title}" loading="lazy" />
                  <div class="style-scrim"></div>
                  <div class="style-check ${isSelected ? 'is-active' : ''}">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                  </div>
                  <div class="style-caption">
                    <h3 class="style-title">${style.title}</h3>
                    <p class="style-sub">${style.subtitle}</p>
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
          <h2 class="group-title">02. Color &amp; Material Preference</h2>
          <span class="group-badge">Required</span>
        </div>

        <div class="swatches-grid">
          ${COLOR_PREFERENCES.map((pref) => {
            const isSelected = projectState.colorPreference === pref.id;
            return `
              <button
                type="button"
                data-color-pref="${pref.id}"
                class="swatch-card ${isSelected ? 'is-active' : ''}"
              >
                <div class="swatch-top">
                  <div class="swatch-dots">
                    ${pref.swatches.map((sw) => `<span class="swatch-dot" style="background-color:${sw.hex}" title="${sw.name}"></span>`).join('')}
                  </div>
                  <span class="radio-ring ${isSelected ? 'is-active' : ''}">
                    ${isSelected ? '<span class="radio-dot"></span>' : ''}
                  </span>
                </div>
                <h3 class="swatch-title">${pref.title}</h3>
                <p class="swatch-sub">${pref.subtitle}</p>
                <div class="swatch-tags">
                  ${pref.swatches.map((sw) => `<span class="swatch-tag">${sw.name}</span>`).join('')}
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
          <span>Back</span>
        </button>
        <button type="button" id="step3NextBtn" class="btn-next">
          <span>Next Step</span>
          <span>${arrows.next}</span>
        </button>
      </div>
    </section>
  `;
}

function renderStep4() {
  const arrows = getArrows();
  const selectedPalette = COLOR_PREFERENCES.find((c) => c.id === projectState.colorPreference);
  const selectedStyleObj = STYLES_DATA.find((s) => s.id === projectState.preferredStyle);
  const finishingLabel = getFinishingLabel(projectState.finishingStatus);

  const budgetDisplay = projectState.budget
    ? `${escapeHtml(projectState.budget)} USD`
    : '—';

  return `
    <section class="animate-step">
      <div class="step-header">
        <span class="step-eyebrow">Step 04 — Final Review</span>
        <h1 class="step-main-title">Review your project summary</h1>
        <p class="step-description">
          Confirm your home details, selected service, and design preferences before generating your design.
        </p>
      </div>

      <div class="dossier-card">
        <div class="dossier-banner">
          <div>
            <p class="dossier-banner-title">Architectural Consultation Brief</p>
            <p class="dossier-banner-tag">Ready for AI Spatial &amp; Aesthetic Synthesis</p>
          </div>
          <span class="group-badge optional">Verified Dossier</span>
        </div>

        <div class="dossier-body">
          <div>
            <div class="dossier-sec-header">
              <h2 class="dossier-sec-title">Home Information</h2>
              <button type="button" data-edit-step="1" class="edit-sec-btn">Edit</button>
            </div>

            <div class="grid-3" style="gap:1rem;">
              <div class="summary-tile">
                <dt class="summary-dt">House Area</dt>
                <dd class="summary-dd-serif">${projectState.houseArea ? `${escapeHtml(projectState.houseArea)} ${escapeHtml(projectState.areaUnit)}` : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">Number of Rooms</dt>
                <dd class="summary-dd-serif">${projectState.numberOfRooms ? escapeHtml(projectState.numberOfRooms) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">Location</dt>
                <dd class="summary-dd-serif">${projectState.location ? escapeHtml(projectState.location) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">Estimated Budget</dt>
                <dd class="summary-dd-serif">${budgetDisplay}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">Property Type</dt>
                <dd class="summary-dd-serif">${projectState.propertyType ? escapeHtml(projectState.propertyType) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">House Condition</dt>
                <dd class="summary-dd-serif">${projectState.houseCondition ? escapeHtml(projectState.houseCondition) : '—'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">Finishing Status</dt>
                <dd class="summary-dd-serif">${finishingLabel ? escapeHtml(finishingLabel) : 'Not specified'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">House Direction</dt>
                <dd class="summary-dd-serif">${projectState.houseDirection ? escapeHtml(projectState.houseDirection) : 'Not specified'}</dd>
              </div>
              <div class="summary-tile">
                <dt class="summary-dt">Project Goal</dt>
                <dd class="summary-dd-text">${projectState.projectGoal ? escapeHtml(projectState.projectGoal) : '—'}</dd>
              </div>
            </div>

            ${projectState.houseCondition === 'Needs Renovation' ? `
              <div style="margin-top:1rem;">
                <p class="summary-dt" style="margin-bottom:0.5rem;">Uploaded House Photos (${projectState.uploadedPhotos.length})</p>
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
                ` : `<p class="upload-sub">No renovation photos uploaded (optional).</p>`}
              </div>
            ` : ''}
          </div>

          <div>
            <div class="dossier-sec-header">
              <h2 class="dossier-sec-title">Selected Service</h2>
              <button type="button" data-edit-step="2" class="edit-sec-btn">Edit</button>
            </div>
            ${projectState.selectedService ? `
              <div class="service-chips">
                <span class="service-chip">
                  <span class="meta-dot"></span>
                  <span>${escapeHtml(projectState.selectedService)}</span>
                </span>
              </div>
            ` : `<p class="error-text">No service selected.</p>`}
          </div>

          <div>
            <div class="dossier-sec-header">
              <h2 class="dossier-sec-title">Design Preferences</h2>
              <button type="button" data-edit-step="3" class="edit-sec-btn">Edit</button>
            </div>

            <div class="grid-2" style="gap:1rem;">
              <div class="pref-summary-card">
                <div>
                  <dt class="summary-dt">Preferred Style</dt>
                  <dd class="summary-dd-serif">${projectState.preferredStyle ? escapeHtml(projectState.preferredStyle) : '—'}</dd>
                  ${selectedStyleObj ? `<p class="upload-sub">${escapeHtml(selectedStyleObj.subtitle)}</p>` : ''}
                </div>
              </div>

              <div class="pref-summary-card">
                <div>
                  <dt class="summary-dt">Color Preference</dt>
                  <dd class="summary-dd-serif">${projectState.colorPreference ? escapeHtml(projectState.colorPreference) : '—'}</dd>
                  ${selectedPalette ? `<p class="upload-sub">${escapeHtml(selectedPalette.subtitle)}</p>` : ''}
                </div>
                ${selectedPalette ? `
                  <div class="mini-swatches">
                    ${selectedPalette.swatches.map((sw) => `<span class="mini-swatch" style="background-color:${sw.hex}" title="${sw.name}"></span>`).join('')}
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
          <span>Back</span>
        </button>
        <button type="button" id="generateDesignBtn" class="btn-generate">
          <span>Generate Design</span>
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
      projectState.validationErrors.uploadedPhotos = 'Only JPG, JPEG, PNG, and WEBP images are allowed.';
      showAtelierToast('Unsupported File Format', 'Please upload only JPG, JPEG, PNG, or WEBP images.');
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
    showAtelierToast('Sample Photos Added', '3 architectural reference photos attached to your renovation brief.');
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
      showAtelierToast('Incomplete Architectural Brief', 'Please complete all required fields in Step 01.');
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
      showAtelierToast('Service Selection Required', 'Please select one service.');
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
      showAtelierToast('Preferences Incomplete', 'Please choose a design style and color preference.');
    }
  });

  document.querySelectorAll('[data-edit-step]').forEach((btn) => {
    btn.addEventListener('click', () => goToStep(Number(btn.dataset.editStep)));
  });

  document.getElementById('step4BackBtn')?.addEventListener('click', () => goToStep(3));
  document.getElementById('generateDesignBtn')?.addEventListener('click', () => {
    const check = validateAllBeforeGenerate();
    if (!check.ok) {
      showAtelierToast('Incomplete Architectural Brief', check.message);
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
  applyTheme(projectState.theme);
  applyDirection(projectState.dir);

  document.getElementById('themeToggleBtn')?.addEventListener('click', () => {
    applyTheme(projectState.theme === 'dark' ? 'light' : 'dark');
  });

  document.getElementById('dirToggleBtn')?.addEventListener('click', () => {
    applyDirection(projectState.dir === 'rtl' ? 'ltr' : 'rtl');
    renderCurrentStep();
  });

  document.getElementById('langSwitchEn')?.addEventListener('click', (e) => {
    e.stopPropagation();
    applyDirection('ltr');
    renderCurrentStep();
  });

  document.getElementById('langSwitchAr')?.addEventListener('click', (e) => {
    e.stopPropagation();
    applyDirection('rtl');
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