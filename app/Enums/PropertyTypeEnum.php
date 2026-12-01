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

    public function title(): string
    {
        return match ($this) {
            self::Apartment => __('enums.property_types.apartment'),
            self::House => __('enums.property_types.house'),
            self::Loft => __('enums.property_types.loft'),
            self::Villa => __('enums.property_types.villa'),
        };
    }
}
