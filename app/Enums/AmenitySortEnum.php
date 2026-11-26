<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

/**
 * The columns the list can be sorted by.
 */
enum AmenitySortEnum: string
{
    use TravelsToFrontend;

    case Description = 'description';
    case CreatedAt = 'created_at';
    case UpdatedAt = 'updated_at';
}
