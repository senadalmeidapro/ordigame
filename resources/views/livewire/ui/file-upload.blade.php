<div class="space-y-3">
    @if($label)
        <label class="block text-sm font-medium text-ui-text dark:text-zinc-200">
            {{ $label }}
            @if($required)<span class="text-ui-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    @if($hint)
        <p class="text-sm text-ui-muted dark:text-zinc-400">{{ $hint }}</p>
    @endif

    <div
        x-data="{ uploading: false, progress: 0 }"
        x-on:livewire-upload-start="uploading = true; progress = 0"
        x-on:livewire-upload-finish="uploading = false; progress = 0"
        x-on:livewire-upload-cancel="uploading = false; progress = 0"
        x-on:livewire-upload-error="uploading = false; progress = 0"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
        class="rounded-xl border border-dashed border-ui-border bg-slate-50/70 p-4 dark:border-zinc-700 dark:bg-zinc-950/20"
    >
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3 min-w-0">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-white text-slate-500 ring-1 ring-ui-border dark:bg-zinc-900 dark:text-zinc-400 dark:ring-zinc-700">
                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.25 13.25a.75.75 0 001.5 0V4.636l2.955 3.129a.75.75 0 001.09-1.03l-4.25-4.5a.75.75 0 00-1.09 0l-4.25 4.5a.75.75 0 101.09 1.03L9.25 4.636v8.614z"/><path d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-medium text-ui-text dark:text-zinc-100">Sélectionnez un fichier{{ $multiple ? ' (ou plusieurs)' : '' }}</p>
                    <p class="text-xs text-ui-muted dark:text-zinc-400">
                        @if($accept) Formats: {{ $accept }}. @endif
                        Taille max: {{ number_format($maxSize / 1024, 1) }} Mo
                    </p>
                </div>
            </div>

            <label class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-ui-border bg-white px-4 py-2 text-sm font-medium text-ui-text shadow-sm hover:bg-slate-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800 {{ $disabled ? 'pointer-events-none opacity-50' : '' }}">
                <span>Parcourir</span>
                <input
                    type="file"
                    class="sr-only"
                    wire:model="uploads"
                    @if($multiple) multiple @endif
                    @if($accept) accept="{{ $accept }}" @endif
                    @if($disabled) disabled @endif
                    @if($required && empty($uploads)) required @endif
                    aria-label="{{ $label }}"
                />
            </label>
        </div>

        <div x-show="uploading" x-cloak class="mt-4">
            <div class="mb-1.5 flex items-center justify-between text-xs text-ui-muted dark:text-zinc-400">
                <span>Envoi en cours...</span>
                <span x-text="progress + '%'">0%</span>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-zinc-800">
                <div class="h-full rounded-full bg-ui-primary transition-all duration-150" :style="'width:' + progress + '%'"></div>
            </div>
        </div>

        @error('uploads')
            <p class="mt-3 text-sm text-ui-danger dark:text-red-400" role="alert">{{ $message }}</p>
        @enderror
        @foreach($errors->get('uploads.*') as $messages)
            @foreach($messages as $message)
                <p class="mt-3 text-sm text-ui-danger dark:text-red-400" role="alert">{{ $message }}</p>
            @endforeach
        @endforeach
        @if($error)
            <p class="mt-3 text-sm text-ui-danger dark:text-red-400" role="alert">{{ $error }}</p>
        @endif
    </div>

    @if(!empty($this->previewItems))
        <ul class="divide-y divide-ui-border overflow-hidden rounded-xl border border-ui-border bg-white dark:divide-zinc-800 dark:border-zinc-800 dark:bg-zinc-900">
            @foreach($this->previewItems as $item)
                <li class="flex items-center gap-3 px-4 py-3" wire:key="upload-{{ $item['index'] }}-{{ $item['name'] }}">
                    <div class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-100 dark:bg-zinc-800">
                        @if($item['is_image'] && $item['temporary_url'])
                            <img src="{{ $item['temporary_url'] }}" alt="" class="size-full object-cover" />
                        @else
                            <svg class="size-5 text-slate-500 dark:text-zinc-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-ui-text dark:text-zinc-100">{{ $item['name'] }}</p>
                        <p class="text-xs text-ui-muted dark:text-zinc-400">{{ number_format($item['size'] / 1024, 1) }} Ko</p>
                    </div>
                    <button type="button" wire:click="removeUpload({{ $item['index'] }})" class="inline-flex size-8 items-center justify-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary dark:hover:bg-zinc-800 dark:hover:text-zinc-200" aria-label="Retirer {{ $item['name'] }}">
                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/></svg>
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
</div>
