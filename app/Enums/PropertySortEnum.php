<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

/**
 * The columns the list can be sorted by.
 */
enum PropertySortEnum: string
{
    use TravelsToFrontend;

    case Title = 'title';
    case Bathrooms = 'bathrooms';
    case Bedrooms = 'bedrooms';
    case Type = 'type';
    case Price = 'price';
}
