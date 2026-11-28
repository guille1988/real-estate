<?php

declare(strict_types=1);

use Illuminate\Support\Collection;

/** @var Collection<int, string> $names */
$names = collect(['Ana', 'Luis']);

foreach ($names as $name) {
    echo $name;
}

foreach (['Ana', 'Luis'] as $name) {
    echo $name;
}

$names->each(function (string $name): void {
    echo $name;
});
