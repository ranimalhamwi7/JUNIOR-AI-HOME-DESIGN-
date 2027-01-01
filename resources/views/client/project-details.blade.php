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
            cursor: zoom-in;
        }

        .property-photo-trigger {
            display: block;
            width: 100%;
            height: 100%;
            padding: 0;
            border: 0;
            background: transparent;
            cursor: zoom-in;
        }

        .rooms-summary-bar {
            margin-top: 1.15rem;
            padding-top: 0.9rem;
            border-top: 1px solid var(--border-subtle, rgba(45, 42, 38, 0.12));
            display: flex;
            align-items: center;
            justify-content: flex-end;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-primary, #2D2A26);
        }

        .image-preview-modal[hidden] {
            display: none;
        }

        .image-preview-modal {
            position: fixed;
            inset: 0;
            z-index: 90;
            background: rgba(24, 21, 18, 0.82);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }

        .image-preview-dialog {
            position: relative;
            max-width: min(960px, 100%);
            max-height: 90vh;
            background: #FAF8F5;
            border: 1px solid #D8CEC0;
            border-radius: 14px;
            padding: 1rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .image-preview-close {
            align-self: flex-end;
            border: 1px solid #C6B49E;
            background: #FFFFFF;
            color: #2D2A26;
            border-radius: 8px;
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
        }

        .image-preview-img {
            max-width: 100%;
            max-height: 74vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            display: block;
            margin: 0 auto;
        }

        .image-preview-caption {
            font-size: 0.85rem;
            color: #5C432E;
            text-align: center;
            margin: 0;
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

        $createProjectUrl = \Illuminate\Support\Facades\Route::has('client.projects.create')
            ? route('client.projects.create')
            : url('/create-project');

        $projectId = data_get($project ?? null, 'project_id') ?? data_get($project ?? null, 'id');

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
            <a href="{{ url('/') }}" class="brand-identity">
                <x-logo class="brand-monogram" style="width: 40px; height: 40px; border: 0; background: transparent;" />
                <div class="brand-text-group">
                    <span class="brand-name" data-i18n="brand.name">ARCHORA</span>
                    <span class="brand-tagline">Architectural Intelligence</span>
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
                <a href="{{ $createProjectUrl }}"
                    class="nav-link {{ request()->is('create-project*') ? 'is-active' : '' }}"
                    data-i18n="nav.createProject">Create Project</a>
            </nav>

            <div class="header-controls">
                <button type="button" id="mobileMenuToggleBtn" class="control-pill mobile-menu-btn"
                    aria-expanded="false" aria-controls="mobileNavDrawer" aria-label="Toggle navigation menu">
                    <span class="mobile-menu-icon" aria-hidden="true">☰</span>
                    <span class="mobile-menu-label" data-i18n="controls.menu">Menu</span>
                </button>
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
                <a href="{{ $createProjectUrl }}"
                    class="mobile-nav-link {{ request()->is('create-project*') ? 'is-active' : '' }}"
                    data-i18n="nav.createProject">Create Project</a>
            </nav>
        </div>
    </header>

    <main class="dossier-container" @if (!empty($projectId)) data-project-id="{{ $projectId }}" @endif>
        {{-- Page Title Header (Change 01) --}}
        <div class="dossier-page-header">
            <h1 class="dossier-page-title">
                <span data-i18n="page.titlePrefix">Project Details</span>
                @if (!empty($projectId))
                    <span class="title-code" id="headerProjectCode">— #{{ $projectId }}</span>
                @endif
            </h1>
            <p class="dossier-page-subtitle" data-i18n="page.subtitle">
                Explore your project details, design vision, and recommendations.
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
                $statusBadgeClass = $statusClassMap[$rawStatus] ?? 'status--neutral';
                $statusDisplayText =
                    $statusLabelMap[$rawStatus] ?? (data_get($project ?? null, 'status') ?: 'Unspecified');

                $budgetFormatted = '';
                if ($budgetVal !== null && $budgetVal !== '') {
                    $budgetFormatted = is_numeric($budgetVal)
                        ? number_format((float) $budgetVal, 0, '.', ',')
                        : (string) $budgetVal;
                }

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

                    @if ($budgetFormatted !== '')
                        <div class="overview-tile overview-tile--featured overview-tile--budget">
                            <span class="meta-label" data-i18n="sec01.budget">Budget</span>
                            <span class="meta-value meta-value--budget"
                                id="overviewBudget">{{ $budgetFormatted }}</span>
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
                $roomsVal = data_get($houseObj, 'number_of_rooms', data_get($project ?? null, 'number_of_rooms'));
                $conditionVal = data_get($houseObj, 'house_condition', data_get($project ?? null, 'house_condition'));
                $finishingVal = data_get($houseObj, 'finishing_status', data_get($project ?? null, 'finishing_status'));
                $preferredStyleVal = data_get(
                    $houseObj,
                    'preferred_style',
                    data_get($project ?? null, 'preferred_style'),
                );

                $areaFormatted = '';
                if ($areaVal !== null && $areaVal !== '') {
                    $areaFormatted = is_numeric($areaVal)
                        ? rtrim(rtrim(number_format((float) $areaVal, 2, '.', ''), '0'), '.') . ' m²'
                        : (string) $areaVal;
                }

                $conditionLabel = match (strtolower(trim((string) $conditionVal))) {
                    'new_house', 'new house', 'new' => 'New House',
                    'needs_renovation', 'needs renovation', 'renovation' => 'Needs Renovation',
                    default => (string) $conditionVal,
                };

                $finishingLabel = match (strtolower(trim((string) $finishingVal))) {
                    'shell' => 'Shell',
                    'semi_finished', 'semi finished', 'semi-finished' => 'Semi Finished',
                    'finished' => 'Finished',
                    default => (string) $finishingVal,
                };

                $hasPropertyData =
                    !empty($locationVal) ||
                    $areaFormatted !== '' ||
                    ($roomsVal !== null && $roomsVal !== '') ||
                    $conditionLabel !== '' ||
                    $finishingLabel !== '' ||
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

                    @if ($conditionLabel !== '')
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.condition">House Condition</dt>
                            <dd class="spec-value" id="houseCondition">{{ $conditionLabel }}</dd>
                        </div>
                    @endif

                    @if ($finishingLabel !== '')
                        <div class="property-tile">
                            <dt class="spec-label" data-i18n="sec02.finishingStatus">Finishing Status</dt>
                            <dd class="spec-value spec-value--code" id="houseFinishingStatus">{{ $finishingLabel }}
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

            @if ($houseObj && method_exists($houseObj, 'propertyImages') && $houseObj->propertyImages()->count())
                @php
                    $propertyImages = $houseObj->propertyImages()->orderBy('image_id')->get();
                    $isSinglePropertyPhoto = $propertyImages->count() === 1;
                @endphp

                <div class="property-photos-subblock" id="propertyPhotosGallery">
                    <div class="property-photos-header">
                        <span class="spec-label" data-i18n="sec02.photosTitle">Property Photos</span>
                        <span class="property-photos-count">{{ $propertyImages->count() }}</span>
                    </div>

                    <div
                        class="property-gallery-grid {{ $isSinglePropertyPhoto ? 'property-gallery-grid--single' : '' }}">
                        @foreach ($propertyImages as $photoIdx => $image)
                            @php
                                $photoAlt = 'Property photo ' . ($photoIdx + 1) . ' for Project #' . $projectId;
                            @endphp
                            <figure
                                class="property-photo-card {{ $isSinglePropertyPhoto ? 'property-photo-card--single' : '' }}">
                                <div class="property-photo-frame">
                                    <button type="button" class="property-photo-trigger"
                                        data-preview-src="{{ asset('storage/' . $image->image_path) }}"
                                        data-preview-alt="{{ $photoAlt }}"
                                        aria-label="Preview {{ $photoAlt }}">
                                        <img src="{{ asset('storage/' . $image->image_path) }}"
                                            alt="{{ $photoAlt }}" class="property-photo-img" loading="lazy">
                                    </button>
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

                $totalRoomsAreaSum = 0.0;
                $hasAnyRoomArea = false;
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

                            if (is_numeric($roomCalcArea)) {
                                $totalRoomsAreaSum += (float) $roomCalcArea;
                                $hasAnyRoomArea = true;
                            }

                            $roomNotes =
                                data_get($room, 'details') ??
                                (data_get($room, 'notes') ?? (data_get($room, 'description') ?? ''));
                        @endphp

                        <article class="room-dossier-card" data-room-index="{{ $index }}">
                            <div class="room-dossier-top">
                                <div class="room-dossier-type-block">
                                    <h3 class="room-dossier-type">{{ $roomType !== '' ? $roomType : '—' }}</h3>
                                    <span class="room-dossier-code">
                                        <span data-i18n="sec03Rooms.roomLabel">Room</span>
                                        #{{ str_pad((string) $roomNumber, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                                @if ($roomCalcArea !== null && $roomCalcArea !== '')
                                    <span class="room-area-pill">{{ $roomCalcArea }} m²</span>
                                @endif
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

                @if ($hasAnyRoomArea)
                    <div class="rooms-summary-bar" id="roomsTotalAreaSummary">
                        Total Rooms Area: {{ rtrim(rtrim(number_format($totalRoomsAreaSum, 2, '.', ''), '0'), '.') }}
                        m²
                    </div>
                @endif
            @else
                <div class="empty-state-box" id="emptyRoomsState">
                    <p class="empty-state-title" data-i18n="sec03Rooms.emptyMessage">No room breakdown recorded for
                        this project yet.</p>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 04: VISION GENERATION
             ===================================================================== --}}
        <section class="dossier-card" id="section-04-vision" aria-labelledby="title-04-vision">
            <div class="section-header section-header--with-action">
                <div class="section-header-left">
                    <span class="section-code">04 //</span>
                    <h2 class="section-title" id="title-04-vision">
                        VISION GENERATION
                    </h2>
                </div>

                @if (!empty($projectId))
                    <form action="{{ route('client.projects.vision.generate', ['projectId' => $projectId]) }}"
                        method="POST" class="inline-action-form" id="generateVisionForm">
                        @csrf
                        <button type="submit" class="btn-generate-primary" id="generateVisionBtn">
                            ✨ Generate Vision
                        </button>
                    </form>
                @endif
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($vision ?? ($project->vision ?? null))
                @php
                    $visionResult = $vision ?? $project->vision;
                    $roomVisionImages = $visionResult->images->where('image_type', 'room');
                @endphp

                <div class="vision-result" id="visionResult">
                    <div class="vision-result-content">
                        <h3 class="design-type-value">
                            {{ $visionResult->vision_title }}
                        </h3>

                        @if ($visionResult->created_at)
                            <div class="design-date-group">
                                <span class="design-date-label">Generated Date</span>
                                <time class="design-date-value" datetime="{{ $visionResult->created_at }}">
                                    {{ $visionResult->created_at->format('d M Y') }}
                                </time>
                            </div>
                        @endif
                    </div>

                    @if ($roomVisionImages->isNotEmpty())
                        <div class="vision-rooms-gallery">
                            <h3 class="design-type-value">Individual Room Designs</h3>

                            <div class="vision-rooms-grid">
                                @foreach ($roomVisionImages as $roomImage)
                                    @php
                                        $roomTitle = $roomImage->room?->room_type ?? 'Room Design';
                                    @endphp
                                    <div class="vision-room-card">
                                        <div class="vision-room-image-frame">
                                            <button type="button" class="property-photo-trigger"
                                                data-preview-src="{{ asset('storage/' . $roomImage->image_path) }}"
                                                data-preview-alt="{{ $roomTitle }} generated design"
                                                aria-label="Preview {{ $roomTitle }} design">
                                                <img src="{{ asset('storage/' . $roomImage->image_path) }}"
                                                    alt="{{ $roomTitle }}" class="vision-room-image"
                                                    loading="lazy">
                                            </button>
                                        </div>

                                        <h4 class="vision-room-title">
                                            {{ $roomTitle }}
                                        </h4>

                                        <div class="vision-room-details">
                                            <div class="vision-detail-box">
                                                <span class="meta-label">Vision Description</span>
                                                <p class="vision-detail-copy">
                                                    {{ $roomImage->room_description ?? 'No description available.' }}
                                                </p>
                                            </div>

                                            <div class="vision-detail-box">
                                                <span class="meta-label">Recommended Materials</span>
                                                @if (!empty($roomImage->recommended_materials))
                                                    <ul class="recommended-materials-list">
                                                        @foreach ($roomImage->recommended_materials as $material)
                                                            <li>{{ $material }}</li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <p class="vision-detail-copy">
                                                        No materials available.
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="empty-state-box empty-state-box--designs" id="emptyVisionState">
                    <span class="empty-state-rule" aria-hidden="true"></span>
                    <p class="empty-state-title">No vision has been generated yet.</p>
                    <p class="empty-state-caption">
                        Use the action above to generate an architectural vision for this property.
                    </p>
                </div>
            @endif
        </section>

        {{-- =====================================================================
             SECTION 05: RECOMMENDED PRODUCTS (ProductRecommendationController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-05-recommended-products"
            aria-labelledby="title-05-recommended-products"
            @if (!empty($projectId)) data-project-id="{{ $projectId }}" @endif>
            <div class="section-header section-header--with-action">
                <div class="section-header-left">
                    <span class="section-code">05 //</span>
                    <h2 class="section-title" id="title-05-recommended-products" data-i18n="sec05RecProducts.title">
                        RECOMMENDED PRODUCTS
                    </h2>
                </div>

                <button type="button" class="btn-atelier-outline" id="loadRecommendedProductsBtn"
                    data-recommendation-trigger="products" data-i18n="sec05RecProducts.loadAction">
                    Load Recommended Products
                </button>
            </div>

            <div class="recommendation-section-body" id="recommendedProductsContent"
                data-recommendation-state="idle">
                <div class="empty-state-box" id="emptyRecommendedProductsState">
                    <span class="empty-state-rule" aria-hidden="true"></span>
                    <p class="empty-state-title" data-i18n="sec05RecProducts.idleMessage">
                        Recommended products tailored to your project brief are ready to load.
                    </p>
                    <p class="empty-state-caption" data-i18n="sec05RecProducts.idleCaption">
                        Select "Load Recommended Products" to retrieve matching products from your project
                        specifications.
                    </p>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 06: RECOMMENDED COMPANIES (CompanyRecommendationController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-06-recommended-companies"
            aria-labelledby="title-06-recommended-companies"
            @if (!empty($projectId)) data-project-id="{{ $projectId }}" @endif>
            <div class="section-header section-header--with-action">
                <div class="section-header-left">
                    <span class="section-code">06 //</span>
                    <h2 class="section-title" id="title-06-recommended-companies"
                        data-i18n="sec06RecCompanies.title">
                        RECOMMENDED COMPANIES
                    </h2>
                </div>

                <button type="button" class="btn-atelier-outline" id="loadRecommendedCompaniesBtn"
                    data-recommendation-trigger="companies" data-i18n="sec06RecCompanies.loadAction">
                    Load Recommended Companies
                </button>
            </div>

            <div class="recommendation-section-body" id="recommendedCompaniesContent"
                data-recommendation-state="idle">
                <div class="empty-state-box" id="emptyRecommendedCompaniesState">
                    <span class="empty-state-rule" aria-hidden="true"></span>
                    <p class="empty-state-title" data-i18n="sec06RecCompanies.idleMessage">
                        Recommended design and execution companies are ready to load.
                    </p>
                    <p class="empty-state-caption" data-i18n="sec06RecCompanies.idleCaption">
                        Select "Load Recommended Companies" to view studios aligned with your scope and budget.
                    </p>
                </div>
            </div>
        </section>

        {{-- =====================================================================
             SECTION 07: RECOMMENDED ENGINEERS (EngineerRecommendationController)
             ===================================================================== --}}
        <section class="dossier-card" id="section-07-recommended-engineers"
            aria-labelledby="title-07-recommended-engineers"
            @if (!empty($projectId)) data-project-id="{{ $projectId }}" @endif>
            <div class="section-header section-header--with-action">
                <div class="section-header-left">
                    <span class="section-code">07 //</span>
                    <h2 class="section-title" id="title-07-recommended-engineers"
                        data-i18n="sec07RecEngineers.title">
                        RECOMMENDED ENGINEERS
                    </h2>
                </div>

                <button type="button" class="btn-atelier-outline" id="loadRecommendedEngineersBtn"
                    data-recommendation-trigger="engineers" data-i18n="sec07RecEngineers.loadAction">
                    Load Recommended Engineers
                </button>
            </div>

            <div class="recommendation-section-body" id="recommendedEngineersContent"
                data-recommendation-state="idle">
                <div class="empty-state-box" id="emptyRecommendedEngineersState">
                    <span class="empty-state-rule" aria-hidden="true"></span>
                    <p class="empty-state-title" data-i18n="sec07RecEngineers.idleMessage">
                        Recommended engineers matching your project profile are ready to load.
                    </p>
                    <p class="empty-state-caption" data-i18n="sec07RecEngineers.idleCaption">
                        Select "Load Recommended Engineers" to inspect specialists suited to this property.
                    </p>
                </div>
            </div>
        </section>
    </main>

    {{-- Accessible Image Preview Modal (Changes 04 & 09) --}}
    <div class="image-preview-modal" id="imagePreviewModal" role="dialog" aria-modal="true"
        aria-labelledby="imagePreviewCaption" hidden>
        <div class="image-preview-dialog">
            <button type="button" class="image-preview-close" id="imagePreviewCloseBtn"
                aria-label="Close image preview">
                Close ✕
            </button>
            <img src="" alt="" class="image-preview-img" id="imagePreviewImg">
            <p class="image-preview-caption" id="imagePreviewCaption"></p>
        </div>
    </div>

    {{-- Minimal Feedback Toast --}}
    <div class="dossier-toast" id="dossierToast" role="status" aria-live="polite" hidden></div>

    <footer class="archora-editorial-footer"
        style="border-top: 1px solid #E9E1D6; background: #FAF8F5; color: #2D2A26; padding: 1.5rem 1.25rem;">
        <div
            style="max-width: 1180px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ url('/') }}" class="brand-identity" style="text-decoration: none;">
                <x-logo style="width: 32px; height: 32px;" />
                <span class="brand-text-group"><span class="brand-name">ARCHORA</span><span
                        class="brand-tagline">Architectural Intelligence</span></span>
            </a>
            <nav aria-label="Footer Navigation" style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
                <a href="{{ url('/') }}" style="color: inherit; text-decoration: none;">Home</a>
                <a href="{{ $dashboardUrl }}" style="color: inherit; text-decoration: none;">Dashboard</a>
                <a href="{{ $myProjectsUrl }}" style="color: inherit; text-decoration: none;">My Projects</a>
                <a href="{{ $createProjectUrl }}" style="color: inherit; text-decoration: none;">Create Project</a>
            </nav>
            <span style="font-size: 0.8rem; color: #756B62;">ARCHORA · Architectural Intelligence</span>
        </div>
    </footer>

</body>

</html>
