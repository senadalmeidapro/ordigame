@php($cover = $product->getFirstMediaUrl('cover'))

<div class="og-page og-game-detail-page">
    <x-ui.navigation.breadcrumb :items="[
        ['label' => __('Accueil'), 'url' => route('home')],
        ['label' => __('Catalogue'), 'url' => route('library')],
        ['label' => $product->title],
    ]" />

    <section class="og-game-hero" aria-labelledby="game-title">
        @if ($cover !== '')
            <img class="og-game-hero__backdrop" src="{{ $cover }}" alt="" aria-hidden="true">
        @endif
        <div class="og-game-hero__shade"></div>

        <div class="og-game-hero__content">
            <div class="og-game-hero__cover">
                @if ($cover !== '')
                    <img src="{{ $cover }}" alt="{{ __('Illustration de :title', ['title' => $product->title]) }}">
                @else
                    <div class="og-cover--placeholder" role="img" aria-label="{{ $product->title }}">{{ mb_substr($product->title, 0, 1) }}</div>
                @endif
            </div>

            <div class="og-game-hero__info">
                <div class="og-game-hero__tags">
                    <x-ui.feedback.badge variant="primary">{{ __('Jeu vidéo') }}</x-ui.feedback.badge>
                    @foreach ($product->categories->take(2) as $category)
                        <x-ui.feedback.badge variant="default">{{ $category->name }}</x-ui.feedback.badge>
                    @endforeach
                </div>

                <h1 id="game-title" class="og-game-hero__title">{{ $product->title }}</h1>

                <p class="og-game-hero__byline">
                    @if ($product->publisher)
                        <span>{{ $product->publisher->name }}</span>
                    @endif
                    @if ($product->published_at)
                        <span>{{ $product->published_at->format('Y') }}</span>
                    @endif
                    <span>{{ $reviews->count() }} {{ __('avis') }}</span>
                </p>

                @if ($product->summary)
                    <p class="og-game-hero__summary">{{ $product->summary }}</p>
                @endif

                <p class="og-game-hero__price">
                    {{ number_format($product->price_amount, 0, ',', ' ') }}
                    <span>XOF</span>
                </p>

                <div class="og-game-hero__actions">
                    <x-ui.buttons.button type="button" variant="primary" size="lg" disabled>
                        {{ __('Ajouter au panier') }}
                    </x-ui.buttons.button>
                    <x-ui.buttons.button type="button" variant="outline" disabled>
                        {{ __('Ajouter à ma liste') }}
                    </x-ui.buttons.button>
                </div>
                <p class="og-game-hero__note">{{ __('Les achats seront bientôt disponibles.') }}</p>
            </div>
        </div>
    </section>

    @if ($product->genres->isNotEmpty())
        <div class="og-game-genres" aria-label="{{ __('Genres') }}">
            @foreach ($product->genres as $genre)
                <span>{{ $genre->name }}</span>
            @endforeach
        </div>
    @endif

    <section class="og-detail-section og-detail-summary-grid" aria-label="{{ __('Présentation du jeu') }}">
        @if ($product->description)
            <div class="og-game-description-block">
                <header class="og-detail-section__header">
                    <h2 id="game-description-heading">{{ __('À propos du jeu') }}</h2>
                </header>
                <div class="og-game-description">{!! $descriptionHtml !!}</div>
            </div>
        @endif

        <x-ui.data-display.card padding="md" class="og-game-facts">
            <h2>{{ __('Détails du jeu') }}</h2>
            <dl>
                @if ($product->publisher)
                    <div><dt>{{ __('Éditeur') }}</dt><dd>{{ $product->publisher->name }}</dd></div>
                @endif
                @if ($product->published_at)
                    <div><dt>{{ __('Date de sortie') }}</dt><dd>{{ $product->published_at->format('d/m/Y') }}</dd></div>
                @endif
                @php($platformNames = $product->systemRequirements->pluck('platform.name')->filter()->unique()->implode(', '))
                @if ($platformNames !== '')
                    <div><dt>{{ __('Plateformes') }}</dt><dd>{{ $platformNames }}</dd></div>
                @endif
                @if ($product->categories->isNotEmpty())
                    <div><dt>{{ __('Catégories') }}</dt><dd>{{ $product->categories->pluck('name')->join(', ') }}</dd></div>
                @endif
                <div><dt>{{ __('Prix') }}</dt><dd>{{ number_format($product->price_amount, 0, ',', ' ') }} XOF</dd></div>
            </dl>
        </x-ui.data-display.card>
    </section>

    @if ($trailer)
        <section class="og-detail-section og-required-media" aria-labelledby="game-trailer-heading">
            <header class="og-detail-section__header">
                <h2 id="game-trailer-heading">{{ __('Trailer officiel') }}</h2>
            </header>
            <div class="og-video-frame">
                <video controls preload="metadata" playsinline poster="{{ $cover }}">
                    <source src="{{ $trailer->getUrl() }}" type="{{ $trailer->mime_type }}">
                    {{ __('Votre navigateur ne prend pas en charge la lecture vidéo.') }}
                </video>
            </div>
        </section>
    @endif

    @if ($gameplays->isNotEmpty())
        <section class="og-detail-section og-required-media" aria-labelledby="game-gameplay-heading">
            <header class="og-detail-section__header">
                <h2 id="game-gameplay-heading">{{ __('Gameplay') }}</h2>
            </header>
            <div class="og-gameplay-grid">
                @foreach ($gameplays as $gameplay)
                    <article class="og-gameplay-card">
                        <video controls preload="metadata" playsinline poster="{{ $cover }}">
                            <source src="{{ $gameplay->getUrl() }}" type="{{ $gameplay->mime_type }}">
                            {{ __('Votre navigateur ne prend pas en charge la lecture vidéo.') }}
                        </video>
                        <h3>{{ $gameplay->name ?: __('Gameplay :number', ['number' => $loop->iteration]) }}</h3>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($artworks->isNotEmpty())
        <section
            class="og-detail-section og-screenshot-gallery"
            aria-labelledby="game-artworks-heading"
            x-data="{ scroll(direction) { const rail = this.$refs.images; rail.scrollBy({ left: direction * Math.max(300, rail.clientWidth * 0.82), behavior: 'smooth' }); } }"
        >
            <header class="og-detail-section__header">
                <h2 id="game-artworks-heading">{{ __('Artworks') }}</h2>
                <div class="og-rail__controls" aria-label="{{ __('Contrôles des artworks') }}">
                    <button type="button" class="og-rail__control" x-on:click="scroll(-1)" aria-label="{{ __('Faire défiler vers la gauche') }}">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m12.5 4.5-5.5 5.5 5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                    <button type="button" class="og-rail__control" x-on:click="scroll(1)" aria-label="{{ __('Faire défiler vers la droite') }}">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m7.5 4.5 5.5 5.5-5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                </div>
            </header>
            <div class="og-screenshot-gallery__track" x-ref="images" tabindex="0" aria-label="{{ __('Artworks du jeu :title', ['title' => $product->title]) }}">
                @foreach ($artworks as $artwork)
                    <figure class="og-screenshot-gallery__item">
                        <img src="{{ $artwork->getUrl() }}" alt="{{ $artwork->name ?: __('Artwork :number de :title', ['number' => $loop->iteration, 'title' => $product->title]) }}" loading="lazy">
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    @if ($complementaryMedia->isNotEmpty())
        <section class="og-detail-section" aria-labelledby="game-complementary-media-heading">
            <header class="og-detail-section__header">
                <h2 id="game-complementary-media-heading">{{ __('Médias complémentaires') }}</h2>
            </header>
            <div class="og-complementary-media-grid">
                @foreach ($complementaryMedia as $media)
                    <article class="og-gameplay-card">
                        @if (str_starts_with((string) $media->mime_type, 'image/'))
                            <img src="{{ $media->getUrl() }}" alt="{{ $media->name }}" loading="lazy">
                        @else
                            <video controls preload="metadata" playsinline>
                                <source src="{{ $media->getUrl() }}" type="{{ $media->mime_type }}">
                                {{ __('Votre navigateur ne prend pas en charge la lecture vidéo.') }}
                            </video>
                        @endif
                        <h3>{{ $media->name }}</h3>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="og-detail-section" aria-labelledby="game-requirements-heading">
        <header class="og-detail-section__header">
            <h2 id="game-requirements-heading">{{ __('Configuration requise') }}</h2>
        </header>

        @if ($product->systemRequirements->isEmpty())
            <x-ui.data-display.empty-state
                title="{{ __('Aucune configuration renseignée.') }}"
                description="{{ __('Les informations de configuration seront ajoutées prochainement.') }}"
            />
        @else
            <div class="og-requirements-grid">
                @foreach ($product->systemRequirements as $requirement)
                    <x-ui.data-display.card padding="none" class="og-requirement-card">
                        <div class="og-requirement-card__header">
                            <h3>{{ $requirement->platform?->name ?? __('Plateforme') }}</h3>
                            <x-ui.feedback.badge :variant="$requirement->tier->value === 'minimum' ? 'warning' : 'success'">
                                {{ $requirement->tier->value === 'minimum' ? __('Minimum') : __('Recommandée') }}
                            </x-ui.feedback.badge>
                        </div>
                        <dl class="og-requirement-list">
                            @if ($requirement->os_version)
                                <div><dt>{{ __('Système') }}</dt><dd>{{ $requirement->os_version }}</dd></div>
                            @endif
                            @if ($requirement->cpu)
                                <div><dt>{{ __('Processeur') }}</dt><dd>{{ $requirement->cpu }}</dd></div>
                            @endif
                            @if ($requirement->ram)
                                <div><dt>{{ __('Mémoire') }}</dt><dd>{{ $requirement->ram }}</dd></div>
                            @endif
                            @if ($requirement->gpu)
                                <div><dt>{{ __('Carte graphique') }}</dt><dd>{{ $requirement->gpu }}</dd></div>
                            @endif
                            @if ($requirement->storage)
                                <div><dt>{{ __('Stockage') }}</dt><dd>{{ $requirement->storage }}</dd></div>
                            @endif
                        </dl>
                    </x-ui.data-display.card>
                @endforeach
            </div>
        @endif
    </section>

    <section class="og-detail-section" aria-labelledby="game-reviews-heading">
        <header class="og-detail-section__header">
            <h2 id="game-reviews-heading">{{ __('Avis des joueurs') }}</h2>
            @if ($reviews->isNotEmpty())
                <span class="og-catalog-list__count">{{ $reviews->count() }} {{ __('avis') }}</span>
            @endif
        </header>

        @if ($reviews->isEmpty())
            <x-ui.data-display.empty-state
                title="{{ __('Aucun avis pour le moment.') }}"
                description="{{ __('Les avis sur ce jeu apparaîtront ici.') }}"
            />
        @else
            <div class="og-reviews">
                @foreach ($reviews as $review)
                    <x-ui.data-display.card padding="md" class="og-review">
                        <div class="og-review__header">
                            <p class="og-review__rating" aria-label="{{ __('Note :rating sur 5', ['rating' => $review->rating]) }}">
                                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', max(0, 5 - $review->rating)) }}
                            </p>
                            <x-ui.feedback.badge variant="default">{{ $review->rating }} / 5</x-ui.feedback.badge>
                        </div>
                        @if ($review->body)
                            <p class="og-review__body">{{ $review->body }}</p>
                        @endif
                    </x-ui.data-display.card>
                @endforeach
            </div>
        @endif
    </section>

    <x-catalog.game-rail :title="__('À découvrir aussi')" :products="$relatedProducts" />
</div>
