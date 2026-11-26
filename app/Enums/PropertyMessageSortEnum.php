<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

/**
 * The columns the list can be sorted by.
 */
enum PropertyMessageSortEnum: string
{
    use TravelsToFrontend;

    case FirstName = 'first_name';
    case LastName = 'last_name';
    case Email = 'email';
    case Bathrooms = 'bathrooms';
    case Bedrooms = 'bedrooms';
    case PropertyType = 'property_type';
    case Budget = 'budget';
}
