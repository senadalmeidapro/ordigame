@props([
    'orientation' => 'horizontal',
    'attached' => false,
])

@php
    $vertical = $orientation === 'vertical';
    $layout = $vertical ? 'flex-col' : 'flex-row flex-wrap';
    $gap = $attached ? 'gap-0' : ($vertical ? 'gap-2' : 'gap-2');
    $attachedClasses = $attached
        ? ($vertical
            ? '[&>*]:rounded-none [&>*:first-child]:rounded-t-lg [&>*:last-child]:rounded-b-lg [&>*:not(:first-child)]:-mt-px'
            : '[&>*]:rounded-none [&>*:first-child]:rounded-l-lg [&>*:last-child]:rounded-r-lg [&>*:not(:first-child)]:-ml-px')
        : '';
@endphp

<div {{ $attributes->class(['inline-flex', $layout, $gap, $attachedClasses])->merge(['role' => 'group']) }}>
    {{ $slot }}
</div>
