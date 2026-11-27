<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum ContactMessageSourceEnum: string
{
    use TravelsToFrontend;

    case Search = 'search';
    case Social = 'social';
    case Referral = 'referral';
    case Other = 'other';
}
