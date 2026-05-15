<?php

declare(strict_types = 1);

namespace App\Providers;

use App\Enums\Provider;
use App\PaymentProviders\Mappers\PayGateAMapper;
use App\PaymentProviders\Mappers\PayGateBMapper;
use App\PaymentProviders\Providers\PayGateA;
use App\PaymentProviders\Providers\PayGateB;
use App\Services\PaymentProviderResolver;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentProviderResolver::class, function () {
            $config = config('payments.providers_config');

            return new PaymentProviderResolver([
                Provider::A->value => new PayGateA(
                    new PayGateAMapper(),
                    new Client(['base_uri' => $config[Provider::A->value]['base_url']]),
                ),
                Provider::B->value => new PayGateB(
                    new PayGateBMapper(),
                    new Client(['base_uri' => $config[Provider::B->value]['base_url']]),
                ),
            ]);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
