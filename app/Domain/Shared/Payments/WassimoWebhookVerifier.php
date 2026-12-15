<?php

declare(strict_types=1);

namespace App\Domain\Shared\Payments;

use Illuminate\Http\Request;

class WassimoWebhookVerifier
{
    public function verify(Request $request, string $secret): bool
    {
        if ($secret === '') {
            return false;
        }

        $timestamp = (string) $request->header('x-wassimo-timestamp', '');
        $signature = (string) $request->header('x-wassimo-signature', '');

        if ($timestamp === '' || $signature === '' || ! ctype_digit($timestamp)) {
            return false;
        }

        $tolerance = (int) config('wassimo-payment.webhook_tolerance_seconds', 300);
        if ($tolerance > 0 && abs(time() - (int) $timestamp) > $tolerance) {
            return false;
        }

        $provided = str_starts_with($signature, 'v1=') ? substr($signature, 3) : $signature;
        $expected = hash_hmac('sha256', $timestamp . '.' . $request->getContent(), $secret);

        return hash_equals($expected, $provided);
    }

    public function payload(Request $request): ?array
    {
        $decoded = json_decode($request->getContent(), true);

        return is_array($decoded) ? $decoded : null;
    }
}
