<?php

declare(strict_types=1);

use App\Enums\LogEnum;
use Illuminate\Support\Facades\File;
use Pest\Expectation;

use function Pest\Laravel\artisan;

/*
 * The command runs against a storage folder made for the test, so the logs of the
 * development environment are never the ones it empties.
 */
it('empties the logs and reports that everything was cleared', function (): void {
    $storagePath = storage_path('framework/testing/clear-all');
    $originalStoragePath = storage_path();

    File::ensureDirectoryExists("$storagePath/logs");

    collect(LogEnum::cases())
        ->each(function (LogEnum $log) use ($storagePath): bool|int {
            return File::put("$storagePath/logs/$log->value.log", "an error written to the $log->value log");
        });

    app()->useStoragePath($storagePath);

    try {
        artisan('clear:all')
            ->expectsOutputToContain('Clear all command has been executed successfully.')
            ->assertSuccessful();

        collect(LogEnum::cases())
            ->each(function (LogEnum $log) use ($storagePath): Expectation {
                return expect(File::get("$storagePath/logs/$log->value.log"))->toBeEmpty();
            });
    } finally {
        app()->useStoragePath($originalStoragePath);
        File::deleteDirectory($storagePath);
    }
});
