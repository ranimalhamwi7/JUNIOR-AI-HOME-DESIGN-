@php
    $user = auth()->user();
    $userName = $user?->name ?? 'Client';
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
        'C';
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

    @vite(['resources/css/app.css', 'resources/css/client/messages.css', 'resources/js/client/messages.js'])
</head>

<body class="cm-body">
    <div class="cm-shell" id="clientMessagesApp" data-current-user-id="{{ $userId }}"
        data-conversations-endpoint="{{ url('/api/conversations') }}"
        data-unread-endpoint="{{ url('/api/messages/unread-count') }}"
        data-read-endpoint-template="{{ url('/api/messages/__ID__/read') }}" data-logout-endpoint="{{ url('/logout') }}"
        data-login-url="{{ url('/login') }}" data-storage-base="{{ rtrim(asset('storage'), '/') }}">

        <div class="cm-backdrop" id="cmSidebarBackdrop" hidden></div>

        <aside class="cm-sidebar" id="cmSidebar" aria-label="Client navigation">
            <div>
                <div class="cm-brand">
                    <x-logo class="cm-brand-logo" aria-hidden="true" />
                    <div>
                        <div class="cm-brand-title">ARCHORA</div>
                        <div class="cm-brand-sub">Client workspace</div>
                    </div>
                </div>

                <nav class="cm-nav">
                    <a href="{{ route('client.dashboard') }}" class="cm-nav-item">Dashboard</a>
                    <a href="{{ route('client.projects.index') }}" class="cm-nav-item">My Projects</a>
                    <a href="{{ route('client.proposals') }}" class="cm-nav-item">Offers</a>
                    <a href="{{ route('client.engineers') }}" class="cm-nav-item">Engineers</a>
                    <a href="{{ route('client.messages') }}" class="cm-nav-item is-active" aria-current="page">
                        <span>Messages</span>
                        <span class="cm-nav-badge" id="cmNavUnreadBadge" hidden>0</span>
                    </a>
                    <a href="{{ route('client.profile') }}" class="cm-nav-item">Profile</a>
                </nav>
            </div>

            <div class="cm-sidebar-footer">
                <div class="cm-user">
                    <div class="cm-avatar" id="cmSidebarAvatar">
                        @if ($userPhotoUrl)
                            <img src="{{ $userPhotoUrl }}" alt="{{ $userName }}" onerror="this.remove();">
                        @else
                            <span>{{ $userInitials }}</span>
                        @endif
                    </div>
                    <div class="cm-user-name">{{ $userName }}</div>
                </div>
                <button type="button" class="cm-signout-btn" id="cmSignOutBtn">Sign Out</button>
            </div>
        </aside>

        <div class="cm-main">
            <header class="cm-topbar">
                <div class="cm-topbar-left">
                    <button type="button" class="cm-menu-btn" id="cmMenuBtn" aria-label="Toggle navigation">☰</button>
                    <div>
                        <div class="cm-breadcrumb">Workspace / Messages</div>
                        <h1 class="cm-title">Messages</h1>
                    </div>
                </div>
                <span class="cm-conn-pill is-offline" id="cmConnStatus" role="status" aria-live="polite">Offline</span>
            </header>

            <main class="cm-content">
                <div class="cm-feedback" id="cmFeedback" role="status" aria-live="polite" hidden></div>

                <section class="cm-layout" aria-label="Client messaging workspace">
                    <aside class="cm-panel cm-conv-panel">
                        <div class="cm-panel-head">
                            <h2 class="cm-panel-title">Conversations</h2>
                            <input type="search" class="cm-search" id="cmSearchInput" placeholder="Search engineers..."
                                aria-label="Search conversations">
                        </div>

                        <div class="cm-state" id="cmConvLoading">Loading conversations...</div>
                        <div class="cm-state is-error" id="cmConvError" hidden>
                            <span id="cmConvErrorText">Unable to load conversations.</span>
                            <button type="button" class="cm-btn cm-btn--outline" id="cmConvRetryBtn">Retry</button>
                        </div>

                        <div class="cm-empty" id="cmConvEmpty" hidden>
                            <h3 class="cm-empty-title">No conversations yet.</h3>
                            <p class="cm-empty-copy">Explore engineers and start a professional consultation whenever
                                you need guidance.</p>
                            <a href="{{ route('client.engineers') }}" class="cm-btn cm-btn--primary">Browse
                                Engineers</a>
                        </div>

                        <ul class="cm-conv-list" id="cmConvList" role="listbox" aria-label="Conversations"></ul>
                    </aside>

                    <section class="cm-panel cm-thread-panel" aria-label="Conversation thread">
                        <div class="cm-thread-empty" id="cmThreadEmpty">
                            <h2 class="cm-panel-title">Select a conversation</h2>
                            <p>Choose an engineer thread from the list to view messages.</p>
                        </div>

                        <div class="cm-thread-active" id="cmThreadActive" hidden>
                            <div class="cm-thread-head">
                                <button type="button" class="cm-btn cm-btn--outline cm-back-btn" id="cmBackBtn">
                                    Back to Conversations
                                </button>
                                <div class="cm-peer">
                                    <div class="cm-peer-avatar" id="cmPeerAvatar"></div>
                                    <div>
                                        <div class="cm-peer-name" id="cmPeerName">Engineer</div>
                                        <div class="cm-peer-sub" id="cmPeerMeta">Architectural consultation</div>
                                    </div>
                                </div>
                            </div>

                            <div class="cm-state is-error" id="cmThreadError" hidden>
                                <span id="cmThreadErrorText">Unable to load messages.</span>
                                <button type="button" class="cm-btn cm-btn--outline"
                                    id="cmThreadRetryBtn">Retry</button>
                            </div>

                            <div class="cm-messages" id="cmMessagesList" role="log" aria-live="polite"></div>

                            <form class="cm-composer" id="cmComposerForm" novalidate>
                                <label for="cmReplyInput" class="cm-sr-only">Message</label>
                                <textarea id="cmReplyInput" rows="2" maxlength="4000" placeholder="Write a message to your engineer..."></textarea>
                                <button type="submit" class="cm-btn cm-btn--primary" id="cmSendBtn">Send</button>
                            </form>
                        </div>
                    </section>
                </section>
            </main>
        </div>
    </div>
</body>

</html>
