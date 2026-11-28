<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

use function PHPStan\Testing\assertType;

/** @var Collection<int, User> $users */
$users = new Collection;

assertType('array<int, string>', collect(['a', 'b'])->toArray());
assertType('array<int, int>', collect([1, 2])->toArray());
assertType('array<string>', $users->map->email->toArray());
assertType('array<int, mixed>', $users->toArray());
assertType('array<int, mixed>', collect([new stdClass])->toArray());
