<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

/**
 * The columns the list can be sorted by.
 */
enum SubscriberSortEnum: string
{
    use TravelsToFrontend;

    case Email = 'email';
}
