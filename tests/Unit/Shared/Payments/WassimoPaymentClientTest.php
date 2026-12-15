<?php

use App\Domain\Shared\Payments\Exceptions\WassimoPaymentException;
use App\Domain\Shared\Payments\WassimoPaymentClient;
use App\Domain\Shared\Payments\WassimoWebhookVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

it('converts decimal amounts to minor units', function () {
    expect(WassimoPaymentClient::toMinorUnits('10.50', 'AED'))->toBe(1050)
        ->and(WassimoPaymentClient::toMinorUnits('10', 'USD'))->toBe(1000)
        ->and(WassimoPaymentClient::toMinorUnits('0.01', 'EGP'))->toBe(1)
        ->and(WassimoPaymentClient::toMinorUnits(10.5, 'AED'))->toBe(1050)
        ->and(WassimoPaymentClient::toMinorUnits('10.505', 'AED'))->toBe(1051);
});

it('rejects invalid amounts', function () {
    WassimoPaymentClient::toMinorUnits('abc', 'AED');
})->throws(InvalidArgumentException::class);

it('rejects zero amounts', function () {
    WassimoPaymentClient::toMinorUnits('0.00', 'AED');
})->throws(InvalidArgumentException::class);

it('creates and charges a payment with bearer auth and idempotency key', function () {
    Http::fake([
        'wassimo.test/v1/options*' => Http::response([
            'options' => [[
                'provider_account_id' => '11111111-1111-4111-8111-111111111111',
                'gateway' => 'paytabs',
                'methods' => ['creditcard'],
                'currencies' => ['EGP', 'AED'],
            ]],
        ]),
        'wassimo.test/v1/payments/*/charge' => Http::response([
            'attempt_id' => '33333333-3333-4333-8333-333333333333',
            'redirect_url' => 'https://paytabs.example/checkout',
        ], 201),
        'wassimo.test/v1/payments' => Http::response([
            'id' => '22222222-2222-4222-8222-222222222222',
            'reference' => 'booking-42-ref',
            'status' => 'created',
        ], 201),
    ]);

    $client = new WassimoPaymentClient('http://wassimo.test', 'wpk_test_token');

    $option = $client->resolveOption('EGP');
    $created = $client->createPayment([
        'reference' => 'booking-42-ref',
        'amount_minor' => WassimoPaymentClient::toMinorUnits('100.00', 'EGP'),
        'currency' => 'EGP',
        'provider_account_id' => $option['provider_account_id'],
        'method' => $option['method'],
        'customer_details' => ['name' => 'Mona', 'email' => 'mona@example.test'],
    ], 'booking-42-ref');
    $charge = $client->charge($created['id'], 'https://cinema.test/booking/42/success');

    expect($option['method'])->toBe('creditcard')
        ->and($charge['redirect_url'])->toBe('https://paytabs.example/checkout');

    Http::assertSent(function ($request) {
        return $request->hasHeader('Authorization', 'Bearer wpk_test_token')
            && $request->hasHeader('Idempotency-Key', 'booking-42-ref')
            && $request['amount_minor'] === 10000
            && $request['currency'] === 'EGP';
    });
    Http::assertSent(function ($request) {
        return str_contains($request->url(), '/charge')
            && $request['return_url'] === 'https://cinema.test/booking/42/success';
    });
});

it('maps wassimo errors to exceptions with error codes', function () {
    Http::fake([
        'wassimo.test/*' => Http::response([
            'error' => ['code' => 'payment_reference_conflict', 'message' => 'dup', 'details' => null],
        ], 409),
    ]);

    $client = new WassimoPaymentClient('http://wassimo.test', 'wpk_test_token');

    try {
        $client->options();
        $this->fail('Expected WassimoPaymentException');
    } catch (WassimoPaymentException $e) {
        expect($e->errorCode)->toBe('payment_reference_conflict')
            ->and($e->httpStatus)->toBe(409);
    }
});

it('verifies webhook signatures over the raw body', function () {
    $secret = 'whsec_test';
    $body = json_encode(['event_type' => 'payment.succeeded', 'data' => ['reference' => 'r1']]);
    $timestamp = (string) time();
    $signature = 'v1=' . hash_hmac('sha256', $timestamp . '.' . $body, $secret);

    $makeRequest = function (string $ts, string $sig, string $raw) {
        return Request::create('/', 'POST', [], [], [], [
            'HTTP_X_WASSIMO_TIMESTAMP' => $ts,
            'HTTP_X_WASSIMO_SIGNATURE' => $sig,
        ], $raw);
    };

    $verifier = new WassimoWebhookVerifier();

    expect($verifier->verify($makeRequest($timestamp, $signature, $body), $secret))->toBeTrue()
        ->and($verifier->verify($makeRequest($timestamp, $signature, $body . ' '), $secret))->toBeFalse()
        ->and($verifier->verify($makeRequest((string) (time() - 3600), $signature, $body), $secret))->toBeFalse()
        ->and($verifier->payload($makeRequest($timestamp, $signature, $body)))->toBeArray();
});
