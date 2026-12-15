<?php

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules, WithFileUploads;

    public string $first_name = '';
    public string $last_name = '';
    public string $username = '';
    public string $email = '';
    public $avatarUpload = null;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->first_name = (string) Auth::user()->first_name;
        $this->last_name = (string) Auth::user()->last_name;
        $this->username = (string) Auth::user()->username;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    public function saveAvatar(): void
    {
        $this->validate([
            'avatarUpload' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:2048'],
        ]);

        Auth::user()
            ->addMedia($this->avatarUpload)
            ->usingFileName(Str::uuid().'.'.$this->avatarUpload->guessExtension())
            ->toMediaCollection('avatar');

        $this->reset('avatarUpload');
        Flux::toast(variant: 'success', text: __('Avatar updated.'));
    }

    public function removeAvatar(): void
    {
        Auth::user()->clearMediaCollection('avatar');

        Flux::toast(variant: 'success', text: __('Avatar removed.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('home', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your name, username, and email address')">
        <form wire:submit="saveAvatar" class="my-6 flex flex-wrap items-center gap-5">
            @if ($avatarUpload)
                <img src="{{ $avatarUpload->temporaryUrl() }}" alt="{{ __('Avatar preview') }}" class="h-20 w-20 rounded-full object-cover">
            @elseif (auth()->user()->getFilamentAvatarUrl())
                <img src="{{ auth()->user()->getFilamentAvatarUrl() }}" alt="{{ __('Profile avatar') }}" class="h-20 w-20 rounded-full object-cover">
            @else
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-zinc-200 text-xl font-semibold text-zinc-700 dark:bg-zinc-700 dark:text-zinc-100" aria-hidden="true">
                    {{ auth()->user()->initials() }}
                </span>
            @endif

            <div class="min-w-60 flex-1 space-y-2">
                <label for="avatarUpload" class="block text-sm font-medium">{{ __('Profile avatar') }}</label>
                <input id="avatarUpload" type="file" wire:model="avatarUpload" accept="image/jpeg,image/png,image/webp,image/avif" class="block w-full text-sm">
                @error('avatarUpload')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p wire:loading wire:target="avatarUpload" class="text-sm text-zinc-500">{{ __('Uploading preview...') }}</p>
                <div class="flex flex-wrap gap-2">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="avatarUpload,saveAvatar">
                        {{ __('Save avatar') }}
                    </flux:button>
                    @if (auth()->user()->getFilamentAvatarUrl())
                        <flux:button type="button" variant="ghost" wire:click="removeAvatar" wire:confirm="{{ __('Remove your avatar?') }}">
                            {{ __('Remove') }}
                        </flux:button>
                    @endif
                </div>
            </div>
        </form>

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="first_name" :label="__('First name')" type="text" required autofocus autocomplete="given-name" />
            <flux:input wire:model="last_name" :label="__('Last name')" type="text" required autocomplete="family-name" />
            <flux:input wire:model="username" :label="__('Username')" type="text" required autocomplete="username" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

            </div>
        </form>

    </x-pages::settings.layout>
</section>
