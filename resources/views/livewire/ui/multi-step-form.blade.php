<div class="space-y-6">
    @if($showProgress && count($steps) > 0)
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3 text-sm">
                <p class="font-medium text-ui-text dark:text-zinc-100">?tape {{ $currentStep + 1 }} sur {{ count($steps) }}</p>
                <p class="text-ui-muted dark:text-zinc-400">{{ $this->progressPercent() }}%</p>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-zinc-800" aria-hidden="true">
                <div class="h-full rounded-full bg-ui-primary transition-all duration-300" style="width: {{ $this->progressPercent() }}%"></div>
            </div>
            <ol class="grid gap-2 sm:grid-cols-{{ min(max(count($steps), 1), 4) }}" aria-label="Progression">
                @foreach($steps as $index => $step)
                    @php
                        $active = $this->stepIsActive($index);
                        $done = $this->stepIsCompleted($index);
                        $label = is_array($step) ? ($step['label'] ?? '?tape '.($index + 1)) : $step;
                    @endphp
                    <li>
                        <button type="button" wire:click="goToStep({{ $index }})" class="flex w-full items-center gap-3 rounded-lg px-2 py-2 text-left text-sm {{ $active ? 'bg-ui-primary-soft/60 dark:bg-indigo-950/20' : '' }}" @if($linear && $index > $currentStep) disabled @endif aria-current="{{ $active ? 'step' : 'false' }}">
                            <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full border text-xs font-semibold {{ $done ? 'border-ui-primary bg-ui-primary text-white' : ($active ? 'border-ui-primary text-ui-primary-dark dark:text-indigo-200' : 'border-ui-border text-ui-muted dark:border-zinc-700 dark:text-zinc-400') }}">
                                @if($done)
                                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="block truncate font-medium {{ $active ? 'text-ui-text dark:text-zinc-100' : 'text-ui-muted dark:text-zinc-400' }}">{{ $label }}</span>
                                @if(is_array($step) && !empty($step['description']))
                                    <span class="block truncate text-xs text-ui-muted dark:text-zinc-500">{{ $step['description'] }}</span>
                                @endif
                            </span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="rounded-2xl border border-ui-border bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-6">
        @php $step = $steps[$currentStep] ?? null; @endphp

        @if($step)
            @if(is_array($step) && !empty($step['view']))
                @include($step['view'], ['form' => $form, 'step' => $step, 'index' => $currentStep])
            @elseif(isset($stepSlot))
                {{ $stepSlot(['step' => $step, 'index' => $currentStep, 'form' => $form]) }}
            @else
                <div class="space-y-4">
                    <div>
                        <h3 class="text-base font-semibold text-ui-text dark:text-zinc-100">{{ is_array($step) ? ($step['label'] ?? '?tape') : $step }}</h3>
                        @if(is_array($step) && !empty($step['description']))
                            <p class="mt-1 text-sm text-ui-muted dark:text-zinc-400">{{ $step['description'] }}</p>
                        @endif
                    </div>

                    @if(is_array($step) && !empty($step['fields']))
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach($step['fields'] as $field)
                                @php
                                    $name = $field['name'] ?? null;
                                    $type = $field['type'] ?? 'text';
                                    $fieldLabel = $field['label'] ?? $name;
                                    $span = ($field['span'] ?? 1) === 2 ? 'sm:col-span-2' : '';
                                @endphp
                                @continue(! $name)
                                <div class="{{ $span }}">
                                    @if($type === 'textarea')
                                        <label for="msf-{{ $name }}" class="mb-1.5 block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $fieldLabel }}</label>
                                        <textarea id="msf-{{ $name }}" wire:model.blur="form.{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" class="block w-full rounded-lg border border-ui-border bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100"></textarea>
                                    @elseif($type === 'select')
                                        <label for="msf-{{ $name }}" class="mb-1.5 block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $fieldLabel }}</label>
                                        <select id="msf-{{ $name }}" wire:model.blur="form.{{ $name }}" class="block h-10 w-full rounded-lg border border-ui-border bg-white px-3 text-sm shadow-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                                            <option value="">{{ $field['placeholder'] ?? 'Sélectionner...' }}</option>
                                            @foreach(($field['options'] ?? []) as $optValue => $optLabel)
                                                <option value="{{ is_string($optValue) ? $optValue : $optLabel }}">{{ $optLabel }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($type === 'checkbox')
                                        <label class="inline-flex items-start gap-3 pt-7">
                                            <input type="checkbox" wire:model.blur="form.{{ $name }}" class="mt-0.5 size-4 rounded border-ui-border text-ui-primary focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-600 dark:bg-zinc-900" />
                                            <span class="text-sm text-ui-text dark:text-zinc-200">{{ $fieldLabel }}</span>
                                        </label>
                                    @else
                                        <label for="msf-{{ $name }}" class="mb-1.5 block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $fieldLabel }}</label>
                                        <input id="msf-{{ $name }}" type="{{ $type }}" wire:model.blur="form.{{ $name }}" class="block h-10 w-full rounded-lg border border-ui-border bg-white px-3.5 text-sm shadow-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" placeholder="{{ $field['placeholder'] ?? '' }}" />
                                    @endif
                                    @error('form.'.$name)
                                        <p class="mt-1.5 text-sm text-ui-danger dark:text-red-400" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-ui-muted dark:text-zinc-400">Aucun contenu configuré pour cette étape. Fournissez une vue `view` ou des `fields`.</p>
                    @endif
                </div>
            @endif
        @else
            <p class="text-sm text-ui-muted dark:text-zinc-400">Aucune ?tape configurée.</p>
        @endif
    </div>

    @if($completed)
        <x-ui.feedback.alert variant="success" title="Formulaire valid?">
            Toutes les étapes ont été validées. Vous pouvez traiter la soumission via l’événement <code class="font-mono text-xs">multi-step-form-submitted</code>.
        </x-ui.feedback.alert>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <button type="button" wire:click="previous" @disabled($currentStep === 0) class="inline-flex items-center rounded-lg border border-ui-border bg-white px-4 py-2.5 text-sm font-medium text-ui-text shadow-sm hover:bg-slate-50 disabled:pointer-events-none disabled:opacity-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800">
            {{ $previousLabel }}
        </button>

        @if($currentStep < count($steps) - 1)
            <button type="button" wire:click="next" class="inline-flex items-center rounded-lg bg-ui-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-ui-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary">
                {{ $nextLabel }}
            </button>
        @else
            <button type="button" wire:click="submit" class="inline-flex items-center rounded-lg bg-ui-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-ui-primary-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ui-primary">
                {{ $submitLabel }}
            </button>
        @endif
    </div>
</div>
