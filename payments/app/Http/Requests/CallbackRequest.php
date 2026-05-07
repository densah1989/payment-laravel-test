<?php

namespace App\Http\Requests;

use App\Enums\Provider;
use App\Helpers\ProviderHelper;
use Illuminate\Foundation\Http\FormRequest;

class CallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; //removed to save time and don't implementing authorization
    }

    public function rules(): array
    {
        return match ($this->normalizeProvider()) {
            Provider::A->value => [
                'payment_id' => ['required', 'string'],
                'merchant_order_id' => ['required', 'string'],
                'status' => ['required', 'string', 'in:new,paid,rejected'],
            ],
            Provider::B->value => [
                'id' => ['required', 'string'],
                'order' => ['required', 'string'],
                'state' => ['required', 'string', 'in:created,success,error'],
            ],
            default     => throw new \InvalidArgumentException("Unknown provider: {$this->route('provider')}"),
        };
    }

    private function normalizeProvider(): string
    {
        return ProviderHelper::normalize($this->route('provider'));
    }
}
