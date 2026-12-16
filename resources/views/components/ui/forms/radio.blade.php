@props([
    'label' => null,
    'description' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'id' => null,
    'name' => null,
    'options' => null,
    'value' => null,
    'bag' => 'default',
])

@php
    $name = $name ?? $attributes->whereStartsWith('wire:model')->first();
    $field = $name;
    $groupId = $id ?? $name ?? 'radio-'.\Illuminate\Support\Str::random(8);
    $messages = $error ? collect((array) $error) : ($field ? collect($errors->getBag($bag)->get($field)) : collect());
    $hasError = $messages->isNotEmpty();
    $current = old($name, $value);
    $normalize = function ($opts) {
        $out = [];
        foreach ((array) $opts as $key => $item) {
            if (is_array($item) && array_key_exists('label', $item) && array_key_exists('value', $item)) {
                $out[] = ['value' => $item['value'], 'label' => $item['label'], 'description' => $item['description'] ?? null, 'disabled' => (bool) ($item['disabled'] ?? false)];
            } else {
                $out[] = ['value' => is_string($key) ? $key : $item, 'label' => $item, 'description' => null, 'disabled' => false];
            }
        }
        return $out;
    };
    $normalized = $options !== null ? $normalize($options) : null;
@endphp

<fieldset class="space-y-2" @if($hasError) aria-invalid="true" aria-describedby="{{ $groupId }}-error" @endif>
    @if($label)
        <legend class="text-sm font-medium text-ui-text dark:text-zinc-200">
            {{ $label }}
            @if($required)<span class="text-ui-danger" aria-hidden="true">*</span>@endif
        </legend>
    @endif

    @if($description)
        <p class="text-sm text-ui-muted dark:text-zinc-400">{{ $description }}</p>
    @endif

    <div class="space-y-2">
        @if($normalized !== null)
            @foreach($normalized as $i => $opt)
                @php $optId = $groupId.'-'.$i; $optDescId = $opt['description'] ? $optId.'-desc' : null; @endphp
                <label for="{{ $optId }}" class="inline-flex items-start gap-3 {{ ($disabled || $opt['disabled']) ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }}">
                    <input
                        id="{{ $optId }}"
                        @if($name) name="{{ $name }}" @endif
                        type="radio"
                        value="{{ $opt['value'] }}"
                        @checked((string) $current === (string) $opt['value'])
                        @if($disabled || $opt['disabled']) disabled @endif
                        @if($required && $i === 0) required aria-required="true" @endif
                        @if($optDescId) aria-describedby="{{ $optDescId }}" @endif
                        {{ $attributes->class(['mt-0.5 size-4 border-ui-border text-ui-primary shadow-sm focus:ring-2 focus:ring-ui-primary/20 focus:ring-offset-0 dark:border-zinc-600 dark:bg-zinc-900']) }}
                    />
                    <span class="min-w-0">
                        <span class="block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $opt['label'] }}</span>
                        @if($opt['description'])
                            <span id="{{ $optDescId }}" class="block text-sm text-ui-muted dark:text-zinc-400">{{ $opt['description'] }}</span>
                        @endif
                    </span>
                </label>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </div>

    @if($hasError)
        <x-ui.forms.error :for="$groupId" :messages="$messages->all()" />
    @endif
</fieldset>
