@props([
    'title' => null,
    'description' => null,
])

<div {{ $attributes->class(['flex flex-col gap-4 border-b border-ui-border pb-5 dark:border-zinc-800 sm:flex-row sm:items-start sm:justify-between']) }}>
    <div class="min-w-0 space-y-2">
        @isset($breadcrumbs)
            <div>{{ $breadcrumbs }}</div>
        @endisset

        @if(isset($eyebrow))
            <p class="text-sm font-semibold text-ui-primary">{{ $eyebrow }}</p>
        @endif

        @if($title)
            <h1 class="text-3xl font-semibold tracking-tight text-ui-text dark:text-zinc-100 sm:text-4xl" style="font-family: var(--font-display, 'Space Grotesk', sans-serif);">{{ $title }}</h1>
        @endif

        @if($description)
            <p class="max-w-3xl text-sm leading-7 text-ui-muted dark:text-zinc-400 sm:text-base">{{ $description }}</p>
        @endif

        @isset($meta)
            <div class="flex flex-wrap items-center gap-2 pt-1">{{ $meta }}</div>
        @endisset

        {{ $slot }}
    </div>

    @isset($actions)
        <div class="flex shrink-0 flex-wrap items-center gap-3">
            {{ $actions }}
        </div>
    @endisset
</div>
