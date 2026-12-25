@props(['items' => [], 'limit' => null])

@php
    $tags = collect($items)->take($limit ?? count($items));
@endphp

@if($tags->isNotEmpty())
    <div {{ $attributes->merge(['class' => 'tech-tags']) }}>
        @foreach($tags as $tag)
            <span class="tech-tag">{{ $tag }}</span>
        @endforeach
    </div>
@endif
