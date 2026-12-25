<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Domain\Shared\Payments\Exceptions\PaymentNotConfiguredException;
use App\Domain\Shared\Payments\Exceptions\WassimoPaymentException;
use App\Domain\Shared\Payments\WassimoPaymentClient;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TenantWassimoAccount;
use Illuminate\Http\Request;

class TenantWassimoAccountController extends Controller
{
    public function edit(Tenant $tenant)
    {
        $this->authorize('update', $tenant);
        $account = TenantWassimoAccount::query()->where('tenant_id', $tenant->id)->first();

        return view('landlord.tenants.wassimo-account', compact('tenant', 'account'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $this->authorize('update', $tenant);
        $validated = $request->validate([
            'environment' => ['required', 'in:test,live'],
            'api_token' => ['nullable', 'string', 'max:512'],
            'webhook_secret' => ['nullable', 'string', 'max:512'],
            'provider_account_id' => ['nullable', 'uuid'],
            'payment_method' => ['nullable', 'string', 'max:64'],
            'status' => ['required', 'in:pending,active,disabled'],
        ]);

        $account = TenantWassimoAccount::query()->firstOrNew(['tenant_id' => $tenant->id]);
        $token = $validated['api_token'] ?: (string) $account->api_token;

        $secret = $validated['webhook_secret'] ?: (string) $account->webhook_secret;

        if (($validated['status'] ?? null) === TenantWassimoAccount::STATUS_ACTIVE && $token === '') {
            return back()->withInput($request->except(['api_token', 'webhook_secret']))->with('error', 'An API token is required to activate payments.');
        }

        if (($validated['status'] ?? null) === TenantWassimoAccount::STATUS_ACTIVE && $secret === '') {
            return back()->withInput($request->except(['api_token', 'webhook_secret']))->with('error', 'A webhook secret is required to activate payments.');
        }

        $providerAccountId = $validated['provider_account_id'] ?? $account->provider_account_id;
        $paymentMethod = $validated['payment_method'] ?: $account->payment_method;
        $currencies = $account->supported_currencies;
        $methods = $account->supported_methods;

        if ($token !== '' && $validated['status'] !== TenantWassimoAccount::STATUS_DISABLED) {
            try {
                $client = new WassimoPaymentClient((string) config('wassimo-payment.base_url'), $token);
                $options = $client->options()['options'] ?? [];
            } catch (WassimoPaymentException | PaymentNotConfiguredException $e) {
                return back()->withInput($request->except(['api_token', 'webhook_secret']))->with('error', 'Wassimo rejected this token: ' . $e->getMessage());
            }

            if ($options === []) {
                return back()->withInput($request->except(['api_token', 'webhook_secret']))->with('error', 'This token has no provider accounts in Wassimo. Configure one first.');
            }

            $chosen = collect($options)->firstWhere('provider_account_id', $providerAccountId) ?? $options[0];
            $providerAccountId = $chosen['provider_account_id'];
            $currencies = collect($options)->flatMap(fn ($o) => $o['currencies'] ?? [])->unique()->values()->all();
            $methods = collect($options)->flatMap(fn ($o) => $o['methods'] ?? [])->unique()->values()->all();
            $paymentMethod = $paymentMethod && in_array($paymentMethod, $chosen['methods'] ?? [], true)
                ? $paymentMethod
                : ($chosen['methods'][0] ?? null);
        }

        $account->fill([
            'environment' => $validated['environment'],
            'provider_account_id' => $providerAccountId,
            'payment_method' => $paymentMethod,
            'supported_currencies' => $currencies,
            'supported_methods' => $methods,
            'status' => $validated['status'],
        ]);

        if (! empty($validated['api_token'])) {
            $account->api_token = $validated['api_token'];
        }
        if (! empty($validated['webhook_secret'])) {
            $account->webhook_secret = $validated['webhook_secret'];
        }

        $account->save();

        return redirect()->route('landlord.tenants.wassimo-account.edit', $tenant->id)
            ->with('success', 'Wassimo account saved.');
    }
}
