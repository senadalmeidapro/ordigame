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
                <flux:dropdown position="bottom" align="end" class="og-account__dropdown">
                    <flux:button
                        type="button"
                        variant="ghost"
                        class="og-account__trigger"
                        aria-label="{{ __('Ouvrir le menu du compte de :name', ['name' => auth()->user()->display_name]) }}"
                    >
                        @if (auth()->user()->getFilamentAvatarUrl())
                            <img src="{{ auth()->user()->getFilamentAvatarUrl() }}" alt="" class="og-avatar">
                        @else
                            <span class="og-avatar og-avatar--fallback" aria-hidden="true">{{ auth()->user()->initials() }}</span>
                        @endif
                        <span class="og-account__trigger-name">{{ auth()->user()->display_name }}</span>
                        <flux:icon.chevron-down class="og-account__chevron" />
                    </flux:button>

                    <flux:menu class="og-account__menu">
                        <div class="og-account-menu__identity">
                            <strong>{{ auth()->user()->display_name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>

                        <flux:menu.separator />

                        <flux:menu.item href="{{ route('profile.edit') }}" wire:navigate icon="user">
                            {{ __('Mon profil') }}
                        </flux:menu.item>
                        <flux:menu.item href="{{ route('security.edit') }}" wire:navigate icon="shield-check">
                            {{ __('Sécurité et authentification') }}
                        </flux:menu.item>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" variant="danger">
                                {{ __('Déconnexion') }}
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <a href="{{ route('login') }}" wire:navigate class="og-button og-button--ghost">{{ __('Connexion') }}</a>
                <a href="{{ route('register') }}" wire:navigate class="og-button">{{ __('Inscription') }}</a>
            @endauth
        </nav>
    </div>
</header>
