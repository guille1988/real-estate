<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum PropertyTypeEnum: string
{
    use TravelsToFrontend;

    case Apartment = 'apartment';
    case House = 'house';
    case Loft = 'loft';
    case Villa = 'villa';
}
