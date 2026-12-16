<div class="og-page">
    <x-ui.layout.page-header
        title="{{ __('Contact') }}"
        description="{{ __('Une question ? Écrivez-nous, nous vous répondrons dans les meilleurs délais.') }}"
        class="og-page-header"
    >
        <x-slot:breadcrumbs>
            <x-ui.navigation.breadcrumb :items="[
                ['label' => __('Accueil'), 'url' => route('home')],
                ['label' => __('Contact')],
            ]" />
        </x-slot>
    </x-ui.layout.page-header>

    @if ($sent)
        <div class="mt-8">
            <x-ui.feedback.alert variant="success" title="{{ __('Message envoy?') }}">
                {{ __('Votre message a bien été envoyé. Nous reviendrons vers vous rapidement.') }}
            </x-ui.feedback.alert>
        </div>
    @endif

    <div class="mt-8 max-w-3xl">
        <x-ui.data-display.card padding="lg">
            @error('form')
                <div class="mb-5" role="alert">
                    <x-ui.feedback.alert variant="danger" title="{{ __('Message non envoyé') }}">
                        {{ $message }}
                    </x-ui.feedback.alert>
                </div>
            @enderror

            <form wire:submit="submit" class="space-y-5">
                <x-ui.forms.input
                    name="name"
                    label="{{ __('Nom') }}"
                    wire:model="name"
                    required
                    placeholder="{{ __('Votre nom') }}"
                    autocomplete="name"
                />

                <x-ui.forms.input
                    name="email"
                    type="email"
                    label="{{ __('Adresse e-mail') }}"
                    wire:model="email"
                    required
                    placeholder="vous@exemple.com"
                    autocomplete="email"
                />

                <x-ui.forms.input
                    name="subject"
                    label="{{ __('Sujet') }}"
                    wire:model="subject"
                    required
                    placeholder="{{ __('Comment pouvons-nous vous aider ?') }}"
                />

                <x-ui.forms.textarea
                    name="message"
                    label="{{ __('Message') }}"
                    wire:model="message"
                    required
                    rows="6"
                    placeholder="{{ __('Décrivez votre demande...') }}"
                />

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.buttons.button type="submit" variant="primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">{{ __('Envoyer le message') }}</span>
                        <span wire:loading wire:target="submit">{{ __('Envoi...') }}</span>
                    </x-ui.buttons.button>
                    <p class="text-sm text-ui-muted dark:text-zinc-400">{{ __('Nous respectons votre confidentialit?.') }}</p>
                </div>
            </form>
        </x-ui.data-display.card>
    </div>
</div>
