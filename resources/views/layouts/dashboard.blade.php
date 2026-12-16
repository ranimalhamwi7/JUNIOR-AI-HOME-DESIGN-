<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Client Workspace — ARCHORA' }}</title>
    <meta name="description" content="{{ $description ?? 'ARCHORA workspace dashboard for managing properties, design projects, proposals, and messages.' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')

    <style>
        .dashboard-shell a:focus-visible,
        .dashboard-shell button:focus-visible {
            outline: 2px solid #B28C67;
            outline-offset: 2px;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8F6F2] text-[#2D2A26] antialiased selection:bg-[#B28C67]/20 selection:text-[#2D2A26]" style="font-family: 'Tajawal', 'Inter', sans-serif;">
    @php
        $currentUser = auth()->user();
        $userName = $currentUser->name ?? 'Guest User';
        $userEmail = $currentUser->email ?? '';
        $userRole = $currentUser->role ?? 'client';
        $userInitials = collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'A';
    @endphp

    <div
        x-data="archoraDashboardShell()"
        @dashboard:section-changed.window="activeSection = $event.detail.section"
        @dashboard:loading.window="refreshing = $event.detail.loading"
        class="dashboard-shell min-h-screen flex"
    >
        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-[#2D2A26]/40 backdrop-blur-[1px] lg:hidden"
            style="display: none;"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full rtl:translate-x-full lg:translate-x-0 rtl:lg:translate-x-0'"
            class="fixed inset-y-0 start-0 z-40 w-72 shrink-0 bg-white border-e border-[#E7E1D8] flex flex-col justify-between transition-transform duration-200 ease-out lg:static"
        >
            <div>
                {{-- Brand Header --}}
                <div class="h-16 px-6 border-b border-[#E7E1D8] flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        @if (view()->exists('components.logo'))
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#F8F6F2] border border-[#E7E1D8]">
                                <x-logo class="w-5 h-5 text-[#B28C67]" />
                            </span>
                        @else
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#B28C67] text-white font-semibold text-sm">
                                A
                            </span>
                        @endif
                        <div>
                            <span class="block text-base font-bold tracking-wide text-[#2D2A26]" style="font-family: 'Playfair Display', 'Inter', serif;">
                                ARCHORA
                            </span>
                            <span class="block text-[11px] text-[#7A736B] capitalize">
                                {{ $userRole }} workspace
                            </span>
                        </div>
                    </a>

                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden p-1.5 rounded-lg text-[#7A736B] hover:bg-[#F8F6F2] hover:text-[#2D2A26]"
                        aria-label="Close sidebar"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Navigation Slot (or default client navigation) --}}
                <nav class="p-4 space-y-1.5" aria-label="Dashboard navigation">
                    @isset($navigation)
                        {{ $navigation }}
                    @else
                        @php
                            $navItems = [
                                ['key' => 'overview', 'label' => 'Overview', 'sub' => 'Summary & stats'],
                                ['key' => 'houses', 'label' => 'My Houses', 'sub' => 'Property profiles'],
                                ['key' => 'projects', 'label' => 'Projects & Costs', 'sub' => 'Budgets, designs & estimates'],
                                ['key' => 'proposals', 'label' => 'Proposals & Offers', 'sub' => 'Bids & execution terms'],
                                ['key' => 'messages', 'label' => 'Messages & AI', 'sub' => 'Chats & design assistant'],
                                ['key' => 'notifications', 'label' => 'Notifications', 'sub' => 'Activity updates'],
                            ];
                        @endphp

                        @foreach ($navItems as $item)
                            <button
                                type="button"
                                @click="selectSection('{{ $item['key'] }}')"
                                :class="activeSection === '{{ $item['key'] }}'
                                    ? 'bg-[#B28C67]/12 text-[#2D2A26] border-[#B28C67]/40'
                                    : 'text-[#5C554E] hover:bg-[#F8F6F2] hover:text-[#2D2A26] border-transparent'"
                                class="w-full text-start px-3.5 py-2.5 rounded-xl border transition flex items-center justify-between"
                            >
                                <div>
                                    <div class="text-sm font-semibold">{{ $item['label'] }}</div>
                                    <div class="text-[11px] text-[#8A8279]">{{ $item['sub'] }}</div>
                                </div>
                                <span
                                    :class="activeSection === '{{ $item['key'] }}' ? 'bg-[#B28C67]' : 'bg-transparent'"
                                    class="w-2 h-2 rounded-full transition"
                                ></span>
                            </button>
                        @endforeach
                    @endisset
                </nav>
            </div>

            {{-- Sidebar Footer: User Summary & Logout --}}
            <div class="p-4 border-t border-[#E7E1D8] bg-[#FAF8F5] space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#B28C67] text-white font-semibold text-sm flex items-center justify-center shrink-0">
                        {{ $userInitials }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-[#2D2A26] truncate">{{ $userName }}</p>
                        <p class="text-xs text-[#7A736B] truncate">{{ $userEmail ?: ucfirst($userRole) }}</p>
                    </div>
                </div>

                <button
                    type="button"
                    @click="logout()"
                    :disabled="loggingOut"
                    class="w-full py-2 px-3 rounded-xl border border-[#DDD5C9] bg-white hover:bg-[#FDF2F0] hover:border-[#E6B8B2] hover:text-[#9E2A2B] text-xs font-semibold text-[#4A443E] transition flex items-center justify-center gap-2 disabled:opacity-60"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                    </svg>
                    <span x-text="loggingOut ? 'Signing out...' : 'Sign Out'"></span>
                </button>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Topbar --}}
            <header class="h-16 bg-white/90 backdrop-blur border-b border-[#E7E1D8] px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl border border-[#E7E1D8] text-[#4A443E] hover:bg-[#F8F6F2]"
                        aria-label="Open menu"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-[#2D2A26] leading-tight">
                            {{ $pageHeading ?? 'Client Workspace' }}
                        </h1>
                        @isset($pageSubtitle)
                            <p class="text-xs text-[#7A736B] hidden sm:block">{{ $pageSubtitle }}</p>
                        @endisset
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3">
                    @isset($headerActions)
                        {{ $headerActions }}
                    @endisset

                    <a
                        href="{{ url('/') }}"
                        class="px-3 py-1.5 rounded-xl border border-[#E7E1D8] bg-[#F8F6F2] hover:bg-[#EFECE6] text-xs font-medium text-[#4A443E] transition"
                    >
                        Landing Page
                    </a>
                </div>
            </header>

            {{-- Feedback Banner (Auth / Session alerts) --}}
            <template x-if="authError">
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-4 px-4 py-3 rounded-xl bg-[#FDF2F0] border border-[#E6B8B2] text-xs sm:text-sm text-[#9E2A2B] flex items-center justify-between">
                    <span x-text="authError"></span>
                    <button type="button" @click="authError = ''" class="font-semibold underline ms-3">Dismiss</button>
                </div>
            </template>

            {{-- Page Body --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        function archoraDashboardShell() {
            return {
                sidebarOpen: false,
                activeSection: @json($initialSection ?? 'overview'),
                loggingOut: false,
                refreshing: false,
                authError: '',

                selectSection(section) {
                    this.activeSection = section;
                    this.sidebarOpen = false;
                    window.dispatchEvent(new CustomEvent('dashboard:section-changed', {
                        detail: { section }
                    }));
                },

                getCsrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                },

                async logout() {
                    if (this.loggingOut) return;
                    this.loggingOut = true;
                    this.authError = '';

                    try {
                        const response = await fetch(@json(url('/logout')), {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                        });

                        const data = await response.json().catch(() => ({}));

                        if (!response.ok) {
                            this.authError = data.message || 'Unable to sign out right now. Please try again.';
                            this.loggingOut = false;
                            return;
                        }

                        window.location.href = @json(url('/'));
                    } catch (error) {
                        this.authError = 'Network error while signing out. Please check your connection.';
                        this.loggingOut = false;
                    }
                },
            };
        }
    </script>

    @stack('scripts')
</body>
</html>
