@props([
    'label' => null,
    'description' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'id' => null,
    'name' => null,
    'checked' => false,
    'value' => '1',
    'bag' => 'default',
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $field = $name;
    $id = $id ?? $name ?? 'checkbox-'.\Illuminate\Support\Str::random(8);
    $messages = $error ? collect((array) $error) : ($field ? collect($errors->getBag($bag)->get($field)) : collect());
    $hasError = $messages->isNotEmpty();
    $descId = $description ? $id.'-desc' : null;
    $errorId = $hasError ? $id.'-error' : null;
    $describedBy = collect([$descId, $errorId])->filter()->implode(' ');
@endphp

<div class="space-y-1.5">
    <label for="{{ $id }}" class="inline-flex items-start gap-3 {{ $disabled ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }}">
        <input
            id="{{ $id }}"
            @if($name) name="{{ $name }}" @endif
            type="checkbox"
            value="{{ $value }}"
            @checked($checked)
            @if($disabled) disabled @endif
            @if($required) required aria-required="true" @endif
            @if($hasError) aria-invalid="true" @endif
            @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->class(['mt-0.5 size-4 rounded border-ui-border text-ui-primary shadow-sm focus:ring-2 focus:ring-ui-primary/20 focus:ring-offset-0 dark:border-zinc-600 dark:bg-zinc-900']) }}
        />
        <span class="min-w-0">
            @if($label)
                <span class="block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $label }}</span>
            @endif
            @if($description)
                <span id="{{ $descId }}" class="block text-sm text-ui-muted dark:text-zinc-400">{{ $description }}</span>
            @endif
            @if($slot->isNotEmpty())
                <span class="block text-sm text-ui-text dark:text-zinc-200">{{ $slot }}</span>
            @endif
        </span>
    </label>
    @if($hasError)
        <x-ui.forms.error :for="$id" :messages="$messages->all()" />
    @endif
</div>
