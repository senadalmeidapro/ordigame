<div class="space-y-1.5">
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-ui-text dark:text-zinc-200">
            {{ $label }}
            @if($required)<span class="text-ui-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    @if($hint)
        <p class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <div class="relative">
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 dark:text-zinc-500">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.75 2a.75.75 0 01.75.75V4h7V2.75a.75.75 0 011.5 0V4h.25A2.75 2.75 0 0118 6.75v8.5A2.75 2.75 0 0115.25 18H4.75A2.75 2.75 0 012 15.25v-8.5A2.75 2.75 0 014.75 4H5V2.75A.75.75 0 015.75 2zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75z" clip-rule="evenodd"/></svg>
        </div>
        <input
            @if($name) id="{{ $name }}" name="{{ $name }}" @endif
            type="date"
            wire:model.live="value"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($minDate) min="{{ $minDate }}" @endif
            @if($maxDate) max="{{ $maxDate }}" @endif
            @if($required) required aria-required="true" @endif
            @if($disabled) disabled @endif
            @if($errors->has('value') || $error) aria-invalid="true" aria-describedby="{{ $name ?? 'date' }}-error" @endif
            class="block h-10 w-full rounded-lg border px-3 pl-10 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-ui-primary/20 focus:border-ui-primary disabled:cursor-not-allowed disabled:bg-slate-50 dark:bg-zinc-900 dark:text-zinc-100 {{ ($errors->has('value') || $error) ? 'border-ui-danger focus:border-ui-danger focus:ring-red-500/15' : 'border-ui-border dark:border-zinc-700' }}"
        />
    </div>

    @error('value')
        <p id="{{ $name ?? 'date' }}-error" class="text-sm text-ui-danger dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
    @if($error && ! $errors->has('value'))
        <p id="{{ $name ?? 'date' }}-error" class="text-sm text-ui-danger dark:text-red-400" role="alert">{{ $error }}</p>
    @endif
</div>
