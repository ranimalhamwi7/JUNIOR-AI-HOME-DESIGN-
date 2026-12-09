@php
    $title = $title ?? 'ARCHORA — AI-Powered Home Design, Renovation & Architectural Consultancy';
    $description = $description ?? 'ARCHORA is an AI-powered home design, renovation, furnishing, material recommendation, contractor recommendation, and engineer consultation platform.';
    $canonical = $canonical ?? url()->current();
    $ogImage = $ogImage ?? asset('images/archora-og-preview.jpg');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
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

    {{-- Official ARCHORA Typography: Playfair Display & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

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
        .font-serif-editorial {
            font-family: 'Playfair Display', Georgia, serif;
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
        @media (min-width: 768px) {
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
<body class="min-h-screen flex flex-col bg-[#F8F6F2] text-[#2D2A26] antialiased selection:bg-[#E9E1D6] selection:text-[#2D2A26]">

    {{-- Architectural Sticky Navigation Bar --}}
    <header
        x-data="{ mobileMenuOpen: false, scrolled: false }"
        @scroll.window="scrolled = (window.pageYOffset > 16)"
        :class="scrolled ? 'bg-[#F8F6F2]/95 shadow-[0_8px_30px_rgba(45,42,38,0.04)] backdrop-blur-md' : 'bg-[#F8F6F2]/85 backdrop-blur-sm'"
        class="sticky top-0 z-50 border-b border-[#D8CEC0]/75 transition-all duration-300"
    >
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="flex h-20 items-center justify-between gap-6">

                {{-- ARCHORA Logo --}}
                <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3.5 focus:outline-none">
                    <x-logo />
                    <div class="flex flex-col">
                        <span class="whitespace-nowrap font-serif-editorial text-xl font-semibold tracking-[0.2em] text-[#2D2A26]">
                            ARCHORA
                        </span>
                        <span class="mt-0.5 whitespace-nowrap text-[10px] font-medium uppercase tracking-[0.2em] text-[#2D2A26]/60">
                            Architectural Intelligence
                        </span>
                    </div>
                </a>

                {{-- Desktop Primary Navigation --}}
                <nav aria-label="Primary Navigation" class="archora-desktop-nav items-center gap-5 whitespace-nowrap xl:gap-8">
                    <a
                        href="{{ route('home') }}"
                        class="relative py-1 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('home') || request()->is('/') ? 'text-[#B28C67]' : 'text-[#2D2A26]/80 hover:text-[#2D2A26]' }}"
                    >
                        Home
                        @if(request()->routeIs('home') || request()->is('/'))
                            <span class="absolute inset-x-0 -bottom-1 h-[1.5px] bg-[#B28C67]"></span>
                        @endif
                    </a>

                    <a
                        href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}"
                        class="relative py-1 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('services.*') ? 'text-[#B28C67]' : 'text-[#2D2A26]/80 hover:text-[#2D2A26]' }}"
                    >
                        Services
                        @if(request()->routeIs('services.*'))
                            <span class="absolute inset-x-0 -bottom-1 h-[1.5px] bg-[#B28C67]"></span>
                        @endif
                    </a>

                    <a
                        href="{{ Route::has('projects.index') ? route('projects.index') : url('/#projects') }}"
                        class="relative py-1 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('projects.*') ? 'text-[#B28C67]' : 'text-[#2D2A26]/80 hover:text-[#2D2A26]' }}"
                    >
                        Projects
                        @if(request()->routeIs('projects.*'))
                            <span class="absolute inset-x-0 -bottom-1 h-[1.5px] bg-[#B28C67]"></span>
                        @endif
                    </a>

                </nav>

                {{-- Desktop Auth Actions --}}
                <div class="archora-desktop-actions shrink-0 items-center gap-4 whitespace-nowrap">
                    @auth
                        <div x-data="archoraLogoutForm()" class="flex items-center gap-3">
                        @if(Route::has('dashboard'))
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center justify-center rounded-xl bg-[#2D2A26] px-5 py-2.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-sm transition-all duration-200 hover:bg-[#B28C67]"
                            >
                                Studio Workspace
                            </a>
                        @endif
                            <button
                                type="button"
                                @click="submitLogout"
                                :disabled="submitting"
                                class="rounded-xl px-3 py-2.5 text-sm font-medium text-[#2D2A26]/80 transition-colors hover:text-[#B28C67] disabled:opacity-60"
                            >
                                <span x-show="!submitting">Sign Out</span>
                                <span x-show="submitting" x-cloak>Signing Out...</span>
                            </button>
                            <span x-show="error" x-text="error" role="alert" class="max-w-40 text-xs text-red-700"></span>
                        </div>
                    @else
                        <a
                            href="{{ Route::has('login') ? route('login') : url('/login') }}"
                            class="rounded-xl px-4 py-2.5 text-sm font-medium tracking-wide transition-colors duration-200 {{ request()->routeIs('login') ? 'text-[#B28C67]' : 'text-[#2D2A26]/85 hover:text-[#2D2A26]' }}"
                        >
                            Login
                        </a>

                        <a
                            href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="inline-flex items-center justify-center rounded-xl border px-5 py-2.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_6px_18px_rgba(45,42,38,0.10)] transition-all duration-200 {{ request()->routeIs('register') ? 'border-[#B28C67] bg-[#B28C67]' : 'border-[#2D2A26] bg-[#2D2A26] hover:border-[#B28C67] hover:bg-[#B28C67]' }}"
                        >
                            Register
                        </a>
                    @endauth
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
                        <span class="sr-only">Toggle navigation menu</span>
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
            <nav aria-label="Mobile Navigation" class="flex flex-col space-y-3">
                <a
                    href="{{ route('home') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('home') || request()->is('/') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                >
                    Home
                </a>
                <a
                    href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('services.*') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                >
                    Services
                </a>
                <a
                    href="{{ Route::has('projects.index') ? route('projects.index') : url('/#projects') }}"
                    @click="mobileMenuOpen = false"
                    class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('projects.*') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                >
                    Projects
                </a>
                @if(Route::has('companies.index'))
                    <a
                        href="{{ route('companies.index') }}"
                        @click="mobileMenuOpen = false"
                        class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('companies.*') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                    >
                        Companies
                    </a>
                @endif
                @if(Route::has('engineers.index'))
                    <a
                        href="{{ route('engineers.index') }}"
                        @click="mobileMenuOpen = false"
                        class="rounded-xl px-3.5 py-2.5 text-sm font-medium {{ request()->routeIs('engineers.*') ? 'bg-[#E9E1D6]/70 text-[#B28C67]' : 'text-[#2D2A26] hover:bg-[#E9E1D6]/40' }}"
                    >
                        Engineers
                    </a>
                @endif

                <div class="my-2 border-t border-[#D8CEC0]/70 pt-4 flex flex-col sm:flex-row gap-3">
                    @auth
                        <div x-data="archoraLogoutForm()" class="flex w-full flex-col gap-2">
                        @if(Route::has('dashboard'))
                            <a
                                href="{{ route('dashboard') }}"
                                class="w-full rounded-xl bg-[#2D2A26] px-4 py-2.5 text-center text-sm font-medium text-[#F8F6F2] transition hover:bg-[#B28C67]"
                            >
                                Studio Workspace
                            </a>
                        @endif
                            <button
                                type="button"
                                @click="submitLogout"
                                :disabled="submitting"
                                class="w-full rounded-xl border border-[#D8CEC0] px-4 py-2.5 text-sm font-medium text-[#2D2A26] transition hover:border-[#B28C67] disabled:opacity-60"
                            >
                                <span x-show="!submitting">Sign Out</span>
                                <span x-show="submitting" x-cloak>Signing Out...</span>
                            </button>
                            <p x-show="error" x-text="error" role="alert" class="text-xs text-red-700"></p>
                        </div>
                    @else
                        <a
                            href="{{ Route::has('login') ? route('login') : url('/login') }}"
                            class="w-full rounded-xl border border-[#D8CEC0] bg-[#E9E1D6]/50 px-4 py-2.5 text-center text-sm font-medium text-[#2D2A26] transition hover:border-[#B28C67]"
                        >
                            Login
                        </a>
                        <a
                            href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="w-full rounded-xl px-4 py-2.5 text-center text-sm font-medium text-[#F8F6F2] transition {{ request()->routeIs('register') ? 'bg-[#B28C67]' : 'bg-[#2D2A26] hover:bg-[#B28C67]' }}"
                        >
                            Register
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

    {{-- Architectural Footer --}}
    <footer class="border-t border-[#D8CEC0] bg-[#E9E1D6]/55 text-[#2D2A26]">
        <div class="mx-auto max-w-[1440px] px-6 py-16 sm:px-10 lg:px-14">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-12">

                {{-- Brand Manifesto Column --}}
                <div class="lg:col-span-5 space-y-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <x-logo />
                        <span class="font-serif-editorial text-lg font-semibold tracking-[0.18em] text-[#2D2A26]">
                            ARCHORA
                        </span>
                    </a>

                    <p class="max-w-md text-sm leading-relaxed text-[#2D2A26]/75">
                        An architectural consultancy and AI-powered renovation platform uniting spatial visualization, material curation, cost estimation, vetted contracting studios, and licensed structural engineers.
                    </p>

                    <div class="flex items-center gap-2.5 pt-1 text-xs font-medium tracking-wider uppercase text-[#B28C67]">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#B28C67]"></span>
                        <span>Unified Architectural Intelligence</span>
                    </div>
                </div>

                {{-- Platform Navigation --}}
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                        Platform
                    </h3>
                    <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                        <li>
                            <a href="{{ route('home') }}" class="transition-colors hover:text-[#B28C67]">
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ Route::has('services.index') ? route('services.index') : url('/#services') }}" class="transition-colors hover:text-[#B28C67]">
                                Services
                            </a>
                        </li>
                        @if(Route::has('companies.index'))
                            <li>
                                <a href="{{ route('companies.index') }}" class="transition-colors hover:text-[#B28C67]">
                                    Companies
                                </a>
                            </li>
                        @endif
                        @if(Route::has('engineers.index'))
                            <li>
                                <a href="{{ route('engineers.index') }}" class="transition-colors hover:text-[#B28C67]">
                                    Engineers
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                {{-- Architectural Capabilities --}}
                <div class="lg:col-span-3 space-y-4">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                        Consultancy Suite
                    </h3>
                    <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                        <li>AI Spatial &amp; Interior Visualization</li>
                        <li>Parametric Renovation Costing</li>
                        <li>Verified Contractor Tenders</li>
                        <li>Licensed Engineer Advisory</li>
                    </ul>
                </div>

                {{-- Account Portal --}}
                @if(Route::has('login') || Route::has('register'))
                    <div class="lg:col-span-2 space-y-4">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-[#2D2A26]/60">
                            Client &amp; Partner Access
                        </h3>
                        <ul class="space-y-2.5 text-sm text-[#2D2A26]/80">
                            @if(Route::has('login'))
                                <li>
                                    <a href="{{ route('login') }}" class="transition-colors hover:text-[#B28C67]">
                                        Sign In to Portal
                                    </a>
                                </li>
                            @endif
                            @if(Route::has('register'))
                                <li>
                                    <a href="{{ route('register') }}" class="transition-colors hover:text-[#B28C67]">
                                        Create Residence Brief
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('register', ['role' => 'company']) }}" class="transition-colors hover:text-[#B28C67]">
                                        Partner Accreditation
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Bottom Bar --}}
            <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-[#D8CEC0] pt-8 text-xs text-[#2D2A26]/65 sm:flex-row">
                <p>
                    &copy; {{ date('Y') }} ARCHORA Architectural Platform. All rights reserved.
                </p>
                <div class="flex items-center gap-6">
                    @if(Route::has('privacy'))
                        <a href="{{ route('privacy') }}" class="transition-colors hover:text-[#2D2A26]">Privacy Policy</a>
                    @endif
                    @if(Route::has('terms'))
                        <a href="{{ route('terms') }}" class="transition-colors hover:text-[#2D2A26]">Terms of Engagement</a>
                    @endif
                    <span class="text-[#B28C67]">12-Column Grid · Design System v1</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        function archoraLogoutForm() {
            return {
                submitting: false,
                error: '',

                async submitLogout() {
                    if (this.submitting) {
                        return;
                    }

                    this.submitting = true;
                    this.error = '';

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        if (!csrfToken) {
                            throw new Error('The CSRF token is unavailable.');
                        }

                        const response = await fetch(@json(route('logout')), {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            credentials: 'same-origin',
                        });
                        const data = await response.json();

                        if (!response.ok) {
                            throw new Error(data.message || 'Sign out could not be completed.');
                        }

                        window.location.assign(@json(route('home')));
                    } catch (error) {
                        this.error = error.message || 'Sign out could not be completed. Check your connection and try again.';
                    } finally {
                        this.submitting = false;
                    }
                },
            };
        }
    </script>
</body>
</html>
