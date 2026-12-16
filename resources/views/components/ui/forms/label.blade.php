@props([
    'for' => null,
    'required' => false,
    'optional' => false,
    'value' => null,
])

<label
    @if($for) for="{{ $for }}" @endif
    {{ $attributes->class(['inline-flex items-center gap-1 text-sm font-medium text-ui-text dark:text-zinc-200']) }}
>
    <span>{{ $value ?? $slot }}</span>
    @if($required)
        <span class="text-ui-danger" aria-hidden="true">*</span>
        <span class="sr-only">(obligatoire)</span>
    @elseif($optional)
        <span class="text-xs font-normal text-ui-muted dark:text-zinc-400">(optionnel)</span>
    @endif
</label>
