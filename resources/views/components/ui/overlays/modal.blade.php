@props([
    'name' => null,
    'show' => false,
    'maxWidth' => 'lg',
    'title' => null,
    'description' => null,
    'closeable' => true,
])

@php
    $id = $name ?? 'modal-'.\Illuminate\Support\Str::random(8);
    $widths = [
        'sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-md', 'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl', '2xl' => 'sm:max-w-2xl', '3xl' => 'sm:max-w-3xl', 'full' => 'sm:max-w-[calc(100vw-2rem)]',
    ];
    $width = $widths[$maxWidth] ?? $widths['lg'];
@endphp

<div
    x-data="{ open: @js((bool) $show) }"
    x-on:open-modal.window="if ($event.detail === @js($id) || $event.detail?.name === @js($id)) open = true"
    x-on:close-modal.window="if (! $event.detail || $event.detail === @js($id) || $event.detail?.name === @js($id)) open = false"
    x-on:keydown.escape.window="if (open && {{ $closeable ? 'true' : 'false' }}) open = false"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
    {{ $attributes }}
>
    <div
        x-show="open"
        x-transition.opacity.duration.200ms
        class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
        style="display: none;"
        aria-labelledby="{{ $id }}-title"
        role="dialog"
        aria-modal="true"
    >
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-[2px]" @if($closeable) @click="open = false" @endif aria-hidden="true"></div>

        <div
            x-show="open"
            x-trap.noscroll.inert="open"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative w-full overflow-hidden rounded-2xl border border-ui-border bg-white shadow-2xl dark:border-zinc-800 dark:bg-zinc-900 {{ $width }}"
        >
            @if($title || $closeable || isset($header))
                <div class="flex items-start justify-between gap-4 border-b border-ui-border px-5 py-4 dark:border-zinc-800">
                    <div class="min-w-0">
                        @if(isset($header))
                            {{ $header }}
                        @else
                            @if($title)
                                <h2 id="{{ $id }}-title" class="text-base font-semibold text-ui-text dark:text-zinc-100">{{ $title }}</h2>
                            @endif
                            @if($description)
                                <p class="mt-1 text-sm text-ui-muted dark:text-zinc-400">{{ $description }}</p>
                            @endif
                        @endif
                    </div>
                    @if($closeable)
                        <button type="button" @click="open = false" class="-m-1 inline-flex size-9 shrink-0 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary dark:hover:bg-zinc-800 dark:hover:text-zinc-200" aria-label="Fermer">
                            <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/></svg>
                        </button>
                    @endif
                </div>
            @endif

            <div class="px-5 py-4">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-ui-border bg-slate-50/70 px-5 py-4 dark:border-zinc-800 dark:bg-zinc-950/30">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
