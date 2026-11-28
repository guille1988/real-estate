<?php

declare(strict_types=1);

use function PHPStan\Testing\assertType;

$countItems = fn (int $items): int => $items;

assertType('Illuminate\Support\Str', str());
assertType('string', str()->random(10));
assertType('Illuminate\Support\Stringable', str('text'));
assertType('string', str('Text')->lower()->toString());
assertType('Illuminate\\Support\\Collection<int, string>', str('a1 b2')->matchAll('/([a-z])\\d/'));
assertType('4', strlen('text'));
assertType('int', $countItems(3));
