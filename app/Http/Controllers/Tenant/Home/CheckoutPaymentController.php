<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant\Home;

use App\Domain\Shared\Payments\Exceptions\PaymentNotConfiguredException;
use App\Domain\Shared\Payments\Exceptions\WassimoPaymentException;
use App\Domain\Tenant\Checkout\Payment\Services\Interfaces\IOrderPaymentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\Home\InitiatePaymentRequest;
use Illuminate\Http\JsonResponse;

class CheckoutPaymentController extends Controller
{
    public function __construct(
        protected IOrderPaymentService $orderPaymentService
    ) {}

    public function store(InitiatePaymentRequest $request): JsonResponse
    {
        try {
            $data = $this->orderPaymentService->initiatePayment($request->validated());

            if (! $data['redirect_url']) {
                return response()->json([
                    'success' => false,
                    'code' => 'payment_processing',
                    'message' => 'Payment is being processed; please wait for confirmation.',
                    'payment_id' => $data['payment_id'],
                ], 202);
            }

            return response()->json([
                'success' => true,
                'redirect_url' => $data['redirect_url'],
                'payment_id' => $data['payment_id'],
            ]);
        } catch (PaymentNotConfiguredException $e) {
            return response()->json(['success' => false, 'code' => 'payment_not_configured', 'message' => $e->getMessage()], 503);
        } catch (WassimoPaymentException $e) {
            return response()->json(['success' => false, 'code' => $e->errorCode ?? 'payment_error', 'message' => $e->getMessage()], 502);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            report($e);

            return response()->json(['success' => false, 'message' => 'Could not initiate payment. Please try again.'], 422);
        }
    }
}
