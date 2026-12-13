@extends('layouts.admin')

@section('title', 'Messages')
@section('heading', 'Inbox')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="eyebrow">Inbox</p>
            <p class="mt-2 font-display text-xl font-bold tracking-tight">Contact messages</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.messages.index') }}" class="filter-btn {{ $filter !== 'unread' ? 'is-active' : '' }}">All</a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="filter-btn {{ $filter === 'unread' ? 'is-active' : '' }}">Unread</a>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($messages as $message)
            <div class="admin-card flex flex-col gap-3 p-5 sm:flex-row sm:items-center">
                <div class="flex min-w-0 flex-1 items-start gap-3">
                    <span class="mt-1.5 h-2 w-2 flex-shrink-0 rounded-full {{ $message->is_read ? 'bg-[var(--line-strong)]' : 'bg-[var(--primary)] shadow-[0_0_10px_var(--primary)]' }}"></span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-display text-sm font-semibold">{{ $message->name }}</p>
                            <span class="mono text-[0.6rem] text-[var(--muted)]">{{ $message->email }}</span>
                            @if(! $message->is_read)<span class="badge badge-accent">New</span>@endif
                        </div>
                        <p class="mt-1 truncate text-sm text-[var(--muted-strong)]">{{ $message->subject }}</p>
                        <p class="mt-1 line-clamp-2 text-xs text-[var(--muted)]">{{ $message->message }}</p>
                    </div>
                </div>
                <div class="flex flex-shrink-0 items-center gap-2 sm:flex-col sm:items-end">
                    <span class="mono text-[0.6rem] uppercase tracking-[0.1em] text-[var(--muted)]">{{ $message->created_at->diffForHumans() }}</span>
                    <div class="flex gap-1.5">
                        <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-secondary btn-sm">Open</a>
                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn !h-8 !w-8 hover:!border-rose-400/40 hover:!text-rose-400" aria-label="Delete message"><x-icon name="trash" class="h-3.5 w-3.5" /></button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="admin-card p-12 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[rgba(99,102,241,.12)] text-[var(--primary)]"><x-icon name="mail" class="h-5 w-5" /></span>
                <p class="mt-4 font-display text-sm font-semibold">No messages {{ $filter === 'unread' ? 'unread' : 'yet' }}</p>
                <p class="mt-1 text-xs text-[var(--muted)]">New enquiries from the contact form will appear here.</p>
            </div>
        @endforelse
    </div>

    @if($messages->hasPages())
        <div class="pagination-wrap">{{ $messages->links() }}</div>
    @endif
</div>
@endsection
