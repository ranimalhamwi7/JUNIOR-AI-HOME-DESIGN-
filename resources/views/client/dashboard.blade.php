@php
    $authUser = auth()->user();
    $clientRecord = $authUser?->client;

    $clientProfile = [
        'name' => $authUser->name ?? 'Client',
        'email' => $authUser->email ?? '',
        'phone' => $authUser->phone ?? null,
        'city' => $clientRecord->city ?? ($city ?? null),
        'preferred_style' => $clientRecord->preferred_style ?? ($preferred_style ?? null),
    ];
@endphp

<x-layouts.dashboard
    :title="'Client Dashboard — ARCHORA'"
    :description="'Manage your properties, design projects, cost estimations, contractor offers, and messages in ARCHORA.'"
    :pageHeading="'Client Workspace'"
    :pageSubtitle="'Overview of your properties, interior & renovation projects, and contractor proposals'"
    :initialSection="'overview'"
>
    <x-slot:headerActions>
        <button
            type="button"
            @click="window.dispatchEvent(new CustomEvent('dashboard:refresh'))"
            class="px-3 py-1.5 rounded-xl border border-[#E7E1D8] bg-white hover:bg-[#F8F6F2] text-xs font-semibold text-[#2D2A26] transition inline-flex items-center gap-1.5"
        >
            <svg class="w-3.5 h-3.5 text-[#8C6846]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Refresh</span>
        </button>
    </x-slot:headerActions>

    <div
        x-data="clientDashboardPage()"
        x-init="init()"
        @dashboard:section-changed.window="activeSection = $event.detail.section"
        @dashboard:refresh.window="loadDashboardData()"
        class="space-y-6"
    >
        {{-- Welcome Banner --}}
        <div class="rounded-2xl bg-white border border-[#E7E1D8] p-5 sm:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#8C6846]">
                    <span class="w-2 h-2 rounded-full bg-[#B28C67]"></span>
                    <span>ARCHORA Client Portal</span>
                </span>
                <h2 class="text-lg sm:text-xl font-bold text-[#2D2A26]">
                    Welcome back, <span x-text="profile.name"></span>
                </h2>
                <p class="text-xs sm:text-sm text-[#6E675F]">
                    Track your registered properties, follow design and renovation progress, review cost estimates, and respond to company offers.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <template x-if="profile.preferred_style">
                    <span class="px-3.5 py-1.5 rounded-xl bg-[#FAF8F5] border border-[#E7E1D8] text-xs font-medium text-[#4A443E]">
                        Preferred Style: <strong class="capitalize text-[#2D2A26]" x-text="profile.preferred_style"></strong>
                    </span>
                </template>
                <template x-if="profile.city">
                    <span class="px-3.5 py-1.5 rounded-xl bg-[#FAF8F5] border border-[#E7E1D8] text-xs font-medium text-[#4A443E]">
                        City: <strong class="text-[#2D2A26]" x-text="profile.city"></strong>
                    </span>
                </template>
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
                <span x-text="feedbackMessage"></span>
                <button type="button" @click="feedbackMessage = ''" class="font-semibold underline ms-4">Dismiss</button>
            </div>
        </template>

        {{-- Section Navigation Pills --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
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
                        ? 'bg-[#2D2A26] text-white border-[#2D2A26]'
                        : 'bg-white text-[#5C554E] border-[#E7E1D8] hover:bg-[#F8F6F2] hover:text-[#2D2A26]'"
                    class="px-4 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition inline-flex items-center gap-2"
                >
                    <span>{{ $tabLabel }}</span>
                    @if ($tabKey === 'notifications')
                        <span
                            x-show="unreadNotificationsCount > 0"
                            x-text="unreadNotificationsCount"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-[#B28C67] text-white"
                            style="display: none;"
                        ></span>
                    @elseif ($tabKey === 'messages')
                        <span
                            x-show="unreadMessagesCount > 0"
                            x-text="unreadMessagesCount"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-[#B28C67] text-white"
                            style="display: none;"
                        ></span>
                    @endif
                </button>
            @endforeach
        </div>

        {{-- Loading Indicator --}}
        <div x-show="loading" class="rounded-2xl bg-white border border-[#E7E1D8] p-6 text-center text-xs sm:text-sm text-[#7A736B]">
            Loading your workspace data...
        </div>

        {{-- ==================== 1. OVERVIEW ==================== --}}
        <section x-show="activeSection === 'overview' && !loading" class="space-y-6">
            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <button
                    type="button"
                    @click="switchTab('houses')"
                    class="text-start rounded-2xl bg-white border border-[#E7E1D8] hover:border-[#B28C67]/60 p-5 transition"
                >
                    <p class="text-xs font-medium text-[#7A736B]">Registered Houses</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="houses.length"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">Properties added to your account</p>
                </button>

                <button
                    type="button"
                    @click="switchTab('projects')"
                    class="text-start rounded-2xl bg-white border border-[#E7E1D8] hover:border-[#B28C67]/60 p-5 transition"
                >
                    <p class="text-xs font-medium text-[#7A736B]">Design &amp; Renovation Projects</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="projects.length"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span x-text="designs.length"></span> designs · <span x-text="costEstimations.length"></span> estimates
                    </p>
                </button>

                <button
                    type="button"
                    @click="switchTab('proposals')"
                    class="text-start rounded-2xl bg-white border border-[#E7E1D8] hover:border-[#B28C67]/60 p-5 transition"
                >
                    <p class="text-xs font-medium text-[#7A736B]">Proposals &amp; Company Offers</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="proposals.length"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span x-text="totalCompanyOffers"></span> company offers received
                    </p>
                </button>

                <button
                    type="button"
                    @click="switchTab('notifications')"
                    class="text-start rounded-2xl bg-white border border-[#E7E1D8] hover:border-[#B28C67]/60 p-5 transition"
                >
                    <p class="text-xs font-medium text-[#7A736B]">Unread Updates</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="unreadNotificationsCount + unreadMessagesCount"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span x-text="unreadNotificationsCount"></span> notifications · <span x-text="unreadMessagesCount"></span> messages
                    </p>
                </button>
            </div>

            {{-- Profile Summary & Recent Projects --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EFECE6] pb-3">
                        <h3 class="text-sm font-bold text-[#2D2A26]">Account Details</h3>
                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-[#FAF8F5] border border-[#E7E1D8] text-[#6E675F]">
                            Client
                        </span>
                    </div>

                    <dl class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#7A736B]">Full Name</dt>
                            <dd class="font-semibold text-[#2D2A26]" x-text="profile.name || '—'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#7A736B]">Email</dt>
                            <dd class="font-medium text-[#2D2A26] truncate" x-text="profile.email || '—'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#7A736B]">Phone</dt>
                            <dd class="font-medium text-[#2D2A26]" x-text="profile.phone || 'Not provided'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#7A736B]">City</dt>
                            <dd class="font-medium text-[#2D2A26]" x-text="profile.city || 'Not specified'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#7A736B]">Preferred Style</dt>
                            <dd class="font-medium text-[#2D2A26] capitalize" x-text="profile.preferred_style || 'Not specified'"></dd>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-2 rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EFECE6] pb-3">
                        <h3 class="text-sm font-bold text-[#2D2A26]">Recent Projects</h3>
                        <button
                            type="button"
                            @click="switchTab('projects')"
                            class="text-xs font-semibold text-[#8C6846] hover:underline"
                        >
                            View all projects →
                        </button>
                    </div>

                    <template x-if="projects.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center space-y-1.5">
                            <p class="text-sm font-semibold text-[#2D2A26]">No projects yet</p>
                            <p class="text-xs text-[#7A736B] max-w-md mx-auto">
                                Once you create a design or renovation project for one of your properties, its progress, budget, and recommendations will appear here.
                            </p>
                        </div>
                    </template>

                    <div x-show="projects.length > 0" class="space-y-3">
                        <template x-for="project in projects.slice(0, 3)" :key="project.project_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-[#2D2A26]" x-text="project.project_goal || formatLabel(project.service_type) || 'Home Project'"></span>
                                        <span
                                            x-show="project.status"
                                            class="text-[11px] font-medium px-2.5 py-0.5 rounded-full bg-white border border-[#E7E1D8] text-[#4A443E] capitalize"
                                            x-text="formatLabel(project.status)"
                                        ></span>
                                    </div>
                                    <p class="text-xs text-[#7A736B]">
                                        <span x-text="formatLabel(project.service_type) || 'General service'"></span>
                                        <template x-if="project.house">
                                            <span> · <span x-text="project.house.city || project.house.address || 'Linked property'"></span></span>
                                        </template>
                                    </p>
                                </div>
                                <div class="text-start sm:text-end shrink-0">
                                    <p class="text-[11px] text-[#7A736B]">Estimated Budget</p>
                                    <p class="text-sm font-bold text-[#2D2A26]" x-text="formatAmount(project.budget)"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== 2. MY HOUSES ==================== --}}
        <section x-show="activeSection === 'houses' && !loading" class="space-y-4" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-[#2D2A26]">My Houses</h2>
                <p class="text-xs text-[#7A736B]">Your registered properties, room layouts, finishing status, and architectural preferences.</p>
            </div>

            <template x-if="houses.length === 0">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-10 text-center space-y-2">
                    <p class="text-sm font-bold text-[#2D2A26]">No properties added yet</p>
                    <p class="text-xs text-[#7A736B] max-w-md mx-auto">
                        Add your home or apartment details to start generating interior designs, estimating renovation costs, and requesting company offers.
                    </p>
                </div>
            </template>

            <div x-show="houses.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                <template x-for="house in houses" :key="house.house_id">
                    <article class="rounded-2xl bg-white border border-[#E7E1D8] p-5 flex flex-col justify-between space-y-4">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-bold text-[#2D2A26]" x-text="house.address || house.location || 'Registered Property'"></h3>
                                    <p class="text-xs text-[#7A736B]" x-text="house.city || 'Location not specified'"></p>
                                </div>
                                <span
                                    x-show="house.finishing_status"
                                    class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#FAF8F5] border border-[#E7E1D8] text-[#4A443E] capitalize shrink-0"
                                    x-text="formatLabel(house.finishing_status)"
                                ></span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 rounded-xl bg-[#FAF8F5] p-3 text-xs border border-[#EFECE6]">
                                <div>
                                    <span class="block text-[#8A8279]">Area</span>
                                    <span class="font-semibold text-[#2D2A26]" x-text="house.area ? house.area + ' m²' : '—'"></span>
                                </div>
                                <div>
                                    <span class="block text-[#8A8279]">Rooms</span>
                                    <span class="font-semibold text-[#2D2A26]" x-text="house.number_of_rooms ?? '—'"></span>
                                </div>
                                <div>
                                    <span class="block text-[#8A8279]">Style</span>
                                    <span class="font-semibold text-[#2D2A26] capitalize" x-text="formatLabel(house.preferred_style) || '—'"></span>
                                </div>
                            </div>
                        </div>

                        <dl class="pt-2 border-t border-[#EFECE6] space-y-1.5 text-xs text-[#5C554E]">
                            <div class="flex justify-between">
                                <dt class="text-[#8A8279]">Condition</dt>
                                <dd class="font-medium text-[#2D2A26]" x-text="house.house_condition || '—'"></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-[#8A8279]">Flooring</dt>
                                <dd class="font-medium text-[#2D2A26]" x-text="house.floor_type || '—'"></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-[#8A8279]">Orientation</dt>
                                <dd class="font-medium text-[#2D2A26]" x-text="house.house_direction || '—'"></dd>
                            </div>
                        </dl>
                    </article>
                </template>
            </div>
        </section>

        {{-- ==================== 3. PROJECTS, DESIGNS & COST ESTIMATIONS ==================== --}}
        <section x-show="activeSection === 'projects' && !loading" class="space-y-6" style="display: none;">
            {{-- Projects List --}}
            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">Projects</h2>
                    <p class="text-xs text-[#7A736B]">Active and completed design, renovation, and furnishing projects.</p>
                </div>

                <template x-if="projects.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                        You have no projects yet. Create a project to define your goals, budget, and preferred service type.
                    </div>
                </template>

                <div x-show="projects.length > 0" class="overflow-x-auto">
                    <table class="w-full text-start border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-[#E7E1D8] text-[#7A736B] text-xs">
                                <th class="py-2.5 pe-4 text-start font-semibold">Project Goal</th>
                                <th class="py-2.5 px-4 text-start font-semibold">Service Type</th>
                                <th class="py-2.5 px-4 text-start font-semibold">Property</th>
                                <th class="py-2.5 px-4 text-start font-semibold">Budget</th>
                                <th class="py-2.5 ps-4 text-start font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE6]">
                            <template x-for="project in projects" :key="project.project_id">
                                <tr>
                                    <td class="py-3.5 pe-4 font-semibold text-[#2D2A26]" x-text="project.project_goal || 'Untitled Project'"></td>
                                    <td class="py-3.5 px-4 text-[#5C554E] capitalize" x-text="formatLabel(project.service_type) || '—'"></td>
                                    <td class="py-3.5 px-4 text-[#5C554E]" x-text="project.house ? (project.house.address || project.house.city || 'Property') : '—'"></td>
                                    <td class="py-3.5 px-4 font-semibold text-[#2D2A26]" x-text="formatAmount(project.budget)"></td>
                                    <td class="py-3.5 ps-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs bg-[#FAF8F5] border border-[#E7E1D8] text-[#4A443E] capitalize" x-text="formatLabel(project.status) || 'In Progress'"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Designs & Cost Estimations --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#2D2A26]">Generated Designs</h3>
                        <p class="text-xs text-[#7A736B]">2D concepts and 3D interior layouts created for your projects.</p>
                    </div>

                    <template x-if="designs.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                            No designs have been generated for your projects yet.
                        </div>
                    </template>

                    <div x-show="designs.length > 0" class="space-y-3">
                        <template x-for="design in designs" :key="design.design_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex items-center justify-between gap-3">
                                <div class="space-y-0.5">
                                    <p class="text-sm font-semibold text-[#2D2A26] capitalize" x-text="formatLabel(design.design_type) || 'Interior Design Concept'"></p>
                                    <p class="text-xs text-[#7A736B]" x-text="design.generated_date ? 'Generated on ' + design.generated_date : 'Ready to review'"></p>
                                </div>
                                <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-white border border-[#E7E1D8] text-[#4A443E]">
                                    <span x-text="design.model_3d ? '3D Model' : '2D Visual'"></span>
                                </span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#2D2A26]">Cost Estimations</h3>
                        <p class="text-xs text-[#7A736B]">Detailed budget breakdown across painting, renovation, furnishing, and design.</p>
                    </div>

                    <template x-if="costEstimations.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                            No cost estimations calculated yet.
                        </div>
                    </template>

                    <div x-show="costEstimations.length > 0" class="space-y-3">
                        <template x-for="est in costEstimations" :key="est.estimation_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 space-y-3 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-[#2D2A26]">Estimated Project Breakdown</span>
                                    <span class="text-sm font-bold text-[#8C6846]" x-text="'Total: ' + formatAmount(est.total_cost)"></span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 pt-2 border-t border-[#E7E1D8] text-[#5C554E]">
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]">Painting</span>
                                        <strong class="text-[#2D2A26]" x-text="formatAmount(est.painting_cost)"></strong>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]">Renovation</span>
                                        <strong class="text-[#2D2A26]" x-text="formatAmount(est.renovation_cost)"></strong>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]">Furnishing</span>
                                        <strong class="text-[#2D2A26]" x-text="formatAmount(est.furnishing_cost)"></strong>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-[#8A8279]">Design</span>
                                        <strong class="text-[#2D2A26]" x-text="formatAmount(est.design_cost)"></strong>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== 4. PROPOSALS & COMPANY OFFERS ==================== --}}
        <section x-show="activeSection === 'proposals' && !loading" class="space-y-4" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-[#2D2A26]">Published Proposals &amp; Company Offers</h2>
                <p class="text-xs text-[#7A736B]">Review your published project requests and compare incoming offers from execution companies.</p>
            </div>

            <template x-if="proposals.length === 0">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-10 text-center space-y-2">
                    <p class="text-sm font-bold text-[#2D2A26]">No proposals published yet</p>
                    <p class="text-xs text-[#7A736B] max-w-md mx-auto">
                        When you publish a project proposal for execution, bids and pricing offers from verified companies will appear here for you to accept or decline.
                    </p>
                </div>
            </template>

            <div x-show="proposals.length > 0" class="space-y-4">
                <template x-for="proposal in proposals" :key="proposal.proposal_id">
                    <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-bold text-[#2D2A26]" x-text="proposal.title || 'Project Execution Request'"></h3>
                                    <span
                                        x-show="proposal.status"
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FAF8F5] border border-[#E7E1D8] text-[#4A443E] capitalize"
                                        x-text="formatLabel(proposal.status)"
                                    ></span>
                                </div>
                                <p class="text-xs text-[#5C554E]" x-text="proposal.description || 'No description provided.'"></p>
                            </div>

                            <div class="flex flex-wrap gap-4 text-xs shrink-0">
                                <div class="rounded-xl bg-[#FAF8F5] border border-[#EFECE6] px-3.5 py-2">
                                    <span class="block text-[#8A8279]">Target Budget</span>
                                    <strong class="text-sm text-[#2D2A26]" x-text="formatAmount(proposal.offered_price)"></strong>
                                </div>
                                <div class="rounded-xl bg-[#FAF8F5] border border-[#EFECE6] px-3.5 py-2">
                                    <span class="block text-[#8A8279]">Duration</span>
                                    <strong class="text-sm text-[#2D2A26]" x-text="proposal.execution_duration || '—'"></strong>
                                </div>
                            </div>
                        </div>

                        {{-- Nested Company Offers --}}
                        <div class="pt-3 border-t border-[#EFECE6] space-y-3">
                            <p class="text-xs font-semibold text-[#6E675F]">
                                Company Offers (<span x-text="(proposal.company_offers || []).length"></span>)
                            </p>

                            <template x-if="!proposal.company_offers || proposal.company_offers.length === 0">
                                <p class="text-xs text-[#8A8279] bg-[#FAF8F5] rounded-xl p-3.5">
                                    No company offers submitted for this proposal yet.
                                </p>
                            </template>

                            <div x-show="proposal.company_offers && proposal.company_offers.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <template x-for="offer in (proposal.company_offers || [])" :key="offer.offer_id || offer.proposal_id">
                                    <div class="rounded-xl border border-[#E7E1D8] bg-[#FAF8F5] p-4 flex flex-col justify-between gap-3">
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-bold text-[#2D2A26]" x-text="offer.company?.company_name || offer.company?.name || 'Execution Company'"></span>
                                                <span
                                                    :class="statusBadgeClass(offer.status)"
                                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold capitalize"
                                                    x-text="formatLabel(offer.status) || 'Pending'"
                                                ></span>
                                            </div>
                                            <p class="text-sm font-bold text-[#8C6846]" x-text="formatAmount(offer.price || offer.offered_price)"></p>
                                            <p class="text-xs text-[#5C554E]" x-text="offer.details || offer.description || ''"></p>
                                        </div>

                                        <template x-if="(offer.status || 'pending') === 'pending'">
                                            <div class="flex items-center gap-2 pt-2 border-t border-[#E7E1D8]">
                                                <button
                                                    type="button"
                                                    @click="respondToOffer(offer.proposal_id || proposal.proposal_id, 'accepted')"
                                                    class="flex-1 py-1.5 px-3 rounded-lg bg-[#2D2A26] hover:bg-[#1E1C19] text-white text-xs font-semibold transition"
                                                >
                                                    Accept Offer
                                                </button>
                                                <button
                                                    type="button"
                                                    @click="respondToOffer(offer.proposal_id || proposal.proposal_id, 'rejected')"
                                                    class="flex-1 py-1.5 px-3 rounded-lg border border-[#DDD5C9] bg-white hover:bg-[#FDF2F0] hover:text-[#9E2A2B] text-[#4A443E] text-xs font-semibold transition"
                                                >
                                                    Decline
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
        <section x-show="activeSection === 'messages' && !loading" class="grid grid-cols-1 lg:grid-cols-2 gap-6" style="display: none;">
            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-[#2D2A26]">Direct Conversations</h2>
                        <p class="text-xs text-[#7A736B]">Chats with assigned engineers and execution companies.</p>
                    </div>
                    <span
                        x-show="unreadMessagesCount > 0"
                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#B28C67]/15 text-[#2D2A26]"
                        x-text="unreadMessagesCount + ' unread'"
                        style="display: none;"
                    ></span>
                </div>

                <template x-if="conversations.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                        No direct conversations started yet.
                    </div>
                </template>

                <div x-show="conversations.length > 0" class="space-y-3">
                    <template x-for="conv in conversations" :key="conv.conversation_id || conv.id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#2D2A26]" x-text="conversationTitle(conv)"></p>
                                <p class="text-xs text-[#7A736B]" x-text="conv.last_message?.content || 'Open thread to view messages'"></p>
                            </div>
                            <span class="text-[11px] text-[#8A8279] shrink-0" x-text="conv.updated_at ? formatDate(conv.updated_at) : ''"></span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">AI Design Assistant</h2>
                    <p class="text-xs text-[#7A736B]">Your saved interior design and renovation brainstorming sessions.</p>
                </div>

                <template x-if="aiConversations.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                        No AI assistant sessions yet. Start a conversation to explore room layouts, color palettes, and materials.
                    </div>
                </template>

                <div x-show="aiConversations.length > 0" class="space-y-3">
                    <template x-for="thread in aiConversations" :key="thread.conversation_id || thread.id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#2D2A26]" x-text="thread.title || 'Design Consultation'"></p>
                                <p class="text-xs text-[#7A736B]" x-text="(thread.messages_count ?? 0) + ' messages'"></p>
                            </div>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-white border border-[#E7E1D8] text-[#8C6846]">
                                AI Session
                            </span>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- ==================== 6. NOTIFICATIONS ==================== --}}
        <section x-show="activeSection === 'notifications' && !loading" class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">Notifications</h2>
                    <p class="text-xs text-[#7A736B]">Updates on your proposals, company offers, assigned engineers, and project activity.</p>
                </div>

                <button
                    type="button"
                    x-show="unreadNotificationsCount > 0"
                    @click="markAllNotificationsRead()"
                    class="px-3 py-1.5 rounded-xl border border-[#E7E1D8] bg-[#FAF8F5] hover:bg-[#EFECE6] text-xs font-semibold text-[#2D2A26] transition self-start sm:self-auto"
                    style="display: none;"
                >
                    Mark all as read
                </button>
            </div>

            <template x-if="notifications.length === 0">
                <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-8 text-center text-xs text-[#7A736B]">
                    You're all caught up — no notifications right now.
                </div>
            </template>

            <div x-show="notifications.length > 0" class="divide-y divide-[#EFECE6]">
                <template x-for="item in notifications" :key="item.id">
                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-[#2D2A26]" x-text="formatNotificationText(item)"></p>
                            <p class="text-xs text-[#8A8279]" x-text="item.created_at ? formatDate(item.created_at) : ''"></p>
                        </div>
                        <span
                            class="text-[11px] px-2.5 py-1 rounded-full shrink-0"
                            :class="item.read_at ? 'bg-[#F8F6F2] text-[#7A736B]' : 'bg-[#B28C67]/15 text-[#2D2A26] font-semibold'"
                            x-text="item.read_at ? 'Read' : 'New'"
                        ></span>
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
                feedbackMessage: '',
                feedbackType: 'success',

                profile: @json($clientProfile),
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
                    this.loadDashboardData();
                },

                switchTab(section) {
                    this.activeSection = section;
                },

                getCsrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                },

                async fetchJson(url) {
                    try {
                        const response = await fetch(url, {
                            method: 'GET',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                            },
                        });
                        if (!response.ok) return null;
                        return await response.json();
                    } catch (e) {
                        return null;
                    }
                },

                async loadDashboardData() {
                    this.loading = true;

                    const [
                        housesRes,
                        projectsRes,
                        proposalsRes,
                        estimationsRes,
                        designsRes,
                        conversationsRes,
                        unreadMessagesRes,
                        aiConversationsRes,
                        notificationsRes,
                        unreadNotificationsRes,
                    ] = await Promise.all([
                        this.fetchJson('/api/client/houses'),
                        this.fetchJson('/api/client/projects'),
                        this.fetchJson('/api/client/proposals'),
                        this.fetchJson('/api/client/cost-estimations'),
                        this.fetchJson('/api/client/designs'),
                        this.fetchJson('/api/conversations'),
                        this.fetchJson('/api/messages/unread-count'),
                        this.fetchJson('/api/ai-chat/conversations'),
                        this.fetchJson('/api/notifications'),
                        this.fetchJson('/api/notifications/unread-count'),
                    ]);

                    this.houses = Array.isArray(housesRes?.houses) ? housesRes.houses : [];
                    this.projects = Array.isArray(projectsRes?.projects) ? projectsRes.projects : [];
                    this.proposals = Array.isArray(proposalsRes?.requests) ? proposalsRes.requests : [];
                    this.costEstimations = Array.isArray(estimationsRes?.estimations) ? estimationsRes.estimations : [];
                    this.designs = Array.isArray(designsRes?.designs) ? designsRes.designs : [];
                    this.conversations = Array.isArray(conversationsRes?.data) ? conversationsRes.data : [];
                    this.unreadMessagesCount = Number(unreadMessagesRes?.unread_messages_count ?? 0);
                    this.aiConversations = Array.isArray(aiConversationsRes?.conversations) ? aiConversationsRes.conversations : [];
                    this.notifications = Array.isArray(notificationsRes?.notifications) ? notificationsRes.notifications : [];
                    this.unreadNotificationsCount = Number(unreadNotificationsRes?.unread_count ?? 0);

                    this.loading = false;
                },

                async respondToOffer(proposalId, status) {
                    if (!proposalId) return;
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
                    try {
                        const response = await fetch('/api/notifications/read-all', {
                            method: 'PUT',
                            credentials: 'same-origin',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json',
                            },
                        });

                        if (response.ok) {
                            this.unreadNotificationsCount = 0;
                            this.notifications = this.notifications.map(n => ({ ...n, read_at: n.read_at || new Date().toISOString() }));
                        }
                    } catch (e) {
                        // Silent fallback
                    }
                },

                formatAmount(value) {
                    if (value === null || value === undefined || value === '') return '—';
                    const num = Number(value);
                    if (Number.isNaN(num)) return String(value);
                    return '$' + new Intl.NumberFormat('en-US', { maximumFractionDigits: 2 }).format(num);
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
