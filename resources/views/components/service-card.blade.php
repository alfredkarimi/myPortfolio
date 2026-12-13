@props(['service', 'delay' => 0])

<article class="card card--hover flex h-full flex-col gap-5 p-7" data-reveal style="--reveal-delay: {{ $delay }}ms">
    <div class="flex items-start justify-between gap-4">
        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-[rgba(129,140,248,.25)] bg-[rgba(99,102,241,.12)] text-[var(--primary)]">
            <x-icon :name="$service->icon ?: 'sparkles'" class="h-5 w-5" />
        </span>
        @if($service->starting_price)
            <span class="pill">{{ $service->starting_price }}</span>
        @endif
    </div>
    <div>
        <h3 class="font-display text-lg font-bold tracking-tight">{{ $service->title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-[var(--muted)]">{{ $service->description }}</p>
    </div>
    @if(count($service->featureList()))
        <ul class="space-y-2 text-sm text-[var(--muted-strong)]">
            @foreach($service->featureList() as $feature)
                <li class="flex items-start gap-2">
                    <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 flex-shrink-0 text-[var(--primary)]" />
                    <span>{{ $feature }}</span>
                </li>
            @endforeach
        </ul>
    @endif
    <a href="{{ $service->cta_url ?: '#contact' }}" class="link-arrow mt-auto pt-1">
        {{ $service->cta_label ?: 'Start a project' }} <x-icon name="arrow-right" class="h-3.5 w-3.5" />
    </a>
</article>
