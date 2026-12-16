<div class="og-page">
    <section class="og-hero">
        <p class="og-hero__eyebrow">{{ __('Boutique de jeux vidéo') }}</p>
        <h1 class="og-hero__title">{{ __('Découvrez. Jouez. Possédez.') }}</h1>
        <p class="og-hero__text">{{ __('OrdiGame réunit des jeux sélectionnés, des offres claires et une expérience d’achat moderne pour les joueurs et les studios indépendants.') }}</p>

        <div class="og-hero__actions">
            <x-ui.buttons.button href="{{ route('library') }}" variant="primary" size="lg">{{ __('Explorer le catalogue') }}</x-ui.buttons.button>
            <x-ui.buttons.button href="{{ route('donate') }}" variant="outline" size="lg" class="!bg-white/10 !text-white !border-white/30 hover:!bg-white/20 hover:!text-white">{{ __('Soutenir la plateforme') }}</x-ui.buttons.button>
        </div>
    </section>

    <section class="og-section">
        <div class="og-section__header">
            <div>
                <p class="og-section__eyebrow">{{ __('Sélection du moment') }}</p>
                <h2 class="og-section__title">{{ __('Nouveautés') }}</h2>
            </div>
            <x-ui.buttons.button href="{{ route('library') }}" variant="ghost" size="sm">{{ __('Voir tout le catalogue') }}</x-ui.buttons.button>
        </div>

        @if ($products->isEmpty())
            <div class="mt-8">
                <x-ui.data-display.empty-state
                    title="{{ __('Aucun jeu disponible pour le moment.') }}"
                    description="{{ __('Les prochaines sorties apparaîtront ici dès leur publication.') }}"
                />
            </div>
        @else
            <div class="og-grid mt-8">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>
</div>
