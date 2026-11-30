<?php

declare(strict_types=1);

use App\Enums\CacheTagEnum;
use Illuminate\Cache\TaggedCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithCachedConfig;
use Illuminate\Foundation\Testing\WithCachedRoutes;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Vite;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class, WithCachedConfig::class, WithCachedRoutes::class)
    ->in('Feature', 'Unit', 'Architecture', 'Browser')
    ->beforeEach(function (): void {
        Http::preventStrayRequests();

        // Tests run against the build, as CI does, even while `npm run dev` leaves public/hot behind.
        Vite::useHotFile(storage_path('framework/testing/hot'));
    });

// The stress tests send real requests to the application that is running, so they keep off its database.
pest()->extend(TestCase::class)
    ->in('Stress');

pest()->tia()
    ->defaultBranch('main')
    ->directory('.pest/tia');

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
