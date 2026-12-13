@extends('layouts.admin')

@section('title', 'Message')
@section('heading', 'Message')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.messages.index') }}" class="link-arrow"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Back to inbox</a>
        <div class="flex items-center gap-2">
            <a href="mailto:{{ $message->email }}?subject={{ urlencode('Re: '.$message->subject) }}" class="btn btn-primary btn-sm"><x-icon name="mail" class="h-3.5 w-3.5" /> Reply</a>
            <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-secondary btn-sm">{{ $message->is_read ? 'Mark unread' : 'Mark read' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="icon-btn hover:!border-rose-400/40 hover:!text-rose-400" aria-label="Delete"><x-icon name="trash" class="h-4 w-4" /></button>
            </form>
        </div>
    </div>

    <article class="admin-card p-6 sm:p-8">
        <div class="border-b border-[var(--line)] pb-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge {{ $message->is_read ? 'badge-no' : 'badge-accent' }}">{{ $message->is_read ? 'Read' : 'New' }}</span>
                <span class="mono text-[0.62rem] uppercase tracking-[0.1em] text-[var(--muted)]">{{ $message->created_at->format('M j, Y · g:i A') }}</span>
            </div>
            <h1 class="mt-3 font-display text-xl font-bold tracking-tight">{{ $message->subject }}</h1>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <div>
                    <p class="mono text-[0.55rem] uppercase tracking-[0.14em] text-[var(--muted)]">From</p>
                    <p class="mt-1 text-sm font-medium">{{ $message->name }}</p>
                    <a href="mailto:{{ $message->email }}" class="text-xs text-[var(--primary)]">{{ $message->email }}</a>
                </div>
                <div>
                    <p class="mono text-[0.55rem] uppercase tracking-[0.14em] text-[var(--muted)]">Details</p>
                    @if($message->phone)<p class="mt-1 text-sm">{{ $message->phone }}</p>@endif
                    <p class="text-xs text-[var(--muted)]">IP {{ $message->ip_address ?? 'unknown' }}</p>
                </div>
            </div>
        </div>

        <div class="pt-6">
            <p class="mono text-[0.55rem] uppercase tracking-[0.14em] text-[var(--muted)]">Message</p>
            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[var(--muted-strong)]">{{ $message->message }}</p>
        </div>
    </article>
</div>
@endsection
