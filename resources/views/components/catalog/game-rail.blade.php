@props([
    'title',
    'products',
])

@if ($products->isNotEmpty())
    <section
        class="og-rail"
        aria-label="{{ $title }}"
        x-data="{ scroll(direction) { const rail = this.$refs.items; rail.scrollBy({ left: direction * Math.max(260, rail.clientWidth * 0.82), behavior: 'smooth' }); } }"
    >
        <header class="og-rail__header">
            <h2 class="og-rail__title">{{ $title }}</h2>

            <div class="og-rail__controls" aria-label="{{ __('Contrôles du carrousel') }}">
                <button type="button" class="og-rail__control" x-on:click="scroll(-1)" aria-label="{{ __('Faire défiler vers la gauche') }}">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m12.5 4.5-5.5 5.5 5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <button type="button" class="og-rail__control" x-on:click="scroll(1)" aria-label="{{ __('Faire défiler vers la droite') }}">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="m7.5 4.5 5.5 5.5-5.5 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </header>

        <div x-ref="items" class="og-rail__track" tabindex="0" aria-label="{{ $title }}">
            @foreach ($products as $product)
                <div class="og-rail__item">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </section>
@endif
