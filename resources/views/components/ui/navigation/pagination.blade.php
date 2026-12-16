@props([
    'paginator' => null,
])

@if($paginator && $paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" {{ $attributes->class(['flex items-center justify-between gap-4']) }}>
        <div class="flex flex-1 items-center justify-between gap-3 sm:hidden">
            @if($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-lg border border-ui-border px-3 py-2 text-sm text-slate-400 dark:border-zinc-700 dark:text-zinc-600">Précédent</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" wire:navigate class="inline-flex items-center rounded-lg border border-ui-border px-3 py-2 text-sm text-ui-text hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Précédent</a>
            @endif
            <span class="text-sm text-ui-muted dark:text-zinc-400">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
            @if($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" wire:navigate class="inline-flex items-center rounded-lg border border-ui-border px-3 py-2 text-sm text-ui-text hover:bg-slate-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Suivant</a>
            @else
                <span class="inline-flex items-center rounded-lg border border-ui-border px-3 py-2 text-sm text-slate-400 dark:border-zinc-700 dark:text-zinc-600">Suivant</span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between sm:gap-4">
            <p class="text-sm text-ui-muted dark:text-zinc-400">
                Affichage <span class="font-medium text-ui-text dark:text-zinc-200">{{ $paginator->firstItem() }}</span>
                ? <span class="font-medium text-ui-text dark:text-zinc-200">{{ $paginator->lastItem() }}</span>
                sur <span class="font-medium text-ui-text dark:text-zinc-200">{{ $paginator->total() }}</span>
            </p>
            <div>
                {{ $paginator->links() }}
            </div>
        </div>
    </nav>
@endif
