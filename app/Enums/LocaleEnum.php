<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum LocaleEnum: string
{
    use TravelsToFrontend;

    case English = 'en';
    case French = 'fr';
    case Italian = 'it';
    case Spanish = 'es';
}
