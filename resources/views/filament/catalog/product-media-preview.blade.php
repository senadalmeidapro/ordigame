<div class="og-admin-product-media">
    @if ($trailer)
        <section class="og-admin-product-media__section">
            <h3>Trailer <span>16:9 recommandé</span></h3>
            <video controls preload="metadata" playsinline>
                <source src="{{ $trailer->getUrl() }}" type="{{ $trailer->mime_type }}">
            </video>
        </section>
    @endif

    @if ($gameplays->isNotEmpty())
        <section class="og-admin-product-media__section">
            <h3>Gameplays <span>{{ $gameplays->count() }} fichier(s) · 16:9 recommandé</span></h3>
            <div class="og-admin-product-media__grid og-admin-product-media__grid--videos">
                @foreach ($gameplays as $gameplay)
                    <article>
                        <video controls preload="metadata" playsinline>
                            <source src="{{ $gameplay->getUrl() }}" type="{{ $gameplay->mime_type }}">
                        </video>
                        <p>{{ $gameplay->name }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($artworks->isNotEmpty())
        <section class="og-admin-product-media__section">
            <h3>Artworks <span>{{ $artworks->count() }} image(s) · 16:9 recommandé</span></h3>
            <div class="og-admin-product-media__grid og-admin-product-media__grid--artworks">
                @foreach ($artworks as $artwork)
                    <a href="{{ $artwork->getUrl() }}" target="_blank" rel="noopener">
                        <img src="{{ $artwork->getUrl() }}" alt="{{ $artwork->name }}" loading="lazy">
                        <p>{{ $artwork->name }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
