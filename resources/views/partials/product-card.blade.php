@php($cover = $product->getFirstMediaUrl('cover'))

<x-ui.data-display.card padding="none" hover class="h-full overflow-hidden">
    <a href="{{ route('games.show', $product->slug) }}" class="og-card__media" tabindex="-1" aria-hidden="true" wire:navigate>
        @if ($cover !== '')
            <img src="{{ $cover }}" alt="" class="og-card__image" loading="lazy">
        @else
            <span class="og-card__placeholder">{{ mb_substr($product->title, 0, 1) }}</span>
        @endif
    </a>

    <div class="p-5 flex flex-col gap-3">
        <div>
            <x-ui.feedback.badge variant="primary" size="sm">{{ __('Jeu vidéo') }}</x-ui.feedback.badge>
        </div>

        <h3 class="text-base font-semibold text-ui-text dark:text-zinc-100">
            <a href="{{ route('games.show', $product->slug) }}" wire:navigate class="hover:text-ui-primary transition-colors">{{ $product->title }}</a>
        </h3>

        @if ($product->summary)
            <p class="text-sm leading-6 text-ui-muted dark:text-zinc-400 line-clamp-2">{{ $product->summary }}</p>
        @endif

        <div class="mt-auto pt-2 flex items-center justify-between gap-3">
            <span class="text-lg font-bold tracking-tight text-ui-text dark:text-zinc-100">
                {{ number_format($product->price_amount, 0, ',', ' ') }}
                <span class="text-sm font-semibold text-ui-muted dark:text-zinc-400">XOF</span>
            </span>
            <x-ui.buttons.button href="{{ route('games.show', $product->slug) }}" size="sm" variant="primary" wire:navigate>
                {{ __('Voir') }}
            </x-ui.buttons.button>
        </div>
    </div>
</x-ui.data-display.card>
