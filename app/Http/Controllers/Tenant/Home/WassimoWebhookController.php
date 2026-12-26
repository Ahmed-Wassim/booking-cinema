<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant\Home;

use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Domain\Shared\Payments\WassimoWebhookVerifier;
use App\Domain\Tenant\Checkout\Payment\Services\Interfaces\IOrderPaymentService;
use App\Http\Controllers\Controller;
use App\Models\Tenant\WassimoWebhookEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WassimoWebhookController extends Controller
{
    public function __construct(
        protected IOrderPaymentService $orderPaymentService,
        protected WassimoClientFactory $clientFactory,
        protected WassimoWebhookVerifier $verifier,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $account = $this->clientFactory->currentTenantAccount();
        $secret = (string) ($account?->webhook_secret ?? '');

        if ($secret === '') {
            return response()->json(['status' => 'not_configured'], 503);
        }

        if (! $this->verifier->verify($request, $secret)) {
            Log::warning('Wassimo webhook signature verification failed', ['event_id' => $request->header('x-wassimo-event-id')]);

            return response()->json(['status' => 'invalid_signature'], 401);
        }

        $event = $this->verifier->payload($request);
        if (! $event) {
            return response()->json(['status' => 'invalid_payload'], 400);
        }

        $eventId = (string) $request->header('x-wassimo-event-id', $event['event_id'] ?? '');

        $record = $eventId !== '' ? WassimoWebhookEvent::query()->where('event_id', $eventId)->first() : null;

        if ($record && $record->processed_at) {
            return response()->json(['status' => 'duplicate']);
        }

        $record ??= $eventId !== '' ? WassimoWebhookEvent::query()->create([
            'event_id' => $eventId,
            'event_type' => $event['event_type'] ?? null,
            'reference' => $event['data']['reference'] ?? null,
            'wassimo_payment_id' => $event['data']['payment_id'] ?? null,
            'payload' => $event,
        ]) : null;

        if (($event['event_type'] ?? null) === 'webhook.test') {
            $account?->update(['webhook_tested_at' => now()]);
            $record?->update(['processed_at' => now()]);

            return response()->json(['status' => 'ok']);
        }

        try {
            $applied = $this->orderPaymentService->handleWebhook($event);
        } catch (\Throwable $e) {
            Log::error('Failed applying Wassimo webhook', ['event_id' => $eventId, 'error' => $e->getMessage()]);

            return response()->json(['status' => 'processing_failed'], 500);
        }

        if (! $applied) {
            return response()->json(['status' => 'processing_failed'], 500);
        }

        $record?->update(['processed_at' => now()]);

        return response()->json(['status' => 'ok']);
    }
}
