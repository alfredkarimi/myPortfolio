@props(['name' => 'link', 'class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('menu')
            <path d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            @break
        @case('close')
            <path d="M6 6l12 12M18 6L6 18" />
            @break
        @case('arrow-right')
            <path d="M4.5 12h15m-6-6 6 6-6 6" />
            @break
        @case('arrow-left')
            <path d="M19.5 12h-15m6 6-6-6 6-6" />
            @break
        @case('arrow-up-right')
            <path d="M7 17 17 7M8 7h9v9" />
            @break
        @case('arrow-down')
            <path d="M12 4.5v15m-6-6 6 6 6-6" />
            @break
        @case('chevron-right')
            <path d="m9 6 6 6-6 6" />
            @break
        @case('download')
            <path d="M12 3v12m-4.5-4.5L12 15l4.5-4.5M4.5 19.5h15" />
            @break
        @case('mail')
            <rect x="2.75" y="5" width="18.5" height="14" rx="2.5" />
            <path d="m3.5 7 8.5 6 8.5-6" />
            @break
        @case('phone')
            <path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A17.5 17.5 0 0 1 4.5 5.7 2 2 0 0 1 6.5 3.5Z" />
            @break
        @case('whatsapp')
            <path d="M12 3.5a8.5 8.5 0 0 0-7.4 12.7L3.5 20.5l4.4-1.1A8.5 8.5 0 1 0 12 3.5Z" />
            <path d="M9.3 8.7c.2-.4.4-.4.6-.4h.5c.2 0 .4 0 .6.5l.8 1.9c.1.2.1.4 0 .6l-.4.5c-.2.2-.3.4-.1.7.2.3.9 1.5 2 2.4 1.3 1.1 2.4 1.4 2.7 1.2l.6-.7c.2-.2.4-.2.6-.1l1.8.8c.4.2.5.4.5.6v.5c0 .3-.2.8-.7 1.1-.5.3-1.2.4-2.2.2-1.6-.3-3.7-1.3-5.2-2.9-1.6-1.7-2.4-3.8-2.6-5.1-.1-.8 0-1.4.3-1.8Z" fill="currentColor" stroke="none" />
            @break
        @case('map-pin')
            <path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" />
            <circle cx="12" cy="10" r="2.5" />
            @break
        @case('github')
            <path d="M9 19c-4.3 1.4-4.3-2.5-6-3m12 5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12 12 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21" />
            @break
        @case('linkedin')
            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4V8h4v1a6 6 0 0 1 2-1Z" />
            <rect x="2" y="9" width="4" height="12" />
            <circle cx="4" cy="4" r="2" />
            @break
        @case('x')
            <path d="M4 4l16 16M20 4L4 20" />
            @break
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5" />
            <circle cx="12" cy="12" r="4" />
            <circle cx="17.5" cy="6.5" r="0.6" fill="currentColor" />
            @break
        @case('youtube')
            <rect x="2.5" y="5.5" width="19" height="13" rx="4" />
            <path d="m10 9 5 3-5 3V9Z" fill="currentColor" stroke="none" />
            @break
        @case('code')
            <path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14" />
            @break
        @case('cache')
            <ellipse cx="12" cy="6" rx="7.5" ry="3" />
            <path d="M4.5 6v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3V6M4.5 12v6c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v-6" />
            @break
        @case('database')
            <ellipse cx="12" cy="5.5" rx="7.5" ry="3" />
            <path d="M4.5 5.5v13c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v-13M4.5 12c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3" />
            @break
        @case('cloud')
            <path d="M7 18.5a4.5 4.5 0 0 1-.4-9A6 6 0 0 1 18 9.5a4.5 4.5 0 0 1-.5 9H7Z" />
            @break
        @case('bolt')
            <path d="M13 2.5 4.5 13.5H11L10 21.5 19.5 10H13l0-7.5Z" />
            @break
        @case('spark')
        @case('sparkles')
            <path d="M12 3.5 13.6 9l5.5 1.6-5.5 1.6L12 17.7l-1.6-5.5L4.9 10.6 10.4 9 12 3.5Z" />
            <path d="M19 15.5l.8 2.2 2.2.8-2.2.8L19 21.5l-.8-2.2-2.2-.8 2.2-.8.8-2.2Z" />
            @break
        @case('shield')
            <path d="M12 3 5 6v5.5c0 4.2 2.9 7.6 7 9.5 4.1-1.9 7-5.3 7-9.5V6l-7-3Z" />
            <path d="m9 12 2 2 4-4.5" />
            @break
        @case('gauge')
            <path d="M4.5 17a8 8 0 1 1 15 0" />
            <path d="m12 13 3.5-3.5M12 17.5h.01" />
            @break
        @case('cart')
            <path d="M3 4h2l2.2 11.2a1.8 1.8 0 0 0 1.8 1.4h8.3a1.8 1.8 0 0 0 1.8-1.5L20.5 7H6" />
            <circle cx="9.5" cy="20" r="1.2" />
            <circle cx="17.5" cy="20" r="1.2" />
            @break
        @case('layout')
            <rect x="3" y="4" width="18" height="16" rx="2.5" />
            <path d="M3 9h18M9 20V9" />
            @break
        @case('api')
            <rect x="3" y="4" width="18" height="6" rx="2" />
            <rect x="3" y="14" width="18" height="6" rx="2" />
            <path d="M7 7h.01M7 17h.01" />
            @break
        @case('server')
            <rect x="3" y="4" width="18" height="6.5" rx="2" />
            <rect x="3" y="13.5" width="18" height="6.5" rx="2" />
            <path d="M7 7.25h.01M7 16.75h.01M11 7.25h4M11 16.75h4" />
            @break
        @case('check')
            <path d="m4.5 12.5 5 5 10-11" />
            @break
        @case('check-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="m8 12 2.7 2.7L16.5 9" />
            @break
        @case('quote')
            <path d="M9.5 6.5C6.5 8 5 10.5 5 13.5v4h5v-5H7.5c0-2 .8-3.5 2.7-4.5L9.5 6.5ZM19 6.5c-3 1.5-4.5 4-4.5 7v4h5v-5H17c0-2 .8-3.5 2.7-4.5L19 6.5Z" />
            @break
        @case('star')
            <path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.3-4.1 5.9-.9L12 3.5Z" fill="currentColor" stroke="none" />
            @break
        @case('calendar')
            <rect x="3.5" y="5" width="17" height="16" rx="2.5" />
            <path d="M8 3v4M16 3v4M3.5 10h17" />
            @break
        @case('briefcase')
            <rect x="3" y="7" width="18" height="13" rx="2.5" />
            <path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7M3 12.5h18" />
            @break
        @case('folder')
            <path d="M3.5 6.5A1.5 1.5 0 0 1 5 5h4l2 2.5h8a1.5 1.5 0 0 1 1.5 1.5v8A1.5 1.5 0 0 1 19 18.5H5A1.5 1.5 0 0 1 3.5 17V6.5Z" />
            @break
        @case('pen')
            <path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3ZM14 6.5l3 3" />
            @break
        @case('grid')
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
            @break
        @case('filter')
            <path d="M4 6h16M7 12h10M10 18h4" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="6.5" />
            <path d="m16 16 4.5 4.5" />
            @break
        @case('moon')
            <path d="M20 14.5A8 8 0 0 1 9.5 4a8.2 8.2 0 1 0 10.5 10.5Z" />
            @break
        @case('sun')
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2.5v2M12 19.5v2M4.5 4.5l1.4 1.4M18.1 18.1l1.4 1.4M2.5 12h2M19.5 12h2M4.5 19.5l1.4-1.4M18.1 5.9l1.4-1.4" />
            @break
        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('trash')
            <path d="M4 7h16M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M6.5 7l.8 12a1.5 1.5 0 0 0 1.5 1.4h6.4a1.5 1.5 0 0 0 1.5-1.4l.8-12M10 11v6M14 11v6" />
            @break
        @case('edit')
            <path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('logout')
            <path d="M14 8V5a1.5 1.5 0 0 0-1.5-1.5h-7A1.5 1.5 0 0 0 4 5v14a1.5 1.5 0 0 0 1.5 1.5h7A1.5 1.5 0 0 0 14 19v-3M10 12h11m-4-4 4 4-4 4" />
            @break
        @case('user')
            <circle cx="12" cy="8" r="4" />
            <path d="M4.5 20.5a7.5 7.5 0 0 1 15 0" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path d="M19 12a7 7 0 0 0-.1-1.2l2-1.5-2-3.4-2.3 1a7 7 0 0 0-2-1.2L14.2 3h-4.4l-.4 2.7a7 7 0 0 0-2 1.2l-2.3-1-2 3.4 2 1.5A7 7 0 0 0 5 12c0 .4 0 .8.1 1.2l-2 1.5 2 3.4 2.3-1a7 7 0 0 0 2 1.2l.4 2.7h4.4l.4-2.7a7 7 0 0 0 2-1.2l2.3 1 2-3.4-2-1.5c.1-.4.1-.8.1-1.2Z" />
            @break
        @case('link')
            <path d="M10 13.5a4.5 4.5 0 0 0 6.4 0l2.1-2.1a4.5 4.5 0 0 0-6.4-6.4L11 6.1" />
            <path d="M14 10.5a4.5 4.5 0 0 0-6.4 0l-2.1 2.1a4.5 4.5 0 0 0 6.4 6.4l1.1-1.1" />
            @break
        @case('terminal')
            <rect x="3" y="4" width="18" height="16" rx="2.5" />
            <path d="m7 9 3 3-3 3M13 15h4" />
            @break
        @case('git')
            <circle cx="6" cy="6" r="2.5" />
            <circle cx="18" cy="18" r="2.5" />
            <circle cx="6" cy="18" r="2.5" />
            <path d="M6 8.5v7M8.5 6H14a4 4 0 0 1 4 4v5.5" />
            @break
        @case('docker')
            <path d="M3 11h5V7H3v4Zm6 0h5V7H9v4Zm6 0h5V7h-5v4ZM3 16h18a7 7 0 0 1-7 4H8a5 5 0 0 1-5-4Z" />
            @break
        @case('pipeline')
            <circle cx="6" cy="6" r="2" />
            <circle cx="18" cy="18" r="2" />
            <path d="M6 8v4a4 4 0 0 0 4 4h6" />
            <path d="m13 13 3 3-3 3" />
            @break
        @case('vue')
            <path d="M2.5 5h4L12 15l5.5-10h4L12 21 2.5 5Z" />
            <path d="M6.5 5h3.2L12 9.2 14.3 5h3.2" />
            @break
        @case('wind')
            <path d="M3 8h10a3 3 0 1 0-3-3M3 12h15a3 3 0 1 1-3 3M3 16h7a2.5 2.5 0 1 1-2.5 2.5" />
            @break
        @case('layers')
            <path d="m12 3 9 5-9 5-9-5 9-5Z" />
            <path d="m3 12 9 5 9-5M3 16l9 5 9-5" />
            @break
        @case('php')
            <path d="M4 8h4a2.5 2.5 0 0 1 0 5H6v3H4V8Zm2 3h2M13 8h4a2.5 2.5 0 0 1 0 5h-2v3h-2V8Zm2 3h2M20 8h-2v8h2a2.5 2.5 0 0 0 0-5h-1" />
            @break
        @case('laravel')
            <path d="M4 5v10l5-3V5L4 5ZM4 15l5-3 5 3v5l-5-3-5 3v-5ZM14 15l5-3V7l-5-3v11Z" />
            @break
        @case('message')
            <path d="M4 5.5h16a1.5 1.5 0 0 1 1.5 1.5v9a1.5 1.5 0 0 1-1.5 1.5h-8L6 21v-3.5H4A1.5 1.5 0 0 1 2.5 16V7A1.5 1.5 0 0 1 4 5.5Z" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8h.01M11 12h1v4h1" />
    @endswitch
</svg>
