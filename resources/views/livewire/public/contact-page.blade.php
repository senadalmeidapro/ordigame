<div class="og-page">
    <header class="og-page__header">
        <h1 class="og-page__title">{{ __('Contact') }}</h1>
        <p class="og-page__lead">{{ __('Une question ? Écrivez-nous via le formulaire ci-dessous.') }}</p>
    </header>

    @if ($sent)
        <p class="og-alert og-alert--success">{{ __('Votre message a bien été envoyé.') }}</p>
    @endif

    <form wire:submit="submit" class="og-card og-form">
        <div class="og-field">
            <label for="name" class="og-label">{{ __('Nom') }}</label>
            <input id="name" type="text" wire:model="name" class="og-input @error('name') is-invalid @enderror">
            @error('name')
                <span class="og-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="og-field">
            <label for="email" class="og-label">{{ __('Adresse e-mail') }}</label>
            <input id="email" type="email" wire:model="email" class="og-input @error('email') is-invalid @enderror">
            @error('email')
                <span class="og-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="og-field">
            <label for="subject" class="og-label">{{ __('Sujet') }}</label>
            <input id="subject" type="text" wire:model="subject" class="og-input @error('subject') is-invalid @enderror">
            @error('subject')
                <span class="og-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="og-field">
            <label for="message" class="og-label">{{ __('Message') }}</label>
            <textarea id="message" wire:model="message" class="og-textarea @error('message') is-invalid @enderror"></textarea>
            @error('message')
                <span class="og-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="og-form__actions">
            <button type="submit" class="og-button">{{ __('Envoyer') }}</button>
        </div>
    </form>
</div>
