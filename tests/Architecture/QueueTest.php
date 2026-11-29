<?php

declare(strict_types=1);

it('sends nothing from a queue connection before the transaction commits.', function (): void {
    $withoutAfterCommit = collect(config()->array('queue.connections'))
        ->reject(fn (array $connection): bool => data_get($connection, 'after_commit') === true)
        ->keys();

    expect($withoutAfterCommit->all())->toBeEmpty($withoutAfterCommit->toJson());
});
