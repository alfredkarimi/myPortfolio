@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="space-y-8">
    <section class="admin-hero-card">
        <div class="admin-hero-glow" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="admin-kicker">01 / OVERVIEW</p>
                <p class="mt-5 text-[0.72rem] font-semibold uppercase tracking-[0.28em] text-white/60">Welcome back</p>
                <h2 class="mt-3 font-display text-4xl font-extrabold tracking-tight text-white sm:text-5xl">
                    Hello, {{ auth()->user()->name }}.
                </h2>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/72 sm:text-base">
                    Here’s what’s happening in your studio today — your projects, messages, and content at a glance.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="admin-pill-cta">
                        <span>View website</span>
                        <span class="admin-pill-cta-arrow">
                            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                        </span>
                    </a>
                    <a href="{{ route('admin.projects.create') }}" class="admin-ghost-btn">
                        <x-icon name="plus" class="h-3.5 w-3.5" /> New project
                    </a>
                    <a href="{{ route('admin.posts.create') }}" class="admin-ghost-btn">
                        <x-icon name="pen" class="h-3.5 w-3.5" /> New post
                    </a>
                </div>
            </div>
            <div class="admin-hero-meta">
                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.24em] text-white/55">Workspace</p>
                <p class="mt-2 font-display text-lg font-semibold text-white">Portfolio Studio</p>
                <p class="mt-1 text-sm text-white/60">{{ now()->format('l, F j, Y') }}</p>
            </div>
        </div>
    </section>

    <section>
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <p class="admin-kicker">02 / STATS</p>
                <h3 class="mt-2 font-display text-xl font-bold tracking-tight text-white">At a glance</h3>
            </div>
            <p class="text-sm text-[#8a8a8a]">{{ count($stats) }} metrics</p>
        </div>
        <div class="grid grid-cols-2 gap-4">
            @foreach($stats as $stat)
                <div class="admin-card admin-stat">
                    <div class="flex items-start justify-between gap-3">
                        <span class="admin-stat-icon"><x-icon :name="$stat['icon']" class="h-5 w-5" /></span>
                        <span class="text-[0.62rem] font-semibold uppercase tracking-[0.18em] text-[#6f6f6f]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="mt-6">
                        <p class="font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ $stat['value'] }}</p>
                        <p class="mt-2 text-[0.68rem] font-medium uppercase tracking-[0.18em] text-[#8a8a8a]">{{ $stat['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-[#2a2a2c] px-5 py-5 sm:px-6">
                <div>
                    <p class="admin-kicker">03 / MESSAGES</p>
                    <h2 class="mt-2 font-display text-lg font-bold text-white">Recent messages</h2>
                    <p class="mt-1 text-sm text-[#8a8a8a]">Enquiries from the contact form</p>
                </div>
                <a href="{{ route('admin.messages.index') }}" class="admin-inline-link">Inbox <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
            </div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr><th>From</th><th>Subject</th><th>Received</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentMessages as $message)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if(! $message->is_read)
                                            <span class="h-2 w-2 flex-shrink-0 rounded-full bg-[#F04E0E]"></span>
                                        @else
                                            <span class="h-2 w-2 flex-shrink-0 rounded-full bg-[#3a3a3c]"></span>
                                        @endif
                                        <div>
                                            <p class="font-medium text-white">{{ $message->name }}</p>
                                            <p class="text-[0.72rem] text-[#8a8a8a]">{{ $message->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="max-w-[14rem] truncate text-[#cfcfcf]">{{ $message->subject }}</td>
                                <td class="whitespace-nowrap text-[0.75rem] text-[#8a8a8a]">{{ $message->created_at->diffForHumans() }}</td>
                                <td class="text-right">
                                    <a href="{{ route('admin.messages.show', $message) }}" class="admin-btn-secondary">Open</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-12 text-center text-[#8a8a8a]">No messages yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-6">
            <section class="admin-card p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="admin-kicker">04 / PROJECTS</p>
                        <h2 class="mt-2 font-display text-lg font-bold text-white">Latest projects</h2>
                    </div>
                    <a href="{{ route('admin.projects.index') }}" class="admin-inline-link">All <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>
                <div class="mt-5 space-y-3">
                    @foreach($recentProjects as $project)
                        <a href="{{ route('admin.projects.edit', $project) }}" class="admin-list-row">
                            <img src="{{ $project->imageUrl() ?? asset('images/project-apexcloud.svg') }}" alt="" class="h-12 w-16 rounded-xl object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-white">{{ $project->title }}</p>
                                <p class="mt-1 text-[0.72rem] text-[#8a8a8a]">{{ $project->category?->name ?? 'Uncategorised' }} · {{ $project->created_at->format('M j') }}</p>
                            </div>
                            @if($project->is_published)
                                <span class="admin-badge-live">Live</span>
                            @else
                                <span class="admin-badge-draft">Draft</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="admin-card p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="admin-kicker">05 / WRITING</p>
                        <h2 class="mt-2 font-display text-lg font-bold text-white">Recent writing</h2>
                    </div>
                    <a href="{{ route('admin.posts.index') }}" class="admin-inline-link">All <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>
                <div class="mt-5 space-y-3">
                    @foreach($recentPosts as $post)
                        <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center justify-between gap-4 rounded-xl border border-transparent px-1 py-2 transition hover:border-[#2f2f31] hover:bg-[#202022]">
                            <span class="truncate text-sm text-[#d4d4d4]">{{ $post->title }}</span>
                            <span class="whitespace-nowrap text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-[#8a8a8a]">{{ $post->published_at?->format('M j') ?? 'Draft' }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
