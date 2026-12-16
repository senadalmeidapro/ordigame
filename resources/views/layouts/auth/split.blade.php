<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="og-auth-body antialiased">
        <main class="og-auth-split">
            <aside class="og-auth-aside">
                <a href="{{ route('home') }}" class="og-auth-aside__brand" wire:navigate>
                    <x-app-logo-icon class="size-8 fill-current" />
                    <span>{{ config('app.name', 'OrdiGame') }}</span>
                </a>

                <div class="og-auth-aside__message">
                    <blockquote>
                        <flux:heading size="lg">{{ __('Votre prochaine partie commence ici.') }}</flux:heading>
                        <footer><flux:heading>{{ __('Des jeux choisis pour le plaisir de jouer.') }}</flux:heading></footer>
                    </blockquote>
                </div>
            </aside>
            <section class="og-auth-content">
                <div class="og-auth-content__inner">
                    <a href="{{ route('home') }}" class="og-auth-brand lg:hidden" wire:navigate>
                        <span class="og-auth-mark"><x-app-logo-icon class="size-9 fill-current" /></span>
                        <span class="sr-only">{{ config('app.name', 'OrdiGame') }}</span>
                    </a>
                    {{ $slot }}
                </div>
            </section>
        </main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
