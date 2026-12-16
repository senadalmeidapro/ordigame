@props([
    'value' => 0,
    'max' => 100,
    'label' => null,
    'showValue' => false,
    'variant' => 'primary',
    'size' => 'md',
    'indeterminate' => false,
])

@php
    $percent = $max > 0 ? min(100, max(0, ($value / $max) * 100)) : 0;
    $bars = [
        'primary' => 'bg-ui-primary',
        'success' => 'bg-ui-success',
        'warning' => 'bg-ui-warning',
        'danger' => 'bg-ui-danger',
        'info' => 'bg-ui-info',
    ];
    $sizes = ['sm' => 'h-1.5', 'md' => 'h-2.5', 'lg' => 'h-3.5'];
    $bar = $bars[$variant] ?? $bars['primary'];
    $height = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->class(['w-full']) }}>
    @if($label || $showValue)
        <div class="mb-1.5 flex items-center justify-between gap-3 text-sm">
            <span class="font-medium text-ui-text dark:text-zinc-200">{{ $label }}</span>
            @if($showValue && ! $indeterminate)
                <span class="text-ui-muted dark:text-zinc-400">{{ round($percent) }}%</span>
            @endif
        </div>
    @endif
    <div class="w-full overflow-hidden rounded-full bg-slate-200 dark:bg-zinc-800 {{ $height }}" role="progressbar"
        aria-valuemin="0" aria-valuemax="{{ $max }}"
        @if(! $indeterminate) aria-valuenow="{{ $value }}" aria-valuetext="{{ round($percent) }}%" @endif
        @if($label) aria-label="{{ $label }}" @endif>
        @if($indeterminate)
            <div class="h-full w-1/3 animate-pulse rounded-full {{ $bar }}"></div>
        @else
            <div class="h-full rounded-full {{ $bar }} transition-all duration-300" style="width: {{ $percent }}%"></div>
        @endif
    </div>
</div>
