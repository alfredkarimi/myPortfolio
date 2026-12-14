@extends('layouts.public')

@section('title', 'About — '.$profile->name)
@section('description', 'Learn more about '.$profile->name.', approach, values, and services.')

@section('content')
<section class="section section--tight">
    <div class="container-wide page-enter">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-start">
            <div data-reveal="left">
                <x-section-heading
                    eyebrow="About me"
                    title="Thoughtful engineering, <span class='text-gradient'>human results</span>."
                    lead="{{ $profile->bio }}"
                />

                <div class="mt-6 space-y-4 text-[0.98rem] leading-relaxed text-[var(--muted)]">
                    <p>{{ $profile->about }}</p>
                    <p>I focus on clear communication, clean architecture, and products that feel easy to use. The goal is always the same: build something useful, dependable, and worth growing.</p>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-6 border-t border-[var(--line)] pt-8 sm:grid-cols-4">
                    @foreach([
                        ['value' => $stats['years'].'+', 'label' => 'Years crafting'],
                        ['value' => $stats['projects'].'+', 'label' => 'Projects delivered'],
                        ['value' => $stats['skills'].'+', 'label' => 'Technologies'],
                        ['value' => $stats['clients'].'+', 'label' => 'Happy clients'],
                    ] as $stat)
                        <div>
                            <div class="stat-value text-gradient">{{ $stat['value'] }}</div>
                            <div class="stat-label mt-1">{{ $stat['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2" data-reveal="right">
                @foreach([
                    ['icon' => 'layers', 'title' => 'Clean architecture', 'copy' => 'Maintainable systems with clear boundaries and room to grow.'],
                    ['icon' => 'sparkles', 'title' => 'Product mindset', 'copy' => 'Technical decisions anchored in real user and business value.'],
                    ['icon' => 'shield', 'title' => 'Built to last', 'copy' => 'Secure, tested, and performance-aware from the start.'],
                    ['icon' => 'message', 'title' => 'Clear communication', 'copy' => 'Honest timelines, simple updates, and no surprises.'],
                ] as $item)
                    <div class="card p-6">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
                            <x-icon :name="$item['icon']" class="h-4 w-4" />
                        </span>
                        <h3 class="mt-4 font-display text-base font-semibold">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">{{ $item['copy'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section section--alt section--tight">
    <div class="container-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <x-section-heading
                eyebrow="Services"
                title="What I can <span class='text-gradient'>do for you</span>."
                lead="Practical services that move a product forward."
            />
            <a href="{{ route('contact.show') }}" class="btn btn-primary btn-sm">Start a project <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($services as $service)
                <x-service-card :service="$service" :delay="$loop->index * 60" />
            @endforeach
        </div>
    </div>
</section>

@if($testimonials->isNotEmpty())
<section class="section section--tight">
    <div class="container-wide">
        <x-section-heading
            align="center"
            eyebrow="Kind words"
            title="Trusted for <span class='text-gradient'>quality work</span>."
        />

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach($testimonials->take(2) as $testimonial)
                <figure class="card quote-card p-7" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <div class="flex items-center justify-between">
                        <span class="quote-mark">“</span>
                        <span class="stars" aria-label="{{ $testimonial->rating }} out of 5 stars">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <x-icon name="star" class="h-3.5 w-3.5" />
                            @endfor
                        </span>
                    </div>
                    <blockquote class="text-sm leading-relaxed text-[var(--muted-strong)]">{{ $testimonial->quote }}</blockquote>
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
@endif
@endsection
