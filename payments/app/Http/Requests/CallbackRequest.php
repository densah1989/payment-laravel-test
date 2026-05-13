<?php

declare(strict_types = 1);

namespace App\Http\Requests;

use App\Services\PaymentProviderResolver;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Illuminate\Foundation\Http\FormRequest;

class CallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @throws CircularDependencyException
     * @throws BindingResolutionException
     */
    public function rules(): array
    {
        $provider = app(PaymentProviderResolver::class)
            ->resolve($this->route('provider'));

        return $provider->getCallbackRules();
    }
}
