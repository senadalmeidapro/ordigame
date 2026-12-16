<div class="og-page">
    <x-ui.layout.page-header
        title="{{ __('À propos d’OrdiGame') }}"
        description="{{ __('Une boutique de jeux vidéo pensée pour une expérience claire, moderne et agréable.') }}"
        class="og-page-header"
    >
        <x-slot:breadcrumbs>
            <x-ui.navigation.breadcrumb :items="[
                ['label' => __('Accueil'), 'url' => route('home')],
                ['label' => __('À propos')],
            ]" />
        </x-slot>
    </x-ui.layout.page-header>

    <div class="og-columns mt-8">
        <x-ui.data-display.card padding="lg">
            <x-slot:header>
                <h2 class="text-lg font-semibold text-ui-text dark:text-zinc-100">{{ __('Notre mission') }}</h2>
            </x-slot>
            <p class="text-ui-muted dark:text-zinc-400 leading-7">{{ __('OrdiGame met en avant des jeux sélectionnés avec une expérience d’achat simple, lisible et fiable. Notre objectif est de connecter les joueurs à des expériences mémorables tout en soutenant les créateurs.') }}</p>
        </x-ui.data-display.card>

        <x-ui.data-display.card padding="lg">
            <x-slot:header>
                <h2 class="text-lg font-semibold text-ui-text dark:text-zinc-100">{{ __('Nous contacter') }}</h2>
            </x-slot>
            <p class="text-ui-muted dark:text-zinc-400 leading-7 mb-5">{{ __('Une question, une suggestion ou un besoin d’assistance ? Notre équipe est là pour vous répondre.') }}</p>
            <x-ui.buttons.button href="{{ route('contact') }}" variant="primary">
                {{ __('Formulaire de contact') }}
            </x-ui.buttons.button>
        </x-ui.data-display.card>
    </div>
</div>
