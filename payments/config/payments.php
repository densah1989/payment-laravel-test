<?php

return [
    'providers' => ['paygate_a', 'paygate_b'],

    'providers_config' => [
        'paygate_a' => [
            'base_url' => env('PAYGATE_A_BASE_URL', 'https://paygate-a.test'),
        ],
        'paygate_b' => [
            'base_url' => env('PAYGATE_B_BASE_URL', 'https://paygate-b.test'),
        ],
    ],
];
