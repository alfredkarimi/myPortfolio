@props(['links' => null, 'class' => ''])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2 '.$class]) }}>
    @foreach(($links ?? collect()) as $link)
        <a
            href="{{ $link->url }}"
            class="social-icon"
            target="{{ str_starts_with($link->url, 'mailto:') ? '_self' : '_blank' }}"
            rel="noopener noreferrer"
            aria-label="{{ $link->name }}"
            title="{{ $link->name }}"
        >
            <x-icon :name="$link->icon ?: 'link'" class="h-4 w-4" />
        </a>
    @endforeach
</div>
