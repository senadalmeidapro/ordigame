<div class="og-page">
    <x-ui.layout.page-header
        title="{{ __('Catalogue') }}"
        description="{{ __('Explorez les jeux disponibles au téléchargement et trouvez votre prochaine expérience.') }}"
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
        <div class="og-grid mt-8">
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
