<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; //removed to save time and don't implementing authorization
    }

    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', 'in:' . implode(',', config('payments.providers'))],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
