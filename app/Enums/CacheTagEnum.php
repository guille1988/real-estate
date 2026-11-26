<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * What a cached item depends on, so the panel empties only what its change makes stale.
 */
enum CacheTagEnum: string
{
    case Properties = 'properties';
}
