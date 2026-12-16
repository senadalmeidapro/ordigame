@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
    'icon' => null,
])

@php
    $styles = [
        'info' => ['wrap' => 'bg-blue-50 border-blue-200 text-blue-900 dark:bg-blue-950/40 dark:border-blue-900 dark:text-blue-100', 'icon' => 'text-blue-600 dark:text-blue-400'],
        'success' => ['wrap' => 'bg-green-50 border-green-200 text-green-900 dark:bg-green-950/40 dark:border-green-900 dark:text-green-100', 'icon' => 'text-green-600 dark:text-green-400'],
        'warning' => ['wrap' => 'bg-amber-50 border-amber-200 text-amber-900 dark:bg-amber-950/40 dark:border-amber-900 dark:text-amber-100', 'icon' => 'text-amber-600 dark:text-amber-400'],
        'danger' => ['wrap' => 'bg-red-50 border-red-200 text-red-900 dark:bg-red-950/40 dark:border-red-900 dark:text-red-100', 'icon' => 'text-red-600 dark:text-red-400'],
    ];
    $style = $styles[$variant] ?? $styles['info'];
    $defaultIcons = [
        'info' => '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/>',
        'success' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>',
        'warning' => '<path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>',
        'danger' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>',
    ];
@endphp

<div
    x-data="{ open: true }"
    x-show="open"
    x-transition.opacity
    {{ $attributes->class(['relative flex gap-3 rounded-xl border px-4 py-3', $style['wrap']])->merge(['role' => $variant === 'danger' ? 'alert' : 'status']) }}
>
    <div class="mt-0.5 shrink-0 {{ $style['icon'] }}">
        @if($icon)
            <x-dynamic-component :component="$icon" class="size-5" aria-hidden="true" />
        @else
            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">{!! $defaultIcons[$variant] ?? $defaultIcons['info'] !!}</svg>
        @endif
    </div>
    <div class="min-w-0 flex-1">
        @if($title)
            <p class="font-semibold leading-6">{{ $title }}</p>
        @endif
        <div class="text-sm leading-6 {{ $title ? 'mt-0.5' : '' }}">{{ $slot }}</div>
    </div>
    @if($dismissible)
        <button type="button" @click="open = false" class="-m-1 inline-flex size-8 shrink-0 items-center justify-center rounded-md opacity-70 transition hover:bg-black/5 hover:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current dark:hover:bg-white/10" aria-label="Fermer l'alerte">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/></svg>
        </button>
    @endif
</div>
