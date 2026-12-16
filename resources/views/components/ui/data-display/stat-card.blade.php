@props([
    'label',
    'value',
    'icon' => null,
    'trend' => null,
    'trendDirection' => 'neutral',
    'description' => null,
])

@php
    $trendStyles = [
        'up' => 'text-green-700 bg-green-50 dark:text-green-400 dark:bg-green-950/40',
        'down' => 'text-red-700 bg-red-50 dark:text-red-400 dark:bg-red-950/40',
        'neutral' => 'text-slate-700 bg-slate-100 dark:text-zinc-300 dark:bg-zinc-800',
    ];
    $trendStyle = $trendStyles[$trendDirection] ?? $trendStyles['neutral'];
@endphp

<div {{ $attributes->class(['rounded-2xl border border-ui-border bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium text-ui-muted dark:text-zinc-400">{{ $label }}</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-ui-text dark:text-zinc-100">{{ $value }}</p>
        </div>
        @if($icon)
            <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-ui-primary-soft text-ui-primary dark:bg-indigo-950/30">
                <x-dynamic-component :component="$icon" class="size-5" aria-hidden="true" />
            </div>
        @elseif(isset($media))
            <div class="shrink-0">{{ $media }}</div>
        @endif
    </div>

    @if($trend || $description)
        <div class="mt-4 flex flex-wrap items-center gap-2 text-sm">
            @if($trend)
                <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 font-medium {{ $trendStyle }}">
                    @if($trendDirection === 'up')
                        <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0110 17z" clip-rule="evenodd"/></svg>
                    @elseif($trendDirection === 'down')
                        <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v10.638l3.96-4.158a.75.75 0 111.08 1.04l-5.25 5.5a.75.75 0 01-1.08 0l-5.25-5.5a.75.75 0 111.08-1.04l3.96 4.158V3.75A.75.75 0 0110 3z" clip-rule="evenodd"/></svg>
                    @endif
                    <span>{{ $trend }}</span>
                </span>
            @endif
            @if($description)
                <span class="text-ui-muted dark:text-zinc-400">{{ $description }}</span>
            @endif
        </div>
    @endif
</div>
