<?php

declare(strict_types = 1);

namespace App\Http\Requests;

use App\Enums\Provider;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CreatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', new Enum(Provider::class)],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }
}
