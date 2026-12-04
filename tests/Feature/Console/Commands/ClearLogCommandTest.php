<?php

declare(strict_types=1);

use App\Enums\LogEnum;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\artisan;

it("fails to clear a log whose file doesn't exist", function (LogEnum $log): void {
    $logFileName = "$log->value.log";

    File::shouldReceive('exists')
        ->once()
        ->with(storage_path("logs/$logFileName"))
        ->andReturn(false);

    File::shouldReceive('put')
        ->never();

    artisan('clear:log', ['log' => $log->value])
        ->expectsOutputToContain("The '$logFileName' file doesn't exist.")
        ->assertFailed();
})->with(LogEnum::cases());

it('fails to clear a log when its file cannot be written', function (LogEnum $log): void {
    $logFileName = "$log->value.log";

    File::shouldReceive('exists')
        ->once()
        ->with($logFilePath = storage_path("logs/$logFileName"))
        ->andReturn(true);

    File::shouldReceive('put')
        ->once()
        ->with($logFilePath, '')
        ->andReturn(false);

    artisan('clear:log', ['log' => $log->value])
        ->expectsOutputToContain("Something went wrong and the '$logFileName' file was not cleared.")
        ->assertFailed();
})->with(LogEnum::cases());

it('refuses a log that is not permitted and touches no file', function (string $log): void {
    File::shouldReceive('exists')
        ->never();

    File::shouldReceive('put')
        ->never();

    artisan('clear:log', ['log' => $log])
        ->expectsOutputToContain("The '$log' log is not permitted.")
        ->assertFailed();
})->with(['invalid_log', '../../storage/logs/laravel']);

it('empties the file of a permitted log', function (LogEnum $log): void {
    $logFileName = "$log->value.log";

    File::shouldReceive('exists')
        ->once()
        ->with($logFilePath = storage_path("logs/$logFileName"))
        ->andReturn(true);

    File::shouldReceive('put')
        ->once()
        ->with($logFilePath, '')
        ->andReturn(0);

    artisan('clear:log', ['log' => $log->value])
        ->expectsOutputToContain($logFileName)
        ->assertSuccessful();
})->with(LogEnum::cases());
