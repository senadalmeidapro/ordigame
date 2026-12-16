@props([
    'variant' => 'default',
    'padding' => 'md',
    'hover' => false,
    'as' => 'div',
])

@php
    $variants = [
        'default' => 'bg-ui-surface border-ui-border dark:bg-zinc-900 dark:border-zinc-800',
        'muted' => 'bg-slate-50/80 border-slate-200 dark:bg-zinc-950/40 dark:border-zinc-800',
        'outline' => 'bg-transparent border-ui-border dark:border-zinc-800',
    ];
    $paddings = ['none' => '', 'sm' => 'p-4', 'md' => 'p-5 sm:p-6', 'lg' => 'p-6 sm:p-8'];
    $bodyPadding = $paddings[$padding] ?? $paddings['md'];
    $hoverClass = $hover ? 'transition-shadow duration-200 hover:shadow-md hover:border-slate-300 dark:hover:border-zinc-700' : '';
    $tag = $as;
@endphp

<{{ $tag }} {{ $attributes->class(['rounded-2xl border shadow-sm', $variants[$variant] ?? $variants['default'], $hoverClass]) }}>
    @isset($header)
        <div class="border-b border-ui-border px-5 py-4 sm:px-6 dark:border-zinc-800">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $bodyPadding }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-ui-border px-5 py-4 sm:px-6 dark:border-zinc-800 bg-slate-50/50 dark:bg-zinc-950/20 rounded-b-2xl">
            {{ $footer }}
        </div>
    @endisset
</{{ $tag }}>
