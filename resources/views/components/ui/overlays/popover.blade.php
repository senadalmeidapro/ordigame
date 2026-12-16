@props([
    'placement' => 'bottom',
    'width' => 'md',
    'closeOnClick' => true,
])

@php
    $placements = [
        'bottom' => 'top-full left-0 mt-2 origin-top-left',
        'bottom-end' => 'top-full right-0 mt-2 origin-top-right',
        'top' => 'bottom-full left-0 mb-2 origin-bottom-left',
        'top-end' => 'bottom-full right-0 mb-2 origin-bottom-right',
        'left' => 'right-full top-0 mr-2 origin-right',
        'right' => 'left-full top-0 ml-2 origin-left',
    ];
    $widths = ['sm' => 'w-56', 'md' => 'w-72', 'lg' => 'w-96', 'auto' => 'w-auto'];
    $pos = $placements[$placement] ?? $placements['bottom'];
    $w = $widths[$width] ?? $widths['md'];
@endphp

<div x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" {{ $attributes->class(['relative inline-flex']) }}>
    <div @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="dialog" class="inline-flex">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @if($closeOnClick) @click="if ($event.target.closest('[data-close-popover]')) open = false" @endif
        style="display: none;"
        class="absolute z-30 {{ $pos }} {{ $w }} rounded-xl border border-ui-border bg-white p-4 shadow-lg dark:border-zinc-800 dark:bg-zinc-900"
        role="dialog"
    >
        {{ $slot }}
    </div>
</div>
