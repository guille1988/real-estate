<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;

enum AppearanceEnum: string
{
    use TravelsToFrontend;

    case Dark = 'dark';
    case Light = 'light';
    case System = 'system';

    public function isDark(): bool
    {
        return $this === self::Dark;
    }

    public function isSystem(): bool
    {
        return $this === self::System;
    }
}
