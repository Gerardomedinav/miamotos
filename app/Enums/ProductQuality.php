<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductQuality: string
{
    case Original = 'original';
    case Alternative = 'alternativo';
}
