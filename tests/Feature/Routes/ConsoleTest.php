<?php

declare(strict_types=1);

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;

use function Pest\Laravel\artisan;

it('runs each scheduled command as often as it has to', function (string $command, string $expression): void {
    // The schedule is filled when the console starts, so a command is run first.
    artisan('schedule:list')
        ->run();

    $event = collect(app(Schedule::class)->events())
        ->firstOrFail(fn (Event $event): bool => str($event->command)->contains($command));

    expect($event->expression)->toBe($expression);
})->with([
    'the expired items taken off the tags of the cache, every hour' => ['cache:prune-stale-tags', '0 * * * *'],
    'the snapshots of the metrics of Horizon, every five minutes' => ['horizon:snapshot', '*/5 * * * *'],
]);
