<?php

declare(strict_types=1);

namespace App\Domain\Shared\Payments\Exceptions;

use RuntimeException;

class PaymentNotConfiguredException extends RuntimeException
{
    public function __construct(string $message = 'Payment gateway is not configured.')
    {
        parent::__construct($message);
    }
}
