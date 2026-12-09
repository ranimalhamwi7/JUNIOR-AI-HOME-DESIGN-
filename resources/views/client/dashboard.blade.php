@php
    $authUser = auth()->user();

    $clientProfile = $clientProfile ?? [
        'user_id' => $authUser->user_id ?? null,
        'client_id' => null,
        'name' => $authUser->name ?? 'Client',
        'email' => $authUser->email ?? '',
        'phone' => $authUser->phone ?? null,
        'role' => $authUser->role ?? 'client',
        'city' => null,
        'preferred_style' => null,
    ];

    // Optional real collections/arrays passed by backend controller later;
    // empty by default so no invented data is treated as real.
    $houses = $houses ?? [];
    $projects = $projects ?? [];
    $designs = $designs ?? [];
    $costEstimations = $costEstimations ?? [];
    $proposals = $proposals ?? [];
    $offers = $offers ?? [];
    $conversations = $conversations ?? [];
    $messages = $messages ?? [];
    $aiConversations = $aiConversations ?? [];
    $notifications = $notifications ?? [];

    $unreadNotificationsCount = collect($notifications)
        ->filter(fn ($n) => empty(data_get($n, 'read_at')))
        ->count();
@endphp

<x-layouts.dashboard
    :title="'Client Dashboard — ARCHORA'"
    :description="'Manage client properties, design projects, cost estimations, proposals, messages, and notifications in ARCHORA.'"
    :pageHeading="'Client Workspace'"
    :pageSubtitle="'Properties, interior/renovation projects, estimates, and proposals'"
    :initialSection="'overview'"
>
    <div
        x-data="clientDashboardPage()"
        @dashboard:section-changed.window="activeSection = $event.detail.section"
        class="space-y-6"
    >
        {{-- Backend Integration Notice --}}
        <div class="rounded-2xl bg-white border border-[#E7E1D8] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 text-xs font-semibold text-[#8C6846]">
                    <span class="w-2 h-2 rounded-full bg-[#B28C67]"></span>
                    <span>Schema-Aligned Client View (`house_design`)</span>
                </div>
                <p class="text-xs sm:text-sm text-[#5C554E]">
                    Structured around <code class="px-1.5 py-0.5 rounded bg-[#F8F6F2] text-[#2D2A26]">user_id</code>,
                    <code class="px-1.5 py-0.5 rounded bg-[#F8F6F2] text-[#2D2A26]">client_id</code>,
                    <code class="px-1.5 py-0.5 rounded bg-[#F8F6F2] text-[#2D2A26]">house_id</code>, and
                    <code class="px-1.5 py-0.5 rounded bg-[#F8F6F2] text-[#2D2A26]">project_id</code>.
                    Live records appear automatically once backend dashboard routes pass data.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs shrink-0">
                <span class="px-3 py-1.5 rounded-xl bg-[#F8F6F2] border border-[#E7E1D8] text-[#4A443E]">
                    Client ID: <strong x-text="profile.client_id ?? 'Pending sync'"></strong>
                </span>
                <span class="px-3 py-1.5 rounded-xl bg-[#F8F6F2] border border-[#E7E1D8] text-[#4A443E]">
                    Role: <strong class="capitalize" x-text="profile.role"></strong>
                </span>
            </div>
        </div>

        {{-- Quick Section Pills --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach ([
                'overview' => 'Overview',
                'houses' => 'Houses',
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
                    class="px-3.5 py-2 rounded-xl border text-xs font-semibold whitespace-nowrap transition"
                >
                    {{ $tabLabel }}
                </button>
            @endforeach
        </div>

        {{-- ==================== 1. OVERVIEW ==================== --}}
        <section x-show="activeSection === 'overview'" class="space-y-6">
            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-5">
                    <p class="text-xs font-medium text-[#7A736B]">Registered Houses</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="houses.length"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">Table: <code class="text-[#5C554E]">houses</code></p>
                </div>

                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-5">
                    <p class="text-xs font-medium text-[#7A736B]">Active &amp; Past Projects</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="projects.length"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">Table: <code class="text-[#5C554E]">projects</code></p>
                </div>

                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-5">
                    <p class="text-xs font-medium text-[#7A736B]">Proposals &amp; Offers</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="proposals.length + offers.length"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">
                        <span x-text="proposals.length"></span> proposals · <span x-text="offers.length"></span> offers
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-5">
                    <p class="text-xs font-medium text-[#7A736B]">Unread Notifications</p>
                    <p class="mt-2 text-2xl font-bold text-[#2D2A26]" x-text="unreadNotificationsCount"></p>
                    <p class="mt-1 text-xs text-[#8A8279]">Table: <code class="text-[#5C554E]">notifications</code></p>
                </div>
            </div>

            {{-- Client Profile Summary & Recent Activity --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EFECE6] pb-3">
                        <h2 class="text-sm font-bold text-[#2D2A26]">Client Profile</h2>
                        <span class="text-[11px] px-2.5 py-1 rounded-full bg-[#F8F6F2] text-[#7A736B]">users + clients</span>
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
                            <dd class="font-medium text-[#2D2A26]" x-text="profile.city || 'Not set'"></dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-[#7A736B]">Preferred Style</dt>
                            <dd class="font-medium text-[#2D2A26]" x-text="profile.preferred_style || 'Not set'"></dd>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-2 rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#EFECE6] pb-3">
                        <h2 class="text-sm font-bold text-[#2D2A26]">Latest Projects Snapshot</h2>
                        <button
                            type="button"
                            @click="switchTab('projects')"
                            class="text-xs font-semibold text-[#8C6846] hover:underline"
                        >
                            View all projects →
                        </button>
                    </div>

                    <template x-if="projects.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center space-y-1.5">
                            <p class="text-sm font-semibold text-[#2D2A26]">No projects loaded yet</p>
                            <p class="text-xs text-[#7A736B]">
                                Projects linked to <code class="text-[#2D2A26]">client_id</code> and <code class="text-[#2D2A26]">house_id</code> will appear here once supplied by the backend.
                            </p>
                        </div>
                    </template>

                    <div x-show="projects.length > 0" class="space-y-3">
                        <template x-for="project in projects.slice(0, 3)" :key="project.project_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-[#8C6846]" x-text="'Project #' + project.project_id"></span>
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-[#E7E1D8] text-[#4A443E]" x-text="project.status ?? 'status pending'"></span>
                                    </div>
                                    <p class="mt-1 text-sm font-semibold text-[#2D2A26]" x-text="project.project_goal || project.service_type || 'Design / Renovation Project'"></p>
                                    <p class="text-xs text-[#7A736B]">
                                        Service: <span x-text="project.service_type || '—'"></span> ·
                                        House ID: <span x-text="project.house_id ?? 'None'"></span>
                                    </p>
                                </div>
                                <div class="text-start sm:text-end">
                                    <p class="text-xs text-[#7A736B]">Budget</p>
                                    <p class="text-sm font-bold text-[#2D2A26]" x-text="formatAmount(project.budget)"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== 2. HOUSES ==================== --}}
        <section x-show="activeSection === 'houses'" class="space-y-4" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">My Houses</h2>
                    <p class="text-xs text-[#7A736B]">Fields aligned with <code class="text-[#2D2A26]">houses</code> (finishing status, style, area, rooms, condition, location).</p>
                </div>
            </div>

            <template x-if="houses.length === 0">
                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-8 text-center space-y-2">
                    <p class="text-sm font-bold text-[#2D2A26]">No houses associated with this client yet</p>
                    <p class="text-xs text-[#7A736B] max-w-xl mx-auto">
                        Expected fields per record: <code class="text-[#2D2A26]">house_id</code>, <code class="text-[#2D2A26]">client_id</code>,
                        <code class="text-[#2D2A26]">city</code>, <code class="text-[#2D2A26]">address</code>, <code class="text-[#2D2A26]">area</code>,
                        <code class="text-[#2D2A26]">number_of_rooms</code>, <code class="text-[#2D2A26]">finishing_status</code> (<code class="text-[#2D2A26]">shell</code> / <code class="text-[#2D2A26]">semi_finished</code> / <code class="text-[#2D2A26]">finished</code>),
                        and <code class="text-[#2D2A26]">preferred_style</code> (<code class="text-[#2D2A26]">modern</code> / <code class="text-[#2D2A26]">classic</code>).
                    </p>
                </div>
            </template>

            <div x-show="houses.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                <template x-for="house in houses" :key="house.house_id">
                    <article class="rounded-2xl bg-white border border-[#E7E1D8] p-5 space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-xs font-bold text-[#8C6846]" x-text="'House #' + house.house_id"></span>
                                <h3 class="text-sm font-bold text-[#2D2A26]" x-text="house.address || house.location || 'Property'"></h3>
                                <p class="text-xs text-[#7A736B]" x-text="house.city || 'City not specified'"></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#F8F6F2] border border-[#E7E1D8] text-[#4A443E]" x-text="house.finishing_status || '—'"></span>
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
                                <span class="font-semibold text-[#2D2A26] capitalize" x-text="house.preferred_style || '—'"></span>
                            </div>
                        </div>

                        <dl class="space-y-1.5 text-xs text-[#5C554E]">
                            <div class="flex justify-between">
                                <dt class="text-[#8A8279]">Condition</dt>
                                <dd x-text="house.house_condition || '—'"></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-[#8A8279]">Floor Type</dt>
                                <dd x-text="house.floor_type || '—'"></dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-[#8A8279]">Direction</dt>
                                <dd x-text="house.house_direction || '—'"></dd>
                            </div>
                        </dl>
                    </article>
                </template>
            </div>
        </section>

        {{-- ==================== 3. PROJECTS, DESIGNS & COST ESTIMATIONS ==================== --}}
        <section x-show="activeSection === 'projects'" class="space-y-6" style="display: none;">
            {{-- Projects Table/Cards --}}
            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">Projects</h2>
                    <p class="text-xs text-[#7A736B]">Fields aligned with <code class="text-[#2D2A26]">projects</code> (budget, goal, service type, status, and recommendations).</p>
                </div>

                <template x-if="projects.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                        No projects available yet (<code class="text-[#2D2A26]">project_id</code>, <code class="text-[#2D2A26]">client_id</code>, <code class="text-[#2D2A26]">house_id</code>, <code class="text-[#2D2A26]">budget</code>, <code class="text-[#2D2A26]">project_goal</code>, <code class="text-[#2D2A26]">service_type</code>, <code class="text-[#2D2A26]">status</code>).
                    </div>
                </template>

                <div x-show="projects.length > 0" class="overflow-x-auto">
                    <table class="w-full text-start border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-[#E7E1D8] text-[#7A736B] text-xs">
                                <th class="py-2.5 pe-4 text-start font-semibold">ID</th>
                                <th class="py-2.5 px-4 text-start font-semibold">Goal &amp; Service</th>
                                <th class="py-2.5 px-4 text-start font-semibold">House</th>
                                <th class="py-2.5 px-4 text-start font-semibold">Budget</th>
                                <th class="py-2.5 ps-4 text-start font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFECE6]">
                            <template x-for="project in projects" :key="project.project_id">
                                <tr>
                                    <td class="py-3 pe-4 font-semibold text-[#8C6846]" x-text="'#' + project.project_id"></td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-[#2D2A26]" x-text="project.project_goal || '—'"></div>
                                        <div class="text-xs text-[#7A736B]" x-text="project.service_type || '—'"></div>
                                    </td>
                                    <td class="py-3 px-4 text-[#5C554E]" x-text="project.house_id ? 'House #' + project.house_id : '—'"></td>
                                    <td class="py-3 px-4 font-semibold text-[#2D2A26]" x-text="formatAmount(project.budget)"></td>
                                    <td class="py-3 ps-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs bg-[#F8F6F2] border border-[#E7E1D8] text-[#4A443E]" x-text="project.status || '—'"></span>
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
                        <h3 class="text-sm font-bold text-[#2D2A26]">Designs</h3>
                        <p class="text-xs text-[#7A736B]">Fields aligned with <code class="text-[#2D2A26]">designs</code> (<code class="text-[#2D2A26]">design_id</code>, <code class="text-[#2D2A26]">project_id</code>, <code class="text-[#2D2A26]">design_type</code>, <code class="text-[#2D2A26]">design_image</code>, <code class="text-[#2D2A26]">model_3d</code>, <code class="text-[#2D2A26]">generated_date</code>).</p>
                    </div>

                    <template x-if="designs.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-5 text-center text-xs text-[#7A736B]">
                            No designs recorded yet.
                        </div>
                    </template>

                    <div x-show="designs.length > 0" class="space-y-3">
                        <template x-for="design in designs" :key="design.design_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-3.5 flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold text-[#8C6846]" x-text="'Design #' + design.design_id + ' · Project #' + design.project_id"></p>
                                    <p class="text-sm font-semibold text-[#2D2A26]" x-text="design.design_type || 'Design asset'"></p>
                                    <p class="text-xs text-[#7A736B]" x-text="design.generated_date || ''"></p>
                                </div>
                                <span class="text-xs px-2.5 py-1 rounded-lg bg-white border border-[#E7E1D8] text-[#4A443E]" x-text="design.model_3d ? '3D Available' : '2D / Concept'"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#2D2A26]">Cost Estimations</h3>
                        <p class="text-xs text-[#7A736B]">Fields aligned with <code class="text-[#2D2A26]">cost_estimations</code> (painting, renovation, furnishing, design, total).</p>
                    </div>

                    <template x-if="costEstimations.length === 0">
                        <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-5 text-center text-xs text-[#7A736B]">
                            No cost estimations available yet.
                        </div>
                    </template>

                    <div x-show="costEstimations.length > 0" class="space-y-3">
                        <template x-for="est in costEstimations" :key="est.estimation_id">
                            <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 space-y-2 text-xs">
                                <div class="flex items-center justify-between font-bold text-[#2D2A26]">
                                    <span x-text="'Estimation #' + est.estimation_id + ' (Project #' + est.project_id + ')'"></span>
                                    <span class="text-[#8C6846]" x-text="'Total: ' + formatAmount(est.total_cost)"></span>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-[#5C554E]">
                                    <div>Painting: <strong x-text="formatAmount(est.painting_cost)"></strong></div>
                                    <div>Renovation: <strong x-text="formatAmount(est.renovation_cost)"></strong></div>
                                    <div>Furnishing: <strong x-text="formatAmount(est.furnishing_cost)"></strong></div>
                                    <div>Design: <strong x-text="formatAmount(est.design_cost)"></strong></div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        {{-- ==================== 4. PROPOSALS & OFFERS ==================== --}}
        <section x-show="activeSection === 'proposals'" class="grid grid-cols-1 lg:grid-cols-2 gap-6" style="display: none;">
            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">Proposals</h2>
                    <p class="text-xs text-[#7A736B]">Fields aligned with <code class="text-[#2D2A26]">proposals</code> (<code class="text-[#2D2A26]">proposal_id</code>, <code class="text-[#2D2A26]">project_id</code>, <code class="text-[#2D2A26]">company_id</code>, <code class="text-[#2D2A26]">offered_price</code>, <code class="text-[#2D2A26]">execution_duration</code>, <code class="text-[#2D2A26]">status</code>).</p>
                </div>

                <template x-if="proposals.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                        No proposals listed yet.
                    </div>
                </template>

                <div x-show="proposals.length > 0" class="space-y-3">
                    <template x-for="proposal in proposals" :key="proposal.proposal_id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#8C6846]" x-text="'Proposal #' + proposal.proposal_id"></span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-[#E7E1D8]" x-text="proposal.status || '—'"></span>
                            </div>
                            <h3 class="text-sm font-bold text-[#2D2A26]" x-text="proposal.title || 'Proposal'"></h3>
                            <p class="text-xs text-[#5C554E]" x-text="proposal.description || ''"></p>
                            <div class="pt-1 flex flex-wrap gap-4 text-xs text-[#7A736B]">
                                <span>Price: <strong class="text-[#2D2A26]" x-text="formatAmount(proposal.offered_price)"></strong></span>
                                <span>Duration: <strong class="text-[#2D2A26]" x-text="proposal.execution_duration || '—'"></strong></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">Offers</h2>
                    <p class="text-xs text-[#7A736B]">Fields aligned with <code class="text-[#2D2A26]">offers</code> (<code class="text-[#2D2A26]">offer_id</code>, <code class="text-[#2D2A26]">proposal_id</code>, <code class="text-[#2D2A26]">company_id</code>, <code class="text-[#2D2A26]">price</code>, <code class="text-[#2D2A26]">submission_date</code>, <code class="text-[#2D2A26]">status</code>).</p>
                </div>

                <template x-if="offers.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                        No offers received yet.
                    </div>
                </template>

                <div x-show="offers.length > 0" class="space-y-3">
                    <template x-for="offer in offers" :key="offer.offer_id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#8C6846]" x-text="'Offer #' + offer.offer_id + ' · Proposal #' + offer.proposal_id"></span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-[#E7E1D8]" x-text="offer.status || '—'"></span>
                            </div>
                            <p class="text-sm font-bold text-[#2D2A26]" x-text="formatAmount(offer.price)"></p>
                            <p class="text-xs text-[#5C554E]" x-text="offer.details || ''"></p>
                            <p class="text-[11px] text-[#8A8279]" x-text="offer.submission_date || ''"></p>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- ==================== 5. MESSAGES & AI CONVERSATIONS ==================== --}}
        <section x-show="activeSection === 'messages'" class="grid grid-cols-1 lg:grid-cols-2 gap-6" style="display: none;">
            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">Direct &amp; Project Conversations</h2>
                    <p class="text-xs text-[#7A736B]">Aligned with <code class="text-[#2D2A26]">conversations</code> and <code class="text-[#2D2A26]">messages</code> (<code class="text-[#2D2A26]">conversation_id</code>, <code class="text-[#2D2A26]">sender_id</code>, <code class="text-[#2D2A26]">receiver_id</code>, <code class="text-[#2D2A26]">content</code>, <code class="text-[#2D2A26]">sent_date</code>).</p>
                </div>

                <template x-if="conversations.length === 0 && messages.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                        No conversations or messages loaded yet.
                    </div>
                </template>

                <div x-show="messages.length > 0" class="space-y-2.5">
                    <template x-for="msg in messages" :key="msg.message_id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-3.5 text-xs space-y-1">
                            <div class="flex items-center justify-between text-[#8A8279]">
                                <span x-text="'From #' + msg.sender_id + ' → To #' + msg.receiver_id"></span>
                                <span x-text="msg.sent_date || ''"></span>
                            </div>
                            <p class="text-sm text-[#2D2A26]" x-text="msg.content || ''"></p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#2D2A26]">AI Assistant Threads</h2>
                    <p class="text-xs text-[#7A736B]">Aligned with <code class="text-[#2D2A26]">ai_conversations</code> (<code class="text-[#2D2A26]">conversation_id</code>, <code class="text-[#2D2A26]">user_id</code>, <code class="text-[#2D2A26]">title</code>) and <code class="text-[#2D2A26]">ai_messages</code>.</p>
                </div>

                <template x-if="aiConversations.length === 0">
                    <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                        No AI assistant conversations available yet.
                    </div>
                </template>

                <div x-show="aiConversations.length > 0" class="space-y-2.5">
                    <template x-for="thread in aiConversations" :key="thread.conversation_id">
                        <div class="rounded-xl border border-[#EFECE6] bg-[#FAF8F5] p-3.5 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-[#8C6846]" x-text="'Thread #' + thread.conversation_id"></p>
                                <p class="text-sm font-semibold text-[#2D2A26]" x-text="thread.title || 'Untitled AI Session'"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- ==================== 6. NOTIFICATIONS ==================== --}}
        <section x-show="activeSection === 'notifications'" class="rounded-2xl bg-white border border-[#E7E1D8] p-6 space-y-4" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-[#2D2A26]">Notifications</h2>
                <p class="text-xs text-[#7A736B]">Aligned with <code class="text-[#2D2A26]">notifications</code> (<code class="text-[#2D2A26]">id</code>, <code class="text-[#2D2A26]">type</code>, <code class="text-[#2D2A26]">notifiable_type</code>, <code class="text-[#2D2A26]">notifiable_id</code>, <code class="text-[#2D2A26]">data</code>, <code class="text-[#2D2A26]">read_at</code>).</p>
            </div>

            <template x-if="notifications.length === 0">
                <div class="rounded-xl bg-[#FAF8F5] border border-dashed border-[#DDD5C9] p-6 text-center text-xs text-[#7A736B]">
                    No notifications to display.
                </div>
            </template>

            <div x-show="notifications.length > 0" class="divide-y divide-[#EFECE6]">
                <template x-for="item in notifications" :key="item.id">
                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p class="text-xs font-semibold text-[#8C6846]" x-text="item.type || 'Notification'"></p>
                            <p class="text-sm text-[#2D2A26]" x-text="typeof item.data === 'string' ? item.data : JSON.stringify(item.data ?? {})"></p>
                        </div>
                        <span
                            class="text-[11px] px-2.5 py-1 rounded-full shrink-0"
                            :class="item.read_at ? 'bg-[#F8F6F2] text-[#7A736B]' : 'bg-[#B28C67]/15 text-[#2D2A26] font-semibold'"
                            x-text="item.read_at ? 'Read' : 'Unread'"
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
                profile: @json($clientProfile),
                houses: @json($houses),
                projects: @json($projects),
                designs: @json($designs),
                costEstimations: @json($costEstimations),
                proposals: @json($proposals),
                offers: @json($offers),
                conversations: @json($conversations),
                messages: @json($messages),
                aiConversations: @json($aiConversations),
                notifications: @json($notifications),
                unreadNotificationsCount: @json($unreadNotificationsCount),

                switchTab(section) {
                    this.activeSection = section;
                    window.dispatchEvent(new CustomEvent('dashboard:section-changed', {
                        detail: { section },
                    }));
                },

                formatAmount(value) {
                    if (value === null || value === undefined || value === '') {
                        return '—';
                    }
                    const num = Number(value);
                    if (Number.isNaN(num)) {
                        return String(value);
                    }
                    return new Intl.NumberFormat('en-US', {
                        maximumFractionDigits: 2,
                    }).format(num);
                },
            };
        }
    </script>
</x-layouts.dashboard>
