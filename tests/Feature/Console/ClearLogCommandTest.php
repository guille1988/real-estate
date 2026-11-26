<?php

declare(strict_types=1);

use App\Console\Commands\ClearLogCommand;
use Illuminate\Support\Facades\File;

it("doesn't allow to set permitted logs from outside.", function (): void {
    app(ClearLogCommand::class)->permittedLogs = ['invalid'];
})->throws(BadMethodCallException::class);

it("fails to clear a log whose file doesn't exist.", function (string $log): void {
    $logFileName = "$log.log";

    File::shouldReceive('exists')
        ->once()
        ->with(storage_path("logs/$logFileName"))
        ->andReturn(false);

    File::shouldReceive('put')
        ->never();

    $this->artisan('clear:log', compact('log'))
        ->expectsOutputToContain("The '$logFileName' file doesn't exist.")
        ->assertFailed();
})->with(fn (): array => app(ClearLogCommand::class)->permittedLogs);

it('fails to clear a log when its file cannot be written.', function (string $log): void {
    $logFileName = "$log.log";

    File::shouldReceive('exists')
        ->once()
        ->with($logFilePath = storage_path("logs/$logFileName"))
        ->andReturn(true);

    File::shouldReceive('put')
        ->once()
        ->with($logFilePath, '')
        ->andReturn(false);

    $this->artisan('clear:log', compact('log'))
        ->expectsOutputToContain("Something went wrong and the '$logFileName' file was not cleared.")
        ->assertFailed();
})->with(fn (): array => app(ClearLogCommand::class)->permittedLogs);

it('refuses a log that is not permitted and touches no file.', function (string $log): void {
    File::shouldReceive('exists')
        ->never();

    File::shouldReceive('put')
        ->never();

    $this->artisan('clear:log', compact('log'))
        ->expectsOutputToContain("The '$log' log is not permitted.")
        ->assertFailed();
})->with(['invalid_log', '../../storage/logs/laravel']);

it('empties the file of a permitted log.', function (string $log): void {
    $logFileName = "$log.log";

    File::shouldReceive('exists')
        ->once()
        ->with($logFilePath = storage_path("logs/$logFileName"))
        ->andReturn(true);

    File::shouldReceive('put')
        ->once()
        ->with($logFilePath, '')
        ->andReturn(0);

    $this->artisan('clear:log', compact('log'))
        ->expectsOutputToContain($logFileName)
        ->assertSuccessful();
})->with(fn (): array => app(ClearLogCommand::class)->permittedLogs);
