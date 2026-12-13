@extends('layouts.public')

@section('title', 'Projects — '.$profile->name)
@section('description', 'Selected projects and case studies by '.$profile->name.' — Laravel platforms, APIs, e-commerce and management systems.')

@section('content')
<section class="section section--tight">
    <div class="container-wide">
        <div class="page-enter">
            <div class="grid items-end gap-8 lg:grid-cols-[1.3fr_0.7fr]">
                <x-section-heading
                    eyebrow="Portfolio"
                    title="Selected work, crafted with <span class='text-gradient'>care</span>."
                    lead="Every project starts with a problem worth solving. These are platforms, products and tools built to make work feel lighter."
                />
                <div class="lg:justify-self-end" data-reveal="right">
                    <a href="{{ route('contact.show') }}" class="btn btn-primary">
                        Start a project <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap gap-2" data-reveal>
                <a href="{{ route('projects.index') }}" class="filter-btn {{ $activeCategory === '' ? 'is-active' : '' }}">All work</a>
                @foreach($categories as $category)
                    <a href="{{ route('projects.index', ['category' => $category->slug]) }}" class="filter-btn {{ $activeCategory === $category->slug ? 'is-active' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($projects as $project)
                    <x-project-card :project="$project" :delay="$loop->index * 60" />
                @empty
                    <div class="card col-span-full p-10 text-center">
                        <p class="font-display text-lg font-semibold">No projects in this category yet.</p>
                        <p class="mt-2 text-sm text-[var(--muted)]">Explore all work or get in touch to build the next one together.</p>
                        <a href="{{ route('projects.index') }}" class="btn btn-secondary btn-sm mt-5">View all projects</a>
                    </div>
                @endforelse
            </div>

            @if($projects->hasPages())
                <div class="pagination-wrap mt-12">{{ $projects->links() }}</div>
            @endif
        </div>
    </div>
</section>

<section class="section section--tight">
    <div class="container-wide">
        <div class="cta-panel" data-reveal="scale">
            <div class="relative grid items-center gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <span class="eyebrow">Your project next</span>
                    <h2 class="section-title mt-4">Let’s build something your users will love.</h2>
                    <p class="section-lead">Bring the idea. I will bring the architecture, the craft and a calm delivery process.</p>
                </div>
                <div class="lg:justify-self-end">
                    <a href="{{ route('contact.show') }}" class="btn btn-primary">Get in touch <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
