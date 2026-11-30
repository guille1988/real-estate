<?php

declare(strict_types=1);

use App\Console\Commands\ClearLogCommand;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

it("fails to clear a log whose file doesn't exist", function (string $log): void {
    $logFileName = "$log.log";

    File::shouldReceive('exists')
        ->once()
        ->with(storage_path("logs/$logFileName"))
        ->andReturn(false);

    File::shouldReceive('put')
        ->never();

    artisan('clear:log', ['log' => $log])
        ->expectsOutputToContain("The '$logFileName' file doesn't exist.")
        ->assertFailed();
})->with(ClearLogCommand::PERMITTED_LOGS);

it('fails to clear a log when its file cannot be written', function (string $log): void {
    $logFileName = "$log.log";

    File::shouldReceive('exists')
        ->once()
        ->with($logFilePath = storage_path("logs/$logFileName"))
        ->andReturn(true);

    File::shouldReceive('put')
        ->once()
        ->with($logFilePath, '')
        ->andReturn(false);

    artisan('clear:log', ['log' => $log])
        ->expectsOutputToContain("Something went wrong and the '$logFileName' file was not cleared.")
        ->assertFailed();
})->with(ClearLogCommand::PERMITTED_LOGS);

it('refuses a log that is not permitted and touches no file', function (string $log): void {
    File::shouldReceive('exists')
        ->never();

    File::shouldReceive('put')
        ->never();

    artisan('clear:log', ['log' => $log])
        ->expectsOutputToContain("The '$log' log is not permitted.")
        ->assertFailed();
})->with(['invalid_log', '../../storage/logs/laravel']);

it('empties the file of a permitted log', function (string $log): void {
    $logFileName = "$log.log";

    File::shouldReceive('exists')
        ->once()
        ->with($logFilePath = storage_path("logs/$logFileName"))
        ->andReturn(true);

    File::shouldReceive('put')
        ->once()
        ->with($logFilePath, '')
        ->andReturn(0);

    artisan('clear:log', ['log' => $log])
        ->expectsOutputToContain($logFileName)
        ->assertSuccessful();
})->with(ClearLogCommand::PERMITTED_LOGS);
