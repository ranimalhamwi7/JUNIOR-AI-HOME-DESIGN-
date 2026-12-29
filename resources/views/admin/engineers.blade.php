<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Engineer Management — ARCHORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/admin/engineers.css', 'resources/js/admin/engineers.js'])
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="ARCHORA Home">
                <x-logo class="brand-mark" aria-hidden="true" />
                <span class="brand-copy">
                    <span class="brand-title">ARCHORA</span>
                    <span class="brand-sub">Admin Workspace</span>
                </span>
            </a>
            <nav class="admin-nav" aria-label="Admin navigation">
                @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-pill{{ request()->routeIs('admin.dashboard') ? ' is-active' : '' }}">Dashboard</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.engineers'))
                    <a href="{{ route('admin.engineers') }}"
                        class="nav-pill{{ request()->routeIs('admin.engineers') ? ' is-active' : '' }}"
                        aria-current="page">Engineers</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.users.index'))
                    <a href="{{ route('admin.users.index') }}"
                        class="nav-pill{{ request()->routeIs('admin.users.*') ? ' is-active' : '' }}">Users</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.companies.index'))
                    <a href="{{ route('admin.companies.index') }}"
                        class="nav-pill{{ request()->routeIs('admin.companies.*') ? ' is-active' : '' }}">Companies</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('admin.categories.index'))
                    <a href="{{ route('admin.categories.index') }}"
                        class="nav-pill{{ request()->routeIs('admin.categories.*') ? ' is-active' : '' }}">Categories</a>
                @endif
            </nav>
            <form class="logout-form" method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </header>

    <main id="admin-engineers-app" data-base-url="{{ url('/admin/engineers') }}"
        data-index-url="{{ route('admin.engineers') }}">
        <div class="page-head">
            <div>
                <h1>Engineer Management</h1>
                <p class="page-subtitle">Manage professional accounts, review expertise, and oversee engineer access to
                    ARCHORA.</p>
            </div>
            <button class="btn" type="button" id="open-add-modal">+ Add Engineer</button>
        </div>

        <div class="notice" id="page-notice" hidden></div>

        <section class="stats-grid" aria-label="Engineer overview">
            <article class="panel">
                <div class="stat-label">Total Engineers</div>
                <div class="stat-value">{{ number_format((int) $stats['total']) }}</div>
                <div class="stat-desc">Registered engineer profiles</div>
            </article>
            <article class="panel">
                <div class="stat-label">Engineers With Projects</div>
                <div class="stat-value">{{ number_format((int) $stats['with_projects']) }}</div>
                <div class="stat-desc">Linked in engineer_project</div>
            </article>
            <article class="panel">
                <div class="stat-label">Engineers Without Projects</div>
                <div class="stat-value">{{ number_format((int) $stats['without_projects']) }}</div>
                <div class="stat-desc">Eligible for safe deletion</div>
            </article>
        </section>

        <section class="panel" aria-label="Engineers table">
            <form class="filters" id="engineers-filter-form" method="GET" action="{{ route('admin.engineers') }}">
                <div class="search-wrap">
                    <input id="engineer-search" class="search-input" type="search" name="search"
                        value="{{ $search }}"
                        placeholder="Search name, email, phone, specialization, years, or bio" autocomplete="off">
                    <button id="clear-search-btn" class="clear-x" type="button" aria-label="Clear search"
                        @if ($search === '') hidden @endif>&times;</button>
                </div>
                <select id="assignment-filter" name="assignment" class="select-input" aria-label="Assignment Status">
                    <option value="all" @selected($assignment === 'all')>All Engineers</option>
                    <option value="assigned" @selected($assignment === 'assigned')>Assigned</option>
                    <option value="unassigned" @selected($assignment === 'unassigned')>Unassigned</option>
                </select>
                <a id="clear-filters-link" class="btn secondary" href="{{ route('admin.engineers') }}"
                    @if ($search === '' && $assignment === 'all') hidden @endif>Clear filters</a>
            </form>

            <div id="engineers-results">
                @if ($engineers->isEmpty())
                    <div class="empty">
                        @if ($search !== '' || $assignment !== 'all')
                            <strong>No engineers found</strong>
                            Try adjusting your search or filters.
                        @else
                            <strong>No engineers registered yet</strong>
                            Use + Add Engineer to create an engineer account.
                        @endif
                    </div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Engineer</th>
                                    <th>Specialization</th>
                                    <th>Experience</th>
                                    <th>Assigned Projects</th>
                                    <th>Joined Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($engineers as $engineer)
                                    @php
                                        $name = $engineer->user?->name ?? '—';
                                        $initials =
                                            collect(explode(' ', trim($name)))
                                                ->filter()
                                                ->take(2)
                                                ->map(fn($p) => mb_substr($p, 0, 1))
                                                ->implode('') ?:
                                            '—';
                                        $initialsUpper = mb_strtoupper($initials);
                                        $photoPath = $engineer->user?->profile_photo_path;
                                        $normalizedPhotoPath = is_string($photoPath)
                                            ? ltrim(str_replace('\\', '/', trim($photoPath)), '/')
                                            : '';
                                        if (str_starts_with($normalizedPhotoPath, 'storage/')) {
                                            $normalizedPhotoPath = substr($normalizedPhotoPath, strlen('storage/'));
                                        }
                                        $photoUrl =
                                            $normalizedPhotoPath !== ''
                                                ? asset('storage/' . $normalizedPhotoPath)
                                                : null;
                                    @endphp
                                    <tr>
                                        <td>{{ $engineer->engineer_id }}</td>
                                        <td>
                                            <div class="eng-cell">
                                                @if ($photoUrl)
                                                    <img class="avatar" src="{{ $photoUrl }}"
                                                        alt="{{ $name }}"
                                                        data-initials="{{ $initialsUpper }}"
                                                        onerror="const s=document.createElement('span');s.className='avatar';s.setAttribute('aria-hidden','true');s.textContent=this.dataset.initials;this.replaceWith(s);">
                                                @else
                                                    <span class="avatar"
                                                        aria-hidden="true">{{ $initialsUpper }}</span>
                                                @endif
                                                <div>
                                                    <strong>{{ $name }}</strong>
                                                    <span>{{ $engineer->user?->email ?? '—' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $engineer->specialization ?: '—' }}</td>
                                        <td>{{ $engineer->experience_years !== null ? $engineer->experience_years . ' yrs' : '—' }}
                                        </td>
                                        <td><span class="badge">{{ (int) $engineer->projects_count }}</span></td>
                                        <td>{{ $engineer->created_at?->format('M j, Y') ?? '—' }}</td>
                                        <td>
                                            <div class="row-actions">
                                                <button class="btn secondary sm" type="button" data-action="view"
                                                    data-id="{{ $engineer->engineer_id }}">View</button>
                                                <button class="btn sm" type="button" data-action="edit"
                                                    data-id="{{ $engineer->engineer_id }}">Edit</button>
                                                <button class="btn danger sm" type="button" data-action="delete"
                                                    data-id="{{ $engineer->engineer_id }}"
                                                    data-name="{{ $name }}"
                                                    data-projects="{{ (int) $engineer->projects_count }}">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($engineers->total() > 0)
                        <nav class="pagination-bar" aria-label="Engineers pagination">
                            <p class="pagination-summary">
                                Page <strong>{{ $engineers->currentPage() }}</strong> of
                                <strong>{{ $engineers->lastPage() }}</strong>
                                <span> &middot; {{ $engineers->total() }} engineers</span>
                            </p>
                            <div class="pagination-actions">
                                @if ($engineers->onFirstPage())
                                    <span class="pagination-pill is-disabled">Previous</span>
                                @else
                                    <a class="pagination-pill" href="{{ $engineers->previousPageUrl() }}"
                                        data-page-link>Previous</a>
                                @endif
                                @if ($engineers->hasMorePages())
                                    <a class="pagination-pill" href="{{ $engineers->nextPageUrl() }}"
                                        data-page-link>Next</a>
                                @else
                                    <span class="pagination-pill is-disabled">Next</span>
                                @endif
                            </div>
                        </nav>
                    @endif
                @endif
            </div>
        </section>
    </main>

    <div class="modal-backdrop" id="view-modal" hidden>
        <div class="drawer" role="dialog" aria-modal="true" aria-labelledby="view-modal-title">
            <div class="drawer-head">
                <h2 id="view-modal-title">Engineer Details</h2>
                <button class="btn secondary sm" type="button" data-close-modal>Close</button>
            </div>
            <div id="view-modal-body"></div>
        </div>
    </div>

    <div class="modal-backdrop" id="form-modal" hidden>
        <div class="drawer" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
            <div class="drawer-head">
                <h2 id="form-modal-title">Add Engineer</h2>
                <button class="btn secondary sm" type="button" data-close-modal>Close</button>
            </div>
            <div class="notice error" id="form-error-box" hidden></div>
            <form id="engineer-form" novalidate>
                <input type="hidden" id="form-mode" value="create">
                <input type="hidden" id="form-engineer-id" value="">

                <div class="field">
                    <label for="field-name">Full Name</label>
                    <input id="field-name" name="name" type="text" required maxlength="255">
                    <div class="field-error" data-err="name"></div>
                </div>

                <div class="field">
                    <label for="field-email">Email Address</label>
                    <input id="field-email" name="email" type="email" required maxlength="255">
                    <div class="field-error" data-err="email"></div>
                </div>

                <div class="field">
                    <label for="field-phone">Phone Number</label>
                    <input id="field-phone" name="phone" type="text" required placeholder="09XXXXXXXX">
                    <div class="field-error" data-err="phone"></div>
                </div>

                <div class="field" data-create-only>
                    <label for="field-password">Password</label>
                    <input id="field-password" name="password" type="password" minlength="8">
                    <div class="field-error" data-err="password"></div>
                </div>

                <div class="field" data-create-only>
                    <label for="field-password-confirmation">Confirm Password</label>
                    <input id="field-password-confirmation" name="password_confirmation" type="password"
                        minlength="8">
                </div>

                <div class="field">
                    <label for="field-specialization">Specialization</label>
                    <input id="field-specialization" name="specialization" type="text" maxlength="255">
                    <div class="field-error" data-err="specialization"></div>
                </div>

                <div class="field">
                    <label for="field-experience">Years of Experience</label>
                    <input id="field-experience" name="experience_years" type="number" min="0"
                        step="1">
                    <div class="field-error" data-err="experience_years"></div>
                </div>

                <div class="field" data-edit-only hidden>
                    <label for="field-bio">Portfolio Description</label>
                    <textarea id="field-bio" name="portfolio_description"></textarea>
                    <div class="field-error" data-err="portfolio_description"></div>
                </div>

                <div class="modal-actions">
                    <button class="btn secondary" type="button" data-close-modal>Cancel</button>
                    <button class="btn" type="submit" id="form-submit-btn">Create Engineer</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-backdrop is-center" id="delete-modal" hidden>
        <div class="dialog" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
            <div class="drawer-head">
                <h2 id="delete-modal-title">Delete Engineer</h2>
                <button class="btn secondary sm" type="button" data-close-modal>Close</button>
            </div>
            <p id="delete-modal-message"></p>
            <div class="modal-actions">
                <button class="btn secondary" type="button" id="cancel-delete-btn" data-close-modal>Cancel</button>
                <button class="btn danger" type="button" id="confirm-delete-btn">Delete Engineer</button>
            </div>
        </div>
    </div>
</body>

</html>
