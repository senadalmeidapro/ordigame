@props([
    'for' => null,
    'messages' => null,
    'bag' => 'default',
])

@php
    $field = $for;
    $resolved = collect();
    if ($messages) {
        $resolved = collect((array) $messages);
    } elseif ($field) {
        $resolved = collect($errors->getBag($bag)->get($field));
    }
@endphp

@if ($resolved->isNotEmpty())
    <div {{ $attributes->class(['space-y-1 text-sm text-ui-danger dark:text-red-400'])->merge(['role' => 'alert']) }}
        @if($field) id="{{ $field }}-error" @endif>
        @foreach ($resolved->all() as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif
