@extends('layouts.public')

@section('title', $project->title.' — '.$profile->name)
@section('description', $project->short_description)
@section('og_image', $project->imageUrl() ?? asset('images/og-cover.svg'))

@push('head')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "CreativeWork",
        "name": @json($project->title),
        "description": @json($project->short_description),
        "url": @json(route('projects.show', $project)),
        "image": @json($project->imageUrl()),
        "dateCreated": @json($project->completed_at?->toDateString()),
        "creator": { "@@type": "Person", "name": @json($profile->name) }
    }
    </script>
@endpush

@section('content')
<section class="section section--tight">
    <div class="container-wide page-enter">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('projects.index') }}" class="link-arrow">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> All projects
            </a>
            @if($project->category)
                <span class="pill pill--accent">{{ $project->category->name }}</span>
            @endif
        </div>

        <div class="mt-8 grid items-end gap-10 lg:grid-cols-[1.2fr_0.8fr]">
            <div data-reveal>
                <h1 class="section-title !mt-0 text-[clamp(2.2rem,5vw,4rem)]">{{ $project->title }}</h1>
                <p class="section-lead text-lg">{{ $project->short_description }}</p>
                <x-tech-tags :items="$project->techList()" class="mt-6" />
            </div>

            <div class="card p-6" data-reveal="right">
                <dl class="grid grid-cols-2 gap-x-6 gap-y-5 text-sm">
                    @if($project->client)
                        <div>
                            <dt class="mono text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Client</dt>
                            <dd class="mt-1 font-medium">{{ $project->client }}</dd>
                        </div>
                    @endif
                    @if($project->completed_at)
                        <div>
                            <dt class="mono text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Completed</dt>
                            <dd class="mt-1 font-medium">{{ $project->completed_at->format('F Y') }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="mono text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Role</dt>
                        <dd class="mt-1 font-medium">Full-stack engineer</dd>
                    </div>
                    <div>
                        <dt class="mono text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Status</dt>
                        <dd class="mt-1 font-medium text-[var(--success)]">Delivered</dd>
                    </div>
                </dl>
                <div class="mt-6 flex flex-wrap gap-2">
                    @if($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">Live site <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                    @endif
                    @if($project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm"><x-icon name="github" class="h-3.5 w-3.5" /> Source</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container-wide">
        <div class="media media-fade aspect-[16/9] rounded-[2rem] shadow-2xl" data-reveal="scale">
            <img src="{{ $project->imageUrl() ?? asset('images/project-apexcloud.svg') }}" alt="{{ $project->title }} cover" class="h-full w-full">
            <span class="media-overlay"></span>
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container-wide grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="space-y-10">
            <div data-reveal>
                <span class="eyebrow">Overview</span>
                <div class="mt-5 space-y-4 text-[0.98rem] leading-relaxed text-[var(--muted)]">
                    {!! nl2br(e($project->description)) !!}
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                @if($project->problem)
                    <div class="card p-7" data-reveal>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(244,63,94,.12)] text-[#fb7185]"><x-icon name="filter" class="h-4 w-4" /></span>
                        <h2 class="mt-5 font-display text-base font-bold">The problem</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">{{ $project->problem }}</p>
                    </div>
                @endif
                @if($project->solution)
                    <div class="card p-7" data-reveal style="--reveal-delay: 100ms">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(16,185,129,.12)] text-[var(--success)]"><x-icon name="check-circle" class="h-4 w-4" /></span>
                        <h2 class="mt-5 font-display text-base font-bold">The solution</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">{{ $project->solution }}</p>
                    </div>
                @endif
            </div>

            @if(count($project->featureList()))
                <div data-reveal>
                    <span class="eyebrow">Key features</span>
                    <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach($project->featureList() as $feature)
                            <li class="flex items-start gap-3 rounded-xl border border-[var(--line)] bg-[var(--surface-muted)] p-4 text-sm">
                                <x-icon name="check" class="mt-0.5 h-4 w-4 flex-shrink-0 text-[var(--primary)]" />
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($project->images->isNotEmpty())
                <div data-reveal>
                    <span class="eyebrow">Gallery</span>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        @foreach($project->images as $image)
                            <figure class="media media-fade aspect-[16/10]">
                                <img src="{{ $image->imageUrl('path') }}" alt="{{ $image->caption ?: $project->title.' screenshot' }}" loading="lazy">
                                @if($image->caption)
                                    <figcaption class="absolute inset-x-0 bottom-0 z-10 bg-gradient-to-t from-black/70 to-transparent p-4 text-xs text-white">{{ $image->caption }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            @if(count($project->techList()))
                <div class="card p-7" data-reveal="right">
                    <h2 class="font-display text-base font-bold">Technology</h2>
                    <x-tech-tags :items="$project->techList()" class="mt-4" />
                </div>
            @endif

            <div class="card p-7" data-reveal="right">
                <h2 class="font-display text-base font-bold">Have a similar project?</h2>
                <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">I help teams turn complex requirements into calm, dependable products.</p>
                <a href="{{ route('contact.show') }}" class="btn btn-primary btn-sm mt-5 w-full">Start a conversation <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
            </div>
        </aside>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section section--alt">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-heading eyebrow="More work" title="Keep <span class='text-gradient'>exploring</span>." />
            <a href="{{ route('projects.index') }}" class="link-arrow">All projects <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($related as $item)
                <x-project-card :project="$item" :delay="$loop->index * 70" />
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
