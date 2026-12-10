<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ARCHORA — AI Consultant</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    @vite(['resources/css/client/ai-chat-demo.blade.css', 'resources/js/client/ai-chat-demo.blade.js'])
</head>

<body>

    <div class="app" id="chatApp">

        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

        <aside class="sidebar" id="conversationsSidebar" aria-label="Conversation History">

            <div class="brand-header">
                <div class="brand-monogram" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.4">
                        <path d="M3 21H21" />
                        <path d="M5 21V9L12 3L19 9V21" />
                        <path d="M9 21V13H15V21" />
                    </svg>
                </div>
                <div class="brand-text">
                    <div class="logo">ARCHORA</div>
                    <div class="logo-sub">AI Consultant</div>
                </div>
            </div>

            <button type="button" class="new-chat" onclick="newChat()">
                <span class="new-chat-plus" aria-hidden="true">+</span>
                <span>New Chat</span>
            </button>

            <div class="sidebar-title">Recent Consultations</div>

            <div class="conversations-list" id="conversationsList"></div>

        </aside>

        <main class="main">

            <header class="header">

                <div class="header-left">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn"
                        aria-controls="conversationsSidebar" aria-expanded="true"
                        aria-label="Toggle conversations panel" onclick="toggleSidebar()">
                        <span class="sidebar-toggle-icon" aria-hidden="true">☰</span>
                        <span class="sidebar-toggle-label">Conversations</span>
                    </button>

                </div>

                <div class="header-actions">
                    <a href="/create-project" class="back-to-project-btn">
                        <span aria-hidden="true">←</span>
                        <span class="back-btn-text">Back to Create Project</span>
                    </a>
                </div>

            </header>

            <section class="messages" id="messages" aria-live="polite">

                <div class="welcome" id="welcome">

                    <div class="welcome-icon" aria-hidden="true">✦</div>

                    <div class="welcome-eyebrow">ARCHORA PRIVATE CONSULTATION</div>

                    <h1>Architectural &amp; Interior Advisory</h1>

                    <div class="welcome-rule" aria-hidden="true"></div>

                    <p>
                        A private architectural consultation workspace designed to support project planning,
                        renovation strategy, design direction and informed decision-making.
                    </p>

                </div>

            </section>

            <div class="input-area">

                <div class="input-wrapper">
                    <div class="input-box">

                        <label for="messageInput" class="sr-only">Describe your architectural or renovation
                            inquiry</label>
                        <textarea id="messageInput" rows="1"
                            placeholder="Share your project scope, renovation strategy, spatial layout, or finishing preferences..."></textarea>

                        <button type="button" class="send-btn" aria-label="Send message" onclick="sendMessage()">
                            ↑
                        </button>

                    </div>
                </div>

            </div>

        </main>

    </div>

</body>

</html>
