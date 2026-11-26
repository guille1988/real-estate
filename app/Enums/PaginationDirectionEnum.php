<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum PaginationDirectionEnum: string
{
    use TravelsToFrontend;

    case Asc = 'asc';
    case Desc = 'desc';
}
