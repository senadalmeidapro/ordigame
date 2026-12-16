<div class="space-y-4">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-end">
            @if($searchable !== [])
                <div class="w-full sm:max-w-xs">
                    <label for="dt-search" class="mb-1.5 block text-sm font-medium text-ui-text dark:text-zinc-200">Recherche</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                        </div>
                        <input id="dt-search" type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher..." class="block h-10 w-full rounded-lg border border-ui-border bg-white pl-9 pr-3 text-sm text-ui-text shadow-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100" />
                    </div>
                </div>
            @endif

            @foreach($filterDefinitions as $filter)
                @php $key = $filter['key'] ?? null; @endphp
                @if($key)
                    <div class="w-full sm:max-w-[14rem]">
                        <label for="dt-filter-{{ $key }}" class="mb-1.5 block text-sm font-medium text-ui-text dark:text-zinc-200">{{ $filter['label'] ?? $key }}</label>
                        <select id="dt-filter-{{ $key }}" wire:model.live="filters.{{ $key }}" class="block h-10 w-full rounded-lg border border-ui-border bg-white px-3 text-sm text-ui-text shadow-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                            <option value="__all__">{{ $filter['placeholder'] ?? 'Tous' }}</option>
                            @foreach(($filter['options'] ?? []) as $optValue => $optLabel)
                                <option value="{{ is_string($optValue) ? $optValue : $optLabel }}">{{ $optLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-2 text-sm text-ui-muted dark:text-zinc-400">
                <span>Par page</span>
                <select wire:model.live="perPage" class="h-10 rounded-lg border border-ui-border bg-white px-2 text-sm text-ui-text shadow-sm focus:border-ui-primary focus:outline-none focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
                    @foreach($perPageOptions as $opt)
                        <option value="{{ $opt }}">{{ $opt }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </div>

    <div class="relative overflow-hidden rounded-xl border border-ui-border bg-white dark:border-zinc-800 dark:bg-zinc-900" wire:loading.class="opacity-70">
        <div wire:loading.delay class="absolute inset-x-0 top-0 z-10 h-1 overflow-hidden bg-slate-100 dark:bg-zinc-800">
            <div class="h-full w-1/3 animate-pulse bg-ui-primary"></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ui-border text-sm dark:divide-zinc-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold text-ui-muted dark:bg-zinc-950/40 dark:text-zinc-400">
                    <tr>
                        @if($selectable)
                            <th class="w-12 px-4 py-3">
                                <input type="checkbox" wire:model.live="selectPage" class="size-4 rounded border-ui-border text-ui-primary focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-600 dark:bg-zinc-900" aria-label="Sélectionner la page" />
                            </th>
                        @endif
                        @foreach($columns as $column)
                            @php
                                $key = $column['key'] ?? '';
                                $label = $column['label'] ?? $key;
                                $sortable = (bool) ($column['sortable'] ?? false);
                                $align = $column['align'] ?? 'left';
                                $alignClass = match ($align) { 'right' => 'text-right', 'center' => 'text-center', default => 'text-left' };
                            @endphp
                            <th class="px-4 py-3 {{ $alignClass }}">
                                @if($sortable)
                                    <button type="button" wire:click="sortBy('{{ $key }}')" class="inline-flex items-center gap-1.5 font-semibold hover:text-ui-text dark:hover:text-zinc-100">
                                        <span>{{ $label }}</span>
                                        <span class="text-slate-400">
                                            @if($sortField === $key)
                                                @if($sortDirection === 'asc')
                                                    <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0110 17z" clip-rule="evenodd"/></svg>
                                                @else
                                                    <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v10.638l3.96-4.158a.75.75 0 111.08 1.04l-5.25 5.5a.75.75 0 01-1.08 0l-5.25-5.5a.75.75 0 111.08-1.04l3.96 4.158V3.75A.75.75 0 0110 3z" clip-rule="evenodd"/></svg>
                                                @endif
                                            @else
                                                <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 3a.75.75 0 01.55.22l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.74A.75.75 0 016.2 6.72l3.25-3.5A.75.75 0 0110 3zm-3.8 9.28a.75.75 0 011.06.02L10 15.148l2.74-2.848a.75.75 0 111.08 1.04l-3.25 3.5a.75.75 0 01-1.1 0l-3.25-3.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                                            @endif
                                        </span>
                                    </button>
                                @else
                                    <span>{{ $label }}</span>
                                @endif
                            </th>
                        @endforeach
                        @if($rowActionsView)
                            <th class="px-4 py-3 text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-ui-border dark:divide-zinc-800">
                    @php $items = $records instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator ? $records->items() : $records; @endphp
                    @forelse($items as $row)
                        @php $rowId = data_get($row, $rowKey); @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-zinc-800/40" wire:key="dt-row-{{ $rowId ?? $loop->index }}">
                            @if($selectable)
                                <td class="w-12 px-4 py-3">
                                    <input type="checkbox" value="{{ $rowId }}" wire:model.live="selected" class="size-4 rounded border-ui-border text-ui-primary focus:ring-2 focus:ring-ui-primary/20 dark:border-zinc-600 dark:bg-zinc-900" aria-label="Sélectionner la ligne" />
                                </td>
                            @endif
                            @foreach($columns as $column)
                                @php
                                    $key = $column['key'] ?? '';
                                    $align = $column['align'] ?? 'left';
                                    $alignClass = match ($align) { 'right' => 'text-right', 'center' => 'text-center', default => 'text-left' };
                                    $value = data_get($row, $key);
                                @endphp
                                <td class="px-4 py-3 align-middle text-ui-text dark:text-zinc-200 {{ $alignClass }}">
                                    @if(isset($column['view']))
                                        @include($column['view'], ['row' => $row, 'value' => $value])
                                    @else
                                        {{ is_scalar($value) || $value === null ? $value : json_encode($value) }}
                                    @endif
                                </td>
                            @endforeach
                            @if($rowActionsView)
                                <td class="px-4 py-3 text-right align-middle">
                                    @include($rowActionsView, ['row' => $row])
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + ($selectable ? 1 : 0) + ($rowActionsView ? 1 : 0) }}" class="px-6 py-12">
                                <div class="mx-auto max-w-sm text-center">
                                    <p class="font-medium text-ui-text dark:text-zinc-100">{{ $emptyTitle }}</p>
                                    <p class="mt-1 text-sm text-ui-muted dark:text-zinc-400">{{ $emptyDescription }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($selectable && count($selected) > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-ui-border bg-slate-50 px-4 py-3 text-sm dark:border-zinc-800 dark:bg-zinc-950/30">
            <p class="text-ui-muted dark:text-zinc-400"><span class="font-medium text-ui-text dark:text-zinc-100">{{ count($selected) }}</span> Élément(s) sélectionné(s)</p>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="clearSelection" class="inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium text-ui-muted hover:bg-slate-200/70 hover:text-ui-text dark:hover:bg-zinc-800 dark:hover:text-zinc-100">Tout dèsélectionner</button>
                @if($bulkActionsView)
                    @include($bulkActionsView, ['selected' => $selected])
                @endif
            </div>
        </div>
    @endif

    @if($records instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
        <div>
            {{ $records->links() }}
        </div>
    @endif
</div>
