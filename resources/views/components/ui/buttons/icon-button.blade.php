@props([
    'label',
    'variant' => 'ghost',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'loading' => false,
    'disabled' => false,
    'icon' => null,
    'tooltip' => null,
])

@php
    $isBusy = (bool) $loading;
    $isDisabled = (bool) $disabled || $isBusy;
    $tag = $href && ! $isDisabled ? 'a' : 'button';
    $variants = [
        'primary' => 'bg-ui-primary text-white border-transparent hover:bg-ui-primary-dark focus-visible:outline-ui-primary',
        'secondary' => 'bg-slate-800 text-white border-transparent hover:bg-slate-700 focus-visible:outline-slate-800 dark:bg-slate-200 dark:text-slate-900',
        'outline' => 'bg-transparent text-ui-text border-ui-border hover:bg-slate-50 focus-visible:outline-ui-primary dark:text-zinc-200 dark:border-zinc-700 dark:hover:bg-zinc-800',
        'ghost' => 'bg-transparent text-ui-muted border-transparent hover:bg-slate-100 hover:text-ui-text focus-visible:outline-slate-400 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100',
        'danger' => 'bg-ui-danger text-white border-transparent hover:bg-red-700 focus-visible:outline-ui-danger',
    ];
    $sizes = [
        'xs' => 'size-7 rounded-md',
        'sm' => 'size-8 rounded-lg',
        'md' => 'size-10 rounded-lg',
        'lg' => 'size-12 rounded-xl',
    ];
    $iconSizes = ['xs' => 'size-3.5', 'sm' => 'size-4', 'md' => 'size-5', 'lg' => 'size-6'];
    $variantClass = $variants[$variant] ?? $variants['ghost'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $iconSize = $iconSizes[$size] ?? $iconSizes['md'];
    $base = 'inline-flex items-center justify-center border transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:pointer-events-none shrink-0';
@endphp

<{{ $tag }}
    @if($tag === 'button') type="{{ $type }}" @endif
    @if($href && ! $isDisabled) href="{{ $href }}" @endif
    @if($isDisabled && $tag === 'button') disabled @endif
    @if($isBusy) aria-busy="true" @endif
    aria-label="{{ $label }}"
    @if($tooltip) title="{{ $tooltip }}" x-data x-tooltip.raw="{{ $tooltip }}" @endif
    {{ $attributes->class([$base, $variantClass, $sizeClass]) }}
>
    @if($isBusy)
        <svg class="{{ $iconSize }} animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
    @elseif($icon)
        <x-dynamic-component :component="$icon" class="{{ $iconSize }}" aria-hidden="true" />
    @else
        <span class="{{ $iconSize }} inline-flex items-center justify-center" aria-hidden="true">{{ $slot }}</span>
    @endif
</{{ $tag }}>
