@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'loading' => false,
    'disabled' => false,
    'fullWidth' => false,
    'icon' => null,
    'iconTrailing' => null,
])

@php
    $isBusy = (bool) $loading;
    $isDisabled = (bool) $disabled || $isBusy;
    $tag = $href && ! $isDisabled ? 'a' : 'button';
    $variants = [
        'primary' => 'bg-ui-primary text-white border-transparent hover:bg-ui-primary-dark focus-visible:outline-ui-primary shadow-sm',
        'secondary' => 'bg-ui-secondary text-white border-transparent hover:bg-violet-700 focus-visible:outline-ui-secondary shadow-sm',
        'outline' => 'bg-transparent text-ui-primary border-ui-primary/40 hover:bg-ui-primary-soft hover:border-ui-primary focus-visible:outline-ui-primary',
        'ghost' => 'bg-transparent text-ui-text border-transparent hover:bg-slate-100 focus-visible:outline-slate-400 dark:text-zinc-200 dark:hover:bg-zinc-800',
        'danger' => 'bg-ui-danger text-white border-transparent hover:bg-red-600 focus-visible:outline-ui-danger shadow-sm',
        'link' => 'bg-transparent text-ui-primary border-transparent underline-offset-4 hover:underline px-0 shadow-none focus-visible:outline-ui-primary',
    ];
    $sizes = [
        'xs' => 'text-xs gap-1.5 px-2.5 py-1.5 rounded-lg',
        'sm' => 'text-sm gap-2 px-3 py-2 rounded-[10px]',
        'md' => 'text-sm gap-2 px-4 py-2.5 rounded-xl',
        'lg' => 'text-base gap-2.5 px-5 py-3 rounded-xl',
    ];
    $variantClass = $variants[$variant] ?? $variants['primary'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $base = 'inline-flex items-center justify-center font-semibold border transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:pointer-events-none select-none';
    $widthClass = $fullWidth ? 'w-full' : '';
    $iconSize = match ($size) { 'xs' => 'size-3.5', 'sm' => 'size-4', 'lg' => 'size-5', default => 'size-4' };
@endphp

<{{ $tag }}
    @if($tag === 'button') type="{{ $type }}" @endif
    @if($href && ! $isDisabled) href="{{ $href }}" @endif
    @if($isDisabled && $tag === 'button') disabled @endif
    @if($isBusy) aria-busy="true" @endif
    {{ $attributes->class([$base, $variantClass, $sizeClass, $widthClass]) }}
>
    @if($isBusy)
        <svg class="{{ $iconSize }} animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
    @elseif($icon)
        <x-dynamic-component :component="$icon" class="{{ $iconSize }}" aria-hidden="true" />
    @elseif(isset($leading))
        <span class="{{ $iconSize }} inline-flex items-center justify-center shrink-0" aria-hidden="true">{{ $leading }}</span>
    @endif

    <span class="{{ $isBusy ? 'opacity-90' : '' }}">{{ $slot }}</span>

    @if(! $isBusy && $iconTrailing)
        <x-dynamic-component :component="$iconTrailing" class="{{ $iconSize }}" aria-hidden="true" />
    @elseif(! $isBusy && isset($trailing))
        <span class="{{ $iconSize }} inline-flex items-center justify-center shrink-0" aria-hidden="true">{{ $trailing }}</span>
    @endif
</{{ $tag }}>
