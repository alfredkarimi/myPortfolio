@props(['post', 'delay' => 0])

<article class="post-card card card--hover group flex flex-col overflow-hidden" data-reveal style="--reveal-delay: {{ $delay }}ms">
    <a href="{{ route('blog.show', $post) }}" class="media media-fade block" aria-label="Read {{ $post->title }}">
        <img
            src="{{ $post->imageUrl() ?? asset('images/blog-laravel.svg') }}"
            alt="{{ $post->title }} article cover"
            loading="lazy"
            decoding="async"
        >
        <span class="media-overlay"></span>
        @if($post->category)
            <span class="project-badge">{{ $post->category->name }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-3 p-6">
        <div class="post-meta">
            <span>{{ $post->published_at?->format('M j, Y') ?? 'Draft' }}</span>
            <span>·</span>
            <span>{{ $post->readingTimeLabel() }}</span>
        </div>
        <h3 class="project-title leading-snug">
            <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
        </h3>
        <p class="project-copy line-clamp-3">{{ $post->excerpt }}</p>
        <a href="{{ route('blog.show', $post) }}" class="link-arrow mt-auto pt-2">
            Read article <x-icon name="arrow-right" class="h-3.5 w-3.5" />
        </a>
    </div>
</article>
