<?php

namespace App\Http\Controllers\Payments;

use App\Helpers\ProviderHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CallbackRequest;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;

class CallbackController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {
    }

    public function handlePaymentCallback(CallbackRequest $request, string $provider): JsonResponse
    {
        $payment = $this->paymentService->handleCallback(
            provider: ProviderHelper::normalize($provider),
            rawData: $request->validated(),
        );

        return response()->json([
            'id' => $payment->id,
            'status' => $payment->status,
        ]);
    }

}
