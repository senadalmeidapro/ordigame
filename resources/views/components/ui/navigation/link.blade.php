@props([
    'href' => null,
    'route' => null,
    'params' => [],
    'active' => null,
    'external' => false,
    'icon' => null,
    'iconTrailing' => null,
    'variant' => 'default',
    'disabled' => false,
])

@php
    $url = $href ?? ($route ? route($route, $params) : '#');
    $isActive = is_bool($active) ? $active : ($route ? request()->routeIs($route) : request()->fullUrlIs($url));
    $variants = [
        'default' => $isActive ? 'text-ui-primary-dark font-semibold' : 'text-ui-muted hover:text-ui-text',
        'muted' => $isActive ? 'text-ui-text font-semibold' : 'text-slate-500 hover:text-ui-text',
        'button' => $isActive ? 'text-white bg-ui-primary' : 'text-ui-text hover:bg-slate-100',
    ];
    $base = 'inline-flex items-center gap-2 text-sm transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary rounded-sm';
    $variantClass = $variants[$variant] ?? $variants['default'];
@endphp

<a
    href="{{ $url }}"
    @if($external) target="_blank" rel="noopener noreferrer" @endif
    @if($disabled) aria-disabled="true" tabindex="-1" @endif
    @if($isActive) aria-current="page" @endif
    {{ $attributes->class([$base, $variantClass, $disabled ? 'pointer-events-none opacity-50' : '']) }}
>
    @if($icon)
        <x-dynamic-component :component="$icon" class="size-4 shrink-0" aria-hidden="true" />
    @elseif(isset($leading))
        <span class="size-4 shrink-0 inline-flex" aria-hidden="true">{{ $leading }}</span>
    @endif
    <span>{{ $slot }}</span>
    @if($external)
        <svg class="size-3.5 shrink-0 opacity-70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z" clip-rule="evenodd"/></svg>
    @endif
    @if($iconTrailing)
        <x-dynamic-component :component="$iconTrailing" class="size-4 shrink-0" aria-hidden="true" />
    @elseif(isset($trailing))
        <span class="size-4 shrink-0 inline-flex" aria-hidden="true">{{ $trailing }}</span>
    @endif
</a>
