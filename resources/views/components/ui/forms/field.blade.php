@props([
    'label' => null,
    'for' => null,
    'required' => false,
    'optional' => false,
    'hint' => null,
    'error' => null,
    'bag' => 'default',
])

@php
    $field = $for;
    $messages = $error ? collect((array) $error) : ($field ? collect($errors->getBag($bag)->get($field)) : collect());
    $hasError = $messages->isNotEmpty();
    $hintId = $field && $hint ? $field.'-hint' : null;
    $errorId = $field && $hasError ? $field.'-error' : null;
    $describedBy = collect([$hintId, $errorId])->filter()->implode(' ');
@endphp

<div {{ $attributes->class(['space-y-1.5']) }}>
    @if($label)
        <div class="flex items-center justify-between gap-3">
            <x-ui.forms.label :for="$field" :required="$required" :optional="$optional" :value="$label" />
            @isset($labelAction)
                <div class="shrink-0 text-sm">{{ $labelAction }}</div>
            @endisset
        </div>
    @endif

    @if($hint)
        <p id="{{ $hintId }}" class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <div @if($describedBy) data-describedby="{{ $describedBy }}" @endif data-invalid="{{ $hasError ? 'true' : 'false' }}">
        {{ $slot }}
    </div>

    @if($hasError)
        <x-ui.forms.error :for="$field" :messages="$messages->all()" />
    @endif
</div>
