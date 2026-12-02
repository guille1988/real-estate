<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum ChangeTypeEnum: string
{
    use TravelsToFrontend;

    case Increase = 'increase';
    case Decrease = 'decrease';
    case Unchanged = 'unchanged';
}
