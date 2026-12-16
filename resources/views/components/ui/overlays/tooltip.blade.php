@props([
    'text' => null,
    'placement' => 'top',
    'delay' => 150,
])

@php
    $positions = [
        'top' => 'bottom-full left-1/2 mb-2 -translate-x-1/2',
        'bottom' => 'top-full left-1/2 mt-2 -translate-x-1/2',
        'left' => 'right-full top-1/2 mr-2 -translate-y-1/2',
        'right' => 'left-full top-1/2 ml-2 -translate-y-1/2',
    ];
    $pos = $positions[$placement] ?? $positions['top'];
@endphp

<span
    x-data="{ open: false, t: null, show() { clearTimeout(this.t); this.t = setTimeout(() => this.open = true, {{ (int) $delay }}) }, hide() { clearTimeout(this.t); this.open = false } }"
    @mouseenter="show()" @mouseleave="hide()" @focusin="show()" @focusout="hide()" @keydown.escape.window="hide()"
    {{ $attributes->class(['relative inline-flex']) }}
>
    <span aria-describedby="tt-{{ md5($text ?? $slot->toHtml()) }}">{{ $trigger ?? $slot }}</span>
    @if($text || isset($content))
        <span
            x-show="open"
            x-transition.opacity.duration.100ms
            id="tt-{{ md5($text ?? (isset($content) ? $content->toHtml() : '')) }}"
            role="tooltip"
            style="display: none;"
            class="pointer-events-none absolute z-40 {{ $pos }} whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white shadow-lg dark:bg-zinc-700"
        >
            {{ $content ?? $text }}
        </span>
    @endif
</span>
