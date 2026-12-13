@extends('layouts.admin')

@section('title', $meta['title'])
@section('heading', $meta['title'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="eyebrow">Manage</p>
            <p class="mt-2 font-display text-xl font-bold tracking-tight">{{ $meta['title'] }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route($meta['route'].'.index') }}" class="relative" role="search">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[var(--muted)]" />
                <input type="search" name="q" value="{{ $search ?? '' }}" class="input !w-56 !py-2 !pl-10 !text-xs" placeholder="Search…">
            </form>
            @if($search)
                <a href="{{ route($meta['route'].'.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
            <a href="{{ route($meta['route'].'.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" class="h-3.5 w-3.5" /> New {{ Str::lower($meta['singular']) }}</a>
        </div>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        @foreach($meta['columns'] as $column)
                            <th>{{ $column['label'] }}</th>
                        @endforeach
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            @foreach($meta['columns'] as $column)
                                @php
                                    $name = $column['name'];
                                    $type = $column['type'] ?? 'text';
                                    $value = data_get($item, $name);
                                @endphp
                                <td>
                                    @if($type === 'image')
                                        @php
                                            $src = method_exists($item, 'imageUrl') ? $item->imageUrl($name) : null;
                                        @endphp
                                        @if($src)
                                            <img src="{{ $src }}" alt="" class="admin-thumb">
                                        @else
                                            <span class="mono text-[0.62rem] text-[var(--muted)]">No image</span>
                                        @endif
                                    @elseif($type === 'boolean')
                                        <span class="badge {{ $value ? 'badge-yes' : 'badge-no' }}">{{ $value ? 'Yes' : 'No' }}</span>
                                    @elseif($type === 'date')
                                        <span class="whitespace-nowrap">{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('M j, Y') : '—' }}</span>
                                    @elseif($type === 'badge')
                                        <span class="badge badge-accent">{{ $value }}</span>
                                    @else
                                        <span class="{{ $loop->first ? 'font-medium text-[var(--text)]' : '' }}">{{ $value ?: '—' }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    @if(in_array($meta['route'], ['admin.projects', 'admin.posts']))
                                        @php
                                            $publicRoute = $meta['route'] === 'admin.projects' ? 'projects.show' : 'blog.show';
                                        @endphp
                                        @if($item->slug)
                                            <a href="{{ route($publicRoute, $item) }}" target="_blank" class="icon-btn !h-8 !w-8" aria-label="View on site" title="View on site">
                                                <x-icon name="eye" class="h-3.5 w-3.5" />
                                            </a>
                                        @endif
                                    @endif
                                    <a href="{{ route($meta['route'].'.edit', $item) }}" class="icon-btn !h-8 !w-8" aria-label="Edit" title="Edit">
                                        <x-icon name="edit" class="h-3.5 w-3.5" />
                                    </a>
                                    <form method="POST" action="{{ route($meta['route'].'.destroy', $item) }}" onsubmit="return confirm('Delete this {{ Str::lower($meta['singular']) }}? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn !h-8 !w-8 hover:!border-rose-400/40 hover:!text-rose-400" aria-label="Delete" title="Delete">
                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($meta['columns']) + 1 }}" class="py-12 text-center">
                                <p class="font-display text-sm font-semibold">Nothing here yet</p>
                                <p class="mt-1 text-xs text-[var(--muted)]">Create your first {{ Str::lower($meta['singular']) }} to get started.</p>
                                <a href="{{ route($meta['route'].'.create') }}" class="btn btn-primary btn-sm mt-4">Add {{ Str::lower($meta['singular']) }}</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($items->hasPages())
        <div class="pagination-wrap">{{ $items->links() }}</div>
    @endif
</div>
@endsection
