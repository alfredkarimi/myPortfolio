@extends('layouts.public')

@php
    use App\Models\Setting;
@endphp

@section('content')
<section class="hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="hero-glow hero-glow--one"></div>
    <div class="hero-glow hero-glow--two"></div>

    <div class="container-wide relative">
        <div class="hero-content hero-content--compact fade-seq">
            <span class="pill pill--accent">
                <span class="status-dot"></span>
                {{ Setting::get('hero_badge', $profile->availability) }}
            </span>

            <h1 class="hero-name hero-name--compact">
                <span class="split-line"><span style="--line-delay: 120ms">MUGO ALFRED</span></span>
                <span class="split-line"><span class="text-gradient" style="--line-delay: 280ms">KARIMI</span></span>
            </h1>

            <p class="hero-headline">“{{ $profile->tagline ?? 'Transforming Ideas Into Innovative Digital Experiences.' }}”</p>
            <p class="hero-copy">{{ Str::limit($profile->bio, 170) }}</p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">
                    View work <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
                <a href="{{ route('contact.show') }}" class="btn btn-secondary">
                    Let’s talk <x-icon name="message" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-7 flex flex-wrap items-center gap-5">
                <x-social-links :links="$socialLinks" />
                <span class="hidden h-6 w-px bg-[var(--line-strong)] sm:block"></span>
                <span class="flex items-center gap-2 text-xs text-[var(--muted)]">
                    <x-icon name="map-pin" class="h-3.5 w-3.5 text-[var(--primary)]" />
                    {{ $profile->location }}
                </span>
            </div>

            <div class="hero-stats hero-stats--compact">
                <div>
                    <div class="stat-value">{{ $stats['years'] }}<span class="text-gradient">+</span></div>
                    <div class="stat-label">Years</div>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['projects'] }}<span class="text-gradient">+</span></div>
                    <div class="stat-label">Projects</div>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['skills'] }}<span class="text-gradient">+</span></div>
                    <div class="stat-label">Skills</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container-wide">
        <div class="grid gap-4 md:grid-cols-3" data-reveal>
            @foreach([
                ['route' => route('about'), 'eyebrow' => 'About', 'title' => 'The person behind the code', 'copy' => 'My approach, values, and how I turn ideas into reliable products.'],
                ['route' => route('skills'), 'eyebrow' => 'Skills', 'title' => 'Tools I build with', 'copy' => 'A practical stack focused on Laravel, APIs, and polished interfaces.'],
                ['route' => route('experience'), 'eyebrow' => 'Experience', 'title' => 'Where I’ve delivered', 'copy' => 'Real work across products, teams, and business problems.'],
            ] as $item)
                <a href="{{ $item['route'] }}" class="card card--hover group p-6">
                    <span class="eyebrow">{{ $item['eyebrow'] }}</span>
                    <h2 class="mt-4 font-display text-xl font-bold tracking-tight">{{ $item['title'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">{{ $item['copy'] }}</p>
                    <span class="link-arrow mt-5">Explore <x-icon name="arrow-right" class="h-3.5 w-3.5" /></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--alt section--tight">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading
                eyebrow="Experience"
                title="Where I’ve <span class='text-gradient'>delivered</span>."
                lead="Hands-on roles and real results across products and teams."
            />
            <a href="{{ route('experience') }}" class="btn btn-secondary btn-sm">View experience <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
        </div>

        <div class="mt-8 grid gap-5 lg:grid-cols-2">
            @foreach($featuredProjects as $experience)
                <article class="card card--hover p-6" data-reveal style="--reveal-delay: {{ $loop->index * 60 }}ms">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="eyebrow">{{ $experience->company }}</p>
                            <h3 class="mt-3 font-display text-lg font-bold tracking-tight">{{ $experience->title }}</h3>
                        </div>
                        <span class="pill">{{ $experience->period() }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-[var(--muted)]">{{ Str::limit($experience->description, 140) }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading
                eyebrow="Services"
                title="How I can <span class='text-gradient'>help</span>."
                lead="Focused, practical support from idea to launch."
            />
            <a href="{{ route('about') }}" class="btn btn-secondary btn-sm">About me <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach($services as $service)
                <x-service-card :service="$service" :delay="$loop->index * 60" />
            @endforeach
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container-wide">
        <div class="cta-panel" data-reveal="scale">
            <div class="relative grid items-center gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <span class="eyebrow">Let’s collaborate</span>
                    <h2 class="section-title mt-4">{{ Setting::get('cta_heading', 'Have a project in mind? Let’s build it well.') }}</h2>
                    <p class="section-lead max-w-xl">{{ Setting::get('cta_text', 'Share your idea and I’ll help shape it into a clear, reliable product.') }}</p>
                </div>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="{{ route('contact.show') }}" class="btn btn-primary">Start a project <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="mailto:{{ $profile->email }}" class="btn btn-secondary">Email me <x-icon name="mail" class="h-4 w-4" /></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
