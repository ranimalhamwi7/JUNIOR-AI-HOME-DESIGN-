@php
    $memberSince = optional($user->created_at)->format('M Y') ?? '—';
    $cityValue = old('city', $client->city ?? '');
    $preferredStyleValue = old('preferred_style', $client->preferred_style ?? '');
    $phoneValue = old('phone', $user->phone ?? '');
    $nameValue = old('name', $user->name ?? '');
    $emailValue = old('email', $user->email ?? '');
    $photoVersion = optional($user->updated_at)->timestamp ?? time();
    $photoUrl = $user->profile_photo_path
        ? asset('storage/' . ltrim($user->profile_photo_path, '/')) . '?v=' . $photoVersion
        : '';

    $stylePresets = ['Modern', 'Luxury', 'Minimal', 'Classic', 'Contemporary'];

    $dashboardNavItems = [
        [
            'key' => 'overview',
            'label' => 'Overview',
            'sub' => 'Summary & stats',
            'icon' => 'house',
            'href' => url('/client/dashboard#overview'),
        ],
        [
            'key' => 'houses',
            'label' => 'My Houses',
            'sub' => 'Property profiles',
            'icon' => 'house',
            'href' => url('/client/dashboard#houses'),
        ],
        [
            'key' => 'projects',
            'label' => 'Projects & Costs',
            'sub' => 'Budgets, designs & estimates',
            'icon' => 'wallet',
            'href' => url('/client/dashboard#projects'),
        ],
        [
            'key' => 'proposals',
            'label' => 'Proposals & Offers',
            'sub' => 'Bids & execution terms',
            'icon' => 'send',
            'href' => url('/client/dashboard#proposals'),
        ],
        [
            'key' => 'messages',
            'label' => 'Messages & AI',
            'sub' => 'Chats & design assistant',
            'icon' => 'message-circle',
            'href' => url('/client/dashboard#messages'),
        ],
        [
            'key' => 'notifications',
            'label' => 'Notifications',
            'sub' => 'Activity updates',
            'icon' => 'bell',
            'href' => url('/client/dashboard#notifications'),
        ],
        [
            'key' => 'profile',
            'label' => 'Profile',
            'sub' => 'Account & preferences',
            'icon' => 'user',
            'href' => route('client.profile'),
            'active' => true,
        ],
    ];
@endphp

<x-layouts.dashboard title="My Profile — ARCHORA" pageHeading="Client Workspace"
    pageSubtitle="Manage your personal details and design preferences." initialSection="profile">
    @push('head')
        @vite(['resources/css/client/profile.css', 'resources/js/client/profile.js'])
        <style>
            .avatar-photo.is-viewable {
                cursor: zoom-in;
                transition: transform 0.2s ease, filter 0.2s ease;
            }

            .avatar-photo.is-viewable:hover {
                transform: scale(1.03);
                filter: brightness(0.96);
            }

            .photo-lightbox-modal {
                position: fixed;
                inset: 0;
                z-index: 9999;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1.25rem;
            }

            .photo-lightbox-modal[hidden] {
                display: none;
            }

            .photo-lightbox-card {
                position: relative;
                z-index: 1;
                width: min(100%, 30rem);
                background: var(--surface-card, #F8F6F2);
                color: var(--text-primary, #2D2A26);
                border: 1px solid var(--border-subtle, #D8CEC0);
                border-radius: 22px;
                padding: 1.25rem;
                box-shadow: 0 24px 60px rgba(45, 42, 38, 0.28);
            }

            .photo-lightbox-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                margin-bottom: 1rem;
            }

            .photo-lightbox-meta {
                min-width: 0;
            }

            .photo-lightbox-title {
                margin: 0;
                font-size: 1rem;
                font-weight: 600;
                color: var(--text-primary, #2D2A26);
            }

            .photo-lightbox-subtitle {
                margin: 0.15rem 0 0;
                font-size: 0.8125rem;
                color: var(--text-muted, #7A6558);
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .photo-lightbox-stage {
                display: flex;
                align-items: center;
                justify-content: center;
                background: var(--surface-muted, #E9E1D6);
                border-radius: 16px;
                padding: 1rem;
                overflow: hidden;
            }

            .photo-lightbox-img {
                display: block;
                max-width: 100%;
                max-height: min(62vh, 26rem);
                width: auto;
                height: auto;
                border-radius: 12px;
                object-fit: contain;
            }

            .photo-lightbox-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                margin-top: 1.15rem;
                flex-wrap: wrap;
            }

            .photo-lightbox-actions {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
        </style>
    @endpush

    <x-slot:navigation>
        @foreach ($dashboardNavItems as $item)
            @php $isActive = !empty($item['active']); @endphp
            <a href="{{ $item['href'] }}" @if ($isActive) aria-current="page" @endif
                class="group w-full text-start px-3.5 py-2.5 rounded-[15px] border border-transparent transition-colors duration-200 flex items-center justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50 {{ $isActive ? 'bg-[#F1E5DC] text-[#5B3829] font-semibold' : 'bg-transparent text-[#5B3829] hover:bg-[#F7F0EA] hover:text-[#3F281D]' }}">
                <div class="flex items-center gap-3">
                    <x-dashboard-icon :name="$item['icon']"
                        class="h-4 w-4 {{ $isActive ? '' : 'group-hover:stroke-[#3F281D]' }}" />
                    <div>
                        <div class="text-sm font-semibold" data-i18n="nav.{{ $item['key'] }}">{{ $item['label'] }}</div>
                        <div class="text-[11px] {{ $isActive ? 'text-[#7A6558]' : 'text-[#A3978D]' }}"
                            data-i18n="dashboard.sidebar.{{ $item['key'] }}">{{ $item['sub'] }}</div>
                    </div>
                </div>
                <span
                    class="w-2 h-2 rounded-full transition {{ $isActive ? 'bg-[#95613F]' : 'bg-transparent' }}"></span>
            </a>
        @endforeach
    </x-slot:navigation>

    <x-slot:headerActions>
        <button
            type="button"
            onclick="window.location.reload()"
            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-2xl border border-[#E9DDD3] bg-[#F7F1EC] px-3 py-1.5 text-xs font-semibold text-[#5B3829] shadow-[0_2px_6px_rgba(91,56,41,0.08)] transition-all duration-200 hover:bg-[#EFE5DC] hover:shadow-[0_4px_10px_rgba(91,56,41,0.12)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#5B3829]/40"
        >
            <x-dashboard-icon name="refresh" class="h-3.5 w-3.5" />
            <span data-i18n="dashboard.refresh">Refresh</span>
        </button>
        <div class="lang-toggle" role="group" aria-label="Language toggle">
            <button type="button" class="lang-btn" data-lang="en">EN</button>
            <button type="button" class="lang-btn" data-lang="ar">AR</button>
        </div>
    </x-slot:headerActions>

    <div class="profile-workspace" data-profile-update-url="{{ route('client.profile') }}"
        data-password-update-url="{{ route('client.profile.password') }}"
        data-photo-upload-url="{{ route('client.profile.photo.upload') }}"
        data-photo-destroy-url="{{ route('client.profile.photo.destroy') }}"
        data-saved-photo-url="{{ $photoUrl }}">
        <div class="breadcrumb" data-i18n="header.breadcrumb">CLIENT SPACE / MY PROFILE</div>

        {{-- Feedback Banners --}}
        <div class="alert-banner alert-success" id="profileAlertSuccess" role="status" hidden></div>
        <div class="alert-banner alert-error" id="profileAlertError" role="alert" hidden></div>

        @if (session('status'))
            <div class="alert-banner alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if (session('password_status'))
            <div class="alert-banner alert-success" role="status">{{ session('password_status') }}</div>
        @endif

        {{-- SECTION 01 — PROFILE OVERVIEW --}}
        <section class="profile-card overview-card" aria-labelledby="sec01Title">
            <div class="overview-identity">
                <div class="avatar-wrapper">
                    <div class="avatar-circle avatar-circle--lg" id="profileAvatarFrame" data-initials-avatar>
                        <img src="{{ $photoUrl }}" alt="{{ $user->name }}" id="profileAvatarImg"
                            class="avatar-photo {{ $photoUrl ? 'is-viewable' : '' }}" role="button" tabindex="0"
                            aria-label="View profile photo" title="Click to view photo"
                            @if (!$photoUrl) hidden @endif
                            onerror="this.hidden = true; this.classList.remove('is-viewable'); document.getElementById('profileAvatarInitials')?.removeAttribute('hidden');">
                        <span id="profileAvatarInitials"
                            @if ($photoUrl) hidden @endif>{{ $initials }}</span>
                    </div>

                    <button type="button" class="avatar-camera-btn" id="changePhotoBtn"
                        aria-label="Change profile photo" title="Change profile photo">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                            stroke-width="2" aria-hidden="true">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                            </path>
                            <circle cx="12" cy="13" r="4"></circle>
                        </svg>
                    </button>

                    <input type="file" id="profilePhotoInput" name="photo" accept="image/jpeg,image/png,image/webp"
                        hidden>
                </div>

                <div class="overview-meta">
                    <div class="overview-name-row">
                        <h2 class="overview-name" id="overviewName">{{ $user->name }}</h2>
                        <span class="role-badge" data-i18n="overview.badge">CLIENT ACCOUNT</span>
                    </div>
                    <p class="overview-email" id="overviewEmail" dir="ltr">{{ $user->email }}</p>
                    <p class="overview-since">
                        <span data-i18n="overview.memberSince">Member Since</span>:
                        <strong id="overviewMemberSince">{{ $memberSince }}</strong>
                    </p>

                    <div class="photo-controls" id="photoControls">
                        <div class="photo-staged-actions" id="photoStagedActions" hidden>
                            <button type="button" class="btn-primary btn-sm" id="savePhotoBtn"
                                data-i18n="photo.save">Save Photo</button>
                            <button type="button" class="btn-secondary btn-sm" id="cancelPhotoBtn"
                                data-i18n="actions.cancel">Cancel</button>
                        </div>

                        <button type="button" class="btn-link-danger" id="removePhotoBtn" data-i18n="photo.remove"
                            @if (!$photoUrl) hidden @endif>
                            Remove Photo
                        </button>
                    </div>
                    <small class="field-error" id="photoErrorText" role="alert"></small>
                </div>
            </div>

            <div class="overview-actions">
                <button type="button" class="btn-outline" id="editProfileBtn" data-i18n="actions.editProfile">Edit
                    Profile</button>
            </div>
        </section>

        <form id="clientProfileForm" class="profile-form" action="{{ route('client.profile') }}" method="POST"
            novalidate>
            @csrf
            @method('PUT')

            <div class="profile-grid">
                {{-- SECTION 02 — PERSONAL INFORMATION --}}
                <section class="profile-card" aria-labelledby="sec02Title">
                    <div class="card-header">
                        <span class="card-code">02 //</span>
                        <h2 class="card-title" id="sec02Title" data-i18n="sec02.title">PERSONAL INFORMATION</h2>
                    </div>

                    <div class="form-stack">
                        <div class="field-group">
                            <label for="profileName" class="field-label" data-i18n="fields.name">Full Name</label>
                            <input type="text" id="profileName" name="name" class="field-input"
                                value="{{ $nameValue }}" disabled required maxlength="255">
                            <small class="field-error" data-error-for="name"></small>
                        </div>

                        <div class="field-group">
                            <label for="profileEmail" class="field-label" data-i18n="fields.email">Email
                                Address</label>
                            <input type="email" id="profileEmail" name="email" class="field-input"
                                value="{{ $emailValue }}" dir="ltr" disabled required maxlength="255">
                            <small class="field-error" data-error-for="email"></small>
                        </div>

                        <div class="field-group">
                            <label for="profilePhone" class="field-label" data-i18n="fields.phone">Phone
                                Number</label>
                            <input type="tel" id="profilePhone" name="phone" class="field-input"
                                value="{{ $phoneValue }}" dir="ltr" placeholder="09XXXXXXXX" disabled
                                maxlength="10">
                            <small class="field-hint" data-i18n="hints.phone">Format: 09 followed by 8 digits
                                (optional).</small>
                            <small class="field-error" data-error-for="phone"></small>
                        </div>

                        <div class="field-group">
                            <label for="profileCity" class="field-label" data-i18n="fields.city">City</label>
                            <input type="text" id="profileCity" name="city" class="field-input"
                                value="{{ $cityValue }}" disabled maxlength="255">
                            <small class="field-error" data-error-for="city"></small>
                        </div>

                        <div class="field-group">
                            <label for="profileRole" class="field-label" data-i18n="fields.role">Account Role</label>
                            <input type="text" id="profileRole" class="field-input is-readonly"
                                value="{{ strtoupper((string) $user->role) }}" readonly disabled>
                        </div>
                    </div>
                </section>

                <div class="profile-side-stack">
                    {{-- SECTION 03 — DESIGN PREFERENCES --}}
                    <section class="profile-card" aria-labelledby="sec03Title">
                        <div class="card-header">
                            <span class="card-code">03 //</span>
                            <h2 class="card-title" id="sec03Title" data-i18n="sec03.title">DESIGN PREFERENCES</h2>
                        </div>

                        <div class="field-group">
                            <label for="preferredStyle" class="field-label"
                                data-i18n="fields.preferredStyle">Preferred Architectural Style</label>
                            <input type="text" id="preferredStyle" name="preferred_style" class="field-input"
                                value="{{ $preferredStyleValue }}" disabled maxlength="255">
                            <small class="field-hint" data-i18n="hints.style">Single style only.</small>
                            <small class="field-error" data-error-for="preferred_style"></small>
                        </div>

                        <div class="style-presets" id="stylePresetsGroup" aria-label="Style presets">
                            @foreach ($stylePresets as $preset)
                                <button type="button" class="style-chip" data-style-preset="{{ $preset }}"
                                    disabled>
                                    {{ $preset }}
                                </button>
                            @endforeach
                        </div>
                    </section>

                    {{-- SECTION 04 — ACCOUNT SECURITY --}}
                    <section class="profile-card" aria-labelledby="sec04Title">
                        <div class="card-header">
                            <span class="card-code">04 //</span>
                            <h2 class="card-title" id="sec04Title" data-i18n="sec04.title">ACCOUNT SECURITY</h2>
                        </div>

                        <div class="security-row">
                            <div class="security-copy">
                                <span class="field-label" data-i18n="fields.password">Password</span>
                                <p class="security-status" data-i18n="security.protected">Your password is securely
                                    protected.</p>
                            </div>
                            <button type="button" class="btn-outline" id="openPasswordModalBtn"
                                data-i18n="actions.changePassword">
                                Change Password
                            </button>
                        </div>
                    </section>
                </div>
            </div>

            {{-- SECTION 05 — PROFILE ACTIONS --}}
            <section class="profile-actions-bar" id="profileActionsBar" hidden>
                <button type="button" class="btn-secondary" id="cancelEditBtn"
                    data-i18n="actions.cancel">Cancel</button>
                <button type="submit" class="btn-primary" id="saveProfileBtn" data-i18n="actions.saveChanges">Save
                    Changes</button>
            </section>
        </form>
    </div>

    {{-- Profile Photo Lightbox Modal --}}
    <div class="photo-lightbox-modal" id="photoLightboxModal" role="dialog" aria-modal="true"
        aria-labelledby="photoLightboxTitle" hidden>
        <div class="modal-backdrop" id="photoLightboxBackdrop"></div>
        <div class="photo-lightbox-card">
            <div class="photo-lightbox-header">
                <div class="photo-lightbox-meta">
                    <h2 class="photo-lightbox-title" id="photoLightboxTitle">{{ $user->name }}</h2>
                    <p class="photo-lightbox-subtitle" dir="ltr">{{ $user->email }}</p>
                </div>
                <button type="button" class="modal-close-btn" id="closePhotoLightboxBtn"
                    aria-label="Close photo preview">✕</button>
            </div>

            <div class="photo-lightbox-stage">
                <img src="{{ $photoUrl }}" alt="{{ $user->name }}" id="photoLightboxImg"
                    class="photo-lightbox-img">
            </div>

            <div class="photo-lightbox-footer">
                <span class="role-badge" data-i18n="overview.badge">CLIENT ACCOUNT</span>
                <div class="photo-lightbox-actions">
                    <button type="button" class="btn-outline btn-sm" id="lightboxChangePhotoBtn"
                        data-i18n="photo.change">Change Photo</button>
                    <button type="button" class="btn-link-danger" id="lightboxRemovePhotoBtn"
                        data-i18n="photo.remove" @if (!$photoUrl) hidden @endif>Remove Photo</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Change Password Modal --}}
    <div class="profile-modal" id="passwordModal" role="dialog" aria-modal="true"
        aria-labelledby="passwordModalTitle" hidden>
        <div class="modal-backdrop" id="passwordModalBackdrop"></div>
        <div class="modal-card">
            <div class="modal-header">
                <h2 id="passwordModalTitle" data-i18n="passwordModal.title">Change Password</h2>
                <button type="button" class="modal-close-btn" id="closePasswordModalBtn"
                    aria-label="Close modal">✕</button>
            </div>

            <form id="changePasswordForm" action="{{ route('client.profile.password') }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="alert-banner alert-error" id="passwordModalError" role="alert" hidden></div>

                <div class="form-stack">
                    <div class="field-group">
                        <label for="currentPassword" class="field-label" data-i18n="passwordModal.current">Current
                            Password</label>
                        <input type="password" id="currentPassword" name="current_password" class="field-input"
                            required autocomplete="current-password">
                        <small class="field-error" data-error-for="current_password"></small>
                    </div>

                    <div class="field-group">
                        <label for="newPassword" class="field-label" data-i18n="passwordModal.new">New
                            Password</label>
                        <input type="password" id="newPassword" name="password" class="field-input" required
                            minlength="8" autocomplete="new-password">
                        <small class="field-error" data-error-for="password"></small>
                    </div>

                    <div class="field-group">
                        <label for="confirmNewPassword" class="field-label" data-i18n="passwordModal.confirm">Confirm
                            New Password</label>
                        <input type="password" id="confirmNewPassword" name="password_confirmation"
                            class="field-input" required minlength="8" autocomplete="new-password">
                        <small class="field-error" data-error-for="password_confirmation"></small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelPasswordBtn"
                        data-i18n="actions.cancel">Cancel</button>
                    <button type="submit" class="btn-primary" id="savePasswordBtn"
                        data-i18n="actions.updatePassword">Update Password</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const avatarImg = document.getElementById('profileAvatarImg');
            const lightboxModal = document.getElementById('photoLightboxModal');
            const lightboxImg = document.getElementById('photoLightboxImg');
            const lightboxBackdrop = document.getElementById('photoLightboxBackdrop');
            const closeBtn = document.getElementById('closePhotoLightboxBtn');
            const changeBtn = document.getElementById('lightboxChangePhotoBtn');
            const removeBtn = document.getElementById('lightboxRemovePhotoBtn');
            const pageRemoveBtn = document.getElementById('removePhotoBtn');
            const pageChangeBtn = document.getElementById('changePhotoBtn');

            if (!avatarImg || !lightboxModal || !lightboxImg) return;

            const syncLightbox = () => {
                const hasPhoto = Boolean(avatarImg.getAttribute('src')) && !avatarImg.hidden;
                avatarImg.classList.toggle('is-viewable', hasPhoto);
                if (removeBtn) {
                    removeBtn.hidden = !hasPhoto;
                }
                if (hasPhoto) {
                    lightboxImg.src = avatarImg.currentSrc || avatarImg.src;
                }
            };

            const openLightbox = () => {
                syncLightbox();
                if (avatarImg.hidden || !avatarImg.getAttribute('src')) return;
                lightboxModal.hidden = false;
                document.body.style.overflow = 'hidden';
                closeBtn?.focus();
            };

            const closeLightbox = () => {
                lightboxModal.hidden = true;
                document.body.style.overflow = '';
                avatarImg.focus();
            };

            avatarImg.addEventListener('click', openLightbox);
            avatarImg.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openLightbox();
                }
            });

            closeBtn?.addEventListener('click', closeLightbox);
            lightboxBackdrop?.addEventListener('click', closeLightbox);

            changeBtn?.addEventListener('click', () => {
                closeLightbox();
                pageChangeBtn?.click();
            });

            removeBtn?.addEventListener('click', () => {
                closeLightbox();
                pageRemoveBtn?.click();
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !lightboxModal.hidden) {
                    closeLightbox();
                }
            });

            // Keep lightbox in sync after AJAX upload/remove inside profile.js
            const observer = new MutationObserver(syncLightbox);
            observer.observe(avatarImg, {
                attributes: true,
                attributeFilter: ['src', 'hidden', 'class']
            });
        })();
    </script>
</x-layouts.dashboard>
