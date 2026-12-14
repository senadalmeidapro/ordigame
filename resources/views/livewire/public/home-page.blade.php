<div class="og-page">
    <section class="og-hero">
        <p class="og-hero__eyebrow">{{ __('Boutique de jeux vidéo') }}</p>
        <h1 class="og-hero__title">{{ __('OrdiGame') }}</h1>
        <p class="og-hero__text">{{ __('Téléchargez vos jeux préférés et soutenez les studios indépendants.') }}</p>

        <div class="og-hero__actions">
            <a href="{{ route('library') }}" class="og-button" wire:navigate>{{ __('Explorer le catalogue') }}</a>
            <a href="{{ route('donate') }}" class="og-button og-button--ghost" wire:navigate>{{ __('Faire un don') }}</a>
        </div>
    </section>

    <section class="og-section">
        <div class="og-section__header">
            <h2 class="og-section__title">{{ __('Nouveautés') }}</h2>
            <a href="{{ route('library') }}" class="og-link" wire:navigate>{{ __('Voir tout le catalogue') }}</a>
        </div>

        @if ($products->isEmpty())
            <p class="og-empty">{{ __('Aucun jeu disponible pour le moment.') }}</p>
        @else
            <div class="og-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>
</div>
