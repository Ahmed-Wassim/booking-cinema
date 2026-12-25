<?php

declare(strict_types=1);

namespace App\Domain\Tenant\Checkout\Payment\Services\Interfaces;

interface IOrderPaymentService
{
    public function initiatePayment(array $data): array;

    public function handleWebhook(array $event): bool;

    public function syncPaymentStatus(int $bookingId): void;
}
