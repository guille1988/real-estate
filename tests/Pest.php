<?php

declare(strict_types=1);

use App\Enums\CacheTagEnum;
use Illuminate\Cache\TaggedCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithCachedConfig;
use Illuminate\Foundation\Testing\WithCachedRoutes;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class, WithCachedConfig::class, WithCachedRoutes::class)
    ->in('Feature', 'Unit', 'Architecture')
    ->beforeEach(function (): void {
        Http::preventStrayRequests();
        $this->withoutVite();
    });

// The part of the cache that holds what depends on the properties, which the panel empties when one changes.
function propertiesCache(): TaggedCache
{
    return cache()->tags(CacheTagEnum::Properties->value);
}

// The wildcards of LIKE, which a search has to take as the characters themselves.
dataset('likeWildcards', [
    'a percent sign' => ['%'],
    'an underscore' => ['_'],
]);
