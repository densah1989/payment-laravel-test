<?php

use App\Http\Controllers\Payments\CallbackController;
use App\Http\Controllers\Payments\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// routes for test task
Route::post('/payments', [PaymentController::class, 'makePayment']);
Route::post('/callbacks/{provider}', [CallbackController::class, 'handlePaymentCallback']);
