<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum InquirySortEnum: string
{
    use TravelsToFrontend;

    case FirstName = 'first_name';
    case LastName = 'last_name';
    case Email = 'email';
}
