<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum CookieEnum: string
{
    use TravelsToFrontend;

    case Appearance = 'preferred_appearance';
    case Locale = 'preferred_locale';
}
