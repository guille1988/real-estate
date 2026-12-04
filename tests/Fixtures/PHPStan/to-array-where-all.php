<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/** @var Collection<int, User> $users */
$users = new Collection;

collect(['a', 'b'])->toArray();
collect([1, 2])->toArray();
$users->map->email->toArray();
collect([['a'], ['b']])->toArray();
$users->toArray();
collect(['a', 'b'])->all();
