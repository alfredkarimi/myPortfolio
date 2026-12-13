<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in — {{ config('app.name') }}</title>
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
<body class="antialiased">
<div class="auth-shell">
    <div class="hero-glow hero-glow--one"></div>
    <div class="hero-glow hero-glow--two"></div>

    <div class="relative grid w-full max-w-4xl overflow-hidden rounded-[2rem] border border-[var(--line)] bg-[var(--surface)] shadow-2xl backdrop-blur-2xl lg:grid-cols-2">
        <div class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#141a3d] via-[#2a1550] to-[#0b1024] p-10 text-white lg:flex">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_10%,rgba(129,140,248,.35),transparent_55%),radial-gradient(circle_at_80%_90%,rgba(56,189,248,.25),transparent_55%)]"></div>
            <div class="relative">
                <span class="brand-mark">MAK</span>
                <h1 class="mt-8 font-display text-3xl font-extrabold leading-tight tracking-tight">Welcome back to the studio.</h1>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-white/70">Manage projects, writing, messages and the little details that make the portfolio feel alive.</p>
            </div>
            <div class="relative flex items-center gap-2 text-[0.68rem] text-white/60">
                <span class="status-dot"></span> Secure administrator access
            </div>
        </div>

        <div class="p-8 sm:p-10">
            <a href="{{ route('home') }}" class="link-arrow"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back to website</a>
            <h2 class="mt-6 font-display text-2xl font-bold tracking-tight">Sign in</h2>
            <p class="mt-1.5 text-sm text-[var(--muted)]">Use your administrator credentials to continue.</p>

            @if($errors->any())
                <div class="alert alert-error mt-5" role="alert">
                    <x-icon name="close" class="mt-0.5 h-4 w-4 flex-shrink-0" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                @csrf
                <div>
                    <label for="email" class="field-label">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" placeholder="admin@example.com" autocomplete="email" required autofocus>
                </div>
                <div>
                    <label for="password" class="field-label">Password</label>
                    <input id="password" name="password" type="password" class="input" placeholder="••••••••" autocomplete="current-password" required>
                </div>
                <label class="flex items-center gap-2.5 text-xs text-[var(--muted)]">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[var(--line-strong)] text-[var(--primary)]">
                    Keep me signed in
                </label>
                <button type="submit" class="btn btn-primary w-full">Sign in <x-icon name="arrow-right" class="h-4 w-4" /></button>
            </form>

            <p class="mt-6 text-center text-[0.7rem] text-[var(--muted)]">Protected area · Unauthorised access is prohibited.</p>
        </div>
    </div>
</div>
</body>
</html>
