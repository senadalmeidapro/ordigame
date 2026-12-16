@props([
    'label' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'optional' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 4,
    'resize' => 'vertical',
    'maxlength' => null,
    'showCount' => false,
    'id' => null,
    'name' => null,
    'bag' => 'default',
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $field = $name;
    $id = $id ?? $name;
    $messages = $error ? collect((array) $error) : ($field ? collect($errors->getBag($bag)->get($field)) : collect());
    $hasError = $messages->isNotEmpty();
    $hintId = $id && $hint ? $id.'-hint' : null;
    $errorId = $id && $hasError ? $id.'-error' : null;
    $describedBy = collect([$hintId, $errorId])->filter()->implode(' ');
    $resizeClass = match ($resize) { 'none' => 'resize-none', 'horizontal' => 'resize-x', 'both' => 'resize', default => 'resize-y' };
    $base = 'block w-full rounded-lg border bg-white text-ui-text placeholder:text-slate-400 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-ui-primary/20 focus:border-ui-primary disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed read-only:bg-slate-50 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:border-zinc-700 px-3.5 py-2.5 text-sm';
    $state = $hasError ? 'border-ui-danger focus:border-ui-danger focus:ring-red-500/15' : 'border-ui-border';
    $wireModel = $attributes->whereStartsWith('wire:model')->first();
    $currentValue = old($name, $attributes->get('value', $slot->isNotEmpty() ? (string) $slot : ''));
@endphp

<div class="space-y-1.5" @if($showCount && $maxlength) x-data="{ count: {{ mb_strlen((string) $currentValue) }} }" @endif>
    @if($label)
        <x-ui.forms.label :for="$id" :required="$required" :optional="$optional" :value="$label" />
    @endif

    @if($hint)
        <p id="{{ $hintId }}" class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <textarea
        @if($id) id="{{ $id }}" @endif
        @if($name) name="{{ $name }}" @endif
        rows="{{ $rows }}"
        @if($disabled) disabled @endif
        @if($readonly) readonly @endif
        @if($required) required aria-required="true" @endif
        @if($hasError) aria-invalid="true" @endif
        @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
        @if($showCount && $maxlength) x-on:input="count = $el.value.length" @endif
        {{ $attributes->class([$base, $state, $resizeClass]) }}
    >{{ old($name, $slot) }}</textarea>

    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            @if($hasError)
                <x-ui.forms.error :for="$id" :messages="$messages->all()" />
            @endif
        </div>
        @if($showCount && $maxlength)
            <p class="shrink-0 text-xs text-ui-muted dark:text-zinc-400" aria-live="polite">
                <span x-text="count">{{ mb_strlen((string) $currentValue) }}</span>/{{ $maxlength }}
            </p>
        @endif
    </div>
</div>
