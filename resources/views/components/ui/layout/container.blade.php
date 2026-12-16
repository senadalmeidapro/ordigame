@props([
    'maxWidth' => '7xl',
    'padded' => true,
])

@php
    $widths = [
        'sm' => 'max-w-screen-sm',
        'md' => 'max-w-screen-md',
        'lg' => 'max-w-screen-lg',
        'xl' => 'max-w-screen-xl',
        '2xl' => 'max-w-screen-2xl',
        '7xl' => 'max-w-7xl',
        'full' => 'max-w-full',
    ];
    $width = $widths[$maxWidth] ?? $maxWidth;
    $padding = $padded ? 'px-4 sm:px-6 lg:px-8' : '';
@endphp

<div {{ $attributes->class(['mx-auto w-full', $width, $padding]) }}>
    {{ $slot }}
</div>
