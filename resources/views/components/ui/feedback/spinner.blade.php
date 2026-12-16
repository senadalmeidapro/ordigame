@props([
    'size' => 'md',
    'label' => 'Chargement?',
])

@php
    $sizes = ['xs' => 'size-3.5', 'sm' => 'size-4', 'md' => 'size-6', 'lg' => 'size-8', 'xl' => 'size-10'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-2 text-ui-muted dark:text-zinc-400'])->merge(['role' => 'status', 'aria-live' => 'polite']) }}>
    <svg class="{{ $sizeClass }} animate-spin text-ui-primary" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
    </svg>
    <span class="sr-only">{{ $label }}</span>
    @if($slot->isNotEmpty())
        <span class="text-sm">{{ $slot }}</span>
    @endif
</span>
