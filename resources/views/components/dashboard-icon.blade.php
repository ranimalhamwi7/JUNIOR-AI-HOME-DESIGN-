@props(['name', 'stroke' => '#5B3829'])

<svg
    {{ $attributes->merge(['class' => 'shrink-0']) }}
    viewBox="0 0 24 24"
    fill="none"
    stroke="{{ $stroke }}"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    focusable="false"
>
    @switch($name)
        @case('house')
            <path d="m3 10 9-7 9 7" />
            <path d="M5 9.5V21h14V9.5" />
            <path d="M9 21v-7h6v7" />
            @break
        @case('wallet')
            <rect x="3" y="5" width="18" height="15" rx="2" />
            <path d="M3 8h18" />
            <path d="M16 14h.01" />
            @break
        @case('send')
            <path d="m22 2-7 20-4-9-9-4Z" />
            <path d="M22 2 11 13" />
            @break
        @case('message-circle')
            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" />
            @break
        @case('bell')
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
            <path d="M10 21h4" />
            @break
        @case('drafting-compass')
            <circle cx="12" cy="5" r="2" />
            <path d="m10.8 6.7-5 14.3" />
            <path d="m13.2 6.7 5 14.3" />
            <path d="M7.5 16h9" />
            @break
        @case('handshake')
            <path d="m2 12 4-4a2 2 0 0 1 2.8 0l2 2" />
            <path d="m22 12-4-4a2 2 0 0 0-2.8 0l-3.5 3.5a2 2 0 0 0 0 2.8l.4.4" />
            <path d="m6 16 2-2 3.1 3.1a2 2 0 0 0 2.8 0l1.1-1.1" />
            <path d="m14 13 1.1-1.1a2 2 0 0 1 2.8 0L21 15l-5.2 5.2a2 2 0 0 1-2.8 0l-2.1-2.1" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M5 21a7 7 0 0 1 14 0" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path d="m3 7 9 6 9-6" />
            @break
        @case('phone')
            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z" />
            @break
        @case('map-pin')
            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
            <circle cx="12" cy="10" r="2.5" />
            @break
        @case('star')
            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
            @break
        @case('briefcase')
            <rect x="3" y="7" width="18" height="14" rx="2" />
            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            <path d="M3 12h18M10 12v2h4v-2" />
            @break
        @case('refresh')
            <path d="M20 7v5h-5" />
            <path d="M4 17v-5h5" />
            <path d="M5.6 9a7 7 0 0 1 11.6-2L20 12" />
            <path d="M4 12l2.8 5a7 7 0 0 0 11.6-2" />
            @break
        @case('log-out')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            <path d="m16 17 5-5-5-5" />
            <path d="M21 12H9" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('arrow-right')
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
            @break
        @case('arrow-up-right')
            <path d="M7 17 17 7" />
            <path d="M7 7h10v10" />
            @break
        @case('external-link')
            <path d="M15 3h6v6" />
            <path d="M10 14 21 3" />
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('close')
            <path d="m18 6-12 12M6 6l12 12" />
            @break
    @endswitch
</svg>
