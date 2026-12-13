@extends('layouts.public')

@section('title', 'Contact — '.$profile->name)
@section('description', 'Start a conversation about your next Laravel or full-stack project with '.$profile->name.'.')

@section('content')
<section class="section section--contact">
    <div class="container-wide page-enter">
        <div class="grid items-start gap-12 lg:grid-cols-[0.9fr_1.1fr]">
            <div data-reveal="left">
                <x-section-heading
                    eyebrow="Contact"
                    title="Let’s make something <span class='text-gradient'>excellent</span>."
                    lead="Tell me what you are building, where you are stuck, or what you would like to improve. I reply personally within one business day."
                />

                <div class="mt-8 space-y-4">
                    @if($profile->email)
                        <a href="mailto:{{ $profile->email }}" class="card flex items-center gap-4 p-4 transition hover:border-[rgba(129,140,248,.4)]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]"><x-icon name="mail" class="h-4 w-4" /></span>
                            <span>
                                <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Email</span>
                                <span class="block text-sm font-medium">{{ $profile->email }}</span>
                            </span>
                        </a>
                    @endif
                    @if($profile->phone)
                        <a href="tel:{{ preg_replace('/\s+/', '', $profile->phone) }}" class="card flex items-center gap-4 p-4 transition hover:border-[rgba(129,140,248,.4)]">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(234,88,12,.12)] text-[var(--primary)]"><x-icon name="phone" class="h-4 w-4" /></span>
                            <span>
                                <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Phone</span>
                                <span class="block text-sm font-medium">{{ $profile->phone }}</span>
                            </span>
                        </a>
                    @endif
                    <div class="card flex items-center gap-4 p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(56,189,248,.14)] text-[var(--electric)]"><x-icon name="map-pin" class="h-4 w-4" /></span>
                        <span>
                            <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Location</span>
                            <span class="block text-sm font-medium">{{ $profile->location }}</span>
                        </span>
                    </div>
                    <div class="card flex items-center gap-4 p-4">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[rgba(16,185,129,.12)] text-[var(--success)]"><span class="status-dot"></span></span>
                        <span>
                            <span class="mono block text-[0.58rem] uppercase tracking-[0.16em] text-[var(--muted)]">Availability</span>
                            <span class="block text-sm font-medium">{{ $profile->availability }}</span>
                        </span>
                    </div>
                </div>

                <div class="mt-8">
                    <p class="mono text-[0.6rem] uppercase tracking-[0.16em] text-[var(--muted)]">Find me online</p>
                    <x-social-links :links="$socialLinks" class="mt-3" />
                </div>
            </div>

            <div class="card p-7 sm:p-9" data-reveal="right">
                <div class="mb-6">
                    <h2 class="font-display text-xl font-bold tracking-tight">Send a message</h2>
                    <p class="mt-1 text-sm text-[var(--muted)]">A few details are all I need to get started.</p>
                </div>
                @include('partials.contact-form')
            </div>
        </div>
    </div>
</section>
@endsection
