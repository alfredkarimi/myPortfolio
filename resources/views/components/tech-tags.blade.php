@props(['items' => [], 'limit' => null])

<div {{ $attributes->merge(['class' => 'tech-tags']) }}>
    @foreach(collect($items)->take($limit ?? count($items)) as $tag)
        <span class="tech-tag">{{ $tag }}</span>
    @endforeach
</div>
