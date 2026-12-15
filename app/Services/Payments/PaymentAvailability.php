<?php

namespace App\Services\Payments;

class PaymentAvailability
{
    public function isEnabled(): bool
    {
        return (bool) config('services.ordigame_payments.enabled')
            && filled(config('services.ordigame_payments.provider'))
            && (bool) config('services.ordigame_payments.validated');
    }

    public function statusMessage(): string
    {
        if (! filled(config('services.ordigame_payments.provider'))) {
            return 'Aucun prestataire de paiement n’est configuré.';
        }

        if (! (bool) config('services.ordigame_payments.validated')) {
            return 'Le prestataire doit être validé avant l’activation des paiements.';
        }

        if (! (bool) config('services.ordigame_payments.enabled')) {
            return 'Le prestataire est configuré et validé, mais les paiements restent désactivés.';
        }

        return 'Prestataire configuré et validé.';
    }
}
