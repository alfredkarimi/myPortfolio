@extends('layouts.public')

@section('title', 'Experience — '.$profile->name)
@section('description', 'Professional experience, education, and certifications of '.$profile->name.'.')

@section('content')
<section class="section section--tight">
    <div class="container-wide page-enter">
        <x-section-heading
            eyebrow="Experience"
            title="Where I’ve <span class='text-gradient'>delivered</span>."
            lead="Real work across products, teams, and business problems."
        />

        <div class="mt-10 space-y-6">
            @forelse($experiences as $experience)
                <article class="card p-6 sm:p-7" data-reveal style="--reveal-delay: {{ $loop->index * 60 }}ms">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="font-display text-xl font-bold tracking-tight">{{ $experience->title }}</h2>
                            <p class="mt-1 text-sm text-[var(--primary)]">
                                {{ $experience->company }}@if($experience->location) · {{ $experience->location }}@endif
                            </p>
                        </div>
                        <span class="pill">{{ $experience->period() }}</span>
                    </div>

                    @if($experience->description)
                        <p class="mt-4 text-sm leading-relaxed text-[var(--muted)]">{{ $experience->description }}</p>
                    @endif

                    @if(count($experience->techList()))
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($experience->techList() as $tech)
                                <span class="tag">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif
                </article>
            @empty
                <div class="card p-8 text-sm text-[var(--muted)]">Experience details will be added soon.</div>
            @endforelse
        </div>

        <div class="mt-14 grid gap-8 lg:grid-cols-2">
            <section>
                <x-section-heading eyebrow="Education" title="Academic <span class='text-gradient'>background</span>." />
                <div class="mt-6 space-y-4">
                    @forelse($educations as $education)
                        <div class="card p-5" data-reveal>
                            <h3 class="font-display text-base font-semibold">{{ $education->degree }}</h3>
                            <p class="mt-1 text-sm text-[var(--primary)]">{{ $education->institution }}</p>
                            <p class="mono mt-2 text-[0.62rem] uppercase tracking-[0.12em] text-[var(--muted)]">{{ $education->period() }}</p>
                            @if($education->description)
                                <p class="mt-3 text-sm leading-relaxed text-[var(--muted)]">{{ $education->description }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Education details coming soon.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <x-section-heading eyebrow="Certifications" title="Professional <span class='text-gradient'>credentials</span>." />
                <div class="mt-6 space-y-4">
                    @forelse($certifications as $certification)
                        <div class="card p-5" data-reveal>
                            <h3 class="font-display text-base font-semibold">{{ $certification->name }}</h3>
                            <p class="mt-1 text-sm text-[var(--muted)]">{{ $certification->issuer }}@if($certification->issued_at) · {{ $certification->issued_at->format('Y') }}@endif</p>
                            @if($certification->credential_url)
                                <a href="{{ $certification->credential_url }}" class="link-arrow mt-3 inline-flex" target="_blank" rel="noopener noreferrer">View credential <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[var(--muted)]">Certifications coming soon.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</section>
@endsection
