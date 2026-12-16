<div class="og-page og-library-page">
    <x-ui.layout.page-header
        title="{{ __('Catalogue') }}"
        description="{{ __('Parcourez les jeux disponibles et trouvez votre prochaine partie.') }}"
        class="og-page-header"
    >
        <x-slot:breadcrumbs>
            <x-ui.navigation.breadcrumb :items="[
                ['label' => __('Accueil'), 'url' => route('home')],
                ['label' => __('Catalogue')],
            ]" />
        </x-slot>
    </x-ui.layout.page-header>

    @if ($products->isEmpty())
        <x-ui.data-display.empty-state
            class="mt-8"
            title="{{ __('Aucun jeu disponible pour le moment.') }}"
            description="{{ __('Le catalogue sera bientôt enrichi. Revenez un peu plus tard.') }}"
        >
            <x-slot:action>
                <x-ui.buttons.button href="{{ route('home') }}" variant="primary">{{ __('Retour à l’accueil') }}</x-ui.buttons.button>
            </x-slot>
        </x-ui.data-display.empty-state>
    @else
        @if ($featuredProducts->isNotEmpty())
            <section
                class="og-showcase"
                aria-label="{{ __('Jeux à la une') }}"
                tabindex="0"
                x-data="{
                    index: 0,
                    total: {{ $featuredProducts->count() }},
                    previous() { this.index = (this.index + this.total - 1) % this.total },
                    next() { this.index = (this.index + 1) % this.total },
                }"
                x-on:keydown.left.prevent="previous()"
                x-on:keydown.right.prevent="next()"
            >
                @foreach ($featuredProducts as $index => $product)
                    @php($cover = $product->getFirstMediaUrl('cover'))
                    <article class="og-showcase__slide" x-cloak x-show="index === {{ $index }}" x-transition.opacity.duration.250ms>
                        @if ($cover !== '')
                            <img class="og-showcase__art" src="{{ $cover }}" alt="" aria-hidden="true" @if ($index > 0) loading="lazy" @endif>
                        @endif

                        <div class="og-showcase__shade"></div>

                        <div class="og-showcase__content">
                            <p class="og-showcase__eyebrow">{{ __('À la une') }}</p>
                            <div class="og-showcase__tags">
                                @foreach ($product->categories->take(2) as $category)
                                    <span>{{ $category->name }}</span>
                                @endforeach
                                @if ($product->publisher)
                                    <span>{{ $product->publisher->name }}</span>
                                @endif
                            </div>
                            <h2 class="og-showcase__title">{{ $product->title }}</h2>
                            @if ($product->summary)
                                <p class="og-showcase__summary">{{ $product->summary }}</p>
                            @endif
                            <p class="og-showcase__price">
                                {{ number_format($product->price_amount, 0, ',', ' ') }}
                                <span>XOF</span>
                            </p>
                            <a href="{{ route('games.show', $product->slug) }}" class="og-showcase__action" wire:navigate>
                                {{ __('Découvrir le jeu') }}
                            </a>
                        </div>
                    </article>
                @endforeach

                @if ($featuredProducts->count() > 1)
                    <div class="og-showcase__controls">
                        <button type="button" class="og-showcase__arrow" x-on:click="previous()" aria-label="{{ __('Jeu mis en avant précédent') }}">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m12.5 4.5-5.5 5.5 5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <span class="og-showcase__count" aria-live="polite"><span x-text="index + 1"></span> / {{ $featuredProducts->count() }}</span>
                        <button type="button" class="og-showcase__arrow" x-on:click="next()" aria-label="{{ __('Jeu mis en avant suivant') }}">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m7.5 4.5 5.5 5.5-5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                @endif
            </section>
        @endif

        <x-catalog.game-rail :title="__('Récemment ajoutés')" :products="$latestProducts" />

        <section class="og-browse" aria-labelledby="all-games-heading">
            <aside class="og-browse__filters" aria-label="{{ __('Filtres du catalogue') }}">
                <form class="og-browse__search" role="search" wire:submit.prevent>
                    <label for="catalog-search">{{ __('Rechercher un jeu') }}</label>
                    <div class="og-browse__search-field">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.8" stroke="currentColor" stroke-width="1.6" /><path d="m13.2 13.2 4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                        <input id="catalog-search" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Titre ou description') }}" autocomplete="off">
                    </div>
                </form>

                <div class="og-browse__filter-group">
                    <h3>{{ __('Catégories') }}</h3>
                    <div class="og-browse__filter-list">
                        <button type="button" wire:click="clearFilters" class="og-browse__filter" @if ($category === '' && $genre === '' && $search === '') aria-current="true" @endif>
                            <span>{{ __('Tous les jeux') }}</span>
                            <span>{{ $products->total() }}</span>
                        </button>
                        @foreach ($categories as $catalogCategory)
                            <button
                                type="button"
                                wire:click="selectCategory(@js($catalogCategory->slug))"
                                class="og-browse__filter {{ $category === $catalogCategory->slug ? 'is-active' : '' }}"
                                @if ($category === $catalogCategory->slug) aria-current="true" @endif
                            >
                                <span>{{ $catalogCategory->name }}</span>
                                <span>{{ $catalogCategory->products_count }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="og-browse__filter-group">
                    <h3>{{ __('Genres') }}</h3>
                    <div class="og-browse__filter-list">
                        <button type="button" wire:click="selectGenre('')" class="og-browse__filter {{ $genre === '' ? 'is-active' : '' }}" @if ($genre === '') aria-current="true" @endif>
                            <span>{{ __('Tous les genres') }}</span>
                        </button>
                        @foreach ($genres as $catalogGenre)
                            <button
                                type="button"
                                wire:click="selectGenre(@js($catalogGenre->slug))"
                                class="og-browse__filter {{ $genre === $catalogGenre->slug ? 'is-active' : '' }}"
                                @if ($genre === $catalogGenre->slug) aria-current="true" @endif
                            >
                                <span>{{ $catalogGenre->name }}</span>
                                <span>{{ $catalogGenre->products_count }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div class="og-browse__results">
                <header class="og-catalog-list__header">
                    <div>
                        <p class="og-section__eyebrow">{{ __('À parcourir') }}</p>
                        <h2 id="all-games-heading" class="og-section__title">{{ __('Tous les jeux') }}</h2>
                    </div>
                    <label class="og-browse__sort">
                        <span>{{ __('Trier par') }}</span>
                        <select wire:model.live="sort" aria-label="{{ __('Trier les jeux') }}">
                            <option value="newest">{{ __('Les plus récents') }}</option>
                            <option value="popular">{{ __('Les plus vendus') }}</option>
                            <option value="price-low">{{ __('Prix croissant') }}</option>
                            <option value="price-high">{{ __('Prix décroissant') }}</option>
                            <option value="title">{{ __('Ordre alphabétique') }}</option>
                        </select>
                    </label>
                </header>

                <p class="og-browse__result-count" aria-live="polite">{{ $products->total() }} {{ __('jeux trouvés') }}</p>

                @if ($products->isEmpty())
                    <x-ui.data-display.empty-state
                        title="{{ __('Aucun jeu ne correspond à cette recherche.') }}"
                        description="{{ __('Modifiez le titre recherché ou choisissez une autre catégorie.') }}"
                    >
                        <x-slot:action>
                            <x-ui.buttons.button type="button" variant="outline" wire:click="clearFilters" wire:loading.attr="disabled">
                                {{ __('Effacer les filtres') }}
                            </x-ui.buttons.button>
                        </x-slot:action>
                    </x-ui.data-display.empty-state>
                @else
                    <div class="og-grid">
                        @foreach ($products as $product)
                            @include('partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-10">
                            <x-ui.navigation.pagination :paginator="$products" />
                        </div>
                    @endif
                @endif
            </div>
        </section>
    @endif
</div>
