<?php

namespace App\Services\Mail;

use App\Models\Platform\MailLog;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Mail\SentMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MailDeliveryService
{
    public function send(string $recipient, string $template, Mailable $mailable): ?SentMessage
    {
        $mailable->withSymfonyMessage(fn ($message) => $message->getHeaders()->addTextHeader('X-OrdiGame-Template', $template));

        try {
            $sentMessage = Mail::to($recipient)->send($mailable);

            if (! $sentMessage) {
                throw new RuntimeException('The mail transport did not accept the message.');
            }
        } catch (Throwable $exception) {
            $this->logFailure($recipient, $template, $exception);

            throw new MailDeliveryException('Le courriel n’a pas pu être envoyé.', previous: $exception);
        }

        return $sentMessage;
    }

    private function logFailure(string $recipient, string $template, Throwable $exception): void
    {
        $reason = $exception->getMessage();

        foreach ([
            config('mail.mailers.ordigame.password'),
            config('mail.mailers.ordigame.username'),
            config('mail.mailers.smtp.password'),
            config('mail.mailers.smtp.username'),
        ] as $secret) {
            if (filled($secret)) {
                $reason = str_replace((string) $secret, '[masqué]', $reason);
            }
        }

        $reason = Str::limit($reason, 2000);

        try {
            MailLog::query()->create([
                'recipient' => $recipient,
                'template' => $template,
                'status' => 'failed',
                'failure_reason' => $reason,
            ]);
        } catch (Throwable $loggingException) {
            Log::error('Email delivery failed and could not be written to the mail log.', [
                'recipient' => $recipient,
                'template' => $template,
                'mail_exception' => $exception::class,
                'logging_exception' => $loggingException::class,
            ]);
        }
    }
}
