<?php

namespace App\Helpers;

class ProviderHelper
{
    public static function normalize(string $provider): string
    {
        return str_replace('-', '_', $provider);
    }
}
