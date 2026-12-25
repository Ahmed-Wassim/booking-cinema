<?php

declare(strict_types=1);

namespace App\Domain\Shared\Payments;

use App\Domain\Shared\Payments\Exceptions\PaymentNotConfiguredException;
use App\Domain\Shared\Payments\Exceptions\WassimoPaymentException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class WassimoPaymentClient
{
    public function __construct(
        protected string $baseUrl,
        protected string $apiToken,
        protected int $timeout = 15,
    ) {
        if (trim($this->apiToken) === '') {
            throw new PaymentNotConfiguredException('Wassimo payment API token is not configured.');
        }
        $this->baseUrl = rtrim($this->baseUrl, '/');
    }

    public function options(?string $currency = null, ?string $method = null): array
    {
        $query = array_filter([
            'currency' => $currency ? strtoupper($currency) : null,
            'method' => $method ? strtolower($method) : null,
        ]);

        return $this->request('GET', '/v1/options', [], [], $query);
    }

    public function resolveOption(string $currency, ?string $method = null, ?string $providerAccountId = null): array
    {
        $currency = strtoupper($currency);
        $method = $method ? strtolower($method) : null;
        $data = $this->options($currency, $method);

        foreach ($data['options'] ?? [] as $option) {
            if ($providerAccountId && ($option['provider_account_id'] ?? null) !== $providerAccountId) {
                continue;
            }
            if (! in_array($currency, array_map('strtoupper', $option['currencies'] ?? []), true)) {
                continue;
            }
            $methods = $option['methods'] ?? [];
            if ($method !== null) {
                if (! in_array($method, $methods, true)) {
                    continue;
                }
                $option['method'] = $method;
            } elseif ($methods !== []) {
                $option['method'] = $methods[0];
            } else {
                continue;
            }

            return $option;
        }

        throw new WassimoPaymentException(
            "No Wassimo provider account supports currency [{$currency}].",
            'provider_account_not_eligible',
            409,
        );
    }

    public function createPayment(array $data, string $idempotencyKey): array
    {
        return $this->request('POST', '/v1/payments', $data, ['Idempotency-Key' => $idempotencyKey]);
    }

    public function getPayment(string $paymentId): array
    {
        return $this->request('GET', "/v1/payments/{$paymentId}");
    }

    public function charge(string $paymentId, ?string $returnUrl = null): array
    {
        return $this->request('POST', "/v1/payments/{$paymentId}/charge", $returnUrl ? ['return_url' => $returnUrl] : []);
    }

    public static function toMinorUnits(string|int|float $amount, string $currency): int
    {
        $exponent = self::exponentFor($currency);

        if (is_float($amount)) {
            $amount = rtrim(rtrim(number_format($amount, 8, '.', ''), '0'), '.');
        }
        $amount = trim((string) $amount);

        if (! preg_match('/^\d+(\.\d+)?$/', $amount)) {
            throw new \InvalidArgumentException("Invalid amount [{$amount}].");
        }

        [$intPart, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $minor = ltrim($intPart . str_pad(substr($fraction, 0, $exponent), $exponent, '0'), '0');

        if (($fraction[$exponent] ?? '0') >= '5') {
            for ($index = strlen($minor) - 1; $index >= 0; $index--) {
                if ($minor[$index] !== '9') {
                    $minor[$index]++;
                    break;
                }

                $minor[$index] = '0';
            }

            if ($minor === '' || str_starts_with($minor, '0')) {
                $minor = '1' . $minor;
            }
        }

        if ($minor === '' || strlen($minor) > 18) {
            throw new \InvalidArgumentException('Invalid amount.');
        }

        return (int) $minor;
    }

    public static function exponentFor(string $currency): int
    {
        $map = (array) config('wassimo-payment.currencies', []);

        return (int) ($map[strtoupper($currency)] ?? 2);
    }

    protected function request(string $method, string $path, array $body = [], array $headers = [], array $query = []): array
    {
        try {
            $response = Http::withToken($this->apiToken)
                ->acceptJson()
                ->asJson()
                ->withHeaders($headers)
                ->timeout($this->timeout)
                ->{$method}($this->baseUrl . $path, $method === 'GET' ? $query : $body);
        } catch (ConnectionException $e) {
            throw new WassimoPaymentException('Could not reach the Wassimo payment service: ' . $e->getMessage(), 'connection_error', 502, null, $e);
        }

        if (! $response->successful()) {
            $error = $response->json('error') ?? [];

            throw new WassimoPaymentException(
                $error['message'] ?? "Wassimo payment request failed ({$path}).",
                $error['code'] ?? 'unspecified_error',
                $response->status(),
                is_array($error['details'] ?? null) ? $error['details'] : null,
            );
        }

        return $response->json() ?? [];
    }
}
