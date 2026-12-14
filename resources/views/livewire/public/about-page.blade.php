<div class="og-page">
    <header class="og-page__header">
        <h1 class="og-page__title">{{ __('À propos d’OrdiGame') }}</h1>
        <p class="og-page__lead">{{ __('OrdiGame est une boutique en ligne de jeux vidéo à télécharger.') }}</p>
    </header>

    <div class="og-columns">
        <section class="og-card">
            <h2 class="og-card__title">{{ __('Notre mission') }}</h2>
            <p>{{ __('Contenu à compléter.') }}</p>
        </section>

        <section class="og-card">
            <h2 class="og-card__title">{{ __('Nous contacter') }}</h2>
            <p>{{ __('Une question ? Notre équipe vous répond.') }}</p>
            <a href="{{ route('contact') }}" class="og-button" wire:navigate>{{ __('Formulaire de contact') }}</a>
        </section>
    </div>
</div>
