<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;

it('takes the expired items off the tags of the cache every hour.', function (): void {
    // The schedule is filled when the console starts, so a command is run first.
    $this->artisan('schedule:list')
        ->run();

    $pruning = collect(app(Schedule::class)->events())
        ->firstOrFail(fn (Event $event): bool => str_contains((string) $event->command, 'cache:prune-stale-tags'));

    expect($pruning->expression)->toBe('0 * * * *');
});
