<?php

declare(strict_types=1);

namespace App\Console\Commands;

use BadMethodCallException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

final class ClearLogCommand extends Command
{
    protected $signature = 'clear:log {log}';

    protected $description = 'Clear a project specific log file.';

    /**
     * @var string[]
     */
    public array $permittedLogs = ['laravel', 'browser'] {
        get => $this->permittedLogs;
        set => throw new BadMethodCallException(
            'The permitted logs cannot be changed from outside.',
            Response::HTTP_INTERNAL_SERVER_ERROR,
        );
    }

    /*
     * Executes the clear:log command.
     */
    public function handle(): int
    {
        $log = $this->argument('log');
        $logFileName = "$log.log";
        $logFilePath = storage_path("logs/$logFileName");

        /*
         * The conditions are checked in order and the first one that is met
         * wins: the file is emptied by the last one, only when the log is
         * permitted and exists.
         */
        $error = match (true) {
            ! in_array($log, $this->permittedLogs, true) => "The '$log' log is not permitted.",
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
