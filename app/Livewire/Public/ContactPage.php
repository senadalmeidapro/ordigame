<?php

namespace App\Livewire\Public;

use App\Mail\ContactRequestMail;
use App\Services\Mail\MailDeliveryException;
use App\Services\Mail\MailDeliveryService;
use App\Services\Mail\MailSettingsManager;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Contact')]
class ContactPage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $message = '';

    public bool $sent = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function submit(MailSettingsManager $settings, MailDeliveryService $delivery): void
    {
        $this->sent = false;
        $this->validate();

        $recipient = $settings->supportAddress();

        if (! $settings->isConfigured() || ! $recipient) {
            $this->addError('form', 'Le formulaire de contact est temporairement indisponible. Réessayez plus tard.');

            return;
        }

        $rateLimitKey = 'public-contact:'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $this->addError('form', 'Trop de messages ont été envoyés. Réessayez dans quelques minutes.');

            return;
        }

        RateLimiter::hit($rateLimitKey, 600);

        try {
            $delivery->send(
                $recipient,
                'contact_request',
                new ContactRequestMail(
                    trim($this->name),
                    trim($this->email),
                    trim($this->subject),
                    trim($this->message),
                ),
            );
        } catch (MailDeliveryException) {
            $this->addError('form', 'Votre message n’a pas pu être envoyé. Vérifiez votre adresse et réessayez plus tard.');

            return;
        }

        $this->reset('name', 'email', 'subject', 'message');

        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.public.contact-page');
    }
}
