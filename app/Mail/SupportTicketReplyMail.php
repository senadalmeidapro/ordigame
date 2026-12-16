<?php

namespace App\Mail;

use App\Models\Support\SupportMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SupportTicketReplyMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly SupportMessage $message) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Réponse à votre demande : '.$this->message->ticket->subject,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.support-ticket-reply');
    }
}
