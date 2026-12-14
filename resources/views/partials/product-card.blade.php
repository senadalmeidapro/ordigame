@php($cover = $product->getFirstMediaUrl('cover'))

<article class="og-card">
    <a href="{{ route('games.show', $product->slug) }}" class="og-card__media" tabindex="-1" aria-hidden="true" wire:navigate>
        @if ($cover !== '')
            <img src="{{ $cover }}" alt="" class="og-card__image" loading="lazy">
        @else
            <span class="og-card__placeholder">{{ mb_substr($product->title, 0, 1) }}</span>
        @endif
    </a>

    <div class="og-card__body">
        <h3 class="og-card__title">
            <a href="{{ route('games.show', $product->slug) }}" wire:navigate>{{ $product->title }}</a>
        </h3>

        @if ($product->summary)
            <p class="og-card__summary">{{ $product->summary }}</p>
        @endif

        <div class="og-card__footer">
            <span class="og-price">{{ number_format($product->price_amount, 0, ',', ' ') }} XOF</span>
            <a href="{{ route('games.show', $product->slug) }}" class="og-button og-button--small" wire:navigate>{{ __('Voir') }}</a>
        </div>
    </div>
</article>
