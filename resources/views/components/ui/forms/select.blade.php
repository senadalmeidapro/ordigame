@props([
    'label' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'optional' => false,
    'disabled' => false,
    'placeholder' => null,
    'options' => null,
    'multiple' => false,
    'size' => 'md',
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
    $sizes = ['sm' => 'h-9 text-sm px-3', 'md' => 'h-10 text-sm px-3.5', 'lg' => 'h-11 text-base px-4'];
    $sizeClass = $multiple ? 'min-h-28 text-sm px-3 py-2' : ($sizes[$size] ?? $sizes['md']);
    $base = 'block w-full rounded-lg border bg-white text-ui-text shadow-sm transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-ui-primary/20 focus:border-ui-primary disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed dark:bg-zinc-900 dark:text-zinc-100 dark:border-zinc-700';
    $state = $hasError ? 'border-ui-danger focus:border-ui-danger focus:ring-red-500/15' : 'border-ui-border';
    $normalize = function ($opts) {
        $out = [];
        foreach ((array) $opts as $key => $value) {
            if (is_array($value) && array_key_exists('label', $value) && array_key_exists('value', $value)) {
                $out[] = ['value' => $value['value'], 'label' => $value['label'], 'disabled' => (bool) ($value['disabled'] ?? false)];
            } else {
                $out[] = ['value' => is_string($key) ? $key : $value, 'label' => $value, 'disabled' => false];
            }
        }
        return $out;
    };
    $normalized = $options !== null ? $normalize($options) : null;
    $selectedValue = old($name);
@endphp

<div class="space-y-1.5">
    @if($label)
        <x-ui.forms.label :for="$id" :required="$required" :optional="$optional" :value="$label" />
    @endif

    @if($hint)
        <p id="{{ $hintId }}" class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <div class="relative">
        <select
            @if($id) id="{{ $id }}" @endif
            @if($name) name="{{ $name }}" @endif
            @if($multiple) multiple @endif
            @if($disabled) disabled @endif
            @if($required) required aria-required="true" @endif
            @if($hasError) aria-invalid="true" @endif
            @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->class([$base, $state, $sizeClass, ! $multiple ? 'pr-10 appearance-none' : '']) }}
        >
            @if($placeholder && ! $multiple)
                <option value="">{{ $placeholder }}</option>
            @endif

            @if($normalized !== null)
                @foreach($normalized as $opt)
                    <option value="{{ $opt['value'] }}" @disabled($opt['disabled']) @selected((string) $selectedValue === (string) $opt['value'])>{{ $opt['label'] }}</option>
                @endforeach
            @else
                {{ $slot }}
            @endif
        </select>

        @if(! $multiple)
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 dark:text-zinc-500">
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </div>
        @endif
    </div>

    @if($hasError)
        <x-ui.forms.error :for="$id" :messages="$messages->all()" />
    @endif
</div>
