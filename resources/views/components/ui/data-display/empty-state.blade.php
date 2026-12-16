@props([
    'title' => 'Rien à afficher',
    'description' => null,
    'icon' => null,
])

<div {{ $attributes->class(['flex flex-col items-center justify-center rounded-2xl border border-dashed border-ui-border bg-white px-6 py-12 text-center dark:border-zinc-700 dark:bg-zinc-900/40']) }}>
    <div class="mb-4 flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-zinc-800 dark:text-zinc-400">
        @if($icon)
            <x-dynamic-component :component="$icon" class="size-6" aria-hidden="true" />
        @elseif(isset($media))
            {{ $media }}
        @else
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
        @endif
    </div>
    <h3 class="text-base font-semibold text-ui-text dark:text-zinc-100">{{ $title }}</h3>
    @if($description)
        <p class="mt-2 max-w-md text-sm text-ui-muted dark:text-zinc-400">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
            {{ $action }}
        </div>
    @endisset
    {{ $slot }}
</div>
