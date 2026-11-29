<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('clear:all')]
#[Description('Clear the cache and the log file by executing the optimize:clear and the clear:log commands.')]
final class ClearAllCommand extends Command
{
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
