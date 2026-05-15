<?php

declare(strict_types = 1);

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePaymentRequest;
use App\PaymentProviders\DTOs\CreatePaymentDTO;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {
    }

    public function makePayment(CreatePaymentRequest $request): JsonResponse
    {
        $payment = $this->paymentService->create(
            CreatePaymentDTO::fromRequest($request)
        );

        return response()->json([
            'id' => $payment->id,
            'provider' => $payment->provider,
            'external_id' => $payment->external_id,
            'status' => $payment->status,
            'payment_url' => $payment->payment_url,
        ], 201);
    }
}
