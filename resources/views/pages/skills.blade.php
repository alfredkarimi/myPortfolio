@extends('layouts.public')

@section('title', 'Skills — '.$profile->name)
@section('description', 'Technical and creative skills — KNEC diploma foundation plus web development and graphic design.')

@section('content')
<section class="section section--tight">
    <div class="container-wide page-enter">
        <x-section-heading
            eyebrow="Skills"
            title="Built on a solid <span class='text-gradient'>KNEC foundation</span>."
            lead="Practical skills developed through my KNEC Diploma training, strengthened by hands-on web development and graphic design work."
        />

        <div class="mt-10 space-y-10">
            @forelse($skills as $category => $group)
                <div data-reveal>
                    <div class="mb-5 flex items-center gap-3">
                        <span class="mono text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-[var(--primary)]">{{ $category }}</span>
                        <span class="h-px flex-1 bg-[var(--line)]"></span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($group as $skill)
                            <div class="card card--hover p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
                                            <x-icon :name="$skill->icon ?: 'code'" class="h-4 w-4" />
                                        </span>
                                        <div>
                                            <h2 class="font-display text-sm font-semibold">{{ $skill->name }}</h2>
                                            @if($skill->years_experience)
                                                <p class="mt-0.5 text-xs text-[var(--muted)]">{{ $skill->years_experience }} {{ Str::plural('year', $skill->years_experience) }} experience</p>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="mono text-[0.68rem] font-medium text-[var(--primary)]">{{ $skill->proficiency }}%</span>
                                </div>

                                <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-[var(--surface-muted)]">
                                    <div class="h-full rounded-full bg-[linear-gradient(90deg,var(--primary),#818cf8)]" style="width: {{ max(0, min(100, (int) $skill->proficiency)) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="card p-8 text-sm text-[var(--muted)]">Skills will be added soon.</div>
            @endforelse
        </div>

        <div class="mt-12 card p-6 sm:p-8" data-reveal>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="eyebrow">Also in the toolkit</p>
                    <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">Web development and graphic design skills applied alongside my diploma training to deliver complete digital solutions.</p>
                </div>
                <a href="{{ route('experience') }}" class="btn btn-secondary btn-sm">See experience <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
            </div>
        </div>
    </div>
</section>
@endsection
