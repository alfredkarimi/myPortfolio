@extends('layouts.public')

@section('title', 'Journal — '.$profile->name)
@section('description', 'Essays on Laravel architecture, API design, performance and the craft of building dependable software.')

@section('content')
<section class="section section--tight">
    <div class="container-wide page-enter">
        <div class="grid items-end gap-8 lg:grid-cols-[1.3fr_0.7fr]">
            <x-section-heading
                eyebrow="Journal"
                title="Notes on building <span class='text-gradient'>better software</span>."
                lead="Practical essays on architecture, APIs, performance and the small decisions that compound into great products."
            />
            <form method="GET" action="{{ route('blog.index') }}" class="lg:justify-self-end w-full max-w-sm" role="search">
                <label for="q" class="sr-only">Search articles</label>
                <div class="relative">
                    <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[var(--muted)]" />
                    <input id="q" name="q" type="search" value="{{ $search }}" class="input !pl-11" placeholder="Search articles…">
                    @if($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    @if($activeTag)
                        <input type="hidden" name="tag" value="{{ $activeTag }}">
                    @endif
                </div>
            </form>
        </div>

        <div class="mt-9 flex flex-wrap gap-2" data-reveal>
            <a href="{{ route('blog.index', array_filter(['q' => $search, 'tag' => $activeTag])) }}" class="filter-btn {{ $activeCategory === '' ? 'is-active' : '' }}">All topics</a>
            @foreach($categories as $category)
                <a href="{{ route('blog.index', array_filter(['category' => $category->slug, 'q' => $search, 'tag' => $activeTag])) }}" class="filter-btn {{ $activeCategory === $category->slug ? 'is-active' : '' }}">{{ $category->name }}</a>
            @endforeach
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-[0.72rem] text-[var(--muted)]">
            <span class="mono uppercase tracking-[0.12em]">Tags</span>
            @foreach($tags as $tag)
                <a href="{{ route('blog.index', array_filter(['tag' => $tag->slug, 'category' => $activeCategory, 'q' => $search])) }}" class="pill {{ $activeTag === $tag->slug ? 'pill--accent' : '' }}">#{{ $tag->name }}</a>
            @endforeach
        </div>

        @if($search)
            <p class="mt-6 text-sm text-[var(--muted)]">Showing results for <span class="text-[var(--text)]">“{{ $search }}”</span>. <a href="{{ route('blog.index') }}" class="text-[var(--primary)] underline underline-offset-4">Clear search</a></p>
        @endif

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <x-post-card :post="$post" :delay="$loop->index * 70" />
            @empty
                <div class="card col-span-full p-10 text-center">
                    <p class="font-display text-lg font-semibold">No articles found.</p>
                    <p class="mt-2 text-sm text-[var(--muted)]">Try a different search or browse all topics.</p>
                    <a href="{{ route('blog.index') }}" class="btn btn-secondary btn-sm mt-5">View all articles</a>
                </div>
            @endforelse
        </div>

        @if($posts->hasPages())
            <div class="pagination-wrap mt-12">{{ $posts->links() }}</div>
        @endif
    </div>
</section>
@endsection
