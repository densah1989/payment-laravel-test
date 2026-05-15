<?php

declare(strict_types = 1);

namespace App\Enums;

enum Provider: string
{
    case A = 'paygate_a';
    case B = 'paygate_b';
}
