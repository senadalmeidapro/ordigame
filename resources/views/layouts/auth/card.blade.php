<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="og-auth-body antialiased">
        <main class="og-auth-shell">
            <div class="og-auth-frame og-auth-frame--wide">
                <a href="{{ route('home') }}" class="og-auth-brand" wire:navigate>
                    <span class="og-auth-mark"><x-app-logo-icon class="size-9 fill-current" /></span>
                    <span class="sr-only">{{ config('app.name', 'OrdiGame') }}</span>
                </a>
                <section class="og-auth-panel og-auth-panel--padded">{{ $slot }}</section>
            </div>
        </main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
