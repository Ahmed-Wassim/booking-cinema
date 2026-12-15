<?php

declare(strict_types=1);

namespace App\Domain\Shared\Payments\Exceptions;

use RuntimeException;

class WassimoPaymentException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?string $errorCode = null,
        public readonly ?int $httpStatus = null,
        public readonly ?array $details = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $httpStatus ?? 0, $previous);
    }
}
