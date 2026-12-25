<?php

namespace App\Domain\Landlord\Dashboard\Web\Payment\Services\Interfaces;

interface IPaymentService
{
    public function initiatePayment(array $data): array;

    public function handleWebhook(array $event): bool;
}
