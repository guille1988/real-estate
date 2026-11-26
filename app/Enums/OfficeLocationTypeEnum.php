<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum OfficeLocationTypeEnum: string
{
    use TravelsToFrontend;

    case International = 'international';
    case Regional = 'regional';
}
