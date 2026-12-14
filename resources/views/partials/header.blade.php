<header class="og-header">
    <div class="og-container og-header__inner">
        <a href="{{ route('home') }}" class="og-brand" wire:navigate>
            <x-app-logo-icon class="og-logo-icon" />
            <span class="og-brand__name">{{ config('app.name', 'OrdiGame') }}</span>
        </a>

        <nav class="og-nav" aria-label="{{ __('Navigation principale') }}">
            <a href="{{ route('library') }}" wire:navigate>{{ __('Catalogue') }}</a>
            <a href="{{ route('about') }}" wire:navigate>{{ __('À propos') }}</a>
            <a href="{{ route('donate') }}" wire:navigate>{{ __('Faire un don') }}</a>
            <a href="{{ route('contact') }}" wire:navigate>{{ __('Contact') }}</a>
        </nav>

        <nav class="og-account" aria-label="{{ __('Compte') }}">
            @auth
                <a href="{{ route('profile.edit') }}" wire:navigate>
                    {{ __('Bonjour, :name', ['name' => auth()->user()->name]) }}
                </a>

                <form method="POST" action="{{ route('logout') }}" class="og-inline-form">
                    @csrf
                    <button type="submit" class="og-link-button">{{ __('Déconnexion') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" wire:navigate class="og-button og-button--ghost">{{ __('Connexion') }}</a>
                <a href="{{ route('register') }}" wire:navigate class="og-button">{{ __('Inscription') }}</a>
            @endauth
        </nav>
    </div>
</header>
