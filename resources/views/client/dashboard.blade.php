@php
    $clientProfile = array_merge([
        'name' => 'Client',
        'email' => '',
        'phone' => null,
        'city' => null,
        'preferred_style' => null,
    ], is_array($clientProfile ?? null) ? $clientProfile : []);
@endphp

@push('head')
    @vite(['resources/js/client/dashboard.js'])
@endpush

<x-layouts.dashboard
    :title="'Client Workspace — ARCHORA'"
    :description="'Manage your projects, properties, estimates, and offers in ARCHORA.'"
    :pageHeading="'Client Workspace'"
    :pageSubtitle="'Your projects, properties, estimates, and offers in one place.'"
    :initialSection="'overview'"
>
    <x-slot:headerActions>
        <button
            type="button"
            @click="window.dispatchEvent(new CustomEvent('dashboard:refresh'))"
            :disabled="refreshing"
            :aria-label="refreshing ? 'Refreshing workspace' : 'Refresh workspace'"
            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-2xl border border-[#E9DDD3] bg-[#F7F1EC] px-3 py-1.5 text-xs font-semibold text-[#5B3829] shadow-[0_2px_6px_rgba(91,56,41,0.08)] transition-all duration-200 hover:bg-[#EFE5DC] hover:shadow-[0_4px_10px_rgba(91,56,41,0.12)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5B3829]/40 disabled:cursor-wait disabled:opacity-60"
        >
            <span :class="refreshing ? 'animate-[spin_1.2s_linear_infinite]' : ''" class="inline-flex">
                <x-dashboard-icon name="refresh" class="h-3.5 w-3.5" />
            </span>
            <span data-i18n="dashboard.refresh">Refresh</span>
        </button>
        <div class="lang-toggle" role="group" aria-label="Language toggle">
            <button type="button" class="lang-btn" data-lang="en" aria-pressed="false">EN</button>
            <button type="button" class="lang-btn" data-lang="ar" aria-pressed="false">AR</button>
        </div>
    </x-slot:headerActions>

    <div
        x-data="clientDashboardPage()"
        x-init="init()"
        @dashboard:section-changed.window="activeSection = $event.detail.section"
        @dashboard:refresh.window="loadDashboardData()"
        class="space-y-7 lg:space-y-8"
    >
        {{-- Welcome Banner --}}
        <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 sm:p-7 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
            <div class="max-w-3xl space-y-2.5">
                <span class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-[#8C6846]">
                    <span class="w-2 h-2 rounded-full bg-[#B28C67]"></span>
                    <span data-i18n="dashboard.workspace">ARCHORA Client Workspace</span>
                </span>
                <h2 class="text-xl sm:text-2xl font-semibold leading-tight text-[#2D2A26]" style="font-family: 'Playfair Display', 'Inter', serif;">
                    <span data-i18n="dashboard.welcome">Welcome back,</span>
                    <span dir="auto" x-text="profile.name"></span>
                </h2>
                <p class="max-w-2xl text-sm leading-relaxed text-[#6E675F]" data-i18n="dashboard.intro">
                    Shape your home project, follow its progress, and review estimates and company offers.
                </p>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-3 pt-1">
                    <a
                        href="{{ route('client.projects.create') }}"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-2xl bg-[#95613F] px-5 py-3 text-[13px] font-semibold text-white shadow-[0_4px_12px_rgba(80,48,30,0.16)] transition-colors duration-200 hover:bg-[#7D4F32] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#95613F]/50"
                    >
                        <span data-i18n="dashboard.createProject">Create Project</span>
                        <x-dashboard-icon name="arrow-right" stroke="#FFFFFF" class="h-4 w-4" />
                    </a>
                    <template x-if="profile.city">
                        <span class="inline-flex items-center gap-1.5 text-xs text-[#7A736B]">
                            <x-dashboard-icon name="map-pin" class="h-3.5 w-3.5" />
                            <span><span data-i18n="dashboard.basedIn">Based in</span> <strong dir="auto" class="font-medium text-[#4A443E]" x-text="profile.city"></strong></span>
                        </span>
                    </template>
                </div>
            </div>
        </div>

        {{-- Action Feedback Toast --}}
        <template x-if="feedbackMessage">
            <div
                :class="feedbackType === 'error'
                    ? 'bg-[#FDF2F0] border-[#E6B8B2] text-[#9E2A2B]'
                    : 'bg-[#F2F8F4] border-[#B7DEC4] text-[#1E6638]'"
                class="rounded-xl border px-4 py-3 text-xs sm:text-sm flex items-center justify-between"
            >
                <span dir="auto" x-text="feedbackMessage"></span>
                <button type="button" @click="feedbackMessage = ''" class="font-semibold underline ms-4" data-i18n="dashboard.dismiss">Dismiss</button>
            </div>
        </template>

        <template x-if="errorMessage">
            <div
                role="alert"
                class="rounded-xl border border-[#E6B8B2] bg-[#FDF2F0] px-4 py-3 text-xs sm:text-sm text-[#9E2A2B] flex flex-wrap items-center justify-between gap-3"
            >
                <div class="min-w-0 flex-1 space-y-2">
                    <p dir="auto" x-text="errorMessage"></p>
                    <div class="flex flex-wrap gap-2" x-show="failedResources.length > 0" x-cloak>
                        <template x-for="resource in failedResources" :key="resource">
                            <span
                                class="rounded-full border border-[#E6B8B2] bg-white/70 px-2.5 py-1 text-[11px] font-medium text-[#7F2828]"
                                dir="auto"
                                x-text="resource"
                            ></span>
                        </template>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <button
                        type="button"
                        @click="loadDashboardData()"
                        :disabled="loading"
                        class="rounded-xl bg-[#2D2A26] px-3 py-1.5 font-semibold text-[#FAF8F5] transition hover:bg-[#B28C67] disabled:cursor-wait disabled:opacity-60"
                    >
                        <span data-i18n="dashboard.retry">Retry</span>
                    </button>
                    <button type="button" @click="errorMessage = ''" class="font-semibold underline" data-i18n="dashboard.dismiss">
                        Dismiss
                    </button>
                </div>
            </div>
        </template>

        {{-- Section Navigation Pills --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @php
                $tabIcons = [
                    'overview' => 'house',
                    'houses' => 'house',
                    'projects' => 'wallet',
                    'proposals' => 'send',
                    'messages' => 'message-circle',
                    'notifications' => 'bell',
                ];
            @endphp
            @foreach ([
                'overview' => 'Overview',
                'houses' => 'My Houses',
                'projects' => 'Projects & Costs',
                'proposals' => 'Proposals & Offers',
                'messages' => 'Messages & AI',
                'notifications' => 'Notifications',
            ] as $tabKey => $tabLabel)
                <button
                    type="button"
                    @click="switchTab('{{ $tabKey }}')"
                    :class="activeSection === '{{ $tabKey }}'
                        ? 'bg-[#B28C67]/12 text-[#2D2A26] border-[#B28C67]/40'
                        : 'bg-white text-[#5C554E] border-[#E7E1D8] hover:bg-[#F8F6F2] hover:text-[#2D2A26]'"
                    class="px-4 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition inline-flex items-center gap-2"
                >
                    <x-dashboard-icon :name="$tabIcons[$tabKey]" class="h-4 w-4" />
                    <span data-i18n="dashboard.tabs.{{ $tabKey }}">{{ $tabLabel }}</span>
                    @if ($tabKey === 'notifications')
                        <span
                            x-show="unreadNotificationsCount > 0"
                            x-cloak
                            x-text="unreadNotificationsCount"
                            dir="ltr"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-[#B28C67] text-white"
                            style="display: none;"
                        ></span>
                    @elseif ($tabKey === 'messages')
                        <span
                            x-show="unreadMessagesCount > 0"
                            x-cloak
                            x-text="unreadMessagesCount"
                            dir="ltr"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-[#B28C67] text-white"
                            style="display: none;"
                        ></span>
                    @endif
                </button>
            @endforeach
        </div>

        {{-- Loading Indicator --}}
        <div x-show="loading" x-cloak class="rounded-xl bg-white border border-[#E9E1D6] p-6 text-center text-xs sm:text-sm text-[#7A736B] shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
            <span x-show="!initialLoadComplete" data-i18n="dashboard.loading">Loading your workspace data...</span>
            <span x-show="initialLoadComplete" data-i18n="dashboard.refreshingData">Refreshing your workspace data...</span>
        </div>

        {{-- ==================== 1. OVERVIEW ==================== --}}
        <section x-show="activeSection === 'overview' && initialLoadComplete" x-cloak class="space-y-6">
            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <button
                    type="button"
                    @click="switchTab('houses')"
                    class="text-start rounded-xl bg-white border border-[#E9E1D6] hover:border-[#B28C67]/60 p-5 shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition"
                >
                    <p class="flex items-center gap-2 text-xs font-medium text-[#7A736B]">
                        <x-dashboard-icon name="house" class="h-4 w-4" />
                        <span data-i18n="dashboard.registeredHouses">Registered Houses</span>
                    </p>
                    <p dir="ltr" class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="resourceHasLoaded.houses ? houses.length : '—'"></p>
                    <p class="mt-1 text-xs text-[#8A8279]" data-i18n="dashboard.propertiesAdded">Properties added to your account</p>
                </button>

                <button
                    type="button"
                    @click="switchTab('projects')"
                    class="text-start rounded-xl bg-white border border-[#E9E1D6] hover:border-[#B28C67]/60 p-5 shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition"
                >
                    <p class="flex items-center gap-2 text-xs font-medium text-[#7A736B]">
                        <x-dashboard-icon name="drafting-compass" class="h-4 w-4" />
                        <span data-i18n="dashboard.designProjects">Design &amp; Renovation Projects</span>
                    </p>
                    <p dir="ltr" class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="resourceHasLoaded.projects ? projects.length : '—'"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span dir="ltr" x-text="resourceHasLoaded.designs ? designs.length : '—'"></span> <span data-i18n="dashboard.designs">designs</span> · <span dir="ltr" x-text="resourceHasLoaded.costEstimations ? costEstimations.length : '—'"></span> <span data-i18n="dashboard.estimates">estimates</span>
                    </p>
                </button>

                <button
                    type="button"
                    @click="switchTab('proposals')"
                    class="text-start rounded-xl bg-white border border-[#E9E1D6] hover:border-[#B28C67]/60 p-5 shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition"
                >
                    <p class="flex items-center gap-2 text-xs font-medium text-[#7A736B]">
                        <x-dashboard-icon name="handshake" class="h-4 w-4" />
                        <span data-i18n="dashboard.projectRequests">Project Requests</span>
                    </p>
                    <p dir="ltr" class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="resourceHasLoaded.proposals ? proposals.length : '—'"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span dir="ltr" x-text="resourceHasLoaded.proposals ? totalCompanyOffers : '—'"></span> <span data-i18n="dashboard.companyOffersReceived">company offers received</span>
                    </p>
                </button>

                <button
                    type="button"
                    @click="switchTab('notifications')"
                    class="text-start rounded-xl bg-white border border-[#E9E1D6] hover:border-[#B28C67]/60 p-5 shadow-[0_10px_30px_rgba(0,0,0,0.05)] transition"
                >
                    <p class="flex items-center gap-2 text-xs font-medium text-[#7A736B]">
                        <x-dashboard-icon name="bell" class="h-4 w-4" />
                        <span data-i18n="dashboard.unreadUpdates">Unread Updates</span>
                    </p>
                    <p
                        dir="ltr"
                        class="mt-2 text-2xl font-bold text-[#2D2A26]"
                        x-text="resourceHasLoaded.unreadNotifications && resourceHasLoaded.unreadMessages ? unreadNotificationsCount + unreadMessagesCount : '—'"
                    ></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span dir="ltr" x-text="resourceHasLoaded.unreadNotifications ? unreadNotificationsCount : '—'"></span> <span data-i18n="dashboard.notifications">notifications</span> · <span dir="ltr" x-text="resourceHasLoaded.unreadMessages ? unreadMessagesCount : '—'"></span> <span data-i18n="dashboard.messages">messages</span>
                    </p>
                </button>
            </div>

            {{-- Profile Summary & Recent Projects --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                    <div class="flex items-center justify-between border-b border-[#EFECE6] pb-3">
                        <h3 class="flex items-center gap-2 text-sm font-bold text-[#2D2A26]">
                            <x-dashboard-icon name="user" class="h-4 w-4" />
                            <span data-i18n="dashboard.accountDetails">Account Details</span>
                        </h3>
                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-[#FAF8F5] border border-[#E7E1D8] text-[#6E675F]">
                            <span data-i18n="dashboard.client">Client</span>
                        </span>
                    </div>

                    <dl class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="inline-flex items-center gap-2 text-[#7A736B]"><x-dashboard-icon name="user" class="h-3.5 w-3.5" /><span data-i18n="dashboard.fullName">Full Name</span></dt>
                            <dd dir="auto" class="font-semibold text-[#2D2A26]" x-text="profile.name || '—'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="inline-flex items-center gap-2 text-[#7A736B]"><x-dashboard-icon name="mail" class="h-3.5 w-3.5" /><span data-i18n="dashboard.email">Email</span></dt>
                            <dd dir="ltr" class="font-medium text-[#2D2A26] truncate" x-text="profile.email || '—'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="inline-flex items-center gap-2 text-[#7A736B]"><x-dashboard-icon name="phone" class="h-3.5 w-3.5" /><span data-i18n="dashboard.phone">Phone</span></dt>
                            <dd dir="ltr" class="font-medium text-[#2D2A26]">
                                <span x-show="profile.phone" x-text="profile.phone"></span>
                                <span x-show="!profile.phone" data-i18n="dashboard.notProvided">Not provided</span>
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="inline-flex items-center gap-2 text-[#7A736B]"><x-dashboard-icon name="map-pin" class="h-3.5 w-3.5" /><span data-i18n="dashboard.city">City</span></dt>
                            <dd dir="auto" class="font-medium text-[#2D2A26]">
                                <span x-show="profile.city" x-text="profile.city"></span>
                                <span x-show="!profile.city" data-i18n="dashboard.notSpecified">Not specified</span>
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="inline-flex items-center gap-2 text-[#7A736B]"><x-dashboard-icon name="star" class="h-3.5 w-3.5" /><span data-i18n="dashboard.preferredStyle">Preferred Style</span></dt>
                            <dd dir="auto" class="font-medium text-[#2D2A26] capitalize">
                                <span x-show="profile.preferred_style" x-text="profile.preferred_style"></span>
                                <span x-show="!profile.preferred_style" data-i18n="dashboard.notSpecified">Not specified</span>
                            </dd>
                        </div>
                    </dl>
                    <a href="{{ route('client.profile') }}" class="inline-flex items-center rounded-full border border-[#E7E1D8] bg-[#FAF8F5] px-3 py-1 text-[11px] font-semibold text-[#7A736B] transition hover:text-[#8C6846] hover:underline">
                        <span data-i18n="dashboard.manageProfile">Manage profile</span>
                    </a>
                </div>

                <div class="lg:col-span-2 rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                    <div class="flex items-center justify-between border-b border-[#EFECE6] pb-3">
                        <h3 class="flex items-center gap-2 text-sm font-bold text-[#2D2A26]">
                            <x-dashboard-icon name="briefcase" class="h-4 w-4" />
                            <span data-i18n="dashboard.recentProjects">Recent Projects</span>
                        </h3>
                        <a
                            href="{{ route('client.projects.index') }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#8C6846] hover:underline"
                        >
                            <span data-i18n="dashboard.viewAllProjects">View all projects</span>
                            <x-dashboard-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <template x-if="resourceStatus.projects === 'success' && projects.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center space-y-1.5">
                            <p class="text-sm font-semibold text-[#2D2A26]" data-i18n="dashboard.noProjects">No projects yet</p>
                            <p class="text-xs text-[#7A736B] max-w-md mx-auto" data-i18n="dashboard.noProjectsDescription">
                                Your project progress, budget, and recommendations will appear here after you create a brief.
                            </p>
                            <a
                                href="{{ route('client.projects.create') }}"
                                class="mt-3 inline-flex items-center justify-center gap-2 rounded-xl bg-[#B28C67] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#9A7352] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                            >
                                <x-dashboard-icon name="plus" class="h-4 w-4" />
                                <span data-i18n="dashboard.createProject">Create Project</span>
                            </a>
                        </div>
                    </template>

                    <div x-show="projects.length > 0" x-cloak class="space-y-3">
                        <template x-for="project in projects.slice(0, 3)" :key="project.project_id">
                            <a
                                :href="'/projects/' + encodeURIComponent(project.project_id)"
                                :aria-label="'Open project ' + (project.project_goal || project.project_id)"
                                class="block rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 transition hover:border-[#B28C67] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                            >
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span dir="auto" class="min-w-0 break-words [overflow-wrap:anywhere] text-sm font-bold text-[#2D2A26]" x-text="project.project_goal || formatLabel(project.service_type) || 'Home Project'"></span>
                                        <span
                                            x-show="project.status"
                                            x-cloak
                                            class="whitespace-nowrap text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-white border border-[#E7E1D8] text-[#4A443E] capitalize"
                                            dir="auto"
                                            x-text="formatLabel(project.status)"
                                        ></span>
                                    </div>
                                    <p class="text-xs text-[#7A736B]">
                                        <span dir="auto" x-text="formatLabel(project.service_type) || 'General service'"></span>
                                        <template x-if="project.house">
                                            <span> · <span dir="auto" x-text="project.house.city || project.house.address || 'Linked property'"></span></span>
                                        </template>
                                    </p>
                                </div>
                                <div class="text-start sm:text-end shrink-0">
                                    <p class="text-[11px] text-[#7A736B]" data-i18n="dashboard.estimatedBudget">Estimated Budget</p>
                                    <p dir="ltr" class="text-sm font-bold text-[#2D2A26]" x-text="formatAmount(project.budget)"></p>
                                </div>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== 2. MY HOUSES ==================== --}}
        <section x-show="activeSection === 'houses' && initialLoadComplete" x-cloak class="space-y-4" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-[#2D2A26]" data-i18n="dashboard.myHouses">My Houses</h2>
                <p class="text-xs text-[#7A736B]" data-i18n="dashboard.housesDescription">Your registered properties, room layouts, finishing status, and architectural preferences.</p>
            </div>

            <template x-if="resourceStatus.houses === 'success' && houses.length === 0">
                <div class="rounded-xl bg-white border border-[#E9E1D6] p-10 text-center space-y-2 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                    <p class="text-sm font-bold text-[#2D2A26]" data-i18n="dashboard.noProperties">No properties added yet</p>
                    <p class="text-xs text-[#7A736B] max-w-md mx-auto" data-i18n="dashboard.propertiesCreated">
                        Property profiles are created automatically when you start a project brief.
                    </p>
                    <a
                        href="{{ route('client.projects.create') }}"
                        class="mt-3 inline-flex items-center justify-center gap-2 rounded-xl bg-[#B28C67] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#9A7352] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                    >
                        <x-dashboard-icon name="plus" class="h-4 w-4" />
                        <span data-i18n="dashboard.createProject">Create Project</span>
                    </a>
                </div>
            </template>

            <div x-show="houses.length > 0" x-cloak class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                <template x-for="house in houses" :key="house.house_id">
                    <article class="rounded-xl bg-white border border-[#E9E1D6] p-5 flex flex-col justify-between space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <h3 dir="auto" class="break-words [overflow-wrap:anywhere] text-sm font-bold text-[#2D2A26]">
                                        <span x-show="house.address || house.location" x-text="house.address || house.location"></span>
                                        <span x-show="!house.address && !house.location" data-i18n="dashboard.registeredProperty">Registered Property</span>
                                    </h3>
                                    <p
                                        x-show="house.city && house.city !== (house.address || house.location)"
                                        x-cloak
                                        class="break-words [overflow-wrap:anywhere] text-xs text-[#7A736B]"
                                        dir="auto"
                                        x-text="house.city"
                                    ></p>
                                    <p
                                        x-show="!house.city && !house.address && !house.location"
                                        x-cloak
                                        class="text-xs text-[#7A736B]"
                                        data-i18n="dashboard.locationUnspecified"
                                    >Location not specified</p>
                                </div>
                                <span
                                    x-show="house.finishing_status"
                                    x-cloak
                                    class="whitespace-nowrap px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F5] border border-[#E7E1D8] text-[#4A443E] capitalize shrink-0"
                                    dir="auto"
                                    x-text="formatLabel(house.finishing_status)"
                                ></span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 rounded-xl bg-[#FAF8F5] p-3 text-xs border border-[#EFECE6]">
                                <div>
                                    <span class="block text-[#8A8279]" data-i18n="dashboard.area">Area</span>
                                    <span dir="ltr" class="break-words font-semibold text-[#2D2A26]" x-text="house.area ? house.area + ' m²' : '—'"></span>
                                </div>
                                <div>
                                    <span class="block text-[#8A8279]" data-i18n="dashboard.rooms">Rooms</span>
                                    <span dir="ltr" class="font-semibold text-[#2D2A26]" x-text="house.number_of_rooms ?? '—'"></span>
                                </div>
                                <div>
                                    <span class="block text-[#8A8279]" data-i18n="dashboard.style">Style</span>
                                    <span dir="auto" class="break-words font-semibold text-[#2D2A26] capitalize" x-text="formatLabel(house.preferred_style) || '—'"></span>
                                </div>
                            </div>
                        </div>

                        <dl class="pt-2 border-t border-[#EFECE6] space-y-1.5 text-xs text-[#5C554E]">
                            <div class="flex justify-between gap-3">
                                <dt class="shrink-0 text-[#8A8279]" data-i18n="dashboard.condition">Condition</dt>
                                <dd dir="auto" class="min-w-0 overflow-hidden break-words text-end font-medium text-[#2D2A26] capitalize" x-text="formatLabel(house.property_condition || house.house_condition) || '—'"></dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="shrink-0 text-[#8A8279]" data-i18n="dashboard.flooring">Flooring</dt>
                                <dd dir="auto" class="min-w-0 overflow-hidden break-words text-end font-medium text-[#2D2A26]" x-text="house.floor_type || '—'"></dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="shrink-0 text-[#8A8279]" data-i18n="dashboard.orientation">Orientation</dt>
                                <dd dir="auto" class="min-w-0 overflow-hidden break-words text-end font-medium text-[#2D2A26]" x-text="house.house_direction || '—'"></dd>
                            </div>
                        </dl>
                    </article>
                </template>
            </div>
        </section>

        {{-- ==================== 3. PROJECTS, DESIGNS & COST ESTIMATIONS ==================== --}}
        <section x-show="activeSection === 'projects' && initialLoadComplete" x-cloak class="space-y-6" style="display: none;">
            {{-- Projects List --}}
            <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]" data-i18n="dashboard.projects">Projects</h2>
                    <p class="text-xs text-[#7A736B]" data-i18n="dashboard.projectsDescription">Active and completed design, renovation, and furnishing projects.</p>
                </div>

                <template x-if="resourceStatus.projects === 'success' && projects.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B] space-y-3">
                        <p data-i18n="dashboard.noProjectsBrief">You have no projects yet. Start a brief to define your goals, budget, and service needs.</p>
                        <a
                            href="{{ route('client.projects.create') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#B28C67] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#9A7352] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                        >
                            <x-dashboard-icon name="plus" class="h-4 w-4" />
                            <span data-i18n="dashboard.createProject">Create Project</span>
                        </a>
                    </div>
                </template>

                <div x-show="projects.length > 0" x-cloak class="overflow-x-auto">
                    <table class="w-full text-start border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-[#E7E1D8] text-[#7A736B] text-xs">
                                <th class="py-2.5 pe-4 text-start font-semibold" data-i18n="dashboard.projectGoal">Project Goal</th>
                                <th class="py-2.5 px-4 text-start font-semibold" data-i18n="dashboard.serviceType">Service Type</th>
                                <th class="py-2.5 px-4 text-start font-semibold" data-i18n="dashboard.property">Property</th>
                                <th class="py-2.5 px-4 text-start font-semibold" data-i18n="dashboard.budget">Budget</th>
                                <th class="py-2.5 ps-4 text-start font-semibold" data-i18n="dashboard.status">Status</th>
                                <th class="py-2.5 ps-4 text-start font-semibold" data-i18n="dashboard.details">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE6]">
                            <template x-for="project in projects" :key="project.project_id">
                                <tr>
                                    <td class="max-w-[18rem] overflow-hidden py-3.5 pe-4 font-semibold text-[#2D2A26]">
                                        <span dir="auto" class="block max-w-full overflow-hidden break-words [overflow-wrap:anywhere]" x-text="project.project_goal || 'Untitled Project'"></span>
                                    </td>
                                    <td dir="auto" class="py-3.5 px-4 text-[#5C554E] capitalize" x-text="formatLabel(project.service_type) || '—'"></td>
                                    <td dir="auto" class="py-3.5 px-4 text-[#5C554E]" x-text="project.house ? (project.house.address || project.house.city || 'Property') : '—'"></td>
                                    <td dir="ltr" class="py-3.5 px-4 font-semibold text-[#2D2A26]" x-text="formatAmount(project.budget)"></td>
                                    <td class="py-3.5 ps-4">
                                        <span dir="auto" class="whitespace-nowrap px-2.5 py-1 rounded-full text-xs bg-[#FAF8F5] border border-[#E7E1D8] text-[#4A443E] capitalize">
                                            <span x-show="project.status" x-text="formatLabel(project.status)"></span>
                                            <span x-show="!project.status" data-i18n="dashboard.inProgress">In Progress</span>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 ps-4">
                                        <a
                                            :href="'/projects/' + encodeURIComponent(project.project_id)"
                                            class="inline-flex items-center gap-1.5 whitespace-nowrap font-semibold text-[#8C6846] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                                        >
                                            <span data-i18n="dashboard.viewDetails">View Details</span>
                                            <x-dashboard-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                        </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Designs & Cost Estimations --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                    <div>
                        <h3 class="text-sm font-bold text-[#2D2A26]" data-i18n="dashboard.generatedDesigns">Generated Designs</h3>
                        <p class="text-xs text-[#7A736B]" data-i18n="dashboard.designsDescription">2D concepts and 3D interior layouts created for your projects.</p>
                    </div>

                    <template x-if="resourceStatus.designs === 'success' && designs.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                            <span data-i18n="dashboard.noDesigns">No designs have been generated for your projects yet.</span>
                        </div>
                    </template>

                    <div x-show="designs.length > 0" x-cloak class="space-y-3">
                        <template x-for="design in designs" :key="design.design_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex items-center justify-between gap-3">
                                <div class="space-y-0.5">
                                    <p dir="auto" class="text-sm font-semibold text-[#2D2A26] capitalize" x-text="formatLabel(design.design_type) || 'Interior Design Concept'"></p>
                                    <p dir="auto" class="text-xs text-[#7A736B]">
                                        <span x-show="design.generated_date" data-i18n="dashboard.generatedOn">Generated on</span>
                                        <span x-show="design.generated_date" x-text="design.generated_date"></span>
                                        <span x-show="!design.generated_date" data-i18n="dashboard.readyToReview">Ready to review</span>
                                    </p>
                                </div>
                                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-white border border-[#E7E1D8] text-[#4A443E]">
                                    <span x-show="design.model_3d" data-i18n="dashboard.model3d">3D Model</span>
                                    <span x-show="!design.model_3d" data-i18n="dashboard.visual2d">2D Visual</span>
                                </span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                    <div>
                        <h3 class="text-sm font-bold text-[#2D2A26]" data-i18n="dashboard.costEstimations">Cost Estimations</h3>
                        <p class="text-xs text-[#7A736B]" data-i18n="dashboard.costDescription">Detailed budget breakdown across painting, renovation, furnishing, and design.</p>
                    </div>

                    <template x-if="resourceStatus.costEstimations === 'success' && costEstimations.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B] space-y-3">
                            <p data-i18n="dashboard.noEstimations">No cost estimations calculated yet.</p>
                            <a
                                href="{{ url('/cost-estimation-demo') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#B28C67] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#9A7352] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                            >
                                <x-dashboard-icon name="wallet" class="h-4 w-4" />
                                <span data-i18n="dashboard.estimateProjectCost">Estimate Project Cost</span>
                            </a>
                        </div>
                    </template>

                    <div x-show="costEstimations.length > 0" x-cloak class="space-y-3">
                        <template x-for="est in costEstimations" :key="est.estimation_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 space-y-3 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-[#2D2A26]" data-i18n="dashboard.estimatedBreakdown">Estimated Project Breakdown</span>
                                    <span dir="ltr" class="text-sm font-bold text-[#8C6846]"><span data-i18n="dashboard.total">Total:</span> <span x-text="formatAmount(est.total_cost)"></span></span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 border-t border-[#E7E1D8] text-[#5C554E]">
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]" data-i18n="dashboard.painting">Painting</span>
                                        <strong dir="ltr" class="text-[#2D2A26]" x-text="formatAmount(costCategoryAmounts(est).painting)"></strong>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]" data-i18n="dashboard.renovation">Renovation</span>
                                        <strong dir="ltr" class="text-[#2D2A26]" x-text="formatAmount(costCategoryAmounts(est).renovation)"></strong>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]" data-i18n="dashboard.furnishing">Furnishing</span>
                                        <strong dir="ltr" class="text-[#2D2A26]" x-text="formatAmount(costCategoryAmounts(est).furnishing)"></strong>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]" data-i18n="dashboard.design">Design</span>
                                        <strong dir="ltr" class="text-[#2D2A26]" x-text="formatAmount(costCategoryAmounts(est).design)"></strong>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== 4. PROPOSALS & COMPANY OFFERS ==================== --}}
        <section x-show="activeSection === 'proposals' && initialLoadComplete" x-cloak class="space-y-4" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-[#2D2A26]" data-i18n="dashboard.projectOffers">Project Requests &amp; Company Offers</h2>
                <p class="text-xs text-[#7A736B]" data-i18n="dashboard.reviewOffers">Review project requests and compare incoming company offers.</p>
                <a
                    href="{{ route('client.companies.index') }}"
                    class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-[#8C6846] transition hover:text-[#5B3829] hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                >
                    <span data-i18n="dashboard.browseCompanies">Browse Companies</span>
                    <x-dashboard-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <template x-if="resourceStatus.proposals === 'success' && proposals.length === 0">
                <div class="rounded-xl bg-white border border-[#E9E1D6] p-10 text-center space-y-2 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                    <p class="text-sm font-bold text-[#2D2A26]" data-i18n="dashboard.noRequests">No project requests yet</p>
                    <p class="text-xs text-[#7A736B] max-w-md mx-auto" data-i18n="dashboard.noOffersYet">
                        Company offers for your projects will appear here when available.
                    </p>
                    <a
                        href="{{ route('client.projects.index') }}"
                        class="mt-3 inline-flex items-center justify-center gap-2 rounded-xl bg-[#B28C67] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#9A7352] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                    >
                        <x-dashboard-icon name="briefcase" class="h-4 w-4" />
                        <span data-i18n="dashboard.viewMyProjects">View My Projects</span>
                    </a>
                </div>
            </template>

            <div x-show="proposals.length > 0" x-cloak class="space-y-4">
                <template x-for="proposal in proposals" :key="proposal.proposal_id">
                    <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 dir="auto" class="text-base font-bold text-[#2D2A26]">
                                        <span x-show="proposal.title" x-text="proposal.title"></span>
                                        <span x-show="!proposal.title" data-i18n="dashboard.projectExecutionRequest">Project Execution Request</span>
                                    </h3>
                                    <span
                                        x-show="proposal.status"
                                        x-cloak
                                        class="whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FAF8F5] border border-[#E7E1D8] text-[#4A443E] capitalize"
                                        dir="auto"
                                        x-text="formatLabel(proposal.status)"
                                    ></span>
                                </div>
                                <p dir="auto" class="text-xs text-[#5C554E]" x-text="proposal.description || 'No description provided.'"></p>
                            </div>

                            <div class="flex flex-wrap gap-4 text-xs shrink-0">
                                <div class="rounded-xl bg-[#FAF8F5] border border-[#EFECE6] px-3.5 py-2">
                                    <span class="block text-[#8A8279]" data-i18n="dashboard.targetBudget">Target Budget</span>
                                    <strong dir="ltr" class="text-sm text-[#2D2A26]" x-text="formatAmount(proposal.offered_price)"></strong>
                                </div>
                                <div class="rounded-xl bg-[#FAF8F5] border border-[#EFECE6] px-3.5 py-2">
                                    <span class="block text-[#8A8279]" data-i18n="dashboard.duration">Duration</span>
                                    <strong dir="auto" class="text-sm text-[#2D2A26]" x-text="proposal.execution_duration || '—'"></strong>
                                </div>
                            </div>
                        </div>

                        {{-- Nested Company Offers --}}
                        <div class="pt-3 border-t border-[#EFECE6] space-y-3">
                            <p class="text-xs font-semibold text-[#6E675F]">
                                <span data-i18n="dashboard.companyOffers">Company Offers</span> (<span dir="ltr" x-text="(proposal.company_offers || []).length"></span>)
                            </p>

                            <template x-if="resourceStatus.proposals === 'success' && (!proposal.company_offers || proposal.company_offers.length === 0)">
                                <div class="rounded-xl bg-[#FAF8F5] p-3.5 space-y-2">
                                    <p class="text-xs text-[#8A8279]" data-i18n="dashboard.noCompanyOffers">No company offers submitted for this project yet.</p>
                                    <a
                                        href="{{ route('client.projects.index') }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E7E1D8] bg-white px-3 py-2 text-xs font-semibold text-[#2D2A26] transition hover:border-[#B28C67]"
                                    >
                                        <x-dashboard-icon name="briefcase" class="h-4 w-4" />
                                        <span data-i18n="dashboard.viewMyProjects">View My Projects</span>
                                    </a>
                                </div>
                            </template>

                            <div x-show="proposal.company_offers && proposal.company_offers.length > 0" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <template x-for="offer in (proposal.company_offers || [])" :key="offer.offer_id || offer.proposal_id">
                                    <div class="rounded-xl border border-[#E7E1D8] bg-[#FAF8F5] p-4 flex flex-col justify-between gap-3">
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span dir="auto" class="text-sm font-bold text-[#2D2A26]" x-text="offer.company?.company_name || offer.company?.name || 'Execution Company'"></span>
                                                <span
                                                    x-show="offer.status"
                                                    :class="statusBadgeClass(offer.status)"
                                                    x-cloak
                                                    class="whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize"
                                                    dir="auto"
                                                    x-text="formatLabel(offer.status)"
                                                ></span>
                                                <span
                                                    x-show="!offer.status"
                                                    x-cloak
                                                    class="whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize"
                                                    data-i18n="dashboard.pending"
                                                >Pending</span>
                                            </div>
                                            <p dir="ltr" class="text-sm font-bold text-[#8C6846]" x-text="formatAmount(offer.price || offer.offered_price)"></p>
                                            <p dir="auto" class="text-xs text-[#5C554E]" x-text="offer.details || offer.description || ''"></p>
                                        </div>

                                        <template x-if="(offer.status || 'pending') === 'pending'">
                                            <div class="flex items-center gap-2 pt-2 border-t border-[#E7E1D8]">
                                                <button
                                                    type="button"
                                                    @click="respondToOffer(offer.proposal_id, 'accepted')"
                                                    class="flex-1 py-1.5 px-3 rounded-xl bg-[#2D2A26] hover:bg-[#1E1C19] text-white text-xs font-semibold transition"
                                                >
                                                    <span data-i18n="dashboard.acceptOffer">Accept Offer</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="respondToOffer(offer.proposal_id, 'rejected')"
                                                    class="flex-1 py-1.5 px-3 rounded-xl border border-[#D8CEC0] bg-white hover:bg-[#FDF2F0] hover:text-[#9E2A2B] text-[#4A443E] text-xs font-semibold transition"
                                                >
                                                    <span data-i18n="dashboard.decline">Decline</span>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </section>

        {{-- ==================== 5. MESSAGES & AI ASSISTANT ==================== --}}
        <section x-show="activeSection === 'messages' && initialLoadComplete" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6" style="display: none;">
            <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-[#2D2A26]" data-i18n="dashboard.directConversations">Direct Conversations</h2>
                        <p class="text-xs text-[#7A736B]" data-i18n="dashboard.conversationDescription">Chats with assigned engineers and execution companies.</p>
                    </div>
                    <span
                        x-show="unreadMessagesCount > 0"
                        x-cloak
                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#B28C67]/15 text-[#2D2A26]"
                        dir="auto"
                        style="display: none;"
                    ><span dir="ltr" x-text="unreadMessagesCount"></span> <span data-i18n="dashboard.unread">unread</span></span>
                </div>

                <template x-if="resourceStatus.conversations === 'success' && conversations.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                        <span data-i18n="dashboard.noConversations">No direct conversations started yet.</span>
                    </div>
                </template>

                <div x-show="conversations.length > 0" x-cloak class="space-y-3">
                    <template x-for="conv in conversations" :key="conv.conversation_id || conv.id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex items-center justify-between gap-3">
                            <div>
                                <p dir="auto" class="text-sm font-semibold text-[#2D2A26]" x-text="conversationTitle(conv)"></p>
                                <p dir="auto" class="text-xs text-[#7A736B]">
                                    <span x-show="conv.last_message?.content" x-text="conv.last_message?.content"></span>
                                    <span x-show="!conv.last_message?.content" data-i18n="dashboard.openThread">Open thread to view messages</span>
                                </p>
                            </div>
                            <span dir="ltr" class="text-[11px] text-[#8A8279] shrink-0" x-text="conv.updated_at ? formatDate(conv.updated_at) : ''"></span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#2D2A26]" data-i18n="dashboard.aiAssistant">AI Design Assistant</h2>
                        <p class="text-xs text-[#7A736B]" data-i18n="dashboard.aiDescription">Your saved interior design and renovation sessions.</p>
                    </div>
                    <a
                        href="{{ route('client.ai.chat') }}"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl border border-[#E7E1D8] bg-[#FAF8F5] px-3.5 py-2 text-xs font-semibold text-[#2D2A26] transition hover:border-[#B28C67] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                    >
                        <x-dashboard-icon name="message-circle" class="h-4 w-4" />
                        <span data-i18n="dashboard.openAiAssistant">Open AI Assistant</span>
                    </a>
                </div>

                <template x-if="resourceStatus.aiConversations === 'success' && aiConversations.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                        <span data-i18n="dashboard.noAiSessions">No AI sessions yet. Open the assistant to explore layouts, palettes, and materials.</span>
                    </div>
                </template>

                <div x-show="aiConversations.length > 0" x-cloak class="space-y-3">
                    <template x-for="thread in aiConversations" :key="thread.conversation_id || thread.id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex items-center justify-between gap-3">
                            <div>
                                <p dir="auto" class="text-sm font-semibold text-[#2D2A26]">
                                    <span x-show="thread.title" x-text="thread.title"></span>
                                    <span x-show="!thread.title" data-i18n="dashboard.designConsultation">Design Consultation</span>
                                </p>
                                <p dir="ltr" class="text-xs text-[#7A736B]"><span x-text="thread.messages_count ?? 0"></span> <span data-i18n="dashboard.messages">messages</span></p>
                            </div>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-white border border-[#E7E1D8] text-[#8C6846]">
                                <span data-i18n="dashboard.aiSession">AI Session</span>
                            </span>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- ==================== 6. NOTIFICATIONS ==================== --}}
        <section x-show="activeSection === 'notifications' && initialLoadComplete" x-cloak class="rounded-xl bg-white border border-[#E9E1D6] p-6 space-y-4 shadow-[0_10px_30px_rgba(0,0,0,0.05)]" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]" data-i18n="dashboard.notificationsTitle">Notifications</h2>
                    <p class="text-xs text-[#7A736B]" data-i18n="dashboard.notificationsDescription">Updates on your proposals, company offers, assigned engineers, and project activity.</p>
                </div>

                <button
                    type="button"
                    x-show="unreadNotificationsCount > 0"
                    x-cloak
                    @click="markAllNotificationsRead()"
                    class="px-3 py-1.5 rounded-xl border border-[#E7E1D8] bg-[#FAF8F5] hover:bg-[#EFECE6] text-xs font-semibold text-[#2D2A26] transition self-start sm:self-auto"
                    style="display: none;"
                >
                    <span data-i18n="dashboard.markAllRead">Mark all as read</span>
                </button>
            </div>

            <template x-if="resourceStatus.notifications === 'success' && notifications.length === 0">
                <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                    <span data-i18n="dashboard.allCaughtUp">You're all caught up — no notifications right now.</span>
                </div>
            </template>

            <div x-show="notifications.length > 0" x-cloak class="divide-y divide-[#EFECE6]">
                <template x-for="item in notifications" :key="item.id">
                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p dir="auto" class="text-sm font-medium text-[#2D2A26]" x-text="formatNotificationText(item)"></p>
                            <p dir="ltr" class="text-xs text-[#8A8279]" x-text="item.created_at ? formatDate(item.created_at) : ''"></p>
                        </div>
                        <span
                            class="text-[11px] px-2.5 py-1 rounded-full shrink-0"
                            :class="item.read_at ? 'bg-[#F8F6F2] text-[#7A736B]' : 'bg-[#B28C67]/15 text-[#2D2A26] font-semibold'"
                        ><span x-show="item.read_at" data-i18n="dashboard.read">Read</span><span x-show="!item.read_at" data-i18n="dashboard.new">New</span></span>
                    </div>
                </template>
            </div>
        </section>
    </div>

    <script>
        function clientDashboardPage() {
            return {
                activeSection: 'overview',
                loading: false,
                initialLoadComplete: false,
                feedbackMessage: '',
                feedbackType: 'success',
                errorMessage: '',
                failedResources: [],

                profile: @json($clientProfile),
                resourceStatus: {
                    houses: 'loading',
                    projects: 'loading',
                    proposals: 'loading',
                    costEstimations: 'loading',
                    designs: 'loading',
                    conversations: 'loading',
                    unreadMessages: 'loading',
                    aiConversations: 'loading',
                    notifications: 'loading',
                    unreadNotifications: 'loading',
                },
                resourceHasLoaded: {
                    houses: false,
                    projects: false,
                    proposals: false,
                    costEstimations: false,
                    designs: false,
                    conversations: false,
                    unreadMessages: false,
                    aiConversations: false,
                    notifications: false,
                    unreadNotifications: false,
                },
                houses: [],
                projects: [],
                designs: [],
                costEstimations: [],
                proposals: [],
                conversations: [],
                aiConversations: [],
                notifications: [],
                unreadNotificationsCount: 0,
                unreadMessagesCount: 0,

                get totalCompanyOffers() {
                    return this.proposals.reduce((sum, item) => sum + ((item.company_offers || []).length), 0);
                },

                init() {
                    const sectionFromHash = this.sectionFromHash();
                    if (sectionFromHash) this.setActiveSection(sectionFromHash);

                    window.addEventListener('hashchange', () => {
                        const section = this.sectionFromHash();
                        if (section && section !== this.activeSection) {
                            this.setActiveSection(section);
                        }
                    });

                    this.loadDashboardData();
                },

                sectionFromHash() {
                    const section = window.location.hash.slice(1);
                    return this.isDashboardSection(section) ? section : null;
                },

                isDashboardSection(section) {
                    return ['overview', 'houses', 'projects', 'proposals', 'messages', 'notifications'].includes(section);
                },

                setActiveSection(section) {
                    this.activeSection = section;
                    window.dispatchEvent(new CustomEvent('dashboard:section-changed', {
                        detail: { section },
                    }));
                },

                switchTab(section) {
                    if (!this.isDashboardSection(section)) return;

                    this.setActiveSection(section);
                    if (window.location.hash !== `#${section}`) {
                        window.location.hash = section;
                    }
                },

                getCsrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                },

                async fetchJson(url) {
                    const response = await fetch(url, {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                        },
                    });
                    if (!response.ok) {
                        throw new Error(`Request failed with status ${response.status}.`);
                    }
                    return response.json();
                },

                async loadDashboardData() {
                    if (this.loading) return;

                    this.loading = true;
                    window.dispatchEvent(new CustomEvent('dashboard:loading', {
                        detail: { loading: true },
                    }));

                    const resources = [
                        { key: 'houses', label: 'Houses', url: '/api/client/houses', responseKey: 'houses', dataKey: 'houses', type: 'array' },
                        { key: 'projects', label: 'Projects', url: '/api/client/projects', responseKey: 'projects', dataKey: 'projects', type: 'array' },
                        { key: 'proposals', label: 'Project requests', url: '/api/client/proposals', responseKey: 'requests', dataKey: 'proposals', type: 'array' },
                        { key: 'costEstimations', label: 'Cost estimates', url: '/api/client/cost-estimations', responseKey: 'estimations', dataKey: 'costEstimations', type: 'array' },
                        { key: 'designs', label: 'Designs', url: '/api/client/designs', responseKey: 'designs', dataKey: 'designs', type: 'array' },
                        { key: 'conversations', label: 'Direct conversations', url: '/api/conversations', responseKey: 'data', dataKey: 'conversations', type: 'array' },
                        { key: 'unreadMessages', label: 'Unread message count', url: '/api/messages/unread-count', responseKey: 'unread_messages_count', dataKey: 'unreadMessagesCount', type: 'count' },
                        { key: 'aiConversations', label: 'AI sessions', url: '/api/ai-chat/conversations', responseKey: 'conversations', dataKey: 'aiConversations', type: 'array' },
                        { key: 'notifications', label: 'Notifications', url: '/api/notifications', responseKey: 'notifications', dataKey: 'notifications', type: 'array' },
                        { key: 'unreadNotifications', label: 'Unread notification count', url: '/api/notifications/unread-count', responseKey: 'unread_count', dataKey: 'unreadNotificationsCount', type: 'count' },
                    ];

                    try {
                        const results = await Promise.allSettled(
                            resources.map(resource => this.fetchJson(resource.url))
                        );
                        const failedResources = [];

                        resources.forEach((resource, index) => {
                            const result = results[index];
                            const value = result.status === 'fulfilled'
                                ? result.value?.[resource.responseKey]
                                : undefined;
                            const validValue = resource.type === 'array'
                                ? Array.isArray(value)
                                : value !== undefined
                                    && value !== null
                                    && value !== ''
                                    && Number.isFinite(Number(value));

                            if (result.status === 'rejected' || !validValue) {
                                this.resourceStatus[resource.key] = 'error';
                                failedResources.push(resource.label);
                                return;
                            }

                            this[resource.dataKey] = resource.type === 'count' ? Number(value) : value;
                            this.resourceStatus[resource.key] = 'success';
                            this.resourceHasLoaded[resource.key] = true;
                        });

                        this.failedResources = failedResources;
                        this.errorMessage = failedResources.length > 0
                            ? "Some workspace data couldn't be loaded. Click Retry to try again."
                            : '';
                    } catch (error) {
                        this.failedResources = ['Workspace data'];
                        this.errorMessage = "Some workspace data couldn't be loaded. Click Retry to try again.";
                    } finally {
                        this.initialLoadComplete = true;
                        this.loading = false;
                        window.dispatchEvent(new CustomEvent('dashboard:loading', {
                            detail: { loading: false },
                        }));
                    }
                },

                async respondToOffer(proposalId, status) {
                    if (!proposalId) {
                        this.feedbackType = 'error';
                        this.feedbackMessage = 'This offer could not be identified.';
                        return;
                    }
                    this.feedbackMessage = '';

                    try {
                        const response = await fetch(`/api/client/offers/${proposalId}/respond`, {
                            method: 'PUT',
                            credentials: 'same-origin',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ status }),
                        });

                        const data = await response.json().catch(() => ({}));
                        if (!response.ok) {
                            this.feedbackType = 'error';
                            this.feedbackMessage = data.message || 'Could not update the offer response.';
                            return;
                        }

                        this.feedbackType = 'success';
                        this.feedbackMessage = status === 'accepted'
                            ? 'Offer accepted successfully.'
                            : 'Offer declined.';
                        await this.loadDashboardData();
                    } catch (error) {
                        this.feedbackType = 'error';
                        this.feedbackMessage = 'Network error while updating the offer.';
                    }
                },

                async markAllNotificationsRead() {
                    this.feedbackMessage = '';
                    try {
                        const response = await fetch('/api/notifications/read-all', {
                            method: 'PUT',
                            credentials: 'same-origin',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json',
                            },
                        });

                        const data = await response.json().catch(() => ({}));
                        if (!response.ok) {
                            throw new Error(data.message || 'Could not mark notifications as read.');
                        }

                        this.unreadNotificationsCount = 0;
                        this.notifications = this.notifications.map(n => ({ ...n, read_at: n.read_at || new Date().toISOString() }));
                        this.feedbackType = 'success';
                        this.feedbackMessage = 'Notifications marked as read.';
                    } catch (error) {
                        this.feedbackType = 'error';
                        this.feedbackMessage = error.message || 'Network error while updating notifications.';
                    }
                },

                formatAmount(value) {
                    if (value === null || value === undefined || value === '') return '—';
                    const num = Number(value);
                    if (Number.isNaN(num)) return String(value);
                    return '$' + new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 }).format(num);
                },

                costCategoryAmounts(estimation) {
                    const items = Array.isArray(estimation.items) ? estimation.items : [];
                    if (items.length === 0) {
                        return {
                            painting: estimation.painting_cost || 0,
                            renovation: estimation.renovation_cost || 0,
                            furnishing: estimation.furnishing_cost || 0,
                            design: estimation.design_cost || 0,
                        };
                    }

                    const totals = {
                        painting: 0,
                        renovation: 0,
                        furnishing: 0,
                        design: 0,
                    };
                    const categoryGroups = {
                        bedroom: 'furnishing',
                        living_room: 'furnishing',
                        dining: 'furnishing',
                        dining_room: 'furnishing',
                        kitchen: 'furnishing',
                        bathroom: 'furnishing',
                        appliances: 'furnishing',
                        furniture: 'furnishing',
                        furnishing: 'furnishing',
                        other_furniture: 'furnishing',
                        decoration: 'design',
                        design: 'design',
                        interior_design: 'design',
                        architectural_design: 'design',
                        construction: 'renovation',
                        finishing: 'renovation',
                        labor: 'renovation',
                        electrical: 'renovation',
                        plumbing: 'renovation',
                        doors_windows: 'renovation',
                        renovation: 'renovation',
                        painting: 'painting',
                    };

                    items.forEach(item => {
                        const category = String(item.category || '')
                            .trim()
                            .toLowerCase()
                            .replace(/[^a-z0-9]+/g, '_')
                            .replace(/^_+|_+$/g, '');
                        const name = String(item.name || '')
                            .trim()
                            .toLowerCase()
                            .replace(/[^a-z0-9]+/g, ' ');
                        let group = categoryGroups[category];

                        if (
                            (category === 'finishing' || category === 'labor' || category === 'painting')
                            && /\b(paint|painting|wallpaper|wall putty)\b/.test(name)
                        ) {
                            group = 'painting';
                        } else if (category === 'outdoor') {
                            group = /\b(tile|fence|paving|construction)\b/.test(name)
                                ? 'renovation'
                                : 'furnishing';
                        }

                        const quantity = Number(item.quantity);
                        const unitPrice = Number(item.min_unit_price);
                        const amount = Number(
                            item.min_total_price ?? unitPrice * quantity
                        );

                        if (Number.isFinite(amount)) {
                            totals[group || 'renovation'] += amount;
                        }
                    });

                    return totals;
                },

                formatLabel(value) {
                    if (!value) return '';
                    return String(value).replace(/_/g, ' ');
                },

                formatDate(value) {
                    if (!value) return '';
                    const d = new Date(value);
                    if (Number.isNaN(d.getTime())) return String(value);
                    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                },

                statusBadgeClass(status) {
                    const s = String(status || '').toLowerCase();
                    if (s === 'accepted') return 'bg-[#F2F8F4] text-[#1E6638] border border-[#B7DEC4]';
                    if (s === 'rejected') return 'bg-[#FDF2F0] text-[#9E2A2B] border border-[#E6B8B2]';
                    return 'bg-white text-[#4A443E] border border-[#E7E1D8]';
                },

                conversationTitle(conv) {
                    const participants = conv.participants || [];
                    const names = participants
                        .map(p => p.user?.name)
                        .filter(Boolean);
                    return names.length ? names.join(', ') : 'Conversation';
                },

                formatNotificationText(item) {
                    if (!item || !item.data) return 'Account update';
                    if (typeof item.data === 'string') return item.data;
                    return item.data.message || item.data.title || 'New activity update';
                },
            };
        }
    </script>
</x-layouts.dashboard>
