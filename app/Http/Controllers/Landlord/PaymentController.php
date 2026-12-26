<?php

namespace App\Http\Controllers\Landlord;

use App\Domain\Landlord\Dashboard\Web\Payment\DTO\PaymentDTO;
use App\Domain\Landlord\Dashboard\Web\RegistrationRequest\Repositories\Interfaces\IRegistrationRequestRepository;
use App\Domain\Landlord\Dashboard\Web\Payment\Services\Interfaces\IPaymentService;
use App\Domain\Landlord\Dashboard\Web\Plan\Services\Interfaces\IPlanService;
use App\Domain\Landlord\Enums\PaymentStatusEnum;
use App\Domain\Shared\Payments\WassimoClientFactory;
use App\Domain\Shared\Payments\WassimoWebhookVerifier;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Payment;
use App\Models\RegistrationRequest;
use App\Models\WassimoWebhookEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        protected IPlanService $planService,
        protected IPaymentService $paymentService,
        protected IRegistrationRequestRepository $registrationRequestRepository,
        protected WassimoClientFactory $clientFactory,
        protected WassimoWebhookVerifier $verifier,
    ) {}

    public function plans(Request $request)
    {
        $plans = $this->planService->listAllPlans();
        $registrationId = $request->session()->get('pending_registration_id');

        if (! $registrationId) {
            return redirect()->route('register')
                ->with('error', 'Please complete your registration first.');
        }

        $selectedPlanId = $request->session()->get('selected_plan_id');

        return view('payment.plans', compact('plans', 'selectedPlanId'));
    }

    public function confirm(Request $request, Plan $plan)
    {
        if (! $request->session()->get('pending_registration_id')) {
            return redirect()->route('register')
                ->with('error', 'Please complete your registration first.');
        }

        $request->session()->put('confirmed_plan_id', $plan->id);

        return view('payment.confirm', compact('plan'));
    }

    public function pay(Request $request, Plan $plan)
    {
        $registrationId = $request->session()->get('pending_registration_id');

        if (! $registrationId) {
            return redirect()->route('register')
                ->with('error', 'Please complete your registration first.');
        }

        if ((int) $request->session()->pull('confirmed_plan_id') !== (int) $plan->id) {
            return redirect()->route('payment.confirm', $plan);
        }

        $registrationRequest = $this->registrationRequestRepository->findOrFail($registrationId);

        try {
            $result = $this->paymentService->initiatePayment(
                (array) PaymentDTO::fromRequest([
                    'registration_id' => $registrationId,
                    'tenant_name' => $registrationRequest->name,
                    'tenant_email' => $registrationRequest->email,
                    'plan_id' => $plan->id,
                    'amount' => $plan->price,
                    'currency' => $plan->currency ?? config('wassimo-payment.default_currency', 'AED'),
                    'return_url' => route('payment.success'),
                ])
            );

            $request->session()->put('current_payment_id', $result['payment_id']);

            if (! $result['redirect_url']) {
                return redirect()->route('payment.plans')
                    ->with('error', 'The payment provider did not return a checkout link, so checkout could not open. Check your Fawaterak account before trying again.');
            }

            return redirect()->away($result['redirect_url']);
        } catch (\Exception $e) {
            report($e);

            return redirect()->route('payment.plans')
                ->with('error', 'Could not initiate payment. Please try again.');
        }
    }

    public function webhook(Request $request)
    {
        $secret = $this->clientFactory->platformWebhookSecret();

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
            $record?->update(['processed_at' => now()]);

            return response()->json(['status' => 'ok']);
        }

        try {
            $applied = $this->paymentService->handleWebhook($event);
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

    public function success(Request $request)
    {
        $payment = $this->currentPayment($request);

        if (! $payment) {
            return view('payment.processing');
        }

        if ($payment->status === PaymentStatusEnum::PAID) {
            $request->session()->forget('current_payment_id');

            return view('payment.success');
        }

        if ($payment->status === PaymentStatusEnum::FAILED) {
            $request->session()->forget('current_payment_id');

            return view('payment.failure');
        }

        return view('payment.processing');
    }

    public function status(Request $request): JsonResponse
    {
        $payment = $this->currentPayment($request);

        if ($payment?->status === PaymentStatusEnum::PENDING) {
            try {
                $this->paymentService->syncStatus($payment);
                $payment->refresh();
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'status' => match ($payment?->status) {
                PaymentStatusEnum::PAID => 'success',
                PaymentStatusEnum::FAILED => 'failed',
                default => 'pending',
            },
        ]);
    }

    public function failure(Request $request)
    {
        return view('payment.failure');
    }

    private function currentPayment(Request $request): ?Payment
    {
        $payment = Payment::find($request->session()->get('current_payment_id'));
        $registrationId = $request->session()->get('pending_registration_id');

        return $payment ?? ($registrationId
            ? Payment::query()
                ->where('payable_type', RegistrationRequest::class)
                ->where('payable_id', $registrationId)
                ->latest('id')
                ->first()
            : null);
    }
}
