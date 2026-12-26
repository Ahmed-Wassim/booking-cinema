<?php

declare(strict_types=1);

namespace App\Domain\Shared\Payments;

use App\Domain\Shared\Payments\Exceptions\PaymentNotConfiguredException;
use App\Models\TenantWassimoAccount;

class WassimoClientFactory
{
    public function forPlatform(): WassimoPaymentClient
    {
        $token = (string) config('wassimo-payment.platform.api_token', '');
        if (trim($token) === '') {
            throw new PaymentNotConfiguredException('Platform Wassimo payment credentials are not configured.');
        }

        return $this->make($token);
    }

    public function platformWebhookSecret(): string
    {
        return (string) config('wassimo-payment.platform.webhook_secret', '');
    }

    public function forTenantAccount(TenantWassimoAccount $account): WassimoPaymentClient
    {
        if (! $account->isActive()) {
            throw new PaymentNotConfiguredException('Wassimo payments are not configured for this cinema yet.');
        }

        return $this->make((string) $account->api_token);
    }

    public function forTenantToken(string $token): WassimoPaymentClient
    {
        return $this->make($token);
    }

    public function currentTenantAccount(): ?TenantWassimoAccount
    {
        if (! tenancy()->initialized || ! tenant()) {
            return null;
        }

        return TenantWassimoAccount::query()->where('tenant_id', tenant()->getTenantKey())->first();
    }

    protected function make(string $token): WassimoPaymentClient
    {
        return new WassimoPaymentClient(
            (string) config('wassimo-payment.base_url'),
            $token,
            (int) config('wassimo-payment.timeout', 15),
        );
    }
}
