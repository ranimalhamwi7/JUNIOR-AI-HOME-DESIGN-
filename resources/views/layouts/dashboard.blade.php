<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ str_starts_with(app()->getLocale(), 'ar') ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Client Workspace — ARCHORA' }}</title>
    <meta name="description"
        content="{{ $description ?? 'ARCHORA workspace dashboard for managing properties, design projects, proposals, and messages.' }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">

    <script>
        (() => {
            const savedTheme = localStorage.getItem('archora_theme');
            document.documentElement.setAttribute('data-theme', savedTheme === 'dark' ? 'dark' : 'light');
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')

    <style>
        [x-cloak] {
            display: none !important;
        }

        .font-serif-editorial {
            font-family: 'Playfair Display', 'Inter', Georgia, serif;
        }

        .dashboard-shell a:focus-visible,
        .dashboard-shell button:focus-visible {
            outline: 2px solid #B28C67;
            outline-offset: 2px;
        }

        html[data-theme="dark"] body {
            background-color: #15120F;
            color: #F5EFE8;
        }

        html[data-theme="dark"] .dashboard-shell aside {
            background-color: #1F1B17;
            border-color: #362E26;
        }

        html[data-theme="dark"] .dashboard-shell aside>div:first-child>div:first-child,
        html[data-theme="dark"] .dashboard-shell aside>div:last-child {
            background-color: #1A1612;
            border-color: #362E26;
        }

        html[data-theme="dark"] .dashboard-shell aside a,
        html[data-theme="dark"] .dashboard-shell aside button:not([@click*="logout"]) {
            color: #E6CEB4;
        }

        html[data-theme="dark"] .dashboard-shell aside a[aria-current="page"] {
            background-color: #352B22;
            color: #F5EFE8;
        }

        html[data-theme="dark"] .dashboard-shell aside a:hover:not([aria-current="page"]),
        html[data-theme="dark"] .dashboard-shell aside button:hover {
            background-color: #2A231C;
        }

        html[data-theme="dark"] .dashboard-shell aside>div:last-child button {
            background-color: #27221D;
            border-color: #4E4135;
            color: #F5EFE8;
        }

        html[data-theme="dark"] .dashboard-shell aside>div:last-child button:hover {
            background-color: #2D1817;
            border-color: #6A3532;
            color: #F2A8A3;
        }

        html[data-theme="dark"] .dashboard-shell header {
            background-color: rgba(31, 27, 23, 0.92);
            border-color: #362E26;
        }

        html[data-theme="dark"] .dashboard-shell header h1,
        html[data-theme="dark"] .dashboard-shell aside p.font-semibold,
        html[data-theme="dark"] .dashboard-shell aside span.font-bold {
            color: #F5EFE8;
        }

        html[data-theme="dark"] .dashboard-shell header p,
        html[data-theme="dark"] .dashboard-shell aside p.text-xs,
        html[data-theme="dark"] .dashboard-shell aside span.capitalize {
            color: #A69684;
        }

        html[data-theme="dark"] .dashboard-shell header a[href$="/"] {
            background-color: #27221D;
            border-color: #4E4135;
            color: #E6CEB4;
            box-shadow: none;
        }

        html[data-theme="dark"] .dashboard-shell header a[href$="/"]:hover {
            background-color: #352B22;
        }

        html[data-theme="dark"] .client-dashboard [class*="bg-white"],
        html[data-theme="dark"] .client-dashboard [class*="bg-[#F8F6F2]"] {
            background-color: #1F1B17 !important;
            border-color: #362E26 !important;
        }

        html[data-theme="dark"] .client-dashboard [class*="bg-[#FAF8F5]"] {
            background-color: #27221D !important;
            border-color: #362E26 !important;
        }

        html[data-theme="dark"] .client-dashboard [class*="text-[#2D2A26]"],
        html[data-theme="dark"] .client-dashboard [class*="text-[#4A443E]"],
        html[data-theme="dark"] .client-dashboard [class*="text-[#5C554E]"],
        html[data-theme="dark"] .client-dashboard [class*="text-[#6E675F]"] {
            color: #F5EFE8 !important;
        }

        html[data-theme="dark"] .client-dashboard [class*="text-[#7A736B]"],
        html[data-theme="dark"] .client-dashboard [class*="text-[#8A8279]"] {
            color: #A69684 !important;
        }

        html[data-theme="dark"] .client-dashboard [class*="border-[#E9E1D6]"],
        html[data-theme="dark"] .client-dashboard [class*="border-[#E7E1D8]"],
        html[data-theme="dark"] .client-dashboard [class*="border-[#EFECE6]"],
        html[data-theme="dark"] .client-dashboard [class*="border-[#DDD5C9]"],
        html[data-theme="dark"] .client-dashboard [class*="border-[#D8CEC0]"],
        html[data-theme="dark"] .client-dashboard [class*="divide-[#EFECE6]"] {
            border-color: #362E26 !important;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F8F6F2] text-[#2D2A26] antialiased selection:bg-[#B28C67]/20 selection:text-[#2D2A26]"
    style="font-family: 'Tajawal', 'Inter', sans-serif;">
    @php
        $currentUser = auth()->user();
        $userName = $currentUser->name ?? 'Guest User';
        $userEmail = $currentUser->email ?? '';
        $userRole = $currentUser->role ?? 'client';
        $userPhotoUrl = !empty($currentUser?->profile_photo_path)
            ? asset('storage/' . ltrim($currentUser->profile_photo_path, '/')) .
                '?v=' .
                (optional($currentUser->updated_at)->timestamp ?? time())
            : '';
        $userInitials =
            collect(explode(' ', trim($userName)))
                ->filter()
                ->take(2)
                ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                ->implode('') ?:
            'A';
        $profileUrl = \Illuminate\Support\Facades\Route::has('client.profile')
            ? route('client.profile')
            : url('/client/profile');
    @endphp

    <div x-data="archoraDashboardShell()" @dashboard:section-changed.window="activeSection = $event.detail.section"
        @dashboard:loading.window="refreshing = $event.detail.loading" class="dashboard-shell min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-[#2D2A26]/40 backdrop-blur-[1px] lg:hidden" style="display: none;"></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' :
                '-translate-x-full rtl:translate-x-full lg:translate-x-0 rtl:lg:translate-x-0'"
            class="fixed inset-y-0 start-0 z-40 w-72 shrink-0 bg-white border-e border-[#E7E1D8] flex flex-col justify-between transition-transform duration-200 ease-out lg:static">
            <div>
                {{-- Brand Header --}}
                <div class="h-16 px-6 border-b border-[#E7E1D8] flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        @if (view()->exists('components.logo'))
                            <span
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#F8F6F2] border border-[#E7E1D8]">
                                <x-logo class="w-5 h-5 text-[#B28C67]" />
                            </span>
                        @else
                            <span
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#B28C67] text-white font-semibold text-sm">
                                A
                            </span>
                        @endif
                        <div>
                            <span class="block text-base font-bold tracking-wide text-[#2D2A26]"
                                style="font-family: 'Playfair Display', 'Inter', serif;">
                                ARCHORA
                            </span>
                            <span class="block text-[11px] text-[#7A736B] capitalize">
                                {{ $userRole }} workspace
                            </span>
                        </div>
                    </a>

                    <button type="button" @click="sidebarOpen = false"
                        class="lg:hidden p-1.5 rounded-lg text-[#7A736B] hover:bg-[#F8F6F2] hover:text-[#2D2A26]"
                        aria-label="Close sidebar">
                        <x-dashboard-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                {{-- Navigation Slot (or default client navigation) --}}
                <nav class="p-4 space-y-1.5" aria-label="Dashboard navigation">
                    @isset($navigation)
                        {{ $navigation }}
                    @else
                        @php
                            $navItems = [
                                [
                                    'key' => 'overview',
                                    'label' => 'Overview',
                                    'sub' => 'Summary & stats',
                                    'icon' => 'house',
                                ],
                                [
                                    'key' => 'houses',
                                    'label' => 'My Houses',
                                    'sub' => 'Property profiles',
                                    'icon' => 'house',
                                ],
                                [
                                    'key' => 'projects',
                                    'label' => 'Projects & Costs',
                                    'sub' => 'Budgets, designs & estimates',
                                    'icon' => 'wallet',
                                ],
                                [
                                    'key' => 'proposals',
                                    'label' => 'Proposals & Offers',
                                    'sub' => 'Bids & execution terms',
                                    'icon' => 'send',
                                ],
                                [
                                    'key' => 'messages',
                                    'label' => 'Messages & AI',
                                    'sub' => 'Chats & design assistant',
                                    'icon' => 'message-circle',
                                ],
                                [
                                    'key' => 'notifications',
                                    'label' => 'Notifications',
                                    'sub' => 'Activity updates',
                                    'icon' => 'bell',
                                ],
                            ];
                        @endphp

                        @foreach ($navItems as $item)
                            <button type="button" @click="selectSection('{{ $item['key'] }}')"
                                :aria-pressed="activeSection === '{{ $item['key'] }}'"
                                :class="activeSection === '{{ $item['key'] }}'
                                    ?
                                    'bg-[#F1E5DC] text-[#5B3829]' :
                                    'bg-transparent text-[#5B3829] hover:bg-[#F7F0EA] hover:text-[#3F281D]'"
                                class="group w-full text-start px-3.5 py-2.5 rounded-[15px] border border-transparent transition-colors duration-200 flex items-center justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50">
                                <div class="flex items-center gap-3">
                                    <x-dashboard-icon :name="$item['icon']" ::class="activeSection === '{{ $item['key'] }}' ? 'h-4 w-4' :
                                        'h-4 w-4 group-hover:stroke-[#3F281D]'" />
                                    <div>
                                        <div class="text-sm font-semibold">{{ $item['label'] }}</div>
                                        <div :class="activeSection === '{{ $item['key'] }}' ? 'text-[#7A6558]' : 'text-[#A3978D]'"
                                            class="text-[11px]">{{ $item['sub'] }}</div>
                                    </div>
                                </div>
                                <span :class="activeSection === '{{ $item['key'] }}' ? 'bg-[#95613F]' : 'bg-transparent'"
                                    class="w-2 h-2 rounded-full transition"></span>
                            </button>
                        @endforeach

                        @php $isProfileActive = ($initialSection ?? '') === 'profile' || request()->routeIs('client.profile'); @endphp
                        <a href="{{ $profileUrl }}" @if ($isProfileActive) aria-current="page" @endif
                            class="group w-full text-start px-3.5 py-2.5 rounded-[15px] border border-transparent transition-colors duration-200 flex items-center justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50 {{ $isProfileActive ? 'bg-[#F1E5DC] text-[#5B3829] font-semibold' : 'bg-transparent text-[#5B3829] hover:bg-[#F7F0EA] hover:text-[#3F281D]' }}">
                            <div class="flex items-center gap-3">
                                <x-dashboard-icon name="user"
                                    class="h-4 w-4 {{ $isProfileActive ? '' : 'group-hover:stroke-[#3F281D]' }}" />
                                <div>
                                    <div class="text-sm font-semibold">Profile</div>
                                    <div class="text-[11px] {{ $isProfileActive ? 'text-[#7A6558]' : 'text-[#A3978D]' }}">
                                        Account & preferences
                                    </div>
                                </div>
                            </div>
                            <span
                                class="w-2 h-2 rounded-full transition {{ $isProfileActive ? 'bg-[#95613F]' : 'bg-transparent' }}"></span>
                        </a>
                    @endisset
                </nav>
            </div>

            {{-- Sidebar Footer: User Summary & Logout --}}
            <div class="p-4 border-t border-[#E7E1D8] bg-[#FAF8F5] space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ $profileUrl }}" class="flex items-center gap-3 min-w-0 flex-1 group">
                        @if ($userPhotoUrl)
                            <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}"
                                class="w-10 h-10 rounded-full object-cover border border-[#DDD5C9] shrink-0"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-10 h-10 rounded-full bg-[#B28C67] text-white font-semibold text-sm items-center justify-center shrink-0"
                                style="display: none;">
                                {{ $userInitials }}
                            </div>
                        @else
                            <div
                                class="w-10 h-10 rounded-full bg-[#B28C67] text-white font-semibold text-sm flex items-center justify-center shrink-0">
                                {{ $userInitials }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-[#2D2A26] truncate group-hover:underline">
                                {{ $userName }}</p>
                            <p class="text-xs text-[#7A736B] truncate">{{ $userEmail ?: ucfirst($userRole) }}</p>
                        </div>
                    </a>

                    <a href="{{ $profileUrl }}"
                        class="shrink-0 px-2.5 py-1.5 rounded-lg border border-[#DDD5C9] bg-white text-[11px] font-semibold text-[#5B3829] hover:bg-[#F1E5DC] transition">
                        Edit
                    </a>
                </div>

                <button type="button" @click="logout()" :disabled="loggingOut"
                    class="w-full py-2 px-3 rounded-xl border border-[#DDD5C9] bg-white hover:bg-[#FDF2F0] hover:border-[#E6B8B2] hover:text-[#9E2A2B] text-xs font-semibold text-[#4A443E] transition flex items-center justify-center gap-2 disabled:opacity-60">
                    <x-dashboard-icon name="log-out" class="h-4 w-4" />
                    <span x-text="loggingOut ? 'Signing out...' : 'Sign Out'"></span>
                </button>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Topbar --}}
            <header
                class="h-16 bg-white/90 backdrop-blur border-b border-[#E7E1D8] px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl border border-[#E7E1D8] text-[#4A443E] hover:bg-[#F8F6F2]"
                        aria-label="Open menu">
                        <x-dashboard-icon name="menu" class="h-5 w-5" />
                    </button>

                    <div>
                        <h1 class="text-base sm:text-lg font-semibold text-[#2D2A26] leading-tight"
                            style="font-family: 'Playfair Display', 'Inter', serif;">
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

                    <a href="{{ url('/') }}"
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-2xl border border-[#E9DDD3] bg-[#F7F1EC] px-3 py-1.5 text-xs font-medium text-[#5B3829] shadow-[0_2px_6px_rgba(91,56,41,0.08)] transition-all duration-200 hover:bg-[#EFE5DC] hover:shadow-[0_4px_10px_rgba(91,56,41,0.12)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5B3829]/40">
                        Landing Page
                        <x-dashboard-icon name="external-link" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </header>

            {{-- Feedback Banner (Auth / Session alerts) --}}
            <template x-if="authError">
                <div
                    class="mx-4 sm:mx-6 lg:mx-8 mt-4 px-4 py-3 rounded-xl bg-[#FDF2F0] border border-[#E6B8B2] text-xs sm:text-sm text-[#9E2A2B] flex items-center justify-between">
                    <span x-text="authError"></span>
                    <button type="button" @click="authError = ''"
                        class="font-semibold underline ms-3">Dismiss</button>
                </div>
            </template>

            {{-- Page Body --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
                {{ $slot }}
            </main>
            @include('partials.footer')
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
                        detail: {
                            section
                        }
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
