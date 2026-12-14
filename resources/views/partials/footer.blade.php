<footer class="og-footer">
    <div class="og-container og-footer__inner">
        <p>
            &copy; {{ date('Y') }} {{ config('app.name', 'OrdiGame') }}. {{ __('Tous droits réservés.') }}
        </p>

        <nav class="og-footer__nav" aria-label="{{ __('Liens de pied de page') }}">
            <a href="{{ route('about') }}" wire:navigate>{{ __('À propos') }}</a>
            <a href="{{ route('contact') }}" wire:navigate>{{ __('Contact') }}</a>
            <a href="{{ route('donate') }}" wire:navigate>{{ __('Faire un don') }}</a>
        </nav>
    </div>
</footer>
