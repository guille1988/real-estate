<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

#[Signature('clear:log {log}')]
#[Description('Clear a project specific log file.')]
final class ClearLogCommand extends Command
{
    public const array PERMITTED_LOGS = ['laravel', 'browser'];

    public function handle(): int
    {
        $log = $this->argument('log');
        $logFileName = "$log.log";
        $logFilePath = storage_path("logs/$logFileName");

        /*
         * The conditions are checked in order and the first one that is met wins: the file is
         * emptied by the last one, only when the log is permitted and exists.
         */
        $error = match (true) {
            ! in_array($log, self::PERMITTED_LOGS, true) => "The '$log' log is not permitted.",
            ! File::exists($logFilePath) => "The '$logFileName' file doesn't exist.",
            File::put($logFilePath, '') === false => "Something went wrong and the '$logFileName' file was not cleared.",
            default => null,
        };

        if (isset($error)) {
            $this->components->error($error);

            return self::FAILURE;
        }

        $this->components->task($logFileName);

        return self::SUCCESS;
    }
}
