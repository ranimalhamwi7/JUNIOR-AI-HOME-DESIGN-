@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Engineer';
    $userRole = $user?->role ?? 'engineer';
    $userId = $user?->user_id ?? 0;
    $userPhotoUrl = !empty($user?->profile_photo_path)
        ? asset('storage/' . ltrim($user->profile_photo_path, '/')) .
            '?v=' .
            (optional($user->updated_at)->timestamp ?? time())
        : '';
    $userInitials =
        collect(explode(' ', trim($userName)))
            ->filter()
            ->take(2)
            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?:
        'E';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title data-i18n="ech.pageTitle">Messages — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/engineer/dashboard.css', 'resources/css/engineer/chat.css', 'resources/js/engineer/chat.js'])
</head>

<body class="eng-body">
    <div class="eng-shell" id="engineerChatApp" data-current-user-id="{{ $userId }}"
        data-conversations-endpoint="{{ url('/api/conversations') }}"
        data-unread-endpoint="{{ url('/api/messages/unread-count') }}"
        data-read-endpoint-template="{{ url('/api/messages/__ID__/read') }}" data-logout-endpoint="{{ url('/logout') }}"
        data-login-url="{{ url('/login') }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">

        <div class="eng-backdrop" id="engSidebarBackdrop" hidden></div>

        <aside class="eng-sidebar" id="engSidebar" aria-label="Engineer workspace navigation"
            data-i18n-aria-label="nav.ariaLabel">
            <div>
                <div class="eng-brand">
                    <span class="eng-brand-mark" aria-hidden="true">
                        <x-logo class="eng-brand-logo" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="eng-brand-title" data-i18n="brand.name">ARCHORA</div>
                        <div class="eng-brand-sub" data-i18n="brand.subtitle">Engineer workspace</div>
                    </div>
                </div>

                <nav class="eng-nav">
                    <a href="{{ route('engineer.dashboard') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <rect x="3" y="3" width="6" height="6" rx="1.5"></rect>
                                <rect x="11" y="3" width="6" height="4" rx="1.5"></rect>
                                <rect x="11" y="9" width="6" height="8" rx="1.5"></rect>
                                <rect x="3" y="11" width="6" height="6" rx="1.5"></rect>
                            </svg>
                            <span data-i18n="nav.dashboard">Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.profile') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <circle cx="10" cy="6.5" r="3"></circle>
                                <path d="M4 16.5c0-2.8 2.7-4.5 6-4.5s6 1.7 6 4.5" stroke-linecap="round"></path>
                            </svg>
                            <span data-i18n="nav.profile">My Profile</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <rect x="3" y="4" width="14" height="12" rx="2"></rect>
                                <path d="M6.5 13l2.5-2.5 2 2 2.5-3 2 3.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span data-i18n="nav.portfolio">Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio.manage') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <path d="M4 14.5V16h1.5L14.8 6.7l-1.5-1.5L4 14.5z" stroke-linejoin="round"></path>
                                <path d="M11.8 6.7l1.5 1.5" stroke-linecap="round"></path>
                            </svg>
                            <span data-i18n="nav.managePortfolio">Manage Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.chat') }}" class="eng-nav-item is-active" aria-current="page">
                        <span class="eng-nav-main">
                            <svg class="eng-nav-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                                stroke-width="1.6" aria-hidden="true">
                                <path
                                    d="M4.5 5.5h11a1.5 1.5 0 0 1 1.5 1.5v6a1.5 1.5 0 0 1-1.5 1.5H8.5L5 17.5v-3H4.5A1.5 1.5 0 0 1 3 13V7a1.5 1.5 0 0 1 1.5-1.5z"
                                    stroke-linejoin="round"></path>
                            </svg>
                            <span data-i18n="nav.messages">Messages</span>
                        </span>
                        <span class="ech-nav-badge" id="echNavUnreadBadge" hidden>0</span>
                    </a>
                </nav>
            </div>

            <div class="eng-sidebar-footer">
                <div class="eng-user-card">
                    <div class="eng-avatar" id="echSidebarAvatar" data-initials="{{ $userInitials }}">
                        @if ($userPhotoUrl)
                            <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}" onerror="this.remove();">
                        @else
                            <span>{{ $userInitials }}</span>
                        @endif
                    </div>
                    <div class="eng-user-meta">
                        <div class="eng-user-name" id="echSidebarName">{{ $userName }}</div>
                        <div class="eng-user-spec" id="echSidebarSpec" data-i18n="role.engineer">
                            {{ ucfirst($userRole) }}</div>
                    </div>
                </div>

                <button type="button" class="eng-signout-btn" id="echSignOutBtn" data-i18n="controls.signOut">Sign
                    Out</button>
            </div>
        </aside>

        <div class="eng-main-col">
            <header class="eng-topbar">
                <div class="eng-topbar-left">
                    <button type="button" class="eng-menu-btn" id="engMenuBtn" aria-label="Toggle navigation"
                        data-i18n-aria-label="controls.menuToggle">☰</button>
                    <div>
                        <div class="eng-breadcrumb" data-i18n="ech.breadcrumb">Workspace / Messages</div>
                        <h1 class="eng-page-title" data-i18n="ech.title">Messages</h1>
                        <p class="eng-page-sub" data-i18n="ech.subtitle">Respond to client consultation inquiries in
                            real time.</p>
                    </div>
                </div>
                <div class="ech-topbar-status">
                    <div class="eng-lang-bar" role="group" aria-label="Language switcher"
                        data-i18n-aria-label="lang.ariaLabel">
                        <button type="button" class="eng-lang-btn" data-eng-lang="en" lang="en">EN</button>
                        <button type="button" class="eng-lang-btn" data-eng-lang="ar" lang="ar">AR</button>
                    </div>
                    <span class="ech-conn-pill is-disconnected" id="echConnStatus" role="status" aria-live="polite"
                        data-i18n="ech.disconnected">Disconnected</span>
                </div>
            </header>

            <main class="eng-content ech-content">
                <div class="ech-feedback" id="echFeedback" role="status" aria-live="polite" hidden></div>

                <section class="ech-layout" aria-label="Engineer messaging workspace"
                    data-i18n-aria-label="ech.workspaceAria">
                    <aside class="ech-panel ech-conversations" id="echConversationsPanel">
                        <div class="ech-panel-head">
                            <h2 class="ech-panel-title" data-i18n="ech.conversationsTitle">Conversations</h2>
                            <input type="search" class="ech-search" id="echSearchInput"
                                placeholder="Search client conversations..." aria-label="Search conversations"
                                data-i18n-placeholder="ech.searchPlaceholder" data-i18n-aria-label="ech.searchAria">
                        </div>

                        <div class="ech-state" id="echConvLoading" data-i18n="ech.loadingConversations">Loading
                            conversations...</div>
                        <div class="ech-state is-error" id="echConvError" hidden>
                            <span id="echConvErrorText" data-i18n="ech.loadConversationsError">Unable to load
                                conversations.</span>
                            <button type="button" class="eng-btn eng-btn--outline" id="echConvRetryBtn"
                                data-i18n="common.retry">Retry</button>
                        </div>
                        <div class="ech-state" id="echConvEmpty" hidden data-i18n="ech.emptyConversations">
                            No client conversations yet. Clients initiate consultations from your profile.
                        </div>

                        <ul class="ech-conv-list" id="echConvList" role="listbox" aria-label="Conversation list"
                            data-i18n-aria-label="ech.convListAria">
                        </ul>
                    </aside>

                    <section class="ech-panel ech-thread" id="echThreadPanel" aria-label="Conversation messages"
                        data-i18n-aria-label="ech.threadAria">
                        <div class="ech-thread-empty" id="echThreadEmpty">
                            <h2 class="ech-panel-title" data-i18n="ech.selectConvTitle">Select a conversation</h2>
                            <p data-i18n="ech.selectConvSub">Choose a client thread from the list to review messages
                                and reply.</p>
                        </div>

                        <div class="ech-thread-active" id="echThreadActive" hidden>
                            <div class="ech-thread-head">
                                <button type="button" class="eng-btn eng-btn--outline ech-back-btn" id="echBackBtn"
                                    data-i18n="ech.backToConversations">
                                    Back to Conversations
                                </button>
                                <div class="ech-peer">
                                    <div class="ech-peer-avatar" id="echPeerAvatar"></div>
                                    <div>
                                        <div class="ech-peer-name" id="echPeerName" data-i18n="ech.defaultClient">
                                            Client</div>
                                        <div class="ech-peer-sub" id="echPeerMeta"
                                            data-i18n="ech.defaultConsultation">Client consultation</div>
                                    </div>
                                </div>
                            </div>

                            <div class="ech-state is-error" id="echThreadError" hidden>
                                <span id="echThreadErrorText" data-i18n="ech.loadMessagesError">Unable to load
                                    messages.</span>
                                <button type="button" class="eng-btn eng-btn--outline" id="echThreadRetryBtn"
                                    data-i18n="common.retry">Retry</button>
                            </div>

                            <div class="ech-messages" id="echMessagesList" role="log" aria-live="polite"></div>

                            <form class="ech-composer" id="echComposerForm" novalidate>
                                <label for="echReplyInput" class="ech-sr-only" data-i18n="ech.replyLabel">Reply
                                    message</label>
                                <textarea id="echReplyInput" rows="2" maxlength="4000" placeholder="Write your reply to the client..."
                                    data-i18n-placeholder="ech.replyPlaceholder"></textarea>
                                <button type="submit" class="eng-btn eng-btn--primary" id="echSendBtn"
                                    data-i18n="ech.send">Send</button>
                            </form>
                        </div>
                    </section>
                </section>
            </main>
        </div>
    </div>
</body>

</html>

