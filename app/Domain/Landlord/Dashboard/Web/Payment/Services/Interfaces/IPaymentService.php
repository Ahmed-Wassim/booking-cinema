<?php

namespace App\Domain\Landlord\Dashboard\Web\Payment\Services\Interfaces;

use App\Models\Payment;

interface IPaymentService
{
    public function initiatePayment(array $data): array;

    public function handleWebhook(array $event): bool;

    public function syncStatus(Payment $payment): void;
}
