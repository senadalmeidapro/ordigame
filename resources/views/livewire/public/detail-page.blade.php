@php($cover = $product->getFirstMediaUrl('cover'))

<div class="og-page">
    <x-ui.layout.page-header
        title="{{ $product->title }}"
        description="{{ $product->summary ?: __('Découvrez les détails de ce jeu et ses informations clés.') }}"
        class="og-page-header"
    >
        <x-slot:breadcrumbs>
            <x-ui.navigation.breadcrumb :items="[
                ['label' => __('Accueil'), 'url' => route('home')],
                ['label' => __('Catalogue'), 'url' => route('library')],
                ['label' => $product->title],
            ]" />
        </x-slot>
    </x-ui.layout.page-header>

    <section class="og-detail mt-8">
        <div class="og-detail__media">
            @if ($cover !== '')
                <img src="{{ $cover }}" alt="{{ $product->title }}" class="og-cover">
            @else
                <div class="og-cover og-cover--placeholder">{{ mb_substr($product->title, 0, 1) }}</div>
            @endif
        </div>

        <div class="og-detail__info">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <x-ui.feedback.badge variant="primary">{{ __('Jeu vidéo') }}</x-ui.feedback.badge>
                @if ($product->publisher)
                    <x-ui.feedback.badge variant="default">{{ $product->publisher->name }}</x-ui.feedback.badge>
                @endif
            </div>

            <p class="og-detail__price">{{ number_format($product->price_amount, 0, ',', ' ') }} <span class="og-price__currency">XOF</span></p>

            <div class="og-detail__actions">
                <x-ui.buttons.button type="button" variant="primary" disabled>{{ __('Ajouter au panier') }}</x-ui.buttons.button>
                <x-ui.buttons.button type="button" variant="outline" disabled>{{ __('Liste de souhaits') }}</x-ui.buttons.button>
            </div>

            <x-ui.feedback.alert variant="info" class="mt-4">
                {{ __('L’ajout au panier et la liste de souhaits seront bientôt disponibles.') }}
            </x-ui.feedback.alert>

            @if ($product->categories->isNotEmpty() || $product->genres->isNotEmpty())
                <div class="mt-6">
                    <p class="text-sm font-medium text-ui-text dark:text-zinc-200 mb-3">{{ __('Catégories & genres') }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($product->categories as $category)
                            <x-ui.feedback.badge variant="info">{{ $category->name }}</x-ui.feedback.badge>
                        @endforeach
                        @foreach ($product->genres as $genre)
                            <x-ui.feedback.badge variant="default">{{ $genre->name }}</x-ui.feedback.badge>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @if ($product->description)
        <section class="og-section">
            <x-ui.data-display.card padding="lg">
                <x-slot:header>
                    <h2 class="text-xl font-semibold text-ui-text dark:text-zinc-100" style="font-family: var(--font-secondary, 'Space Grotesk', sans-serif);">{{ __('Description') }}</h2>
                </x-slot>
                <div class="og-prose">
                    <p>{{ $product->description }}</p>
                </div>
            </x-ui.data-display.card>
        </section>
    @endif

    <section class="og-section">
        <div class="og-section__header">
            <div>
                <p class="og-section__eyebrow">{{ __('Compatibilit?') }}</p>
                <h2 class="og-section__title">{{ __('Configuration requise') }}</h2>
            </div>
        </div>

        @if ($product->systemRequirements->isEmpty())
            <x-ui.data-display.empty-state
                title="{{ __('Aucune configuration renseignée.') }}"
                description="{{ __('Les informations de configuration seront ajoutées prochainement.') }}"
            />
        @else
            <div class="og-columns">
                @foreach ($product->systemRequirements as $requirement)
                    <x-ui.data-display.card padding="md">
                        <x-slot:header>
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-base font-semibold text-ui-text dark:text-zinc-100">{{ $requirement->platform?->name ?? __('Plateforme') }}</h3>
                                <x-ui.feedback.badge :variant="$requirement->tier->value === 'minimum' ? 'warning' : 'success'">
                                    {{ $requirement->tier->value === 'minimum' ? __('Minimum') : __('Recommandée') }}
                                </x-ui.feedback.badge>
                            </div>
                        </x-slot>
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
                    </x-ui.data-display.card>
                @endforeach
            </div>
        @endif
    </section>

    <section class="og-section">
        <div class="og-section__header">
            <div>
                <p class="og-section__eyebrow">{{ __('Communaut?') }}</p>
                <h2 class="og-section__title">{{ __('Avis') }}</h2>
            </div>
        </div>

        @if ($reviews->isEmpty())
            <x-ui.data-display.empty-state
                title="{{ __('Aucun avis pour le moment.') }}"
                description="{{ __('Soyez parmi les premiers à partager votre expérience.') }}"
            />
        @else
            <div class="og-reviews">
                @foreach ($reviews as $review)
                    <x-ui.data-display.card padding="md" class="og-review">
                        <div class="flex items-center justify-between gap-3 mb-2">
                            <p class="og-review__rating">
                                {{ str_repeat('?', $review->rating) }}{{ str_repeat('?', max(0, 5 - $review->rating)) }}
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
</div>
