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
            <button
                type="button"
                class="og-theme-toggle"
                x-data="{
                    dark: document.documentElement.classList.contains('dark'),
                    toggle() {
                        this.dark = !this.dark;
                        document.documentElement.classList.toggle('dark', this.dark);
                        localStorage.setItem('og-theme', this.dark ? 'dark' : 'light');
                    }
                }"
                x-on:click="toggle()"
                x-bind:aria-pressed="dark.toString()"
                x-bind:aria-label="dark ? 'Activer le thème clair' : 'Activer le thème sombre'"
                title="Changer de thème"
            >
                <svg x-show="!dark" class="og-theme-toggle__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M7.455 2.004a.75.75 0 01.26.77 7 7 0 009.958 7.967.75.75 0 011.067.853A8.5 8.5 0 116.647 1.921a.75.75 0 01.808.083z" clip-rule="evenodd" />
                </svg>
                <svg x-show="dark" x-cloak class="og-theme-toggle__icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10 2a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 2zM10 15a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 15zM10 7a3 3 0 100 6 3 3 0 000-6zM15.657 5.404a.75.75 0 10-1.06-1.06l-1.061 1.06a.75.75 0 001.06 1.061l1.061-1.06zM6.464 14.596a.75.75 0 10-1.06-1.06l-1.06 1.06a.75.75 0 001.06 1.061l1.06-1.06zM18 10a.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5A.75.75 0 0118 10zM5 10a.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5A.75.75 0 015 10zM14.596 15.657a.75.75 0 001.06-1.06l-1.06-1.061a.75.75 0 10-1.061 1.06l1.06 1.061zM5.404 6.464a.75.75 0 001.06-1.06l-1.06-1.06a.75.75 0 10-1.061 1.06l1.06 1.06z" />
                </svg>
            </button>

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
