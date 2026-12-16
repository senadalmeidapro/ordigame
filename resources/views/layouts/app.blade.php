<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        @include('partials.head')
    </head>
    <body class="og-body">
        <a href="#content" class="og-skip-link">{{ __('Aller au contenu') }}</a>

        <div class="og-shell">
            @include('partials.header')

            <main id="content" class="og-main">
                <div class="og-container">
                    {{ $slot }}
                </div>
            </main>

            @include('partials.footer')
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @livewire('notifications')

        @filamentScripts
        @fluxScripts
        @stack('scripts')
    </body>
</html>
