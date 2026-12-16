@props([
    'variant' => 'info',
    'title' => null,
    'message' => null,
    'dismissible' => true,
    'timeout' => 5000,
    'show' => true,
])

@php
    $styles = [
        'info' => 'border-blue-200 bg-white text-ui-text dark:bg-zinc-900 dark:border-blue-900',
        'success' => 'border-green-200 bg-white text-ui-text dark:bg-zinc-900 dark:border-green-900',
        'warning' => 'border-amber-200 bg-white text-ui-text dark:bg-zinc-900 dark:border-amber-900',
        'danger' => 'border-red-200 bg-white text-ui-text dark:bg-zinc-900 dark:border-red-900',
    ];
    $icons = [
        'info' => 'text-blue-600', 'success' => 'text-green-600', 'warning' => 'text-amber-600', 'danger' => 'text-red-600',
    ];
    $glyph = [
        'info' => '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/>',
        'success' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>',
        'warning' => '<path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>',
        'danger' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>',
    ];
@endphp

<div
    x-data="{ open: @js((bool) $show), timer: null, init() { if (this.open && {{ (int) $timeout }} > 0) { this.timer = setTimeout(() => this.open = false, {{ (int) $timeout }}) } } }"
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2 scale-95"
    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    {{ $attributes->class(['pointer-events-auto flex w-full max-w-sm gap-3 rounded-xl border p-4 shadow-lg', $styles[$variant] ?? $styles['info']]) }}
    role="{{ $variant === 'danger' ? 'alert' : 'status' }}"
    aria-live="{{ $variant === 'danger' ? 'assertive' : 'polite' }}"
>
    <div class="mt-0.5 shrink-0 {{ $icons[$variant] ?? $icons['info'] }}">
        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">{!! $glyph[$variant] ?? $glyph['info'] !!}</svg>
    </div>
    <div class="min-w-0 flex-1">
        @if($title)<p class="text-sm font-semibold">{{ $title }}</p>@endif
        @if($message)<p class="mt-0.5 text-sm text-ui-muted dark:text-zinc-400">{{ $message }}</p>@endif
        @if($slot->isNotEmpty())<div class="mt-0.5 text-sm text-ui-muted dark:text-zinc-400">{{ $slot }}</div>@endif
    </div>
    @if($dismissible)
        <button type="button" @click="open = false; if (timer) clearTimeout(timer)" class="-m-1 inline-flex size-8 shrink-0 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary dark:hover:bg-zinc-800 dark:hover:text-zinc-200" aria-label="Fermer la notification">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/></svg>
        </button>
    @endif
</div>
