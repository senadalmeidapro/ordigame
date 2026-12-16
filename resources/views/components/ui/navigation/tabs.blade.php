@props([
    'tabs' => [],
    'default' => null,
    'variant' => 'underline',
])

@php
    $normalized = collect($tabs)->map(function ($tab, $key) {
        if (is_string($tab)) {
            return ['key' => is_string($key) ? $key : $tab, 'label' => $tab, 'disabled' => false];
        }
        return [
            'key' => $tab['key'] ?? $key,
            'label' => $tab['label'] ?? $key,
            'disabled' => (bool) ($tab['disabled'] ?? false),
            'icon' => $tab['icon'] ?? null,
        ];
    })->values();
    $initial = $default ?? ($normalized->first()['key'] ?? null);
    $isUnderline = $variant === 'underline';
    $listClass = $isUnderline
        ? 'flex gap-1 border-b border-ui-border dark:border-zinc-800'
        : 'inline-flex gap-1 rounded-lg bg-slate-100 p-1 dark:bg-zinc-800/80';
@endphp

<div x-data="{ tab: @js($initial) }" {{ $attributes->class(['w-full']) }}>
    <div role="tablist" aria-orientation="horizontal" class="{{ $listClass }}">
        @foreach($normalized as $tab)
            @php $key = $tab['key']; @endphp
            <button
                type="button"
                role="tab"
                id="tab-{{ $key }}"
                aria-controls="panel-{{ $key }}"
                :aria-selected="tab === @js($key)"
                :tabindex="tab === @js($key) ? 0 : -1"
                @click="tab = @js($key)"
                @keydown.arrow-right.prevent="$el.nextElementSibling?.focus(); $el.nextElementSibling?.click()"
                @keydown.arrow-left.prevent="$el.previousElementSibling?.focus(); $el.previousElementSibling?.click()"
                @disabled($tab['disabled'])
                class="{{ $isUnderline
                    ? 'inline-flex items-center gap-2 border-b-2 px-3 py-2.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary disabled:opacity-50 disabled:pointer-events-none'
                    : 'inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary disabled:opacity-50 disabled:pointer-events-none' }}"
                :class="tab === @js($key)
                    ? @js($isUnderline ? 'border-ui-primary text-ui-primary-dark dark:text-ui-primary' : 'bg-white text-ui-text shadow-sm dark:bg-zinc-900 dark:text-zinc-100')
                    : @js($isUnderline ? 'border-transparent text-ui-muted hover:text-ui-text hover:border-slate-300 dark:text-zinc-400 dark:hover:text-zinc-200' : 'text-ui-muted hover:text-ui-text dark:text-zinc-400 dark:hover:text-zinc-100')"
            >
                @if(!empty($tab['icon']))<x-dynamic-component :component="$tab['icon']" class="size-4" aria-hidden="true" />@endif
                <span>{{ $tab['label'] }}</span>
            </button>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $slot }}
    </div>
</div>
