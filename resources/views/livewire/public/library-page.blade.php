<div class="og-page">
    <header class="og-page__header">
        <h1 class="og-page__title">{{ __('Catalogue') }}</h1>
        <p class="og-page__lead">{{ __('Tous les jeux disponibles au téléchargement.') }}</p>
    </header>

    @if ($products->isEmpty())
        <p class="og-empty">{{ __('Aucun jeu disponible pour le moment.') }}</p>
    @else
        <div class="og-grid">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>

        @if ($products->hasPages())
            <nav class="og-pagination" aria-label="{{ __('Pagination') }}">
                @if ($products->onFirstPage())
                    <span class="og-page-link is-disabled">{{ __('Précédent') }}</span>
                @else
                    <button type="button" class="og-page-link" wire:click="previousPage" wire:loading.attr="disabled">
                        {{ __('Précédent') }}
                    </button>
                @endif

                <span class="og-page-link is-current">
                    {{ __('Page :current sur :total', ['current' => $products->currentPage(), 'total' => $products->lastPage()]) }}
                </span>

                @if ($products->hasMorePages())
                    <button type="button" class="og-page-link" wire:click="nextPage" wire:loading.attr="disabled">
                        {{ __('Suivant') }}
                    </button>
                @else
                    <span class="og-page-link is-disabled">{{ __('Suivant') }}</span>
                @endif
            </nav>
        @endif
    @endif
</div>
