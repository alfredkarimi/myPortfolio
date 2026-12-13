@extends('layouts.public')

@php
    use App\Models\Setting;
    $categoryNames = $categories->pluck('name')->all();
@endphp

@section('content')
<section id="home" class="hero">
    <div class="hero-bg" aria-hidden="true"></div>
    <div class="hero-glow hero-glow--one"></div>
    <div class="hero-glow hero-glow--two"></div>
    <div class="hero-glow hero-glow--three"></div>

    <div class="container-wide relative">
        <div class="hero-content fade-seq">
            <span class="pill pill--accent">
                <span class="status-dot"></span>
                {{ Setting::get('hero_badge', $profile->availability) }}
            </span>

            <h1 class="hero-name">
                <span class="split-line"><span style="--line-delay: 120ms">MUGO ALFRED</span></span>
                <span class="split-line"><span class="text-gradient" style="--line-delay: 280ms">KARIMI</span></span>
            </h1>

            <p class="hero-headline">“{{ $profile->tagline ?? 'Transforming Ideas Into Innovative Digital Experiences.' }}”</p>

            <p class="hero-copy">
                {{ $profile->bio }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">
                    Explore my work <x-icon name="arrow-up-right" class="h-4 w-4" />
                </a>
                <a href="#contact" class="btn btn-secondary">
                    Let’s talk <x-icon name="message" class="h-4 w-4" />
                </a>
                <a href="{{ route('resume') }}" class="btn btn-ghost">
                    View résumé <x-icon name="download" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-5">
                <x-social-links :links="$socialLinks" />
                <span class="hidden h-6 w-px bg-[var(--line-strong)] sm:block"></span>
                <span class="flex items-center gap-2 text-xs text-[var(--muted)]">
                    <x-icon name="map-pin" class="h-3.5 w-3.5 text-[var(--primary)]" />
                    {{ $profile->location }}
                </span>
            </div>

            <div class="hero-stats">
                <div>
                    <div class="stat-value">{{ $stats['years'] }}<span class="text-gradient">+</span></div>
                    <div class="stat-label">Years experience</div>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['projects'] }}<span class="text-gradient">+</span></div>
                    <div class="stat-label">Projects shipped</div>
                </div>
                <div>
                    <div class="stat-value">{{ $stats['skills'] }}<span class="text-gradient">+</span></div>
                    <div class="stat-label">Tools mastered</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--tight" aria-label="Technologies">
    <div class="container-wide">
        <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
            <span class="eyebrow">Trusted toolkit</span>
            <span class="mono text-[0.62rem] uppercase tracking-[0.16em] text-[var(--muted)]">Engineered for reliability</span>
        </div>
        <div class="marquee" data-reveal>
            <div class="marquee-track">
                @foreach(['Laravel' => 'laravel', 'PHP 8' => 'php', 'MySQL' => 'database', 'PostgreSQL' => 'database', 'Redis' => 'bolt', 'Tailwind CSS' => 'wind', 'Alpine.js' => 'sparkles', 'Vue.js' => 'vue', 'Docker' => 'docker', 'AWS' => 'cloud', 'Git' => 'git', 'Linux' => 'terminal'] as $name => $icon)
                    <span class="tech-item"><x-icon :name="$icon" class="h-4 w-4" /> {{ $name }}</span>
                @endforeach
                @foreach(['Laravel' => 'laravel', 'PHP 8' => 'php', 'MySQL' => 'database', 'PostgreSQL' => 'database', 'Redis' => 'bolt', 'Tailwind CSS' => 'wind', 'Alpine.js' => 'sparkles', 'Vue.js' => 'vue', 'Docker' => 'docker', 'AWS' => 'cloud', 'Git' => 'git', 'Linux' => 'terminal'] as $name => $icon)
                    <span class="tech-item" aria-hidden="true"><x-icon :name="$icon" class="h-4 w-4" /> {{ $name }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="about" class="section section--alt">
    <div class="container-wide">
        <div class="max-w-4xl" data-reveal>
            <x-section-heading
                eyebrow="About me"
                title="Engineering clarity into every <span class='text-gradient'>layer</span>."
            />
            <div class="mt-6 grid gap-4 text-[0.98rem] leading-relaxed text-[var(--muted)] md:grid-cols-2 md:gap-8">
                <p>{{ $profile->about }}</p>
                <p>My approach is simple: understand the problem deeply, design the smallest coherent system, then refine the details until the experience feels effortless. I value clear communication, honest timelines and code that the next engineer will thank me for.</p>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach([
                    ['icon' => 'layers', 'title' => 'Clean architecture', 'copy' => 'Maintainable systems with clear boundaries.'],
                    ['icon' => 'sparkles', 'title' => 'Product mindset', 'copy' => 'Decisions anchored in real user value.'],
                    ['icon' => 'shield', 'title' => 'Built to last', 'copy' => 'Secure, tested and performance-aware.'],
                ] as $item)
                    <div class="card p-5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
                            <x-icon :name="$item['icon']" class="h-4 w-4" />
                        </span>
                        <h3 class="mt-4 font-display text-sm font-semibold">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-[var(--muted)]">{{ $item['copy'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-10 grid grid-cols-2 gap-6 border-t border-[var(--line)] pt-8 sm:grid-cols-4">
                @foreach([
                    ['value' => $stats['projects'].'+', 'label' => 'Projects delivered'],
                    ['value' => '30+', 'label' => 'Happy clients'],
                    ['value' => $stats['skills'].'+', 'label' => 'Technologies'],
                    ['value' => $stats['years'].'+', 'label' => 'Years crafting'],
                ] as $stat)
                    <div>
                        <div class="stat-value text-gradient">{{ $stat['value'] }}</div>
                        <div class="stat-label mt-1">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="skills" class="section">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading
                eyebrow="Capabilities"
                title="A toolkit built for <span class='text-gradient'>serious products</span>."
                lead="From database design to the smallest interaction detail, I work across the stack to deliver experiences that are fast, accessible and dependable."
            />
            <a href="{{ route('contact.show') }}" class="btn btn-secondary btn-sm no-print">Discuss a project <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach($skills as $category => $group)
                <div class="card p-7" data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-[rgba(129,140,248,.25)] bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
                                <x-icon :name="$loop->first ? 'server' : ($loop->index === 1 ? 'layout' : 'settings')" class="h-4 w-4" />
                            </span>
                            <h3 class="font-display text-base font-bold tracking-tight">{{ $category }}</h3>
                        </div>
                        <span class="mono text-[0.62rem] uppercase tracking-[0.14em] text-[var(--muted)]">{{ $group->count() }} skills</span>
                    </div>

                    <div class="mt-6">
                        @foreach($group as $skill)
                            <div class="skill-row">
                                <div class="skill-head">
                                    <span class="skill-name">
                                        <x-icon :name="$skill->icon ?: 'code'" class="h-3.5 w-3.5" />
                                        {{ $skill->name }}
                                    </span>
                                    <span class="skill-pct">{{ $skill->proficiency }}%</span>
                                </div>
                                <div class="skill-bar" role="presentation">
                                    <span style="--level: {{ $skill->proficiency }}%"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="services" class="section section--alt">
    <div class="container-wide">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-start">
            <div class="lg:sticky lg:top-28" data-reveal="left">
                <x-section-heading
                    eyebrow="Services"
                    title="How I can <span class='text-gradient'>help you</span>."
                    lead="Focused engagements that solve real problems — whether you are launching, scaling or rescuing a product."
                />
                <div class="mt-8 card p-6">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
                            <x-icon name="message" class="h-4 w-4" />
                        </span>
                        <div>
                            <p class="font-display text-sm font-semibold">Not sure what you need?</p>
                            <p class="text-xs text-[var(--muted)]">Let’s figure it out together.</p>
                        </div>
                    </div>
                    <a href="{{ route('contact.show') }}" class="btn btn-primary btn-sm mt-5 w-full">Book a discovery call <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                @foreach($services as $service)
                    <x-service-card :service="$service" :delay="$loop->index * 60" />
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="work" class="section">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading
                eyebrow="Selected work"
                title="Built with <span class='text-gradient'>intention</span>."
                lead="A real-world solution shaped by a practical business problem and delivered with care."
            />
            <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm">View project <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
        </div>

        <div class="mt-10" x-data="projectGallery('All')">
            <div class="flex flex-wrap gap-2" data-reveal>
                <button type="button" class="filter-btn" :class="{ 'is-active': active === 'All' }" @click="select('All')">All work</button>
                @foreach($categories as $category)
                    <button type="button" class="filter-btn" :class="{ 'is-active': active === @js($category->name) }" @click="select(@js($category->name))">{{ $category->name }}</button>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($featuredProjects as $project)
                    <div
                        x-show="show(@js($project->category?->name))"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200 absolute"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                    >
                        <x-project-card :project="$project" :delay="$loop->index * 70" />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="experience" class="section section--alt">
    <div class="container-wide">
        <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
            <div>
                <x-section-heading
                    eyebrow="Experience"
                    title="A path of steady <span class='text-gradient'>craft</span>."
                    lead="Six years of shipping production software across SaaS, commerce, civic technology and developer platforms."
                />

                <div class="timeline mt-10">
                    @foreach($experiences as $experience)
                        <div class="timeline-item card p-6" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-display text-base font-bold tracking-tight">{{ $experience->title }}</h3>
                                    <p class="mt-1 text-sm text-[var(--primary)]">{{ $experience->company }}@if($experience->location) · <span class="text-[var(--muted)]">{{ $experience->location }}</span>@endif</p>
                                </div>
                                <span class="pill {{ $experience->is_current ? 'pill--accent' : '' }}">{{ $experience->period() }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-[var(--muted)]">{{ $experience->description }}</p>
                            <x-tech-tags :items="$experience->techList()" class="mt-4" />
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="card p-7" data-reveal="right">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
                            <x-icon name="calendar" class="h-4 w-4" />
                        </span>
                        <h3 class="font-display text-base font-bold">Education</h3>
                    </div>
                    <div class="mt-6 space-y-5">
                        @foreach($educations as $education)
                            <div class="border-l border-[var(--line-strong)] pl-4">
                                <p class="font-display text-sm font-semibold">{{ $education->degree }}</p>
                                <p class="mt-1 text-xs text-[var(--muted)]">{{ $education->institution }}</p>
                                <p class="mono mt-1 text-[0.6rem] uppercase tracking-[0.12em] text-[var(--primary)]">{{ $education->period() }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card p-7" data-reveal="right" style="--reveal-delay: 120ms">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[rgba(234,88,12,.12)] text-[var(--primary)]">
                            <x-icon name="shield" class="h-4 w-4" />
                        </span>
                        <h3 class="font-display text-base font-bold">Certifications</h3>
                    </div>
                    <ul class="mt-6 space-y-4">
                        @foreach($certifications as $certification)
                            <li class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-medium">{{ $certification->name }}</p>
                                    <p class="mt-0.5 text-xs text-[var(--muted)]">{{ $certification->issuer }}</p>
                                </div>
                                <span class="mono text-[0.6rem] uppercase tracking-[0.12em] text-[var(--muted)]">{{ $certification->issued_at?->format('Y') }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('resume') }}" class="link-arrow mt-6">View full résumé <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="testimonials" class="section">
    <div class="container-wide">
        <x-section-heading
            align="center"
            eyebrow="Kind words"
            title="Trusted by teams who <span class='text-gradient'>care about quality</span>."
        />

        <div class="mt-12 grid gap-6 md:grid-cols-2">
            @foreach($testimonials as $testimonial)
                <figure class="card quote-card p-7" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <div class="flex items-center justify-between">
                        <span class="quote-mark">“</span>
                        <span class="stars" aria-label="{{ $testimonial->rating }} out of 5 stars">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <x-icon name="star" class="h-3.5 w-3.5" />
                            @endfor
                        </span>
                    </div>
                    <blockquote class="text-sm leading-relaxed text-[var(--muted-strong)]">
                        {{ $testimonial->quote }}
                    </blockquote>
                    <figcaption class="mt-auto flex items-center gap-3 border-t border-[var(--line)] pt-5">
                        @if($testimonial->imageUrl('avatar'))
                            <img src="{{ $testimonial->imageUrl('avatar') }}" alt="{{ $testimonial->client_name }}" class="h-11 w-11 rounded-full object-cover">
                        @else
                            <span class="avatar-initials">{{ $testimonial->initials() }}</span>
                        @endif
                        <div>
                            <p class="font-display text-sm font-semibold">{{ $testimonial->client_name }}</p>
                            <p class="text-xs text-[var(--muted)]">{{ $testimonial->client_position }}@if($testimonial->company) · {{ $testimonial->company }}@endif</p>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

<section id="journal" class="section section--alt">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading
                eyebrow="Journal"
                title="Notes on building <span class='text-gradient'>better software</span>."
                lead="Practical essays on Laravel architecture, APIs, performance and the craft of shipping."
            />
            <a href="{{ route('blog.index') }}" class="btn btn-secondary btn-sm">Read the journal <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <x-post-card :post="$post" :delay="$loop->index * 80" />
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
                    <h2 class="section-title mt-4">{{ Setting::get('cta_heading', 'Have a project in mind? Let’s build something remarkable.') }}</h2>
                    <p class="section-lead max-w-xl">{{ Setting::get('cta_text') }}</p>
                </div>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <a href="#contact" class="btn btn-primary">Start a project <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="mailto:{{ $profile->email }}" class="btn btn-secondary">Email me <x-icon name="mail" class="h-4 w-4" /></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="section section--contact">
    <div class="container-wide">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
            <div data-reveal="left">
                <x-section-heading
                    eyebrow="Contact"
                    title="Tell me what you are <span class='text-gradient'>building</span>."
                    lead="Share a little about the project, the timeline and what success looks like. I will reply with honest thoughts and a clear next step."
                />

                <div class="mt-8 space-y-4">
                    @if($profile->email)
                        <a href="mailto:{{ $profile->email }}" class="card flex items-center gap-4 p-4 transition hover:border-[rgba(129,140,248,.4)]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]"><x-icon name="mail" class="h-4 w-4" /></span>
                            <span>
                                <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Email</span>
                                <span class="block text-sm font-medium">{{ $profile->email }}</span>
                            </span>
                        </a>
                    @endif
                    @if($profile->phone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $profile->phone) }}" class="card flex items-center gap-4 p-4 transition hover:border-[rgba(129,140,248,.4)]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(234,88,12,.12)] text-[var(--primary)]"><x-icon name="phone" class="h-4 w-4" /></span>
                            <span>
                                <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Phone</span>
                                <span class="block text-sm font-medium">{{ $profile->phone }}</span>
                            </span>
                        </a>
                    @endif
                    <div class="card flex items-center gap-4 p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(56,189,248,.14)] text-[var(--electric)]"><x-icon name="map-pin" class="h-4 w-4" /></span>
                        <span>
                            <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Location</span>
                            <span class="block text-sm font-medium">{{ $profile->location }}</span>
                        </span>
                    </div>
                </div>

                <div class="mt-8">
                    <p class="mono text-[0.6rem] uppercase tracking-[0.16em] text-[var(--muted)]">Find me online</p>
                    <x-social-links :links="$socialLinks" class="mt-3" />
                </div>
            </div>

            <div class="card p-7 sm:p-9" data-reveal="right">
                @include('partials.contact-form')
            </div>
        </div>
    </div>
</section>
@endsection
