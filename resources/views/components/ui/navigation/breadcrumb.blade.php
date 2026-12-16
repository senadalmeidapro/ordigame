@props([
    'items' => [],
    'separator' => '/',
    'label' => 'Fil d\'Ariane',
])

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-2 text-sm text-ui-muted dark:text-zinc-400">
        @foreach($items as $index => $item)
            @php
                $isLast = $loop->last;
                $itemLabel = is_array($item) ? ($item['label'] ?? '') : $item;
                $itemUrl = is_array($item) ? ($item['url'] ?? $item['href'] ?? null) : null;
                $itemIcon = is_array($item) ? ($item['icon'] ?? null) : null;
            @endphp
            <li class="inline-flex items-center gap-2 min-w-0">
                @if(! $loop->first)
                    <span class="select-none text-slate-400 dark:text-zinc-600" aria-hidden="true">{{ $separator }}</span>
                @endif
                @if($itemUrl && ! $isLast)
                    <a href="{{ $itemUrl }}" class="inline-flex items-center gap-1.5 hover:text-ui-text transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary rounded-sm dark:hover:text-zinc-200">
                        @if($itemIcon)<x-dynamic-component :component="$itemIcon" class="size-4" aria-hidden="true" />@endif
                        <span>{{ $itemLabel }}</span>
                    </a>
                @else
                    <span @if($isLast) aria-current="page" class="font-medium text-ui-text dark:text-zinc-100" @endif class="inline-flex items-center gap-1.5">
                        @if($itemIcon)<x-dynamic-component :component="$itemIcon" class="size-4" aria-hidden="true" />@endif
                        <span class="truncate">{{ $itemLabel }}</span>
                    </span>
                @endif
            </li>
        @endforeach
        {{ $slot }}
    </ol>
</nav>
