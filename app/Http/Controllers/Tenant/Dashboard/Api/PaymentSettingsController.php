<?php

namespace App\Http\Controllers\Tenant\Dashboard\Api;

use App\Domain\Shared\Payments\Exceptions\WassimoPaymentException;
use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Http\Controllers\Controller;
use App\Models\TenantWassimoAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentSettingsController extends Controller
{
    public function show(): JsonResponse
    {
        $this->authorizeAdmin();
        $account = $this->account();

        return response()->json([
            'status' => $account?->status ?? TenantWassimoAccount::STATUS_PENDING,
            'api_token_configured' => filled($account?->api_token),
            'webhook_secret_configured' => filled($account?->webhook_secret),
            'supported_currencies' => $account?->supported_currencies ?? [],
            'supported_methods' => $account?->supported_methods ?? [],
            'connection_tested_at' => $account?->connection_tested_at,
            'webhook_tested_at' => $account?->webhook_tested_at,
            'webhook_url' => url('/api/webhooks/wassimo'),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'api_token' => ['nullable', 'string', 'max:512'],
            'webhook_secret' => ['nullable', 'string', 'max:512'],
        ]);

        $account = $this->account() ?? new TenantWassimoAccount(['tenant_id' => tenant('id')]);
        $changed = (filled($data['api_token'] ?? null) && $data['api_token'] !== $account->api_token)
            || (filled($data['webhook_secret'] ?? null) && $data['webhook_secret'] !== $account->webhook_secret);

        foreach (['api_token', 'webhook_secret'] as $key) {
            if (filled($data[$key] ?? null)) {
                $account->$key = $data[$key];
            }
        }
        if ($changed) {
            $account->status = TenantWassimoAccount::STATUS_PENDING;
            $account->connection_tested_at = $account->webhook_tested_at = null;
        }
        $account->save();

        return $this->show();
    }

    public function testConnection(WassimoClientFactory $clients): JsonResponse
    {
        $this->authorizeAdmin();
        $account = $this->account();

        if (! $account || blank($account->api_token)) {
            return response()->json(['message' => 'Save an API token first.'], 422);
        }

        try {
            $options = $clients->forTenantToken($account->api_token)->options()['options'] ?? [];
        } catch (WassimoPaymentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if ($options === []) {
            return response()->json(['message' => 'This token has no provider accounts.'], 422);
        }

        $option = $options[0];
        $account->update([
            'provider_account_id' => $option['provider_account_id'] ?? null,
            'supported_currencies' => collect($options)->flatMap(fn ($item) => $item['currencies'] ?? [])->unique()->values()->all(),
            'supported_methods' => collect($options)->flatMap(fn ($item) => $item['methods'] ?? [])->unique()->values()->all(),
            'payment_method' => $option['methods'][0] ?? null,
            'connection_tested_at' => now(),
        ]);

        return $this->show();
    }

    public function activate(): JsonResponse
    {
        $this->authorizeAdmin();
        $account = $this->account();

        abort_unless($account && filled($account->api_token) && filled($account->webhook_secret), 422, 'Save both Wassimo credentials first.');
        abort_unless($account->connection_tested_at && $account->webhook_tested_at, 422, 'Test the connection and send a signed webhook test first.');

        $account->update(['status' => TenantWassimoAccount::STATUS_ACTIVE]);

        return $this->show();
    }

    private function account(): ?TenantWassimoAccount
    {
        return TenantWassimoAccount::query()->where('tenant_id', tenant('id'))->first();
    }

    private function authorizeAdmin(): void
    {
        $user = auth('tenant')->user();
        abort_unless($user?->hasRole('admin') || $user?->hasRole('super-admin'), 403);
    }
}
