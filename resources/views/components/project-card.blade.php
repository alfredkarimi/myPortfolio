@props(['project', 'reveal' => true, 'delay' => 0])

<article class="project-card card card--hover group" @if($reveal) data-reveal="scale" style="--reveal-delay: {{ $delay }}ms" @endif>
    <a href="{{ route('projects.show', $project) }}" class="media media-fade block" aria-label="View {{ $project->title }}">
        <img
            src="{{ $project->imageUrl() ?? asset('images/project-apexcloud.svg') }}"
            alt="{{ $project->title }} project cover"
            loading="lazy"
            decoding="async"
        >
        <span class="media-overlay"></span>
        @if($project->category)
            <span class="project-badge">{{ $project->category->name }}</span>
        @endif
        <span class="absolute bottom-4 right-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md transition group-hover:bg-white/20">
            <x-icon name="arrow-up-right" class="h-4 w-4" />
        </span>
    </a>
    <div class="project-body">
        <div class="flex items-start justify-between gap-4">
            <h3 class="project-title">
                <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
            </h3>
            @if($project->is_featured)
                <span class="pill pill--accent text-[0.6rem]">Featured</span>
            @endif
        </div>
        <p class="project-copy">{{ $project->short_description }}</p>
        <x-tech-tags :items="$project->techList()" :limit="4" class="mt-auto" />
        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('projects.show', $project) }}" class="link-arrow">
                View case study <x-icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
            @if($project->completed_at)
                <span class="mono text-[0.62rem] uppercase tracking-[0.12em] text-[var(--muted)]">{{ $project->completed_at->format('M Y') }}</span>
            @endif
        </div>
    </div>
</article>
