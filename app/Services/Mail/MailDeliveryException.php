<?php

namespace App\Services\Mail;

use RuntimeException;
use Throwable;

class MailDeliveryException extends RuntimeException
{
    public function __construct(string $message, ?Throwable $previous = null)
    {
        parent::__construct($message, previous: $previous);
    }
}
