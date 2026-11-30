<?php

declare(strict_types=1);

use App\Console\Commands\ClearLogCommand;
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

    collect(ClearLogCommand::PERMITTED_LOGS)
        ->each(function (string $log) use ($storagePath): bool|int {
            return File::put("$storagePath/logs/$log.log", "an error written to the $log log");
        });

    app()->useStoragePath($storagePath);

    try {
        artisan('clear:all')
            ->expectsOutputToContain('Clear all command has been executed successfully.')
            ->assertSuccessful();

        collect(ClearLogCommand::PERMITTED_LOGS)
            ->each(fn (string $log): Expectation => expect(File::get("$storagePath/logs/$log.log"))->toBeEmpty());
    } finally {
        app()->useStoragePath($originalStoragePath);
        File::deleteDirectory($storagePath);
    }
});
