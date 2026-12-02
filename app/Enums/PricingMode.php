<?php

declare(strict_types=1);

namespace App\Enums;

enum PricingMode: string
{
    case Retail = 'minorista';
    case Wholesale = 'mayorista';
}
