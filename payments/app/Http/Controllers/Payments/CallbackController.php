<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;

class CallbackController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}
}
