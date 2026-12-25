@extends('layouts.public')

@section('title', 'Résumé — '.$profile->name)
@section('description', 'Professional résumé of '.$profile->name.' — web developer and graphic designer.')

@section('content')
<section class="section section--tight">
    <div class="container-wide page-enter">
        <div class="mx-auto max-w-4xl">
            <div class="flex flex-wrap items-center justify-between gap-4 no-print">
                <a href="{{ route('home') }}" class="link-arrow"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back home</a>
                <div class="flex gap-2">
                    @if($profile->resume())
                        <a href="{{ $profile->resume() }}" class="btn btn-primary btn-sm" download><x-icon name="download" class="h-3.5 w-3.5" /> Download PDF</a>
                    @else
                        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()"><x-icon name="download" class="h-3.5 w-3.5" /> Download / print</button>
                    @endif
                    <a href="{{ route('contact.show') }}" class="btn btn-secondary btn-sm">Hire me</a>
                </div>
            </div>

            <div class="card mt-6 p-8 sm:p-12" data-reveal>
                <header class="flex flex-wrap items-start justify-between gap-6 border-b border-[var(--line)] pb-8">
                    <div class="flex items-center gap-5">
                        <img src="{{ $profile->avatar() }}" alt="{{ $profile->name }}" class="h-20 w-20 rounded-2xl object-cover ring-1 ring-[var(--line-strong)]">
                        <div>
                            <h1 class="font-display text-3xl font-extrabold tracking-tight">{{ $profile->name }}</h1>
                            <p class="mt-1 text-sm text-[var(--primary)]">{{ $profile->title }}</p>
                            <p class="mono mt-2 text-[0.62rem] uppercase tracking-[0.14em] text-[var(--muted)]">{{ $profile->location }}@if($profile->availability) · {{ $profile->availability }}@endif</p>
                        </div>
                    </div>
                    <div class="space-y-1 text-sm text-[var(--muted)]">
                        @if($profile->email)<p><a href="mailto:{{ $profile->email }}" class="hover:text-[var(--text)]">{{ $profile->email }}</a></p>@endif
                        @if($profile->phone)<p><a href="tel:{{ preg_replace('/\s+/', '', $profile->phone) }}" class="hover:text-[var(--text)]">{{ $profile->phone }}</a></p>@endif
                        @if($profile->location)<p>{{ $profile->location }}</p>@endif
                    </div>
                </header>

                <section class="mt-8">
                    <h2 class="eyebrow">Professional Summary</h2>
                    <p class="mt-3 text-sm leading-relaxed text-[var(--muted-strong)]">{{ $profile->about ?: $profile->bio }}</p>
                </section>

                <section class="mt-9">
                    <h2 class="eyebrow">Skills</h2>
                    <div class="mt-5 grid gap-6 sm:grid-cols-2">
                        @foreach($skills as $category => $group)
                            <div>
                                <h3 class="font-display text-xs font-bold uppercase tracking-[0.08em] text-[var(--muted-strong)]">{{ $category }}</h3>
                                <ul class="mt-3 flex flex-wrap gap-2">
                                    @foreach($group as $skill)
                                        <li class="tag">{{ $skill->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="mt-9">
                    <h2 class="eyebrow">Experience</h2>
                    <div class="mt-5 space-y-6">
                        @foreach($experiences as $experience)
                            <div class="border-l border-[var(--line-strong)] pl-5">
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <h3 class="font-display text-base font-bold">{{ $experience->title }}</h3>
                                    <span class="mono text-[0.62rem] uppercase tracking-[0.12em] text-[var(--primary)]">{{ $experience->period() }}</span>
                                </div>
                                <p class="text-sm text-[var(--primary)]">{{ $experience->company }}@if($experience->location) · {{ $experience->location }}@endif</p>
                                @if($experience->description)
                                    <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">{{ $experience->description }}</p>
                                @endif
                                @if(count($experience->techList()))
                                    <p class="mono mt-2 text-[0.64rem] text-[var(--muted)]">{{ implode(' · ', $experience->techList()) }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>

                <div class="mt-9 grid gap-8 sm:grid-cols-2">
                    <section>
                        <h2 class="eyebrow">Education</h2>
                        <div class="mt-5 space-y-4">
                            @foreach($educations as $education)
                                <div>
                                    <h3 class="font-display text-sm font-semibold">{{ $education->degree }}</h3>
                                    <p class="text-xs text-[var(--primary)]">{{ $education->institution }}</p>
                                    <p class="mono mt-1 text-[0.6rem] uppercase tracking-[0.12em] text-[var(--muted)]">{{ $education->period() }}</p>
                                    @if($education->field)
                                        <p class="mt-1 text-xs text-[var(--muted)]">{{ $education->field }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <section>
                        <h2 class="eyebrow">Certifications</h2>
                        <div class="mt-5 space-y-3">
                            @forelse($certifications as $certification)
                                <div>
                                    <h3 class="font-display text-sm font-semibold">{{ $certification->name }}</h3>
                                    <p class="text-xs text-[var(--muted)]">{{ $certification->issuer }}@if($certification->issued_at) · {{ $certification->issued_at->format('Y') }}@endif</p>
                                </div>
                            @empty
                                <p class="text-sm text-[var(--muted)]">Available on request.</p>
                            @endforelse
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
