<?php

namespace App\Providers;

use App\PaymentProviders\Mappers\PayGateAMapper;
use App\PaymentProviders\Mappers\PayGateBMapper;
use App\PaymentProviders\PayGateA;
use App\PaymentProviders\PayGateB;
use App\Services\PaymentProviderResolver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentProviderResolver::class, function () {
            return new PaymentProviderResolver([
                'paygate_a' => new PayGateA(new PayGateAMapper()),
                'paygate_b' => new PayGateB(new PayGateBMapper()),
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
