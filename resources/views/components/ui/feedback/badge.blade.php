@props([
    'variant' => 'default',
    'size' => 'md',
    'dot' => false,
    'icon' => null,
])

@php
    $variants = [
        'default' => 'bg-slate-100 text-slate-700 ring-slate-200 dark:bg-zinc-800 dark:text-zinc-200 dark:ring-zinc-700',
        'primary' => 'bg-ui-primary-soft text-ui-primary-dark ring-blue-200 dark:bg-ui-primary-soft dark:text-ui-primary dark:ring-ui-primary/30',
        'success' => 'bg-green-50 text-green-700 ring-green-200 dark:bg-green-950/40 dark:text-green-300 dark:ring-green-900',
        'warning' => 'bg-amber-50 text-amber-800 ring-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:ring-amber-900',
        'danger' => 'bg-red-50 text-red-700 ring-red-200 dark:bg-red-950/40 dark:text-red-300 dark:ring-red-900',
        'info' => 'bg-blue-50 text-blue-700 ring-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:ring-blue-900',
    ];
    $sizes = [
        'sm' => 'px-2 py-0.5 text-[11px] gap-1',
        'md' => 'px-2.5 py-1 text-xs gap-1.5',
        'lg' => 'px-3 py-1 text-sm gap-1.5',
    ];
    $dotColors = [
        'default' => 'bg-slate-500', 'primary' => 'bg-ui-primary', 'success' => 'bg-green-500',
        'warning' => 'bg-amber-500', 'danger' => 'bg-red-500', 'info' => 'bg-blue-500',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full font-medium ring-1 ring-inset whitespace-nowrap', $variants[$variant] ?? $variants['default'], $sizes[$size] ?? $sizes['md']]) }}>
    @if($dot)
        <span class="size-1.5 rounded-full {{ $dotColors[$variant] ?? $dotColors['default'] }}" aria-hidden="true"></span>
    @endif
    @if($icon)
        <x-dynamic-component :component="$icon" class="size-3.5" aria-hidden="true" />
    @endif
    {{ $slot }}
</span>
