@extends('layouts.guest')

@php
    $user = auth()->user();
    $userRole = $user?->getAttribute('role');
    $isClient = $userRole === 'client';
    $isAuthenticatedNonClient = $user !== null && ! $isClient;
    $dashboardRoute = match ($userRole) {
        'engineer' => 'engineer.dashboard',
        'company' => 'company.dashboard',
        'admin' => 'admin.dashboard',
        default => null,
    };
    $dashboardFallback = match ($userRole) {
        'engineer' => url('/engineer/dashboard'),
        'company' => url('/company/dashboard'),
        'admin' => url('/admin/dashboard'),
        default => route('home'),
    };
    $projectCtaUrl = $isClient
        ? url('/create-project')
        : ($user
            ? ($dashboardRoute && Route::has($dashboardRoute) ? route($dashboardRoute) : $dashboardFallback)
            : route('register'));
    $projectCtaLabelKey = $isAuthenticatedNonClient ? 'guest.nav.dashboard' : 'guest.landing.startProject';
    $projectCtaLabel = $isAuthenticatedNonClient ? 'Dashboard' : 'Start Your Project';
    $projectCardLabelKey = $isAuthenticatedNonClient ? 'guest.nav.dashboard' : 'guest.landing.projects.similar';
    $projectCardLabel = $isAuthenticatedNonClient ? 'Dashboard' : 'Start a similar project';
    $finalCtaLabelKey = $isAuthenticatedNonClient ? 'guest.nav.dashboard' : 'guest.landing.cta.createBrief';
    $finalCtaLabel = $isAuthenticatedNonClient ? 'Dashboard' : 'Create Project Brief';
@endphp

@section('content')
    {{-- 1. Hero Section --}}
    <section class="relative overflow-hidden bg-[#F8F6F2] pt-8 pb-14 lg:pt-12 lg:pb-20">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-14">
                {{-- Hero Editorial Copy --}}
                <div class="lg:col-span-6 space-y-7">
                    <div class="inline-flex items-center gap-2.5 rounded-full border border-[#D8CEC0] bg-[#E9E1D6]/70 px-4 py-1.5 text-xs font-medium tracking-[0.16em] uppercase text-[#2D2A26]/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B28C67]"></span>
                        <span data-i18n="guest.landing.hero.eyebrow">Architectural Consultancy &amp; Spatial Planning</span>
                    </div>

                    <h1 class="font-serif-editorial text-4xl sm:text-5xl lg:text-6xl font-normal leading-[1.08] tracking-[-0.02em] text-[#2D2A26]">
                        <span data-i18n="guest.landing.hero.title">Design Smarter.</span><br>
                        <span class="italic text-[#B28C67]" data-i18n="guest.landing.hero.titleAccent">Build Better.</span>
                    </h1>

                    <p class="max-w-xl text-base sm:text-[17px] leading-relaxed text-[#2D2A26]/75">
                        <span data-i18n="guest.landing.hero.description">Transform your house into a fully planned renovation project using AI-assisted design recommendations, cost estimation, contractor matching, and engineer consultation.</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a
                            href="{{ $projectCtaUrl }}"
                            class="inline-flex items-center justify-center rounded-xl bg-[#2D2A26] px-7 py-3.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_10px_25px_rgba(45,42,38,0.12)] transition-all duration-200 hover:bg-[#B28C67]"
                        >
                            <span data-i18n="{{ $projectCtaLabelKey }}">{{ $projectCtaLabel }}</span>
                        </a>

                        <a
                            href="#projects"
                            class="inline-flex items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/60 px-7 py-3.5 text-sm font-medium tracking-wide text-[#2D2A26] transition-all duration-200 hover:border-[#B28C67] hover:bg-[#E9E1D6]"
                        >
                            <span data-i18n="guest.landing.exploreWork">Explore Work</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-6 border-t border-[#D8CEC0]/80 pt-7">
                        <div>
                            <p class="font-serif-editorial text-2xl text-[#2D2A26]">01</p>
                            <p class="mt-1 text-xs leading-snug text-[#2D2A26]/65" data-i18n="guest.landing.hero.stat1">Spatial &amp; material direction</p>
                        </div>
                        <div>
                            <p class="font-serif-editorial text-2xl text-[#2D2A26]">02</p>
                            <p class="mt-1 text-xs leading-snug text-[#2D2A26]/65" data-i18n="guest.landing.hero.stat2">Structured cost clarity</p>
                        </div>
                        <div>
                            <p class="font-serif-editorial text-2xl text-[#2D2A26]">03</p>
                            <p class="mt-1 text-xs leading-snug text-[#2D2A26]/65" data-i18n="guest.landing.hero.stat3">Vetted execution &amp; review</p>
                        </div>
                    </div>
                </div>

                {{-- Premium Architecture Visual Area --}}
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl border border-[#D8CEC0] bg-[#E9E1D6]/65 p-4 sm:p-6 shadow-[0_20px_50px_rgba(45,42,38,0.06)]">
                        <div class="relative min-h-0 rounded-xl border border-[#D8CEC0]/80 bg-[#F8F6F2] flex flex-col justify-between gap-5 p-6 sm:p-8">
                            {{-- Architectural Elevation / Spatial Composition Frame --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D8CEC0]/70 pb-4">
                                <span data-i18n="guest.landing.hero.plate" class="text-[11px] font-medium uppercase tracking-[0.2em] text-[#2D2A26]/60">
                                    Interior concept preview
                                </span>
                                <span data-i18n="guest.landing.hero.materials" class="rounded-lg bg-[#E9E1D6] px-3 py-1 text-[11px] font-medium text-[#B28C67]">
                                    Warm Stone &amp; Timber
                                </span>
                            </div>

                            <div class="min-h-0 w-full py-1 sm:py-2">
                                <div class="mx-auto w-full max-w-sm overflow-hidden rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] shadow-inner">
                                    <img
                                        src="{{ asset('images/landing/hero.jpg') }}"
                                        alt="Sunlit limestone living room with arched windows and warm oak furnishings"
                                        data-i18n-attr="alt:guest.landing.hero.imageAlt"
                                        class="block aspect-[4/3] w-full object-cover"
                                        fetchpriority="high"
                                    >
                                    <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1 p-4 text-xs text-[#2D2A26]/75 sm:p-6">
                                        <span class="font-serif-editorial italic text-base text-[#2D2A26]" data-i18n="guest.landing.hero.caption">Proportion, Light &amp; Form</span>
                                        <span class="uppercase tracking-[0.16em] text-[10px] text-[#B28C67]">ARCHORA</span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 border-t border-[#D8CEC0]/70 pt-4 text-xs sm:grid-cols-3">
                                <div class="min-w-0 overflow-visible rounded-xl bg-[#E9E1D6]/60 p-3">
                                    <p class="text-[10px] uppercase tracking-wider text-[#2D2A26]/55" data-i18n="guest.landing.hero.paletteLabel">Palette</p>
                                    <p class="mt-0.5 break-words font-medium leading-snug text-[#2D2A26]" data-i18n="guest.landing.hero.palette">Sand &amp; Bronze</p>
                                </div>
                                <div class="min-w-0 overflow-visible rounded-xl bg-[#E9E1D6]/60 p-3">
                                    <p class="text-[10px] uppercase tracking-wider text-[#2D2A26]/55" data-i18n="guest.landing.hero.scopeLabel">Scope</p>
                                    <p class="mt-0.5 break-words font-medium leading-snug text-[#2D2A26]" data-i18n="guest.landing.hero.scope">Design &amp; Fit-Out</p>
                                </div>
                                <div class="min-w-0 overflow-visible rounded-xl bg-[#E9E1D6]/60 p-3">
                                    <p class="text-[10px] uppercase tracking-wider text-[#2D2A26]/55" data-i18n="guest.landing.hero.advisoryLabel">Advisory</p>
                                    <p class="mt-0.5 break-words font-medium leading-snug text-[#2D2A26]" data-i18n="guest.landing.hero.advisory">Eng. &amp; Build</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Core Services Section --}}
    <section id="services" class="border-t border-[#D8CEC0]/80 bg-[#E9E1D6]/40 py-20 lg:py-28">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="max-w-2xl space-y-4">
                <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                    <span data-i18n="guest.landing.services.eyebrow">Core Services</span>
                </p>
                <h2 class="font-serif-editorial text-3xl sm:text-4xl lg:text-[42px] font-normal leading-tight text-[#2D2A26]">
                    <span data-i18n="guest.landing.services.title">Thoughtful Architecture Across Every Stage</span>
                </h2>
                <p class="text-sm sm:text-base leading-relaxed text-[#2D2A26]/75">
                    <span data-i18n="guest.landing.services.description">From early spatial concepts and material curation to cost clarity, contractor proposals, and licensed engineering guidance.</span>
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Service 1 --}}
                <div data-reveal class="flex flex-col justify-between rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7 shadow-[0_8px_28px_rgba(45,42,38,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#B28C67]">
                    <div class="space-y-4">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/70 font-serif-editorial text-lg text-[#2D2A26]">
                            01
                        </div>
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]">
                            <span data-i18n="guest.landing.services.ai.title">AI Design Recommendations</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.services.ai.description">Explore cohesive room layouts, interior furnishing directions, and curated material pairings tailored to your home.</span>
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#D8CEC0]/60 text-xs font-medium text-[#B28C67]">
                        <span data-i18n="guest.landing.services.ai.tag">Spatial &amp; Material Curation</span>
                    </div>
                </div>

                {{-- Service 2 --}}
                <div data-reveal class="flex flex-col justify-between rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7 shadow-[0_8px_28px_rgba(45,42,38,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#B28C67]">
                    <div class="space-y-4">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/70 font-serif-editorial text-lg text-[#2D2A26]">
                            02
                        </div>
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]">
                            <span data-i18n="guest.landing.services.cost.title">Cost Estimation</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.services.cost.description">Build realistic renovation and furnishing budget expectations before committing to construction or contracting.</span>
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#D8CEC0]/60 text-xs font-medium text-[#B28C67]">
                        <span data-i18n="guest.landing.services.cost.tag">Transparent Budget Planning</span>
                    </div>
                </div>

                {{-- Service 3 --}}
                <div data-reveal class="flex flex-col justify-between rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7 shadow-[0_8px_28px_rgba(45,42,38,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#B28C67]">
                    <div class="space-y-4">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/70 font-serif-editorial text-lg text-[#2D2A26]">
                            03
                        </div>
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]">
                            <span data-i18n="guest.landing.services.company.title">Company Recommendations</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.services.company.description">Connect with fitting renovation and contracting companies and compare structured offers with calm confidence.</span>
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#D8CEC0]/60 text-xs font-medium text-[#B28C67]">
                        <span data-i18n="guest.landing.services.company.tag">Curated Matching &amp; Offers</span>
                    </div>
                </div>

                {{-- Service 4 --}}
                <div data-reveal class="flex flex-col justify-between rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7 shadow-[0_8px_28px_rgba(45,42,38,0.04)] transition-all duration-200 hover:-translate-y-0.5 hover:border-[#B28C67]">
                    <div class="space-y-4">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/70 font-serif-editorial text-lg text-[#2D2A26]">
                            04
                        </div>
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]">
                            <span data-i18n="guest.landing.services.engineer.title">Engineer Consultation</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.services.engineer.description">Consult qualified engineers for technical feasibility, structural insight, and sound architectural decisions.</span>
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-[#D8CEC0]/60 text-xs font-medium text-[#B28C67]">
                        <span data-i18n="guest.landing.services.engineer.tag">Technical &amp; Engineering Guidance</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. How ARCHORA Works Section --}}
    <section id="how-it-works" class="border-t border-[#D8CEC0]/80 bg-[#F8F6F2] py-20 lg:py-28">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div class="max-w-2xl space-y-4">
                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                        <span data-i18n="guest.landing.steps.eyebrow">How ARCHORA Works</span>
                    </p>
                    <h2 class="font-serif-editorial text-3xl sm:text-4xl lg:text-[42px] font-normal leading-tight text-[#2D2A26]">
                        <span data-i18n="guest.landing.steps.title">A Calm, Structured Path From Concept to Build</span>
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-[#2D2A26]/70">
                    <span data-i18n="guest.landing.steps.description">Four clear steps designed to replace guesswork with informed architectural planning.</span>
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Step 1 --}}
                <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B28C67]" data-i18n="guest.landing.steps.step1.label">Step 1</span>
                    <h3 class="mt-3 font-serif-editorial text-2xl font-normal text-[#2D2A26]" data-i18n="guest.landing.steps.step1.title">Create Project</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#2D2A26]/70">
                        <span data-i18n="guest.landing.steps.step1.description">Define your space, renovation goals, style preferences, and timeline in a guided project brief.</span>
                    </p>
                </div>

                {{-- Step 2 --}}
                <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B28C67]" data-i18n="guest.landing.steps.step2.label">Step 2</span>
                    <h3 class="mt-3 font-serif-editorial text-2xl font-normal text-[#2D2A26]" data-i18n="guest.landing.steps.step2.title">Generate Recommendations</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#2D2A26]/70">
                        <span data-i18n="guest.landing.steps.step2.description">Receive AI-assisted design concepts, material pairings, cost estimates, and specialist matches.</span>
                    </p>
                </div>

                {{-- Step 3 --}}
                <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B28C67]" data-i18n="guest.landing.steps.step3.label">Step 3</span>
                    <h3 class="mt-3 font-serif-editorial text-2xl font-normal text-[#2D2A26]" data-i18n="guest.landing.steps.step3.title">Compare Offers</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#2D2A26]/70">
                        <span data-i18n="guest.landing.steps.step3.description">Review proposals from recommended companies side by side and consult engineers before deciding.</span>
                    </p>
                </div>

                {{-- Step 4 --}}
                <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7">
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B28C67]" data-i18n="guest.landing.steps.step4.label">Step 4</span>
                    <h3 class="mt-3 font-serif-editorial text-2xl font-normal text-[#2D2A26]" data-i18n="guest.landing.steps.step4.title">Start Renovation</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#2D2A26]/70">
                        <span data-i18n="guest.landing.steps.step4.description">Move forward into execution with organized milestones, clear deliverables, and ongoing project tracking.</span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Why ARCHORA Section --}}
    <section id="why-archora" class="border-t border-[#D8CEC0]/80 bg-[#E9E1D6]/55 py-20 lg:py-28">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5 space-y-5">
                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                        <span data-i18n="guest.landing.why.eyebrow">Why ARCHORA</span>
                    </p>
                    <h2 class="font-serif-editorial text-3xl sm:text-4xl lg:text-[42px] font-normal leading-tight text-[#2D2A26]">
                        <span data-i18n="guest.landing.why.title">Architectural Discipline Meets Intelligent Clarity</span>
                    </h2>
                    <p class="text-sm sm:text-base leading-relaxed text-[#2D2A26]/75">
                        <span data-i18n="guest.landing.why.description">Home renovations often stall between fragmented advice, unclear pricing, and disconnected professionals. ARCHORA brings design direction, engineering rigor, and execution together under one composed roof.</span>
                    </p>
                </div>

                <div class="lg:col-span-7 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-6 shadow-[0_6px_22px_rgba(45,42,38,0.03)]">
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]" data-i18n="guest.landing.why.ai.title">AI Assistance</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.why.ai.description">Accelerate early exploration with intelligent design directions, material guidance, and structured cost visibility.</span>
                        </p>
                    </div>

                    <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-6 shadow-[0_6px_22px_rgba(45,42,38,0.03)]">
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]" data-i18n="guest.landing.why.companies.title">Trusted Companies</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.why.companies.description">Work with vetted renovation and contracting firms whose proposals and capabilities can be evaluated clearly.</span>
                        </p>
                    </div>

                    <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-6 shadow-[0_6px_22px_rgba(45,42,38,0.03)]">
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]" data-i18n="guest.landing.why.engineers.title">Professional Engineers</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.why.engineers.description">Gain practical engineering perspective early so aesthetic ambitions align seamlessly with structural realities.</span>
                        </p>
                    </div>

                    <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-6 shadow-[0_6px_22px_rgba(45,42,38,0.03)]">
                        <h3 class="font-serif-editorial text-xl font-medium text-[#2D2A26]" data-i18n="guest.landing.why.management.title">Centralized Project Management</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.why.management.description">Keep designs, estimates, offers, consultations, and renovation progress organized in a single workspace.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Featured Projects Preview Section --}}
    <section id="projects" class="border-t border-[#D8CEC0]/80 bg-[#F8F6F2] py-20 lg:py-28">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="max-w-2xl space-y-4">
                <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                    <span data-i18n="guest.landing.projects.eyebrow">Illustrative design previews</span>
                </p>
                <h2 class="font-serif-editorial text-3xl sm:text-4xl lg:text-[42px] font-normal leading-tight text-[#2D2A26]">
                    <span data-i18n="guest.landing.projects.title">Residential design concepts</span>
                </h2>
                <p class="text-sm sm:text-base leading-relaxed text-[#2D2A26]/75">
                    <span data-i18n="guest.landing.projects.description">These illustrative previews show design directions, not completed client projects.</span>
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                {{-- Project Card 1 --}}
                <article data-reveal class="archora-project-card group overflow-hidden rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] shadow-[0_10px_30px_rgba(45,42,38,0.04)] transition-all duration-200 hover:border-[#B28C67]">
                    <div class="relative aspect-[4/3] w-full overflow-hidden border-b border-[#D8CEC0]/70">
                        <img
                            src="{{ asset('images/landing/project-1.jpg') }}"
                            alt="Limestone courtyard residence living and dining interior"
                            data-i18n-attr="alt:guest.landing.projects.card1.imageAlt"
                            class="absolute inset-0 h-full w-full object-cover"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="relative z-10 flex h-full flex-col justify-between p-6">
                            <span data-i18n="guest.landing.projects.card1.label" class="self-start rounded-lg bg-[#F8F6F2]/90 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2D2A26]/70">
                                Illustrative concept 1
                            </span>
                            <div class="inline-flex max-w-full flex-wrap items-center gap-2 rounded-lg border border-[#D8CEC0]/80 bg-[#F8F6F2]/90 px-3.5 py-2 text-xs shadow-sm">
                                <span class="uppercase tracking-[0.16em] text-[#B28C67]" data-i18n="guest.landing.projects.card1.room">Living &amp; Dining</span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#B28C67]"></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-2">
                        <h3 class="font-serif-editorial text-2xl font-normal text-[#2D2A26]">
                            <span data-i18n="guest.landing.projects.card1.title">The Limestone Courtyard Residence</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.projects.card1.description">Full interior reconfiguration emphasizing natural daylight, warm stone surfaces, and bespoke joinery.</span>
                        </p>
                        <a
                            href="{{ $projectCtaUrl }}"
                            class="inline-flex items-center gap-2 pt-2 text-sm font-medium text-[#B28C67] transition-colors hover:text-[#2D2A26]"
                        >
                            <span data-i18n="{{ $projectCardLabelKey }}">{{ $projectCardLabel }}</span>
                            @unless ($isAuthenticatedNonClient)
                                <svg class="archora-directional-arrow h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            @endunless
                        </a>
                    </div>
                </article>

                {{-- Project Card 2 --}}
                <article data-reveal class="archora-project-card group overflow-hidden rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] shadow-[0_10px_30px_rgba(45,42,38,0.04)] transition-all duration-200 hover:border-[#B28C67]">
                    <div class="relative aspect-[4/3] w-full overflow-hidden border-b border-[#D8CEC0]/70">
                        <img
                            src="{{ asset('images/landing/project-2.jpg') }}"
                            alt="Warm oak kitchen and dining interior with natural light"
                            data-i18n-attr="alt:guest.landing.projects.card2.imageAlt"
                            class="absolute inset-0 h-full w-full object-cover"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="relative z-10 flex h-full flex-col justify-between p-6">
                            <span data-i18n="guest.landing.projects.card2.label" class="self-start rounded-lg bg-[#F8F6F2]/90 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2D2A26]/70">
                                Illustrative concept 2
                            </span>
                            <div class="inline-flex max-w-full flex-wrap items-center gap-2 rounded-lg border border-[#D8CEC0]/80 bg-[#F8F6F2]/90 px-3.5 py-2 text-xs shadow-sm">
                                <span class="uppercase tracking-[0.16em] text-[#B28C67]" data-i18n="guest.landing.projects.card2.room">Kitchen &amp; Hearth</span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#2D2A26]"></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-2">
                        <h3 class="font-serif-editorial text-2xl font-normal text-[#2D2A26]">
                            <span data-i18n="guest.landing.projects.card2.title">Atelier Oak &amp; Bronze Apartment</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.projects.card2.description">Thoughtful space planning, warm oak cabinetry, and balanced lighting for modern urban living.</span>
                        </p>
                        <a
                            href="{{ $projectCtaUrl }}"
                            class="inline-flex items-center gap-2 pt-2 text-sm font-medium text-[#B28C67] transition-colors hover:text-[#2D2A26]"
                        >
                            <span data-i18n="{{ $projectCardLabelKey }}">{{ $projectCardLabel }}</span>
                            @unless ($isAuthenticatedNonClient)
                                <svg class="archora-directional-arrow h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            @endunless
                        </a>
                    </div>
                </article>

                {{-- Project Card 3 --}}
                <article data-reveal class="archora-project-card group overflow-hidden rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] shadow-[0_10px_30px_rgba(45,42,38,0.04)] transition-all duration-200 hover:border-[#B28C67]">
                    <div class="relative aspect-[4/3] w-full overflow-hidden border-b border-[#D8CEC0]/70">
                        <img
                            src="{{ asset('images/landing/project-3.jpg') }}"
                            alt="Quiet horizon villa bedroom with stone wall and natural finishes"
                            data-i18n-attr="alt:guest.landing.projects.card3.imageAlt"
                            class="absolute inset-0 h-full w-full object-cover"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="relative z-10 flex h-full flex-col justify-between p-6">
                            <span data-i18n="guest.landing.projects.card3.label" class="self-start rounded-lg bg-[#F8F6F2]/90 px-3 py-1 text-[11px] font-medium uppercase tracking-[0.14em] text-[#2D2A26]/70">
                                Illustrative concept 3
                            </span>
                            <div class="inline-flex max-w-full flex-wrap items-center gap-2 rounded-lg border border-[#D8CEC0]/80 bg-[#F8F6F2]/90 px-3.5 py-2 text-xs shadow-sm">
                                <span class="uppercase tracking-[0.16em] text-[#B28C67]" data-i18n="guest.landing.projects.card3.room">Private Suite</span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#B28C67]"></span>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 space-y-2">
                        <h3 class="font-serif-editorial text-2xl font-normal text-[#2D2A26]">
                            <span data-i18n="guest.landing.projects.card3.title">Quiet Horizon Villa Renovation</span>
                        </h3>
                        <p class="text-sm leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.landing.projects.card3.description">Cohesive renovation and furnishing plan uniting tactile textiles, calm tones, and refined spatial flow.</span>
                        </p>
                        <a
                            href="{{ $projectCtaUrl }}"
                            class="inline-flex items-center gap-2 pt-2 text-sm font-medium text-[#B28C67] transition-colors hover:text-[#2D2A26]"
                        >
                            <span data-i18n="{{ $projectCardLabelKey }}">{{ $projectCardLabel }}</span>
                            @unless ($isAuthenticatedNonClient)
                                <svg class="archora-directional-arrow h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                                </svg>
                            @endunless
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 6. Strong Call To Action Section --}}
    <section class="border-t border-[#D8CEC0] bg-[#E9E1D6]/75 py-20 lg:py-28">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div data-reveal class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] px-8 py-14 sm:px-14 sm:py-16 shadow-[0_16px_45px_rgba(45,42,38,0.05)]">
                <div class="mx-auto max-w-2xl text-center space-y-6">
                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                        <span data-i18n="guest.landing.cta.eyebrow">Begin With Clarity</span>
                    </p>
                    <h2 class="font-serif-editorial text-3xl sm:text-4xl lg:text-5xl font-normal leading-tight text-[#2D2A26]">
                        <span data-i18n="guest.landing.cta.title">Start Planning Your Home Today</span>
                    </h2>
                    <p class="text-sm sm:text-base leading-relaxed text-[#2D2A26]/75">
                        <span data-i18n="guest.landing.cta.description">Create your project brief, explore design and cost insights, and connect with trusted professionals on ARCHORA.</span>
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-4 pt-3">
                        <a
                            href="{{ $projectCtaUrl }}"
                            class="inline-flex items-center justify-center rounded-xl bg-[#2D2A26] px-7 py-3.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_10px_25px_rgba(45,42,38,0.12)] transition-all duration-200 hover:bg-[#B28C67]"
                        >
                            <span data-i18n="{{ $finalCtaLabelKey }}">{{ $finalCtaLabel }}</span>
                        </a>

                        <a
                            href="{{ $isClient ? url('/my-projects') : url('/#how-it-works') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/70 px-7 py-3.5 text-sm font-medium tracking-wide text-[#2D2A26] transition-all duration-200 hover:border-[#B28C67] hover:bg-[#E9E1D6]"
                        >
                            <span data-i18n="{{ $isClient ? 'guest.landing.cta.myProjects' : 'guest.landing.cta.howItWorks' }}">{{ $isClient ? 'My Projects' : 'How ARCHORA Works' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
