@props([
    'label' => null,
    'description' => null,
    'onLabel' => 'Activ?',
    'offLabel' => 'Désactivé',
    'disabled' => false,
    'required' => false,
    'id' => null,
    'name' => null,
    'checked' => false,
    'value' => '1',
    'error' => null,
    'bag' => 'default',
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $field = $name;
    $id = $id ?? $name ?? 'toggle-'.\Illuminate\Support\Str::random(8);
    $messages = $error ? collect((array) $error) : ($field ? collect($errors->getBag($bag)->get($field)) : collect());
    $hasError = $messages->isNotEmpty();
    $descId = $description ? $id.'-desc' : null;
    $errorId = $hasError ? $id.'-error' : null;
    $describedBy = collect([$descId, $errorId])->filter()->implode(' ');
    $wireModel = $attributes->wire('model');
    $isLivewire = (bool) $wireModel->value();
    $initial = filter_var(old($name, $checked), FILTER_VALIDATE_BOOLEAN);
@endphp

<div class="space-y-1.5"
    @if(! $isLivewire) x-data="{ on: @js($initial) }" @endif
>
    <label for="{{ $id }}" class="inline-flex items-start gap-3 {{ $disabled ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }}">
        <input
            id="{{ $id }}"
            @if($name) name="{{ $name }}" @endif
            type="checkbox"
            value="{{ $value }}"
            class="sr-only peer"
            @checked($initial)
            @if($disabled) disabled @endif
            @if($required) required aria-required="true" @endif
            @if($hasError) aria-invalid="true" @endif
            @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if(! $isLivewire) x-model="on" @endif
            {{ $attributes->except('class') }}
        />
        <span
            aria-hidden="true"
            class="relative mt-0.5 inline-flex h-6 w-11 shrink-0 items-center rounded-full border border-transparent bg-slate-300 transition-colors duration-150 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ui-primary peer-checked:bg-ui-primary dark:bg-zinc-700 dark:peer-checked:bg-ui-primary"
        >
            <span class="inline-block size-5 translate-x-0.5 rounded-full bg-white shadow transition-transform duration-150 {{ $isLivewire ? ($initial ? 'translate-x-5' : '') : '' }}"
                @if(! $isLivewire) :class="on ? 'translate-x-5' : 'translate-x-0.5'" @endif></span>
        </span>
        <span class="min-w-0">
            @if($label)
                <span class="block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $label }}</span>
            @endif
            <span class="block text-xs text-ui-muted dark:text-zinc-400">
                @if($isLivewire)
                    {{ $initial ? $onLabel : $offLabel }}
                @else
                    <span x-text="on ? @js($onLabel) : @js($offLabel)">{{ $initial ? $onLabel : $offLabel }}</span>
                @endif
            </span>
            @if($description)
                <span id="{{ $descId }}" class="mt-0.5 block text-sm text-ui-muted dark:text-zinc-400">{{ $description }}</span>
            @endif
        </span>
    </label>
    @if($hasError)
        <x-ui.forms.error :for="$id" :messages="$messages->all()" />
    @endif
</div>
