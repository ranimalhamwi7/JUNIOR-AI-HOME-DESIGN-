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
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Messages — ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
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

        <aside class="eng-sidebar" id="engSidebar" aria-label="Engineer workspace navigation">
            <div>
                <div class="eng-brand">
                    <span class="eng-brand-mark" aria-hidden="true">
                        <x-logo class="eng-brand-logo" aria-hidden="true" />
                    </span>
                    <div>
                        <div class="eng-brand-title">ARCHORA</div>
                        <div class="eng-brand-sub">Engineer workspace</div>
                    </div>
                </div>

                <nav class="eng-nav">
                    <a href="{{ route('engineer.dashboard') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.profile') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>My Profile</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.portfolio.manage') }}" class="eng-nav-item">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Manage Portfolio</span>
                        </span>
                    </a>
                    <a href="{{ route('engineer.chat') }}" class="eng-nav-item is-active" aria-current="page">
                        <span class="eng-nav-main">
                            <span class="eng-nav-dot" aria-hidden="true"></span>
                            <span>Messages</span>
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
                        <div class="eng-user-spec" id="echSidebarSpec">{{ ucfirst($userRole) }}</div>
                    </div>
                </div>

                <button type="button" class="eng-signout-btn" id="echSignOutBtn">Sign Out</button>
            </div>
        </aside>

        <div class="eng-main-col">
            <header class="eng-topbar">
                <div class="eng-topbar-left">
                    <button type="button" class="eng-menu-btn" id="engMenuBtn"
                        aria-label="Toggle navigation">☰</button>
                    <div>
                        <div class="eng-breadcrumb">Workspace / Messages</div>
                        <h1 class="eng-page-title">Messages</h1>
                        <p class="eng-page-sub">Respond to client consultation inquiries in real time.</p>
                    </div>
                </div>
                <div class="ech-topbar-status">
                    <span class="ech-conn-pill is-disconnected" id="echConnStatus" role="status"
                        aria-live="polite">Disconnected</span>
                </div>
            </header>

            <main class="eng-content ech-content">
                <div class="ech-feedback" id="echFeedback" role="status" aria-live="polite" hidden></div>

                <section class="ech-layout" aria-label="Engineer messaging workspace">
                    <aside class="ech-panel ech-conversations" id="echConversationsPanel">
                        <div class="ech-panel-head">
                            <h2 class="ech-panel-title">Conversations</h2>
                            <input type="search" class="ech-search" id="echSearchInput"
                                placeholder="Search client conversations..." aria-label="Search conversations">
                        </div>

                        <div class="ech-state" id="echConvLoading">Loading conversations...</div>
                        <div class="ech-state is-error" id="echConvError" hidden>
                            <span id="echConvErrorText">Unable to load conversations.</span>
                            <button type="button" class="eng-btn eng-btn--outline"
                                id="echConvRetryBtn">Retry</button>
                        </div>
                        <div class="ech-state" id="echConvEmpty" hidden>
                            No client conversations yet. Clients initiate consultations from your profile.
                        </div>

                        <ul class="ech-conv-list" id="echConvList" role="listbox" aria-label="Conversation list">
                        </ul>
                    </aside>

                    <section class="ech-panel ech-thread" id="echThreadPanel" aria-label="Conversation messages">
                        <div class="ech-thread-empty" id="echThreadEmpty">
                            <h2 class="ech-panel-title">Select a conversation</h2>
                            <p>Choose a client thread from the list to review messages and reply.</p>
                        </div>

                        <div class="ech-thread-active" id="echThreadActive" hidden>
                            <div class="ech-thread-head">
                                <button type="button" class="eng-btn eng-btn--outline ech-back-btn" id="echBackBtn">
                                    Back to Conversations
                                </button>
                                <div class="ech-peer">
                                    <div class="ech-peer-avatar" id="echPeerAvatar"></div>
                                    <div>
                                        <div class="ech-peer-name" id="echPeerName">Client</div>
                                        <div class="ech-peer-sub" id="echPeerMeta">Client consultation</div>
                                    </div>
                                </div>
                            </div>

                            <div class="ech-state is-error" id="echThreadError" hidden>
                                <span id="echThreadErrorText">Unable to load messages.</span>
                                <button type="button" class="eng-btn eng-btn--outline"
                                    id="echThreadRetryBtn">Retry</button>
                            </div>

                            <div class="ech-messages" id="echMessagesList" role="log" aria-live="polite"></div>

                            <form class="ech-composer" id="echComposerForm" novalidate>
                                <label for="echReplyInput" class="ech-sr-only">Reply message</label>
                                <textarea id="echReplyInput" rows="2" maxlength="4000" placeholder="Write your reply to the client..."></textarea>
                                <button type="submit" class="eng-btn eng-btn--primary" id="echSendBtn">Send</button>
                            </form>
                        </div>
                    </section>
                </section>
            </main>
        </div>
    </div>
</body>

</html>
