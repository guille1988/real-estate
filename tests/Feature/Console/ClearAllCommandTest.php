<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

/*
 * The command runs against a storage folder made for the test, so the
 * logs of the development environment are never the ones it empties.
 */
it('empties the logs and reports that everything was cleared.', function (): void {
    $storagePath = storage_path('framework/testing/clear-all');
    $originalStoragePath = storage_path();

    File::ensureDirectoryExists("$storagePath/logs");
    File::put("$storagePath/logs/laravel.log", 'an error of the application');
    File::put("$storagePath/logs/browser.log", 'an error of the browser');

    app()->useStoragePath($storagePath);

    try {
        $this->artisan('clear:all')
            ->expectsOutputToContain('Clear all command has been executed successfully.')
            ->assertSuccessful();

        expect(File::get("$storagePath/logs/laravel.log"))->toBeEmpty()
            ->and(File::get("$storagePath/logs/browser.log"))->toBeEmpty();
    } finally {
        app()->useStoragePath($originalStoragePath);
        File::deleteDirectory($storagePath);
    }
});
