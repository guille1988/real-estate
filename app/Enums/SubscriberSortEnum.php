<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum SubscriberSortEnum: string
{
    use TravelsToFrontend;

    case Email = 'email';
}
