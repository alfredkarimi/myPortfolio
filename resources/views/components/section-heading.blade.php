@props(['eyebrow' => null, 'title', 'lead' => null, 'align' => 'left'])

<div {{ $attributes->merge(['class' => $align === 'center' ? 'text-center mx-auto max-w-2xl' : '']) }} data-reveal>
    @if($eyebrow)
        <span class="eyebrow {{ $align === 'center' ? 'justify-center' : '' }}">{{ $eyebrow }}</span>
    @endif
    <h2 class="section-title">{!! $title !!}</h2>
    @if($lead)
        <p class="section-lead {{ $align === 'center' ? 'mx-auto' : '' }}">{{ $lead }}</p>
    @endif
    {{ $slot ?? '' }}
</div>
