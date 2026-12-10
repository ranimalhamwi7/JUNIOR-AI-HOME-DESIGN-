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

    <div class="app">

        <aside class="sidebar" aria-label="Conversation History">

            <div class="logo">
                ARCHORA <span>AI</span>
            </div>

            <button type="button" class="new-chat" onclick="newChat()">
                + New Chat
            </button>

            <div class="sidebar-title">Recent Conversations</div>

            <div class="conversations-list" id="conversationsList"></div>

            <div class="sidebar-bottom">
                <strong>ARCHORA AI Consultant</strong>
                <br>
                Architectural guidance for home renovation, spatial planning, interior design, and material curation.
            </div>

        </aside>

        <main class="main">

            <header class="header">
                <div class="header-left">
                    <h2>ARCHORA AI Consultant</h2>
                    <div class="status">
                        <span class="status-dot"></span>
                        Ready to advise
                    </div>
                </div>



                <div class="header-actions">
                    <a href="/create-project" class="back-to-project-btn">
                        ← Back to Create Project
                    </a>

                    <div class="header-icon" aria-hidden="true">✦</div>
                </div>

            </header>

            <section class="messages" id="messages" aria-live="polite">

                <div class="welcome" id="welcome">

                    <div class="welcome-icon" aria-hidden="true">✦</div>

                    <h1>Architectural &amp; Interior Consultation</h1>

                    <p>
                        Welcome to ARCHORA AI Consultant. Share your property details, home renovation goals,
                        interior design direction, spatial planning needs, finishing choices, or material selection
                        for tailored architectural guidance.
                    </p>

                </div>

            </section>

            <div class="input-area">

                <div class="input-box">

                    <label for="messageInput" class="sr-only">Describe your architectural or renovation inquiry</label>
                    <textarea id="messageInput" rows="1"
                        placeholder="Describe your home renovation, spatial layout, interior style, finishing, or materials..."></textarea>

                    <button type="button" class="send-btn" aria-label="Send message" onclick="sendMessage()">
                        ↑
                    </button>

                </div>

                <div class="input-note">
                    ARCHORA AI Consultant provides architectural guidance. Always review technical and material
                    decisions before execution.
                </div>

            </div>

        </main>

    </div>

</body>

</html>
