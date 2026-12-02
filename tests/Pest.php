<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Enums\CacheTagEnum;
use App\Enums\LocaleEnum;
use Illuminate\Cache\TaggedCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithCachedConfig;
use Illuminate\Foundation\Testing\WithCachedRoutes;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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

/*
 * Inertia sends the page as JSON, where the browser plugin cannot find the host of the application to point it
 * at its own server, so the disks of the photos give the browser their path alone: it asks the server of the
 * test for each photo, which reads it through public/storage.
 */
pest()->in('Browser')
    ->beforeEach(function (): void {
        // A test that opens its pages dark leaves the browser dark for the next one otherwise.
        pest()
            ->browser()
            ->inLightMode();

        config()->collection('filesystems.disks')
            ->filter(fn (mixed $disk): bool => data_get($disk, 'driver') === 'local')
            ->each(function (mixed $disk, string $name): void {
                $url = data_get($disk, 'url');

                if (! is_string($url)) {
                    return;
                }

                $path = str($url)
                    ->replaceMatches('#^https?://[^/]+#', '')
                    ->toString();

                config()->set("filesystems.disks.$name.url", $path);

                // A disk the application already used keeps the address it was built with.
                Storage::forgetDisk($name);
            });
    });

/*
 * The smoke test opens every page drawn first by the server of SSR, which `make test-browser` starts, so a page
 * the server cannot draw fails it instead of reaching production, where the browser would draw it in silence.
 * Laravel asks that server for each page over HTTP, so its address is the one request let through.
 */
pest()->in('Browser/SmokeTest.php')
    ->beforeEach(function (): void {
        config()->set('inertia.ssr.enabled', true);
        config()->set('inertia.ssr.throw_on_error', true);
        Http::allowStrayRequests([config()->string('inertia.ssr.url').'/*']);
    });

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

// The appearance the system of the browser asks for, which a visitor who picked none sees.
dataset('systemAppearances', fn (): array => [
    'light' => [AppearanceEnum::Light],
    'dark' => [AppearanceEnum::Dark],
]);

// Every language of the site, for the browser tests that open each page in each of them.
dataset('languages', fn (): array => collect(LocaleEnum::cases())
    ->mapWithKeys(fn (LocaleEnum $locale): array => [$locale->name => [$locale]])
    ->all());
