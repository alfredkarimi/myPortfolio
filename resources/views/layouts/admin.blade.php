@php
    use App\Models\ContactMessage;
    $unread = ContactMessage::query()->unread()->count();
    $navGroups = [
        'Overview' => [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ],
        'Content' => [
            ['route' => 'admin.projects.index', 'label' => 'Projects', 'icon' => 'folder'],
            ['route' => 'admin.posts.index', 'label' => 'Blog posts', 'icon' => 'pen'],
            ['route' => 'admin.post-categories.index', 'label' => 'Blog categories', 'icon' => 'layers'],
            ['route' => 'admin.tags.index', 'label' => 'Tags', 'icon' => 'link'],
            ['route' => 'admin.categories.index', 'label' => 'Project categories', 'icon' => 'grid'],
        ],
        'Portfolio' => [
            ['route' => 'admin.skills.index', 'label' => 'Skills', 'icon' => 'bolt'],
            ['route' => 'admin.services.index', 'label' => 'Services', 'icon' => 'sparkles'],
            ['route' => 'admin.experiences.index', 'label' => 'Experience', 'icon' => 'briefcase'],
            ['route' => 'admin.educations.index', 'label' => 'Education', 'icon' => 'calendar'],
            ['route' => 'admin.certifications.index', 'label' => 'Certifications', 'icon' => 'shield'],
            ['route' => 'admin.testimonials.index', 'label' => 'Testimonials', 'icon' => 'quote'],
        ],
        'Site' => [
            ['route' => 'admin.messages.index', 'label' => 'Messages', 'icon' => 'mail', 'badge' => $unread],
            ['route' => 'admin.social-links.index', 'label' => 'Social links', 'icon' => 'link'],
            ['route' => 'admin.profile.edit', 'label' => 'Profile', 'icon' => 'user'],
            ['route' => 'admin.settings.edit', 'label' => 'Settings', 'icon' => 'settings'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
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
</head>
<body class="antialiased admin-body">
<div class="admin-shell" x-data="{ sidebar: false }">
    <div class="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm lg:hidden" x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false"></div>

    <aside class="admin-sidebar" :class="{ 'is-open': sidebar }">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="admin-brand-mark">AM</span>
                <span>
                    <span class="block font-display text-sm font-bold leading-none text-white">Studio</span>
                    <span class="block pt-1 text-[0.58rem] font-medium uppercase tracking-[0.22em] text-[#8a8a8a]">Admin panel</span>
                </span>
            </a>
            <button type="button" class="admin-icon-btn lg:hidden" @click="sidebar = false" aria-label="Close sidebar">
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>

        <nav class="mt-10 space-y-7" aria-label="Admin">
            @foreach($navGroups as $index => $items)
                <div>
                    <p class="admin-nav-group">{{ sprintf('%02d', $loop->iteration) }} / {{ $index }}</p>
                    <div class="mt-3 space-y-1">
                        @foreach($items as $item)
                            <a href="{{ route($item['route']) }}" class="admin-nav-link {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'is-active' : '' }}" @click="sidebar = false">
                                <x-icon :name="$item['icon']" class="h-4 w-4" />
                                <span class="flex-1">{{ $item['label'] }}</span>
                                @if(! empty($item['badge']))
                                    <span class="admin-nav-badge">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        <div class="mt-8 border-t border-[#2a2a2c] pt-5">
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                <x-icon name="eye" class="h-4 w-4" /> View website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-nav-link w-full text-left">
                    <x-icon name="logout" class="h-4 w-4" /> Sign out
                </button>
            </form>
        </div>
    </aside>

    <div class="min-w-0">
        <header class="admin-topbar">
            <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-10">
                <div class="flex items-center gap-3">
                    <button type="button" class="admin-icon-btn lg:hidden" @click="sidebar = true" aria-label="Open sidebar">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div>
                        <p class="text-[0.62rem] font-semibold uppercase tracking-[0.24em] text-[#8a8a8a]">Admin workspace</p>
                        <h1 class="mt-1 font-display text-lg font-bold tracking-tight text-white">@yield('heading', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <button type="button" class="admin-icon-btn" x-data="themeToggle" @click="toggle()" aria-label="Toggle theme">
                        <x-icon name="moon" class="h-4 w-4" x-show="theme === 'dark'" />
                        <x-icon name="sun" class="h-4 w-4" x-show="theme === 'light'" x-cloak />
                    </button>
                    <div class="hidden items-center gap-3 rounded-2xl border border-[#2f2f31] bg-[#1c1c1e] px-3 py-2 sm:flex">
                        <span class="admin-avatar">{{ str(auth()->user()->name)->explode(' ')->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}</span>
                        <div class="leading-tight">
                            <p class="text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="text-[0.62rem] uppercase tracking-[0.14em] text-[#8a8a8a]">Administrator</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @if(session('status'))
            <div class="px-4 pt-4 sm:px-6 lg:px-10" data-toast>
                <div class="alert alert-success">
                    <x-icon name="check-circle" class="mt-0.5 h-4 w-4 flex-shrink-0" />
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        <main class="admin-main">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
