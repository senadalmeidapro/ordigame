@props([
    'type' => 'text',
    'size' => 'md',
    'label' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'optional' => false,
    'disabled' => false,
    'readonly' => false,
    'leadingIcon' => null,
    'trailingIcon' => null,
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
    $sizes = [
        'sm' => 'h-9 text-sm px-3',
        'md' => 'h-10 text-sm px-3.5',
        'lg' => 'h-11 text-base px-4',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $base = 'block w-full rounded-lg border bg-white text-ui-text placeholder:text-slate-400 shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-ui-primary/20 focus:border-ui-primary disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed read-only:bg-slate-50 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:border-zinc-700 dark:focus:border-ui-primary dark:disabled:bg-zinc-900/60';
    $state = $hasError ? 'border-ui-danger focus:border-ui-danger focus:ring-red-500/15' : 'border-ui-border';
    $hasLeading = $leadingIcon || isset($prefix) || isset($leading);
    $hasTrailing = $trailingIcon || isset($suffix) || isset($trailing);
    $wireModel = $attributes->wire('model');
@endphp

<div class="space-y-1.5">
    @if($label)
        <x-ui.forms.label :for="$id" :required="$required" :optional="$optional" :value="$label" />
    @endif

    @if($hint)
        <p id="{{ $hintId }}" class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <div class="relative flex items-center">
        @if($hasLeading)
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 dark:text-zinc-500">
                @if($leadingIcon)
                    <x-dynamic-component :component="$leadingIcon" class="size-4" aria-hidden="true" />
                @else
                    <span class="pointer-events-auto text-sm">{{ $prefix ?? $leading }}</span>
                @endif
            </div>
        @endif

        <input
            @if($id) id="{{ $id }}" @endif
            @if($name) name="{{ $name }}" @endif
            type="{{ $type }}"
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            @if($required) required aria-required="true" @endif
            @if($hasError) aria-invalid="true" @endif
            @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->class([$base, $state, $sizeClass, $hasLeading ? 'pl-10' : '', $hasTrailing ? 'pr-10' : '']) }}
        />

        @if($hasTrailing)
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 dark:text-zinc-500">
                @if($trailingIcon)
                    <x-dynamic-component :component="$trailingIcon" class="size-4" aria-hidden="true" />
                @else
                    <span class="pointer-events-auto text-sm">{{ $suffix ?? $trailing }}</span>
                @endif
            </div>
        @endif
    </div>

    @if($hasError)
        <x-ui.forms.error :for="$id" :messages="$messages->all()" />
    @endif
</div>
