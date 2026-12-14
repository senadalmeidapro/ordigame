@php($cover = $product->getFirstMediaUrl('cover'))

<div class="og-page">
    <nav class="og-breadcrumb" aria-label="{{ __('Fil d’Ariane') }}">
        <a href="{{ route('library') }}" wire:navigate>{{ __('Catalogue') }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ $product->title }}</span>
    </nav>

    <section class="og-detail">
        <div class="og-detail__media">
            @if ($cover !== '')
                <img src="{{ $cover }}" alt="{{ $product->title }}" class="og-cover">
            @else
                <div class="og-cover og-cover--placeholder">{{ mb_substr($product->title, 0, 1) }}</div>
            @endif
        </div>

        <div class="og-detail__info">
            <h1 class="og-detail__title">{{ $product->title }}</h1>

            @if ($product->publisher)
                <p class="og-detail__publisher">{{ __('Éditeur : :name', ['name' => $product->publisher->name]) }}</p>
            @endif

            @if ($product->summary)
                <p class="og-detail__summary">{{ $product->summary }}</p>
            @endif

            <p class="og-detail__price">{{ number_format($product->price_amount, 0, ',', ' ') }} XOF</p>

            <div class="og-detail__actions">
                <button type="button" class="og-button" disabled>{{ __('Ajouter au panier') }}</button>
                <button type="button" class="og-button og-button--ghost" disabled>{{ __('Liste de souhaits') }}</button>
            </div>

            <p class="og-note">{{ __('Ajout au panier et à la liste de souhaits à venir.') }}</p>

            @if ($product->categories->isNotEmpty() || $product->genres->isNotEmpty())
                <ul class="og-tags">
                    @foreach ($product->categories as $category)
                        <li class="og-tag">{{ $category->name }}</li>
                    @endforeach
                    @foreach ($product->genres as $genre)
                        <li class="og-tag og-tag--alt">{{ $genre->name }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    @if ($product->description)
        <section class="og-section">
            <h2 class="og-section__title">{{ __('Description') }}</h2>
            <div class="og-card og-prose">
                <p>{{ $product->description }}</p>
            </div>
        </section>
    @endif

    <section class="og-section">
        <h2 class="og-section__title">{{ __('Configuration requise') }}</h2>

        @if ($product->systemRequirements->isEmpty())
            <p class="og-empty">{{ __('Aucune configuration renseignée.') }}</p>
        @else
            <div class="og-columns">
                @foreach ($product->systemRequirements as $requirement)
                    <article class="og-card">
                        <h3 class="og-card__title">
                            {{ $requirement->platform?->name ?? __('Plateforme') }}
                            <span class="og-badge">{{ $requirement->tier->value === 'minimum' ? __('Minimum') : __('Recommandée') }}</span>
                        </h3>

                        <ul class="og-specs">
                            @if ($requirement->os_version)
                                <li><span>{{ __('Système') }}</span>{{ $requirement->os_version }}</li>
                            @endif
                            @if ($requirement->cpu)
                                <li><span>{{ __('Processeur') }}</span>{{ $requirement->cpu }}</li>
                            @endif
                            @if ($requirement->ram)
                                <li><span>{{ __('Mémoire') }}</span>{{ $requirement->ram }}</li>
                            @endif
                            @if ($requirement->gpu)
                                <li><span>{{ __('Carte graphique') }}</span>{{ $requirement->gpu }}</li>
                            @endif
                            @if ($requirement->storage)
                                <li><span>{{ __('Stockage') }}</span>{{ $requirement->storage }}</li>
                            @endif
                        </ul>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="og-section">
        <h2 class="og-section__title">{{ __('Avis') }}</h2>

        @if ($reviews->isEmpty())
            <p class="og-empty">{{ __('Aucun avis pour le moment.') }}</p>
        @else
            <div class="og-reviews">
                @foreach ($reviews as $review)
                    <article class="og-card og-review">
                        <p class="og-review__rating">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}
                            <span>{{ $review->rating }} / 5</span>
                        </p>

                        @if ($review->body)
                            <p class="og-review__body">{{ $review->body }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
