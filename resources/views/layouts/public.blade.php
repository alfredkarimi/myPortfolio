@php
    use App\Models\Setting;

    $metaTitle = trim($__env->yieldContent('title')) ?: ($profile->name ? $profile->name.' — '.$profile->title : config('app.name'));
    $metaDescription = trim($__env->yieldContent('description')) ?: Setting::get('seo_description', $profile->bio);
    $metaKeywords = Setting::get('seo_keywords');
    $metaImage = trim($__env->yieldContent('og_image')) ?: asset('images/og-cover.svg');
    $homeUrl = route('home');
    $current = match (true) {
        request()->routeIs('home') => 'home',
        request()->routeIs('about') => 'about',
        request()->routeIs('skills') => 'skills',
        request()->routeIs('experience') => 'experience',
        request()->routeIs('contact.*') => 'contact',
        request()->routeIs('resume') => 'resume',
        default => '',
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($metaDescription), 170) }}">
    @if($metaKeywords)
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <meta name="author" content="{{ $profile->name }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($metaDescription), 170) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $profile->name }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($metaDescription), 170) }}">
    <meta name="twitter:image" content="{{ $metaImage }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var stored = localStorage.getItem('portfolio-theme');
                if (stored === 'light') document.documentElement.classList.add('light');
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Person",
        "name": @json($profile->name),
        "jobTitle": @json($profile->title),
        "url": @json($homeUrl),
        "email": @json($profile->email ? 'mailto:'.$profile->email : null),
        "address": { "@@type": "PostalAddress", "addressLocality": @json($profile->location) },
        "sameAs": @json(collect($socialLinks)->pluck('url')->all())
    }
    </script>
</head>
<body class="antialiased">
    <div class="scroll-progress" aria-hidden="true"></div>

    <header class="site-header" x-data="{ open: false }">
        <div class="container-wide flex nav-height items-center justify-between gap-4">
            <a href="{{ $homeUrl }}" class="flex items-center gap-3" aria-label="{{ $profile->name }} — home">
                <span class="brand-mark">AM</span>
                <span class="hidden sm:block">
                    <span class="block font-display text-sm font-bold leading-none tracking-tight">{{ $profile->name }}</span>
                    <span class="mono block pt-1 text-[0.58rem] uppercase tracking-[0.18em] text-[var(--muted)]">{{ $profile->title }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary">
                <a href="{{ route('home') }}" class="nav-link {{ $current === 'home' ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link {{ $current === 'about' ? 'is-active' : '' }}">About</a>
                <a href="{{ route('skills') }}" class="nav-link {{ $current === 'skills' ? 'is-active' : '' }}">Skills</a>
                <a href="{{ route('experience') }}" class="nav-link {{ $current === 'experience' ? 'is-active' : '' }}">Experience</a>
                <a href="{{ route('contact.show') }}" class="nav-link {{ $current === 'contact' ? 'is-active' : '' }}">Contact</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    class="icon-btn"
                    x-data="themeToggle"
                    @click="toggle()"
                    :aria-label="theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme'"
                    :title="theme === 'dark' ? 'Light mode' : 'Dark mode'"
                >
                    <x-icon name="moon" class="h-4 w-4" x-show="theme === 'dark'" />
                    <x-icon name="sun" class="h-4 w-4" x-show="theme === 'light'" x-cloak />
                </button>

                <a href="{{ route('resume') }}" class="btn btn-secondary btn-sm hidden md:inline-flex">
                    <x-icon name="download" class="h-3.5 w-3.5" /> Resume
                </a>

                <button type="button" class="icon-btn lg:hidden" @click="open = true" aria-label="Open menu">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
            </div>
        </div>

        <div
            class="mobile-drawer lg:hidden"
            x-show="open"
            x-cloak
            x-transition.opacity
            role="dialog"
            aria-modal="true"
            aria-label="Mobile navigation"
            @keydown.escape.window="open = false"
        >
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-3">
                    <span class="brand-mark">AM</span>
                    <span class="font-display text-sm font-bold">{{ $profile->name }}</span>
                </span>
                <button type="button" class="icon-btn" @click="open = false" aria-label="Close menu">
                    <x-icon name="close" class="h-5 w-5" />
                </button>
            </div>

            <nav class="mt-8 flex flex-col" aria-label="Mobile">
                <a href="{{ route('home') }}" class="mobile-link" @click="open = false">Home <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
                <a href="{{ route('about') }}" class="mobile-link" @click="open = false">About <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
                <a href="{{ route('skills') }}" class="mobile-link" @click="open = false">Skills <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
                <a href="{{ route('experience') }}" class="mobile-link" @click="open = false">Experience <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
                <a href="{{ route('contact.show') }}" class="mobile-link" @click="open = false">Contact <x-icon name="arrow-up-right" class="h-4 w-4" /></a>
            </nav>

            <div class="mt-auto space-y-4">
                <a href="{{ route('resume') }}" class="btn btn-primary w-full" @click="open = false">
                    <x-icon name="download" class="h-4 w-4" /> View resume
                </a>
                <x-social-links :links="$socialLinks" class="justify-center" />
            </div>
        </div>
    </header>

    @if(session('status'))
        <div class="fixed left-1/2 top-24 z-50 w-[min(92vw,28rem)] -translate-x-1/2" data-toast role="status">
            <div class="alert alert-success glass shadow-lg">
                <x-icon name="check-circle" class="mt-0.5 h-4 w-4 flex-shrink-0" />
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container-wide">
            <div class="grid gap-12 lg:grid-cols-[1.4fr_0.8fr_0.8fr_1fr]">
                <div>
                    <a href="{{ $homeUrl }}" class="flex items-center gap-3">
                        <span class="brand-mark">MAK</span>
                        <span class="font-display text-base font-bold tracking-tight">{{ $profile->name }}</span>
                    </a>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-[var(--muted)]">{{ Setting::get('footer_text', $profile->bio) }}</p>
                    <div class="mt-6">
                        <x-social-links :links="$socialLinks" />
                    </div>
                </div>

                <div>
                    <h3 class="eyebrow">Explore</h3>
                    <ul class="mt-5 space-y-3">
                        <li><a href="{{ route('about') }}" class="footer-link">About</a></li>
                        <li><a href="{{ route('skills') }}" class="footer-link">Skills</a></li>
                        <li><a href="{{ route('experience') }}" class="footer-link">Experience</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="eyebrow">More</h3>
                    <ul class="mt-5 space-y-3">
                        <li><a href="{{ route('resume') }}" class="footer-link">Résumé</a></li>
                        <li><a href="{{ route('contact.show') }}" class="footer-link">Contact</a></li>
                        <li><a href="{{ route('blog.index') }}" class="footer-link">Journal</a></li>
                        <li><a href="{{ route('home') }}" class="footer-link">Home</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="eyebrow">Get in touch</h3>
                    <ul class="mt-5 space-y-3 text-sm text-[var(--muted)]">
                        @if($profile->email)
                            <li><a href="mailto:{{ $profile->email }}" class="footer-link"><x-icon name="mail" class="h-3.5 w-3.5" /> {{ $profile->email }}</a></li>
                        @endif
                        @if($profile->phone)
                            <li><a href="tel:{{ preg_replace('/\s+/', '', $profile->phone) }}" class="footer-link"><x-icon name="phone" class="h-3.5 w-3.5" /> {{ $profile->phone }}</a></li>
                        @endif
                        <li>
                            <a href="https://wa.me/254106068978" class="footer-link" target="_blank" rel="noopener noreferrer">
                                <x-icon name="whatsapp" class="h-3.5 w-3.5" /> WhatsApp
                            </a>
                        </li>
                        @if($profile->location)
                            <li class="flex items-center gap-2"><x-icon name="map-pin" class="h-3.5 w-3.5 text-[var(--primary)]" /> {{ $profile->location }}</li>
                        @endif
                    </ul>
                    <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-[var(--line)] bg-[var(--surface-muted)] px-3 py-1.5 text-[0.68rem] text-[var(--muted-strong)]">
                        <span class="status-dot"></span> {{ Setting::get('availability', $profile->availability) }}
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-[var(--line)] pt-6 text-[0.72rem] text-[var(--muted)] md:flex-row">
                <p>© {{ now()->year }} {{ $profile->name }}. Crafted with care in {{ $profile->location ?? 'Nairobi' }}.</p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('privacy') }}" class="footer-link">Privacy</a>
                    <a href="{{ route('terms') }}" class="footer-link">Terms</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="footer-link">Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </footer>

    <a
        href="https://wa.me/254106068978"
        class="whatsapp-float"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat on WhatsApp"
        title="Chat on WhatsApp"
    >
        <x-icon name="whatsapp" class="h-6 w-6" />
    </a>
</body>
</html>
