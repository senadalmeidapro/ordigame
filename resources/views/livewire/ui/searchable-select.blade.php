<div class="space-y-1.5" x-data @keydown.escape.window="$wire.close()">
    @if($label)
        <label class="block text-sm font-medium text-ui-text dark:text-zinc-200">
            {{ $label }}
            @if($required)<span class="text-ui-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    @if($hint)
        <p class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <div class="relative">
        <button
            type="button"
            wire:click="toggle"
            @if($disabled) disabled @endif
            class="flex min-h-10 w-full items-center justify-between gap-3 rounded-lg border border-ui-border bg-white px-3 py-2 text-left text-sm text-ui-text shadow-sm focus:outline-none focus:ring-2 focus:ring-ui-primary/20 focus:border-ui-primary disabled:cursor-not-allowed disabled:bg-slate-50 disabled:opacity-70 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"
            aria-haspopup="listbox"
            aria-expanded="{{ $open ? 'true' : 'false' }}"
        >
            <span class="min-w-0 flex-1">
                @if($multiple)
                    @if(count($this->selectedOptions) > 0)
                        <span class="flex flex-wrap gap-1.5">
                            @foreach($this->selectedOptions as $opt)
                                <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 dark:bg-zinc-800 dark:text-zinc-200">
                                    <span class="truncate max-w-[10rem]">{{ $opt['label'] }}</span>
                                    <span wire:click.stop="removeValue('{{ $opt['value'] }}')" class="cursor-pointer rounded-sm hover:text-ui-danger" aria-label="Retirer {{ $opt['label'] }}" role="button" tabindex="0">&times;</span>
                                </span>
                            @endforeach
                        </span>
                    @else
                        <span class="text-slate-400 dark:text-zinc-500">{{ $placeholder }}</span>
                    @endif
                @else
                    @php $selected = $this->selectedOptions[0] ?? null; @endphp
                    @if($selected)
                        <span class="block truncate">{{ $selected['label'] }}</span>
                    @else
                        <span class="text-slate-400 dark:text-zinc-500">{{ $placeholder }}</span>
                    @endif
                @endif
            </span>
            <span class="flex items-center gap-1 shrink-0 text-slate-400">
                @if(($multiple && count((array) $value) > 0) || (! $multiple && $value !== null && $value !== ''))
                    <span wire:click.stop="clear" class="rounded p-0.5 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-zinc-800" aria-label="Effacer la sélection" role="button" tabindex="0">
                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/></svg>
                    </span>
                @endif
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </span>
        </button>

        @if($open)
            <div class="absolute z-30 mt-2 w-full overflow-hidden rounded-xl border border-ui-border bg-white shadow-lg dark:border-zinc-800 dark:bg-zinc-900" @click.outside="$wire.close()">
                <div class="border-b border-ui-border p-2 dark:border-zinc-800">
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                        </div>
                        <input type="text" wire:model.live.debounce.250ms="query" placeholder="{{ $searchPlaceholder }}" class="block h-9 w-full rounded-md border border-ui-border bg-white pl-9 pr-3 text-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-100" />
                    </div>
                </div>
                <ul class="max-h-60 overflow-auto p-1" role="listbox" aria-multiselectable="{{ $multiple ? 'true' : 'false' }}">
                    <li wire:loading.flex wire:target="query" class="items-center gap-2 px-3 py-2 text-sm text-ui-muted">
                        <x-ui.feedback.spinner size="sm" />
                        <span>Chargement...</span>
                    </li>
                    @forelse($this->filteredOptions as $option)
                        @php $selected = $this->isSelected($option['value']); @endphp
                        <li wire:key="sopt-{{ md5((string) $option['value']) }}">
                            <button type="button" wire:click="selectOption('{{ $option['value'] }}')" class="flex w-full items-center justify-between gap-3 rounded-md px-3 py-2 text-left text-sm hover:bg-slate-50 dark:hover:bg-zinc-800 {{ $selected ? 'bg-ui-primary-soft text-ui-primary-dark dark:bg-ui-primary-soft dark:text-ui-primary' : 'text-ui-text dark:text-zinc-200' }}" role="option" aria-selected="{{ $selected ? 'true' : 'false' }}">
                                <span class="truncate">{{ $option['label'] }}</span>
                                @if($selected)
                                    <svg class="size-4 shrink-0 text-ui-primary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                                @endif
                            </button>
                        </li>
                    @empty
                        <li wire:loading.remove wire:target="query" class="px-3 py-6 text-center text-sm text-ui-muted dark:text-zinc-400">Aucun résultat.</li>
                    @endforelse
                </ul>
            </div>
        @endif
    </div>

    @error('value')
        <p class="text-sm text-ui-danger dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror
</div>
