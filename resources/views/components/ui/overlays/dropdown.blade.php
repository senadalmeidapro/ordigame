@props([
    'align' => 'left',
    'width' => 'md',
    'triggerLabel' => null,
    'closeOnClick' => true,
])

@php
    $alignClass = match ($align) {
        'right', 'end' => 'right-0 origin-top-right',
        'center' => 'left-1/2 -translate-x-1/2 origin-top',
        default => 'left-0 origin-top-left',
    };
    $widthClass = match ($width) {
        'sm' => 'w-40', 'md' => 'w-56', 'lg' => 'w-72', 'full' => 'w-full', default => 'w-56',
    };
@endphp

<div x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" {{ $attributes->class(['relative inline-flex']) }}>
    <div @click="open = !open" @keydown.enter.prevent="open = !open" @keydown.space.prevent="open = !open"
        :aria-expanded="open.toString()" aria-haspopup="menu"
        class="inline-flex">
        @if(isset($trigger))
            {{ $trigger }}
        @else
            <button type="button" class="inline-flex items-center gap-2 rounded-lg border border-ui-border bg-white px-3 py-2 text-sm font-medium text-ui-text shadow-sm hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800">
                <span>{{ $triggerLabel ?? 'Options' }}</span>
                <svg class="size-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
        @endif
    </div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @if($closeOnClick) @click="if ($event.target.closest('a,button,[data-close-dropdown]')) open = false" @endif
        style="display: none;"
        class="absolute z-30 mt-2 {{ $widthClass }} {{ $alignClass }} rounded-xl border border-ui-border bg-white p-1 shadow-lg focus:outline-none dark:border-zinc-800 dark:bg-zinc-900"
        role="menu"
        aria-orientation="vertical"
    >
        {{ $slot }}
    </div>
</div>
