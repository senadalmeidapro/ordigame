<div class="og-page">
    <x-ui.layout.page-header
        title="{{ __('Faire un don') }}"
        description="{{ __('Soutenez OrdiGame et participez au développement d’une plateforme dédiée aux jeux et aux créateurs.') }}"
        class="og-page-header"
    >
        <x-slot:breadcrumbs>
            <x-ui.navigation.breadcrumb :items="[
                ['label' => __('Accueil'), 'url' => route('home')],
                ['label' => __('Faire un don')],
            ]" />
        </x-slot>
    </x-ui.layout.page-header>

    <div class="og-columns mt-8">
        <x-ui.data-display.card padding="lg">
            <x-slot:header>
                <h2 class="text-lg font-semibold text-ui-text dark:text-zinc-100">{{ __('Pourquoi donner ?') }}</h2>
            </x-slot>
            <p class="text-ui-muted dark:text-zinc-400 leading-7">{{ __('Vos dons nous aident à améliorer la plateforme, à mettre en avant davantage de jeux et à offrir une meilleure expérience à la communauté.') }}</p>
        </x-ui.data-display.card>

        <x-ui.data-display.card padding="lg">
            <x-slot:header>
                <h2 class="text-lg font-semibold text-ui-text dark:text-zinc-100">{{ __('Comment donner ?') }}</h2>
            </x-slot>
            <p class="text-ui-muted dark:text-zinc-400 leading-7">{{ __('Les moyens de don seront précisés prochainement. Merci pour votre soutien et votre confiance.') }}</p>
        </x-ui.data-display.card>
    </div>
</div>
