@php
    $title = $title ?? 'ARCHORA — AI-Powered Home Design, Renovation & Architectural Consultancy';
    $description = $description ?? 'ARCHORA is an AI-powered home design, renovation, furnishing, material recommendation, contractor recommendation, and engineer consultation platform.';
    $canonical = $canonical ?? url()->current();
    $ogImage = $ogImage ?? asset('images/archora-og-preview.jpg');
    $dashboardRoute = match (auth()->user()?->role) {
        'client' => 'client.dashboard',
        'engineer' => 'engineer.dashboard',
        'company' => 'company.dashboard',
        'admin' => 'admin.dashboard',
        default => null,
    };
    $dashboardFallback = match (auth()->user()?->role) {
        'client' => url('/client/dashboard'),
        'engineer' => url('/engineer/dashboard'),
        'company' => url('/company/dashboard'),
        'admin' => url('/admin/dashboard'),
        default => route('home'),
    };
    $dashboardUrl = $dashboardRoute && \Illuminate\Support\Facades\Route::has($dashboardRoute)
        ? route($dashboardRoute)
        : $dashboardFallback;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ str_starts_with(app()->getLocale(), 'ar') ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO & Open Graph Metadata --}}
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#F8F6F2">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ARCHORA">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Official ARCHORA Typography: Playfair Display, Inter, and Tajawal --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    {{-- Vite Assets (Tailwind CSS v4 & Alpine.js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- ARCHORA Design System Tokens & Font Helpers --}}
    <style>
        :root {
            --archora-soft-white: #F8F6F2;
            --archora-warm-beige: #E9E1D6;
            --archora-stone: #D8CEC0;
            --archora-charcoal: #2D2A26;
            --archora-bronze: #B28C67;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F8F6F2;
            color: #2D2A26;
        }
        html[lang^="ar"] body {
            font-family: 'Tajawal', 'Inter', sans-serif;
        }
        .font-serif-editorial {
            font-family: 'Playfair Display', Georgia, serif;
        }
        html[lang^="ar"] .font-serif-editorial:not(.archora-brand-name) {
            font-family: 'Tajawal', 'Inter', sans-serif;
        }
        .archora-brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            letter-spacing: 0.2em;
            direction: ltr;
            unicode-bidi: isolate;
        }
        .archora-brand-tagline {
            font-family: 'Inter', sans-serif;
        }
        html[lang^="ar"] .archora-brand-tagline {
            font-family: 'Tajawal', 'Inter', sans-serif;
        }
        .archora-desktop-nav {
            display: none;
        }
        .archora-desktop-actions {
            display: none;
        }
        .archora-mobile-toggle {
            display: flex;
        }
        .archora-brand-tagline {
            display: none;
        }
        @media (min-width: 480px) {
            .archora-brand-tagline {
                display: block;
            }
        }
        @media (min-width: 1024px) {
            .archora-desktop-nav {
                display: flex;
                flex: 1;
                justify-content: center;
            }
            .archora-desktop-actions {
                display: flex;
            }
            .archora-mobile-toggle,
            .archora-mobile-nav {
                display: none !important;
            }
        }
        [x-cloak] {
            display: none !important;
        }
    </style>

    @stack('head')
</head>
<body class="archora-guest-layout min-h-screen flex flex-col bg-[#F8F6F2] text-[#2D2A26] antialiased selection:bg-[#E9E1D6] selection:text-[#2D2A26]">

    {{-- Architectural Sticky Navigation Bar --}}
    <header
        x-data="{ mobileMenuOpen: false, scrolled: false }"
        @scroll.window="scrolled = (window.pageYOffset > 16)"
        :class="scrolled ? 'bg-[#F8F6F2]/95 shadow-[0_8px_30px_rgba(45,42,38,0.04)] backdrop-blur-md' : 'bg-[#F8F6F2]/85 backdrop-blur-sm'"
        class="sticky top-0 z-50 border-b border-[#D8CEC0]/75 transition-all duration-300"
    >
        <div class="mx-auto max-w-[1440px] px-4 sm:px-8 lg:px-14">
            <div class="flex h-20 items-center justify-between gap-1 sm:gap-3 lg:gap-6">

                {{-- ARCHORA Logo --}}
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-1 sm:gap-3.5 focus:outline-none">
                    <x-logo />
                    <div class="flex flex-col">
                        <span dir="ltr" class="archora-brand-name whitespace-nowrap font-serif-editorial text-base font-semibold text-[#2D2A26] sm:text-xl">
                            ARCHORA
                        </span>
                        <span class="archora-brand-tagline mt-0.5 whitespace-nowrap text-[10px] font-medium uppercase tracking-[0.2em] text-[#2D2A26]/60">
                            <span data-i18n="guest.brand.tagline">Architectural Intelligence</span>
                        </span>
                    </div>
                </a>

                {{-- Desktop Primary Navigation --}}
                <nav aria-label="Primary Navigation" data-i18n-attr="aria-label:guest.nav.primary" class="archora-desktop-nav items-center gap-5 whitespace-nowrap xl:gap-8">
                    <a
                        href="{{ route('home') }}"
                        class="relative py-1 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('home') || request()->is('/') ? 'text-[#B28C67]' : 'text-[#2D2A26]/80 hover:text-[#2D2A26]' }}"
                    >
                        <span data-i18n="guest.nav.home">Home</span>
                        @if(request()->routeIs('home') || request()->is('/'))
                            <span class="absolute inset-x-0 -bottom-1 h-[1.5px] bg-[#B28C67]"></span>
                        @endif
                    </a>

                    <a
                        href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}"
                        class="relative py-1 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('services.*') ? 'text-[#B28C67]' : 'text-[#2D2A26]/80 hover:text-[#2D2A26]' }}"
                    >
                        <span data-i18n="guest.nav.services">Services</span>
                        @if(request()->routeIs('services.*'))
                            <span class="absolute inset-x-0 -bottom-1 h-[1.5px] bg-[#B28C67]"></span>
                        @endif
                    </a>

                    <a
                        href="{{ Route::has('projects.index') ? route('projects.index') : url('/#projects') }}"
                        class="relative py-1 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('projects.*') ? 'text-[#B28C67]' : 'text-[#2D2A26]/80 hover:text-[#2D2A26]' }}"
                    >
                        <span data-i18n="guest.nav.projects">Projects</span>
                        @if(request()->routeIs('projects.*'))
                            <span class="absolute inset-x-0 -bottom-1 h-[1.5px] bg-[#B28C67]"></span>
                        @endif
                    </a>

                </nav>

                <div class="archora-header-controls flex shrink-0 items-center gap-2 sm:gap-3">
                    {{-- Desktop Auth Actions --}}
                    <div class="archora-desktop-actions shrink-0 items-center whitespace-nowrap">
                        @auth
                            <div class="flex items-center gap-2">
                                <a
                                    href="{{ $dashboardUrl }}"
                                    class="inline-flex h-10 items-center justify-center rounded-xl bg-[#2D2A26] px-4 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-sm transition-all duration-200 hover:bg-[#B28C67]"
                                >
                                    <span data-i18n="guest.nav.dashboard">Dashboard</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex h-10 items-center justify-center rounded-xl px-3 text-sm font-medium text-[#2D2A26]/80 transition-colors hover:text-[#B28C67]"
                                    >
                                        <span data-i18n="guest.nav.signOut">Sign Out</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <a
                                    href="{{ Route::has('login') ? route('login') : url('/login') }}"
                                    class="inline-flex h-10 items-center justify-center rounded-xl px-3 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('login') ? 'text-[#B28C67]' : 'text-[#2D2A26]/85 hover:text-[#2D2A26]' }}"
                                >
                                    <span data-i18n="guest.nav.login">Login</span>
                                </a>
                                <a
                                    href="{{ Route::has('register') ? route('register') : url('/register') }}"
                                    class="inline-flex h-10 items-center justify-center rounded-xl border px-4 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_6px_18px_rgba(45,42,38,0.10)] transition-all duration-200 {{ request()->routeIs('register') ? 'border-[#B28C67] bg-[#B28C67]' : 'border-[#2D2A26] bg-[#2D2A26] hover:border-[#B28C67] hover:bg-[#B28C67]' }}"
                                >
                                    <span data-i18n="guest.nav.register">Register</span>
                                </a>
                            </div>
                        @endauth
                    </div>

                    <div class="archora-header-locale">
                        <div class="lang-toggle" role="group" aria-label="Language" data-i18n-attr="aria-label:guest.language.label">
                            <button type="button" class="lang-btn" data-lang="en" aria-pressed="false">EN</button>
                            <button type="button" class="lang-btn" data-lang="ar" aria-pressed="false">AR</button>
                        </div>
                    </div>

                    {{-- Mobile Menu Toggle --}}
                    <div class="archora-mobile-toggle">
                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="archora-mobile-nav"
                        class="inline-flex items-center justify-center rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/50 p-2.5 text-[#2D2A26] transition-colors hover:border-[#B28C67]"
                    >
                        <span class="sr-only" data-i18n="guest.nav.toggle">Toggle navigation menu</span>
                        <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mobile Collapsible Navigation Drawer --}}
        <div
            id="archora-mobile-nav"
            x-show="mobileMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="archora-mobile-nav border-t border-[#D8CEC0]/80 bg-[#F8F6F2] px-6 py-6"
        >
            <nav aria-label="Mobile Navigation" data-i18n-attr="aria-label:guest.nav.mobile" class="flex flex-col space-y-3">
                <a
                    href="{{ route('home') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('home') || request()->is('/') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                >
                    <span data-i18n="guest.nav.home">Home</span>
                </a>
                <a
                    href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('services.*') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                >
                    <span data-i18n="guest.nav.services">Services</span>
                </a>
                <a
                    href="{{ Route::has('projects.index') ? route('projects.index') : url('/#projects') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('projects.*') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                >
                    <span data-i18n="guest.nav.projects">Projects</span>
                </a>
                <a
                    href="{{ url('/#services') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#2D2A26] hover:bg-[#E9E1D6]/40"
                >
                    <span data-i18n="guest.nav.companies">Companies</span>
                </a>
                <a
                    href="{{ url('/#services') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#2D2A26] hover:bg-[#E9E1D6]/40"
                >
                    <span data-i18n="guest.nav.engineers">Engineers</span>
                </a>

                <div class="my-2 border-t border-[#D8CEC0]/70 pt-4 flex flex-col sm:flex-row gap-3">
                    @auth
                        <div class="flex w-full flex-col gap-2">
                            <a
                                href="{{ $dashboardUrl }}"
                                class="w-full rounded-xl bg-[#2D2A26] px-4 py-2.5 text-center text-sm font-medium text-[#F8F6F2] transition hover:bg-[#B28C67]"
                            >
                                <span data-i18n="guest.nav.dashboard">Dashboard</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full rounded-xl border border-[#D8CEC0] px-4 py-2.5 text-sm font-medium text-[#2D2A26] transition hover:border-[#B28C67]"
                                >
                                    <span data-i18n="guest.nav.signOut">Sign Out</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <a
                            href="{{ Route::has('login') ? route('login') : url('/login') }}"
                            class="w-full rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/50 px-4 py-2.5 text-center text-sm font-medium text-[#2D2A26] transition hover:border-[#B28C67]"
                        >
                            <span data-i18n="guest.nav.login">Login</span>
                        </a>
                        <a
                            href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="w-full rounded-xl px-4 py-2.5 text-center text-sm font-medium text-[#F8F6F2] transition {{ request()->routeIs('register') ? 'bg-[#B28C67]' : 'bg-[#2D2A26] hover:bg-[#B28C67]' }}"
                        >
                            <span data-i18n="guest.nav.register">Register</span>
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    {{-- Main Page Content Slot (Reusable across Landing, Login, Register, and Public Pages) --}}
    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
