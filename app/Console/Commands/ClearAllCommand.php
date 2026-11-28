<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;

final class ClearAllCommand extends Command
{
    protected $signature = 'clear:all';

    protected $description = 'Clear the cache and the log file by executing the optimize:clear and the clear:log commands.';

    public function handle(): void
    {
        $this->call('optimize:clear');
        $this->clearLogs();

        $this->newLine();
        $this->components->info('Clear all command has been executed successfully.');
    }

    private function clearLogs(): void
    {
        foreach (ClearLogCommand::PERMITTED_LOGS as $log) {
            $this->call('clear:log', ['log' => $log]);
        }
    }
}
