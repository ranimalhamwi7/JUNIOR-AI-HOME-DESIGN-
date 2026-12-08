<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme="light">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>ARCHORA — Create Project | Architectural Consultation</title>

    <!-- Google Fonts: Playfair Display, Inter & IBM Plex Sans Arabic for clean RTL -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600&family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet" />

    <!-- Per-Page CSS & JS via Vite -->
    @vite(['resources/css/client/create-project.css', 'resources/js/client/create-project.js'])
</head>

<body class="archora-body">

    <!-- Top Minimalist Atelier Header -->
    <header class="archora-header">
        <div class="header-container">
            <div class="header-top-row">
                <a href="#" id="brandResetLink" class="brand-link">
                    <div class="brand-monogram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.4">
                            <path d="M3 21H21" />
                            <path d="M5 21V9L12 3L19 9V21" />
                            <path d="M9 21V13H15V21" />
                        </svg>
                    </div>
                    <div>
                        <span class="brand-title">ARCHORA</span>
                        <span class="brand-subtitle">Atelier &amp; AI Spatial Consultation</span>
                    </div>
                </a>

                <div class="header-right-cluster">
                    <!-- Language Switch (EN | عربي) -->
                    <div id="dirToggleBtn" class="utility-btn lang-switch" role="group" aria-label="Language Switch"
                        title="Switch Language (EN / عربي)">
                        <button type="button" id="langSwitchEn" class="lang-option is-active" data-lang="en"
                            data-dir="ltr" aria-pressed="true">EN</button>
                        <span class="lang-divider" aria-hidden="true">|</span>
                        <button type="button" id="langSwitchAr" class="lang-option" data-lang="ar" data-dir="rtl"
                            aria-pressed="false">عربي</button>
                        <span id="dirToggleLabel" class="sr-only">RTL</span>
                    </div>

                    <!-- Theme Toggle Button (Dark / Light Mode) -->
                    <button type="button" id="themeToggleBtn" class="utility-btn"
                        aria-label="Toggle Dark or Light Mode" title="Switch Dark / Light Mode">
                        <svg id="themeIconMoon" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.6">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                        </svg>
                        <svg id="themeIconSun" class="hidden" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.6">
                            <circle cx="12" cy="12" r="5" />
                            <path
                                d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        </svg>
                        <span id="themeToggleLabel">Dark</span>
                    </button>

                    <!-- Mobile Step Counter Badge -->
                    <div class="mobile-step-badge">
                        <span id="mobile-step-num">01</span> / 04
                    </div>
                </div>
            </div>

            <nav aria-label="Consultation Progress" class="stepper-nav-wrap">
                <ol id="stepper-nav" class="stepper-list"></ol>
            </nav>
        </div>
    </header>

    <!-- Inline Notification Toast -->
    <div id="atelier-toast" role="alert" aria-live="polite" class="atelier-toast">
        <div class="toast-icon">!</div>
        <div class="toast-content">
            <p id="toast-title" class="toast-title">Incomplete Architectural Brief</p>
            <p id="toast-message" class="toast-message">Please complete all required specifications to proceed.</p>
        </div>
    </div>

    <!-- Main Consultation Form Container -->
    <main class="main-container">
        <div class="meta-bar">
            <div class="meta-left">
                <span class="meta-dot"></span>
                <span id="section-coordinate">SECTION 01 // SPATIAL &amp; PROPERTY PARAMETERS</span>
            </div>
            <div class="meta-right">
                <span>DOSSIER REF: ARC-2026-84</span>
                <span>•</span>
                <span>PRIVATE CLIENT ONBOARDING</span>
            </div>
        </div>

        <form id="archoraCreateProjectForm"
            action="{{ \Illuminate\Support\Facades\Route::has('client.projects.store') ? route('client.projects.store') : '#' }}"
            data-generated-url="{{ \Illuminate\Support\Facades\Route::has('client.projects.generated') ? route('client.projects.generated') : '/generated-design' }}"
            method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="project_payload" id="archoraPayloadInput" value="" />
            <div id="step-container"></div>
        </form>
    </main>

    <!-- Floating Archora AI Consultant Button -->
    <button type="button" id="aiAssistantFabBtn" class="ai-fab-btn" aria-label="Ask AI Assistant"
        aria-controls="aiAssistantDrawer" aria-expanded="false">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.6">
            <path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z" />
            <path d="M19 16l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8.8-2z" />
        </svg>
        <span>Ask AI Assistant</span>
    </button>

    <!-- Archora AI Consultant Side Panel -->
    <div id="aiAssistantDrawer" class="ai-drawer-backdrop hidden" role="dialog" aria-modal="true"
        aria-labelledby="aiAssistantTitle">
        <aside class="ai-drawer-panel">
            <div class="ai-drawer-header">
                <div>
                    <p class="ai-drawer-eyebrow">ARCHORA AI CONSULTANT</p>
                    <h2 id="aiAssistantTitle" class="ai-drawer-title">Your Architectural &amp; Interior Design Advisor
                    </h2>
                    <p class="ai-drawer-subtitle">Receive professional guidance for project planning, renovation
                        strategy, design preferences, finishing decisions, and project definition before submission.</p>
                </div>
                <button type="button" id="aiAssistantCloseBtn" class="ai-close-btn"
                    aria-label="Close Archora AI Consultant">
                    ×
                </button>
            </div>
            <div id="aiAssistantBody" class="ai-drawer-body"></div>
            <form id="aiAssistantChatForm" class="ai-drawer-footer">
                <input type="text" id="aiAssistantChatInput" class="ai-chat-input"
                    placeholder="Describe your home, design goals, questions, or renovation plans…"
                    autocomplete="off" />
                <button type="submit" class="ai-send-btn">Consult</button>
            </form>
        </aside>
    </div>

    <!-- Redirect / Transition Overlay ("Generated Design Page") -->
    <div id="redirect-overlay" class="redirect-overlay hidden">
        <div class="redirect-card">
            <div class="corner-tl"></div>
            <div class="corner-tr"></div>
            <div class="corner-bl"></div>
            <div class="corner-br"></div>

            <div class="redirect-icon-wrap">
                <svg class="redirect-compass" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.3">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 3V21M3 12H21" stroke-opacity="0.4" />
                    <polygon points="12,6 15,12 12,18 9,12" fill="currentColor" fill-opacity="0.2" />
                </svg>
            </div>

            <p class="redirect-eyebrow">Architectural Brief Registered</p>
            <h2 class="redirect-heading">Redirecting to Generated Design Page</h2>
            <p id="redirect-subtext" class="redirect-subtext">
                Transferring your spatial dimensions, material preferences, and project specifications to the ARCHORA
                Synthesis Studio...
            </p>

            <div class="progress-track">
                <div id="synthesis-bar" class="progress-fill"></div>
            </div>

            <div id="redirect-complete-box" class="redirect-complete-box hidden">
                <div class="destination-pill">
                    <span class="meta-dot"></span>
                    <span>Destination Ready: <strong>/generated-design</strong></span>
                </div>
                <div class="redirect-actions">
                    <button type="button" id="returnToBriefBtn" class="btn-outline-sm">
                        Return to Project Brief
                    </button>
                    <button type="button" id="startFreshBtn" class="btn-dark-sm">
                        Start New Consultation
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
