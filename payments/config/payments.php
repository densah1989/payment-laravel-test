<?php

declare(strict_types = 1);

use App\Enums\Provider;

return [
    'providers_config' => [
        Provider::A->value => [
            'base_url' => env('PAYGATE_A_BASE_URL', 'https://paygate-a.test'),
        ],
        Provider::B->value => [
            'base_url' => env('PAYGATE_B_BASE_URL', 'https://paygate-b.test'),
        ],
    ],
];
