@extends('layouts.public')

@section('title', ($post->seo_title ?: $post->title).' — '.$profile->name)
@section('description', $post->seo_description ?: $post->excerpt ?: '')
@section('og_image', $post->imageUrl() ?? asset('images/og-cover.svg'))

@push('head')
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Article",
        "headline": @json($post->title),
        "description": @json($post->excerpt),
        "image": @json($post->imageUrl()),
        "datePublished": @json($post->published_at?->toIso8601String()),
        "author": { "@@type": "Person", "name": @json($profile->name) },
        "publisher": { "@@type": "Person", "name": @json($profile->name) },
        "mainEntityOfPage": @json(route('blog.show', $post))
    }
    </script>
@endpush

@section('content')
<article class="section section--tight">
    <div class="container-wide page-enter">
        <div class="mx-auto max-w-3xl text-center" data-reveal>
            <a href="{{ route('blog.index') }}" class="link-arrow justify-center">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back to journal
            </a>
            <div class="post-meta mt-5 justify-center">
                @if($post->category)
                    <span class="pill pill--accent">{{ $post->category->name }}</span>
                @endif
                <span>{{ $post->published_at?->format('F j, Y') }}</span>
                <span>·</span>
                <span>{{ $post->readingTimeLabel() }}</span>
            </div>
            <h1 class="section-title mt-5 text-[clamp(2rem,4.6vw,3.6rem)]">{{ $post->title }}</h1>
            @if($post->excerpt)
                <p class="section-lead mx-auto">{{ $post->excerpt }}</p>
            @endif
            <div class="mt-6 flex items-center justify-center gap-3">
                <img src="{{ $profile->avatar() }}" alt="{{ $profile->name }}" class="h-10 w-10 rounded-full object-cover">
                <div class="text-left">
                    <p class="font-display text-sm font-semibold">{{ $profile->name }}</p>
                    <p class="text-xs text-[var(--muted)]">{{ $profile->title }}</p>
                </div>
            </div>
        </div>

        @if($post->imageUrl())
            <div class="media media-fade mx-auto mt-10 aspect-[16/9] max-w-4xl rounded-[2rem] shadow-2xl" data-reveal="scale">
                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }} cover" class="h-full w-full">
                <span class="media-overlay"></span>
            </div>
        @endif

        <div class="mx-auto mt-12 grid max-w-5xl gap-10 lg:grid-cols-[0.28fr_0.72fr]">
            <aside class="no-print hidden lg:block">
                <div class="sticky top-28 space-y-6">
                    <div class="card p-5">
                        <p class="mono text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">On this page</p>
                        <nav id="toc" class="mt-3 space-y-2 text-xs text-[var(--muted)]" aria-label="Table of contents"></nav>
                    </div>
                    <div class="card p-5">
                        <p class="mono text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Share</p>
                        <div class="mt-3 flex gap-2">
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $post)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Share on X"><x-icon name="x" class="h-4 w-4" /></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blog.show', $post)) }}" target="_blank" rel="noopener noreferrer" class="social-icon" aria-label="Share on LinkedIn"><x-icon name="linkedin" class="h-4 w-4" /></a>
                            <button type="button" class="social-icon" data-copy="{{ route('blog.show', $post) }}" aria-label="Copy link"><x-icon name="link" class="h-4 w-4" /></button>
                        </div>
                    </div>
                </div>
            </aside>

            <div>
                <div class="prose-portfolio" data-article>
                    {!! $post->content !!}
                </div>

                @if($post->tags->isNotEmpty())
                    <div class="mt-10 flex flex-wrap items-center gap-2 border-t border-[var(--line)] pt-6">
                        <span class="mono text-[0.6rem] uppercase tracking-[0.14em] text-[var(--muted)]">Filed under</span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog.index', ['tag' => $tag->slug]) }}" class="pill">#{{ $tag->name }}</a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-10 grid gap-4 sm:grid-cols-2">
                    <div class="card p-5">
                        <p class="mono text-[0.58rem] uppercase tracking-[0.14em] text-[var(--muted)]">Previous</p>
                        @if($previous)
                            <a href="{{ route('blog.show', $previous) }}" class="mt-2 block font-display text-sm font-semibold hover:text-[var(--primary)]">{{ $previous->title }}</a>
                        @else
                            <p class="mt-2 text-sm text-[var(--muted)]">You’re at the beginning.</p>
                        @endif
                    </div>
                    <div class="card p-5 sm:text-right">
                        <p class="mono text-[0.58rem] uppercase tracking-[0.14em] text-[var(--muted)]">Next</p>
                        @if($next)
                            <a href="{{ route('blog.show', $next) }}" class="mt-2 block font-display text-sm font-semibold hover:text-[var(--primary)]">{{ $next->title }}</a>
                        @else
                            <p class="mt-2 text-sm text-[var(--muted)]">You’re all caught up.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</article>

@if($related->isNotEmpty())
<section class="section section--alt">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <x-section-heading eyebrow="Keep reading" title="More from the <span class='text-gradient'>journal</span>." />
            <a href="{{ route('blog.index') }}" class="link-arrow">All articles <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach($related as $item)
                <x-post-card :post="$item" :delay="$loop->index * 80" />
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var article = document.querySelector('[data-article]');
        var toc = document.getElementById('toc');
        if (!article || !toc) return;

        var headings = article.querySelectorAll('h2, h3');
        if (!headings.length) {
            toc.innerHTML = '<p class="text-[var(--muted)]">A short read — no sections.</p>';
            return;
        }

        headings.forEach(function (heading, index) {
            var id = heading.id || 'section-' + (index + 1);
            heading.id = id;
            var link = document.createElement('a');
            link.href = '#' + id;
            link.textContent = heading.textContent;
            link.className = 'block transition hover:text-[var(--text)]' + (heading.tagName === 'H3' ? ' pl-3 text-[0.7rem]' : '');
            toc.appendChild(link);
        });

        var copy = document.querySelector('[data-copy]');
        if (copy) {
            copy.addEventListener('click', function () {
                navigator.clipboard.writeText(copy.dataset.copy).then(function () {
                    copy.setAttribute('aria-label', 'Link copied');
                });
            });
        }
    });
</script>
@endsection
