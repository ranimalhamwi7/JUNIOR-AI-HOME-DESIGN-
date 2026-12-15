<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ar' ? 'ar' : 'en' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}"
    data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ARCHORA — Project Details</title>

    @vite(['resources/css/client/project-details.css', 'resources/js/client/project-details.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    <style>
        .property-photos-subblock {
            margin-top: 1.5rem;
            padding-top: 1.35rem;
            border-top: 1px solid var(--border-subtle, rgba(45, 42, 38, 0.1));
        }

        .property-photos-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .property-photos-count {
            font-family: 'Inter', 'IBM Plex Sans Arabic', sans-serif;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--accent-bronze, #B28C67);
            background-color: var(--bg-surface-soft, #F8F6F2);
            border: 1px solid rgba(178, 140, 103, 0.28);
            border-radius: 999px;
            padding: 0.15rem 0.6rem;
            line-height: 1.4;
        }

        .property-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
            align-items: start;
        }

        .property-gallery-grid--single {
            grid-template-columns: minmax(220px, 340px);
        }

        .property-photo-card {
            margin: 0;
            background-color: var(--bg-surface-soft, #F8F6F2);
            border: 1px solid var(--border-subtle, rgba(45, 42, 38, 0.12));
            border-radius: 12px;
            padding: 0.35rem;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .property-photo-card:hover {
            border-color: rgba(178, 140, 103, 0.55);
            transform: translateY(-1px);
        }

        .property-photo-card--single {
            max-width: 340px;
        }

        .property-photo-frame {
            width: 100%;
            height: 200px;
            min-height: 180px;
            max-height: 220px;
            overflow: hidden;
            border-radius: 9px;
            background-color: var(--bg-elevated, #E9E1D6);
        }

        .property-photo-img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            border-radius: 9px;
        }

        :root[data-theme="dark"] .property-photos-subblock,
        [data-theme="dark"] .property-photos-subblock {
            border-top-color: rgba(248, 246, 242, 0.1);
        }

        :root[data-theme="dark"] .property-photo-card,
        [data-theme="dark"] .property-photo-card {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(248, 246, 242, 0.12);
        }

        :root[data-theme="dark"] .property-photos-count,
        [data-theme="dark"] .property-photos-count {
            background-color: rgba(178, 140, 103, 0.12);
        }

        @media (max-width: 640px) {

            .property-gallery-grid,
            .property-gallery-grid--single {
                grid-template-columns: 1fr;
            }

            .property-photo-frame {
                height: 190px;
                min-height: 180px;
                max-height: 210px;
            }
        }
    </style>
</head>

<body class="archora-body" data-page="project-details">

    @php
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('client.dashboard')
            ? route('client.dashboard')
            : url('/client/dashboard');

        $myProjectsUrl = \Illuminate\Support\Facades\Route::has('client.projects.index')
            ? route('client.projects.index')
            : url('/my-projects');

        $aiConsultantUrl = \Illuminate\Support\Facades\Route::has('client.ai.chat')
            ? route('client.ai.chat')
            : url('/client/ai/chat');

        $accountUrl = \Illuminate\Support\Facades\Route::has('client.account')
            ? route('client.account')
            : url('/account');

        $projectId = data_get($project ?? null, 'project_id');

        $defaultGenerateUrl = $projectId
            ? url('/client/projects/' . $projectId . '/designs/generate')
            : url('/client/designs/generate');

        $generateDesignActionUrl =
            \Illuminate\Support\Facades\Route::has('client.projects.designs.generate') && $projectId
                ? route('client.projects.designs.generate', ['project' => $projectId])
                : $generateDesignUrl ?? $defaultGenerateUrl;
    @endphp

    {{-- Top Atelier Header --}}
    <header class="archora-header">
        <div class="header-container">
            <a href="{{ $myProjectsUrl }}" class="brand-identity">
                <div class="brand-monogram" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M3 21H21" />
                        <path d="M5 21V9L12 3L19 9V21" />
                        <path d="M9 21V13H15V21" />
                    </svg>
                </div>
                <div class="brand-text-group">
                    <span class="brand-name" data-i18n="brand.name">ARCHORA</span>
                    <span class="brand-tagline" data-i18n="brand.tagline">ARCHITECTURAL STUDIO &amp; CONSULTANCY</span>
                </div>
            </a>

            <nav class="primary-nav" aria-label="Primary Navigation">
                <a href="{{ $dashboardUrl }}"
                    class="nav-link {{ request()->is('client/dashboard*') ? 'is-active' : '' }}"
                    data-i18n="nav.dashboard">Dashboard</a>
                <a href="{{ $myProjectsUrl }}"
                    class="nav-link {{ request()->is('my-projects*') || request()->is('projects*') ? 'is-active' : '' }}"
                    data-i18n="nav.myProjects">My Projects</a>
                <a href="{{ $aiConsultantUrl }}"
                    class="nav-link {{ request()->is('client/ai/chat*') ? 'is-active' : '' }}"
                    data-i18n="nav.aiConsultant">AI Consultant</a>
                <a href="{{ $accountUrl }}" class="nav-link {{ request()->is('account*') ? 'is-active' : '' }}"
                    data-i18n="nav.account">Account</a>
            </nav>

            <div class="header-controls">
                <button type="button" id="mobileMenuToggleBtn" class="control-pill mobile-menu-btn"
                    aria-expanded="false" aria-controls="mobileNavDrawer" aria-label="Toggle navigation menu">
                    <span class="mobile-menu-icon" aria-hidden="true">☰</span>
                    <span class="mobile-menu-label" data-i18n="controls.menu">Menu</span>
                </button>

                <button type="button" class="control-pill theme-toggle-btn" id="themeToggleBtn"
                    aria-label="Toggle Dark or Light Mode">
                    <svg id="themeIconMoon" class="theme-icon" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                    <svg id="themeIconSun" class="theme-icon hidden" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <circle cx="12" cy="12" r="5" />
                        <path
                            d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                    </svg>
                    <span id="themeLabel" data-i18n="controls.darkMode">Dark</span>
                </button>

                <div class="lang-switch" role="group" aria-label="Language Switch">
                    <button type="button" class="lang-btn is-active" data-lang="en">EN</button>
                    <span class="lang-divider" aria-hidden="true">|</span>
                    <button type="button" class="lang-btn" data-lang="ar">عربي</button>
                </div>
            </div>
        </div>

        <div id="mobileNavDrawer" class="mobile-nav-drawer" aria-hidden="true">
            <nav class="mobile-nav-panel" aria-label="Mobile Navigation">
                <a href="{{ $dashboardUrl }}"
                    class="mobile-nav-link {{ request()->is('client/dashboard*') ? 'is-active' : '' }}"
                    data-i18n="nav.dashboard">Dashboard</a>
                <a href="{{ $myProjectsUrl }}"
                    class="mobile-nav-link {{ request()->is('my-projects*') || request()->is('projects*') ? 'is-active' : '' }}"
                    data-i18n="nav.myProjects">My Projects</a>
                <a href="{{ $aiConsultantUrl }}"
                    class="mobile-nav-link {{ request()->is('client/ai/chat*') ? 'is-active' : '' }}"
                    data-i18n="nav.aiConsultant">AI Consultant</a>
                <a href="{{ $accountUrl }}"
                    class="mobile-nav-link {{ request()->is('account*') ? 'is-active' : '' }}"
                    data-i18n="nav.account">Account</a>
            </nav>
        </div>
    </header>

    <main class="dossier-container">
        {{-- Page Title Header --}}
        <div class="dossier-page-header">
            <h1 class="dossier-page-title">
                <span data-i18n="page.titlePrefix">Project Details</span>
                @if (!empty($projectId))
                    <span class="title-code" id="headerProjectCode">— #{{ $projectId }}</span>
                @endif
            </h1>
            <p class="dossier-page-subtitle" data-i18n="page.subtitle">
                Architectural specifications, rooms breakdown, vision generation, cost estimation, client request, and
                company offers.
            </p>
        </div>

        {{-- =====================================================================
             SECTION 01: PROJECT OVERVIEW (ProjectController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-01-overview" aria-labelledby="title-01-overview">
            <div class="section-header">
                <span class="section-code">01 //</span>
                <h2 class="section-title" id="title-01-overview" data-i18n="sec01.title">PROJECT OVERVIEW</h2>
            </div>

            @php
                $rawStatus = strtolower(trim((string) data_get($project ?? null, 'status', '')));
                $serviceTypeVal = data_get($project ?? null, 'service_type');
                $budgetVal = data_get($project ?? null, 'budget');
                $projectGoalVal = data_get($project ?? null, 'project_goal');
                $rawCreatedDate = data_get($project ?? null, 'created_at');

                $hasProjectOverview =
                    !empty($projectId) ||
                    $rawStatus !== '' ||
                    !empty($serviceTypeVal) ||
                    ($budgetVal !== null && $budgetVal !== '') ||
                    !empty($projectGoalVal) ||
                    !empty($rawCreatedDate);

                $statusClassMap = [
                    'pending' => 'status--pending',
                    'in_progress' => 'status--in_progress',
                    'completed' => 'status--completed',
                ];
                $statusLabelMap = [
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                ];
                $statusBadgeClass = $statusClassMap[$rawStatus] ?? '';
                $statusDisplayText = $statusLabelMap[$rawStatus] ?? (data_get($project ?? null, 'status') ?: '');

                $formattedCreatedDate = '';
                if (!empty($rawCreatedDate)) {
                    try {
                        $formattedCreatedDate = \Illuminate\Support\Carbon::parse($rawCreatedDate)->format('d M Y');
                    } catch (\Throwable $e) {
                        $formattedCreatedDate = (string) $rawCreatedDate;
                    }
                }
            @endphp

            @if ($hasProjectOverview)
                <div class="overview-grid">
                    @if (!empty($projectId))
                        <div class="overview-tile">
                            <span class="meta-label" data-i18n="sec01.projectId">Project ID</span>
                            <span class="meta-value" id="overviewProjectId">#{{ $projectId }}</span>
                        </div>
                    @endif

                    @if ($statusDisplayText !== '')
                        <div class="overview-tile overview-tile--featured">
                            <span class="meta-label" data-i18n="sec01.status">Status</span>
                            <span class="status-badge status-badge--hero {{ $statusBadgeClass }}"
                                data-project-status="{{ $rawStatus }}" id="overviewProjectStatus">
                                {{ $statusDisplayText }}
                            </span>
                        </div>
                    @endif

                    @if (!empty($serviceTypeVal))
                        <div class="overview-tile">
                            <span class="meta-label" data-i18n="sec01.serviceType">Service Type</span>
                            <span class="meta-value" id="overviewServiceType">{{ $serviceTypeVal }}</span>
                        </div>
                    @endif

                    @if ($budgetVal !== null && $budgetVal !== '')
                        <div class="overview-tile overview-tile--featured overview-tile--budget">
                            <span class="meta-label" data-i18n="sec01.budget">Budget</span>
                            <span class="meta-value meta-value--budget"
                                id="overviewBudget">{{ $budgetVal }}</span>
                        </div>
                    @endif

                    @if ($formattedCreatedDate !== '')
                        <div class="overview-tile">
                            <span class="meta-label" data-i18n="sec01.createdDate">Created Date</span>
                            <span class="meta-value" id="overviewCreatedDate">{{ $formattedCreatedDate }}</span>
                        </div>
                    @endif
                </div>

                @if (!empty($projectGoalVal))
                    <div class="project-goal-feature">
                        <span class="meta-label" data-i18n="sec01.projectGoal">Project Goal</span>
                        <p class="project-goal-statement" id="overviewProjectGoal">{{ $projectGoalVal }}</p>
                    </div>
                @endif
            @else
                <div class="empty-state-box" id="emptyOverviewState">
                    <p class="empty-state-title" data-i18n="sec01.emptyMessage">Project information will appear after
                        backend integration.</p>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 02: PROPERTY INFORMATION (HouseController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-02-property" aria-labelledby="title-02-property">
            <div class="section-header">
                <span class="section-code">02 //</span>
                <h2 class="section-title" id="title-02-property" data-i18n="sec02.title">PROPERTY INFORMATION</h2>
            </div>

            @php
                $houseObj = $house ?? data_get($project ?? null, 'house');
                $locationVal = data_get($houseObj, 'location', data_get($project ?? null, 'location'));
                $areaVal = data_get($houseObj, 'area', data_get($project ?? null, 'area'));
                $areaUnitVal = data_get($houseObj, 'area_unit', data_get($project ?? null, 'area_unit', ''));
                $roomsVal = data_get($houseObj, 'number_of_rooms', data_get($project ?? null, 'number_of_rooms'));
                $conditionVal = data_get($houseObj, 'house_condition', data_get($project ?? null, 'house_condition'));
                $finishingVal = data_get($houseObj, 'finishing_status', data_get($project ?? null, 'finishing_status'));
                $preferredStyleVal = data_get(
                    $houseObj,
                    'preferred_style',
                    data_get($project ?? null, 'preferred_style'),
                );

                $areaFormatted = $areaVal !== null && $areaVal !== '' ? trim($areaVal . ' ' . $areaUnitVal) : '';

                $hasPropertyData =
                    !empty($locationVal) ||
                    $areaFormatted !== '' ||
                    ($roomsVal !== null && $roomsVal !== '') ||
                    !empty($conditionVal) ||
                    !empty($finishingVal) ||
                    !empty($preferredStyleVal);
            @endphp

            @if ($hasPropertyData)
                <dl class="property-grid">
                    @if (!empty($locationVal))
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.location">Location</dt>
                            <dd class="spec-value" id="houseLocation">{{ $locationVal }}</dd>
                        </div>
                    @endif

                    @if ($areaFormatted !== '')
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.area">Area</dt>
                            <dd class="spec-value" id="houseArea">{{ $areaFormatted }}</dd>
                        </div>
                    @endif

                    @if ($roomsVal !== null && $roomsVal !== '')
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.rooms">Number of Rooms</dt>
                            <dd class="spec-value" id="houseRooms">{{ $roomsVal }}</dd>
                        </div>
                    @endif

                    @if (!empty($conditionVal))
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.condition">House Condition</dt>
                            <dd class="spec-value" id="houseCondition">{{ $conditionVal }}</dd>
                        </div>
                    @endif

                    @if (!empty($finishingVal))
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.finishingStatus">Finishing Status</dt>
                            <dd class="spec-value spec-value--code" id="houseFinishingStatus">{{ $finishingVal }}
                            </dd>
                        </div>
                    @endif

                    @if (!empty($preferredStyleVal))
                        <div class="property-tile property-tile--style">
                            <dt class="spec-label" data-i18n="sec02.preferredStyle">Preferred Style</dt>
                            <dd class="spec-value spec-value--style" id="housePreferredStyle">
                                {{ $preferredStyleVal }}</dd>
                        </div>
                    @endif
                </dl>
            @else
                <div class="empty-state-box" id="emptyPropertyState">
                    <p class="empty-state-title" data-i18n="sec02.emptyMessage">Property information will appear after
                        backend integration.</p>
                </div>
            @endif

            @if ($house && $house->images()->count())
                @php
                    $propertyImages = $house->images()->get();
                    $isSinglePropertyPhoto = $propertyImages->count() === 1;
                @endphp

                <div class="property-photos-subblock" id="propertyPhotosGallery">
                    <div class="property-photos-header">
                        <span class="spec-label" data-i18n="sec02.photosTitle">Property Photos</span>
                        <span class="property-photos-count">{{ $propertyImages->count() }}</span>
                    </div>

                    <div
                        class="property-gallery-grid {{ $isSinglePropertyPhoto ? 'property-gallery-grid--single' : '' }}">
                        @foreach ($propertyImages as $image)
                            <figure
                                class="property-photo-card {{ $isSinglePropertyPhoto ? 'property-photo-card--single' : '' }}">
                                <div class="property-photo-frame">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Property Photo"
                                        class="property-photo-img" loading="lazy">
                                </div>
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 03: ROOMS BREAKDOWN
             ===================================================================== --}}
        <section class="dossier-card" id="section-03-rooms" aria-labelledby="title-03-rooms">
            <div class="section-header">
                <span class="section-code">03 //</span>
                <h2 class="section-title" id="title-03-rooms" data-i18n="sec03Rooms.title">ROOMS BREAKDOWN</h2>
            </div>

            @php
                $rawRoomsSource =
                    $rooms ??
                    (data_get($project ?? null, 'rooms') ??
                        (data_get($houseObj ?? null, 'rooms') ??
                            (data_get($project ?? null, 'rooms_breakdown') ??
                                data_get($houseObj ?? null, 'rooms_breakdown', []))));

                if (is_string($rawRoomsSource) && trim($rawRoomsSource) !== '') {
                    $decodedRooms = json_decode($rawRoomsSource, true);
                    $roomItems = is_array($decodedRooms) ? $decodedRooms : [];
                } elseif (is_iterable($rawRoomsSource)) {
                    $roomItems = is_array($rawRoomsSource) ? $rawRoomsSource : iterator_to_array($rawRoomsSource);
                } else {
                    $roomItems = [];
                }
            @endphp

            @if (count($roomItems) > 0)
                <div class="rooms-grid" id="roomsBreakdownGrid">
                    @foreach ($roomItems as $index => $room)
                        @php
                            $roomNumber = data_get($room, 'room_number') ?? $index + 1;
                            $roomType =
                                data_get($room, 'room_type') ??
                                (data_get($room, 'type') ?? (data_get($room, 'name') ?? ''));
                            $roomLength =
                                data_get($room, 'length_m') ??
                                (data_get($room, 'length') ?? data_get($room, 'room_length'));
                            $roomWidth =
                                data_get($room, 'width_m') ??
                                (data_get($room, 'width') ?? data_get($room, 'room_width'));
                            $roomCalcArea =
                                data_get($room, 'calculated_area_m2') ??
                                (data_get($room, 'calculated_area') ?? data_get($room, 'area'));

                            if (
                                ($roomCalcArea === null || $roomCalcArea === '') &&
                                is_numeric($roomLength) &&
                                is_numeric($roomWidth)
                            ) {
                                $roomCalcArea = round((float) $roomLength * (float) $roomWidth, 2);
                            }

                            $roomNotes =
                                data_get($room, 'details') ??
                                (data_get($room, 'notes') ?? (data_get($room, 'description') ?? ''));
                        @endphp

                        <article class="room-dossier-card" data-room-index="{{ $index }}">
                            <div class="room-dossier-top">
                                <span class="room-dossier-code">
                                    <span data-i18n="sec03Rooms.roomLabel">Room</span>
                                    #{{ str_pad((string) $roomNumber, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                @if ($roomCalcArea !== null && $roomCalcArea !== '')
                                    <span class="room-area-pill">{{ $roomCalcArea }} m²</span>
                                @endif
                            </div>

                            <div class="room-dossier-type-block">
                                <span class="spec-label" data-i18n="sec03Rooms.roomType">Room Type</span>
                                <h3 class="room-dossier-type">{{ $roomType !== '' ? $roomType : '—' }}</h3>
                            </div>

                            <dl class="room-dimensions-grid">
                                <div class="room-dim-cell">
                                    <dt class="spec-label" data-i18n="sec03Rooms.length">Length</dt>
                                    <dd class="spec-value">
                                        {{ $roomLength !== null && $roomLength !== '' ? $roomLength . ' m' : '—' }}
                                    </dd>
                                </div>

                                <div class="room-dim-cell">
                                    <dt class="spec-label" data-i18n="sec03Rooms.width">Width</dt>
                                    <dd class="spec-value">
                                        {{ $roomWidth !== null && $roomWidth !== '' ? $roomWidth . ' m' : '—' }}
                                    </dd>
                                </div>

                                <div class="room-dim-cell room-dim-cell--highlight">
                                    <dt class="spec-label" data-i18n="sec03Rooms.calculatedArea">Calculated Area</dt>
                                    <dd class="spec-value spec-value--code">
                                        {{ $roomCalcArea !== null && $roomCalcArea !== '' ? $roomCalcArea . ' m²' : '—' }}
                                    </dd>
                                </div>
                            </dl>

                            <div class="room-notes-block">
                                <span class="spec-label" data-i18n="sec03Rooms.notes">Notes &amp; Details</span>
                                <p class="room-notes-text">
                                    {{ trim((string) $roomNotes) !== '' ? $roomNotes : '—' }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state-box" id="emptyRoomsState">
                    <p class="empty-state-title" data-i18n="sec03Rooms.emptyMessage">No room breakdown recorded for
                        this project yet.</p>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 04: VISION GENERATION (DesignController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-04-vision" aria-labelledby="title-04-vision">
            <div class="section-header section-header--with-action">
                <div class="section-header-left">
                    <span class="section-code">04 //</span>
                    <h2 class="section-title" id="title-04-vision" data-i18n="sec04Vision.title">VISION GENERATION
                    </h2>
                </div>

                <form action="{{ $generateDesignActionUrl }}" method="POST" class="inline-action-form"
                    id="generateDesignForm">
                    @csrf
                    <button type="submit" class="btn-generate-primary" id="generateDesignBtn"
                        data-i18n="sec04Vision.generateVision">
                        ✨ Generate Vision
                    </button>
                </form>
            </div>

            @php
                $designItems = $designs ?? data_get($project ?? null, 'designs', []);
                $designCount = is_countable($designItems) ? count($designItems) : 0;
            @endphp

            @if ($designCount > 0)
                <div class="designs-grid" id="designsGrid">
                    @foreach ($designItems as $design)
                        @php
                            $designId = data_get($design, 'design_id');
                            $designImageUrl = data_get($design, 'design_image') ?? '';
                            $designTypeVal = data_get($design, 'design_type') ?? '';
                            $model3dUrl = data_get($design, 'model_3d') ?? '';
                            $rawGenDate = data_get($design, 'generated_date') ?? '';
                            $genDateFormatted = '';
                            if (!empty($rawGenDate)) {
                                try {
                                    $genDateFormatted = \Illuminate\Support\Carbon::parse($rawGenDate)->format('d M Y');
                                } catch (\Throwable $e) {
                                    $genDateFormatted = (string) $rawGenDate;
                                }
                            }
                        @endphp

                        <article class="design-card"
                            @if (!empty($designId)) data-design-id="{{ $designId }}" @endif>
                            @if (!empty($designImageUrl))
                                <div class="design-image-frame">
                                    <img src="{{ $designImageUrl }}" alt="{{ $designTypeVal }}"
                                        class="design-image" loading="lazy">
                                </div>
                            @endif

                            <div class="design-card-body">
                                @if (!empty($designTypeVal))
                                    <div class="design-meta-top">
                                        <span class="design-type-label" data-i18n="sec04Vision.designType">Design
                                            Type</span>
                                        <h3 class="design-type-value">{{ $designTypeVal }}</h3>
                                    </div>
                                @endif

                                @if ($genDateFormatted !== '' || !empty($model3dUrl))
                                    <div class="design-meta-bottom">
                                        @if ($genDateFormatted !== '')
                                            <div class="design-date-group">
                                                <span class="design-date-label"
                                                    data-i18n="sec04Vision.generatedDate">Generated Date</span>
                                                <time class="design-date-value"
                                                    datetime="{{ $rawGenDate }}">{{ $genDateFormatted }}</time>
                                            </div>
                                        @endif

                                        @if (!empty($model3dUrl))
                                            <a href="{{ $model3dUrl }}" target="_blank" rel="noopener noreferrer"
                                                class="btn-text-link" data-i18n="sec04Vision.view3dModel">
                                                View 3D Model &rarr;
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state-box empty-state-box--designs" id="emptyDesignsState">
                    <span class="empty-state-rule" aria-hidden="true"></span>
                    <p class="empty-state-title" data-i18n="sec04Vision.emptyMessage">No vision has been generated
                        yet.</p>
                    <p class="empty-state-caption" data-i18n="sec04Vision.emptyCaption">
                        Use the action above to prepare an architectural vision dossier for this property.
                    </p>
                </div>
            @endif

            <div class="vision-placeholders-grid" id="visionPlaceholdersGrid">
                <div class="vision-preview-placeholder" id="visionPreviewPlaceholder">
                    <span class="meta-label" data-i18n="sec04Vision.previewLabel">Vision Preview Placeholder</span>
                    <div class="vision-preview-canvas">
                        <span class="vision-preview-badge" data-i18n="sec04Vision.previewBadge">AWAITING VISION
                            RENDER</span>
                        <p class="vision-preview-title" data-i18n="sec04Vision.previewTitle">Vision Preview
                            Placeholder</p>
                        <p class="vision-preview-caption" data-i18n="sec04Vision.previewCaption">
                            Generated architectural renders and spatial previews will appear here once enabled.
                        </p>
                    </div>
                </div>

                <div class="vision-specs-stack">
                    <div class="vision-detail-box" id="visionDescriptionPlaceholder">
                        <span class="meta-label" data-i18n="sec04Vision.descriptionLabel">Vision Description</span>
                        <p class="vision-detail-copy" data-i18n="sec04Vision.descriptionPlaceholder">
                            Spatial atmosphere, daylighting composition, and architectural narrative will be presented
                            here after vision generation.
                        </p>
                    </div>

                    <div class="vision-detail-box" id="recommendedMaterialsPlaceholder">
                        <span class="meta-label" data-i18n="sec04Vision.materialsLabel">Recommended Materials</span>
                        <p class="vision-detail-copy" data-i18n="sec04Vision.materialsPlaceholder">
                            Curated stone, timber, wall finishes, and tactile surface recommendations will appear here
                            once generated.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 05: COST ESTIMATION (CostEstimationController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-05-cost" aria-labelledby="title-05-cost">
            <div class="section-header">
                <span class="section-code">05 //</span>
                <h2 class="section-title" id="title-05-cost" data-i18n="sec05.title">COST ESTIMATION</h2>
            </div>

            @php
                $costObj =
                    $costEstimation ??
                    (data_get($project ?? null, 'costEstimation') ?? data_get($project ?? null, 'cost_estimation'));

                $paintingCostVal = data_get($costObj, 'painting_cost');
                $renovationCostVal = data_get($costObj, 'renovation_cost');
                $furnishingCostVal = data_get($costObj, 'furnishing_cost');
                $designCostVal = data_get($costObj, 'design_cost');
                $totalCostVal = data_get($costObj, 'total_cost');

                $hasCostData =
                    ($paintingCostVal !== null && $paintingCostVal !== '') ||
                    ($renovationCostVal !== null && $renovationCostVal !== '') ||
                    ($furnishingCostVal !== null && $furnishingCostVal !== '') ||
                    ($designCostVal !== null && $designCostVal !== '') ||
                    ($totalCostVal !== null && $totalCostVal !== '');
            @endphp

            @if ($hasCostData)
                <div class="cost-breakdown-list">
                    @if ($paintingCostVal !== null && $paintingCostVal !== '')
                        <div class="cost-line">
                            <span class="cost-line-label" data-i18n="sec05.paintingCost">Painting Cost</span>
                            <span class="cost-line-amount" id="costPainting">{{ $paintingCostVal }}</span>
                        </div>
                    @endif

                    @if ($renovationCostVal !== null && $renovationCostVal !== '')
                        <div class="cost-line">
                            <span class="cost-line-label" data-i18n="sec05.renovationCost">Renovation Cost</span>
                            <span class="cost-line-amount" id="costRenovation">{{ $renovationCostVal }}</span>
                        </div>
                    @endif

                    @if ($furnishingCostVal !== null && $furnishingCostVal !== '')
                        <div class="cost-line">
                            <span class="cost-line-label" data-i18n="sec05.furnishingCost">Furnishing Cost</span>
                            <span class="cost-line-amount" id="costFurnishing">{{ $furnishingCostVal }}</span>
                        </div>
                    @endif

                    @if ($designCostVal !== null && $designCostVal !== '')
                        <div class="cost-line">
                            <span class="cost-line-label" data-i18n="sec05.designCost">Design Cost</span>
                            <span class="cost-line-amount" id="costDesign">{{ $designCostVal }}</span>
                        </div>
                    @endif

                    @if ($totalCostVal !== null && $totalCostVal !== '')
                        <div class="cost-total-row" id="costTotalRow">
                            <span class="cost-total-label" data-i18n="sec05.totalCost">Total Cost</span>
                            <span class="cost-total-amount" id="costTotal">{{ $totalCostVal }}</span>
                        </div>
                    @endif
                </div>
            @else
                <div class="empty-state-box" id="emptyCostState">
                    <p class="empty-state-title" data-i18n="sec05.emptyMessage">Cost estimation will appear after
                        project analysis.</p>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 06: CLIENT REQUEST
             ===================================================================== --}}
        <section class="dossier-card" id="section-06-request" aria-labelledby="title-06-request">
            <div class="section-header">
                <span class="section-code">06 //</span>
                <h2 class="section-title" id="title-06-request" data-i18n="sec06.title">CLIENT REQUEST</h2>
            </div>

            @php
                $requestObj =
                    $clientRequest ??
                    (data_get($project ?? null, 'clientRequest') ?? data_get($project ?? null, 'client_request'));

                $reqTitle = data_get($requestObj, 'title');
                $reqDescription = data_get($requestObj, 'description');
                $reqStatus = data_get($requestObj, 'status');
                $reqRawDate =
                    data_get($requestObj, 'publish_date') ??
                    (data_get($requestObj, 'published_at') ?? (data_get($requestObj, 'created_at') ?? ''));

                $reqPublishDate = '';
                if (!empty($reqRawDate)) {
                    try {
                        $reqPublishDate = \Illuminate\Support\Carbon::parse($reqRawDate)->format('d M Y');
                    } catch (\Throwable $e) {
                        $reqPublishDate = (string) $reqRawDate;
                    }
                }

                $hasRequest =
                    !empty($reqTitle) || !empty($reqDescription) || !empty($reqStatus) || $reqPublishDate !== '';
            @endphp

            @if ($hasRequest)
                <div class="client-request-panel">
                    <div class="request-top-row">
                        @if (!empty($reqTitle))
                            <h3 class="request-title" id="clientRequestTitle">{{ $reqTitle }}</h3>
                        @endif

                        @if (!empty($reqStatus))
                            <span class="status-badge status-badge--request"
                                id="clientRequestStatus">{{ $reqStatus }}</span>
                        @endif
                    </div>

                    @if (!empty($reqDescription))
                        <p class="request-description" id="clientRequestDescription">{{ $reqDescription }}</p>
                    @endif

                    @if ($reqPublishDate !== '')
                        <div class="request-footer-meta">
                            <span class="meta-label" data-i18n="sec06.publishDate">Publish Date</span>
                            <time class="meta-value" id="clientRequestPublishDate"
                                datetime="{{ $reqRawDate }}">{{ $reqPublishDate }}</time>
                        </div>
                    @endif
                </div>
            @else
                <div class="empty-state-box" id="emptyRequestState">
                    <p class="empty-state-title" data-i18n="sec06.noRequest">No client request available.</p>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 07: COMPANY OFFERS (ProposalController)
             ===================================================================== --}}
        <section class="dossier-card dossier-card--offers" id="section-07-offers" aria-labelledby="title-07-offers">
            <div class="section-header">
                <span class="section-code">07 //</span>
                <h2 class="section-title" id="title-07-offers" data-i18n="sec07.title">COMPANY OFFERS</h2>
            </div>

            @php
                $offerItems =
                    $offers ??
                    (data_get($project ?? null, 'proposals') ?? (data_get($project ?? null, 'offers') ?? []));
                $offerCount = is_countable($offerItems) ? count($offerItems) : 0;
            @endphp

            @if ($offerCount > 0)
                <div class="offers-stack" id="offersStack">
                    @foreach ($offerItems as $offer)
                        @php
                            $offerId = data_get($offer, 'id');
                            $companyName = data_get($offer, 'company_name') ?? (data_get($offer, 'company.name') ?? '');
                            $offerTitle = data_get($offer, 'title') ?? '';
                            $offerDescription = data_get($offer, 'description') ?? '';
                            $offeredPrice = data_get($offer, 'offered_price') ?? '';
                            $executionDuration = data_get($offer, 'execution_duration') ?? '';

                            $offerStatusRaw = trim((string) (data_get($offer, 'status') ?? 'Pending'));
                            $offerStatusLower = strtolower($offerStatusRaw);
                            $isPending = $offerStatusLower === 'pending';

                            $acceptEndpoint =
                                data_get($offer, 'accept_url') ??
                                (\Illuminate\Support\Facades\Route::has('client.offers.accept') && $offerId
                                    ? route('client.offers.accept', ['offer' => $offerId])
                                    : (\Illuminate\Support\Facades\Route::has('client.proposals.accept') && $offerId
                                        ? route('client.proposals.accept', ['proposal' => $offerId])
                                        : url('/client/offers/' . ($offerId ?? 0) . '/accept')));

                            $rejectEndpoint =
                                data_get($offer, 'reject_url') ??
                                (\Illuminate\Support\Facades\Route::has('client.offers.reject') && $offerId
                                    ? route('client.offers.reject', ['offer' => $offerId])
                                    : (\Illuminate\Support\Facades\Route::has('client.proposals.reject') && $offerId
                                        ? route('client.proposals.reject', ['proposal' => $offerId])
                                        : url('/client/offers/' . ($offerId ?? 0) . '/reject')));
                        @endphp

                        <article class="offer-card offer-card--{{ $offerStatusLower }}"
                            data-offer-id="{{ $offerId ?? '' }}" data-offer-status="{{ $offerStatusLower }}">
                            <div class="offer-card-header">
                                <div class="offer-identity">
                                    @if (!empty($companyName))
                                        <span class="offer-company"
                                            data-offer-field="company_name">{{ $companyName }}</span>
                                    @endif

                                    @if (!empty($offerTitle))
                                        <h3 class="offer-title" data-offer-field="title">{{ $offerTitle }}</h3>
                                    @endif
                                </div>

                                <span class="status-badge status-badge--offer offer-status--{{ $offerStatusLower }}"
                                    data-offer-status-badge>
                                    {{ $offerStatusRaw }}
                                </span>
                            </div>

                            @if (!empty($offerDescription))
                                <p class="offer-description" data-offer-field="description">{{ $offerDescription }}
                                </p>
                            @endif

                            <div class="offer-terms-row">
                                @if ($offeredPrice !== null && $offeredPrice !== '')
                                    <div class="offer-term-cell">
                                        <span class="meta-label" data-i18n="sec07.offeredPrice">Offered Price</span>
                                        <span class="offer-term-value offer-price"
                                            data-offer-field="offered_price">{{ $offeredPrice }}</span>
                                    </div>
                                @endif

                                @if (!empty($executionDuration))
                                    <div class="offer-term-cell">
                                        <span class="meta-label" data-i18n="sec07.executionDuration">Execution
                                            Duration</span>
                                        <span class="offer-term-value"
                                            data-offer-field="execution_duration">{{ $executionDuration }}</span>
                                    </div>
                                @endif

                                <div class="offer-term-cell">
                                    <span class="meta-label" data-i18n="sec07.offerStatus">Offer Status</span>
                                    <span class="offer-term-value" data-offer-status-text>{{ $offerStatusRaw }}</span>
                                </div>
                            </div>

                            @if ($isPending)
                                <div class="offer-actions" data-offer-actions>
                                    <button type="button" class="btn-atelier-primary" data-offer-action="accept"
                                        data-offer-id="{{ $offerId ?? '' }}" data-action-url="{{ $acceptEndpoint }}"
                                        data-i18n="sec07.acceptOffer">
                                        Accept Offer
                                    </button>

                                    <button type="button" class="btn-atelier-outline" data-offer-action="reject"
                                        data-offer-id="{{ $offerId ?? '' }}" data-action-url="{{ $rejectEndpoint }}"
                                        data-i18n="sec07.rejectOffer">
                                        Reject Offer
                                    </button>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty-state-box empty-state-box--offers" id="emptyOffersState">
                    <span class="empty-state-rule" aria-hidden="true"></span>
                    <p class="empty-state-title" data-i18n="sec07.noOffers">No company offers available.</p>
                    <p class="empty-state-caption" data-i18n="sec07.noOffersCaption">
                        Proposals submitted by architectural and contracting studios will be reviewed here once
                        available.
                    </p>
                </div>
            @endif
        </section>
    </main>

    {{-- Minimal Feedback Toast --}}
    <div class="dossier-toast" id="dossierToast" role="status" aria-live="polite" hidden></div>

</body>

</html>
