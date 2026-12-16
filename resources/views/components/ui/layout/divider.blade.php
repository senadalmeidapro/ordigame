@props([
    'orientation' => 'horizontal',
    'label' => null,
])

@if($orientation === 'vertical')
    <div {{ $attributes->merge(['role' => 'separator', 'aria-orientation' => 'vertical'])->class(['inline-flex self-stretch w-px bg-ui-border dark:bg-zinc-800']) }}></div>
@else
    @if($label)
        <div {{ $attributes->class(['flex items-center gap-3']) }} role="separator" aria-label="{{ $label }}">
            <div class="h-px flex-1 bg-ui-border dark:bg-zinc-800"></div>
            <span class="text-xs font-medium text-ui-muted dark:text-zinc-500">{{ $label }}</span>
            <div class="h-px flex-1 bg-ui-border dark:bg-zinc-800"></div>
        </div>
    @else
        <hr {{ $attributes->class(['border-0 h-px w-full bg-ui-border dark:bg-zinc-800']) }} />
    @endif
@endif
