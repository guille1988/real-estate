<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum SortDirectionEnum: string
{
    use TravelsToFrontend;

    case Asc = 'asc';
    case Desc = 'desc';
}
