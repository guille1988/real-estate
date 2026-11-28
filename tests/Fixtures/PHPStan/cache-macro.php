<?php

declare(strict_types=1);

use App\Enums\CacheTagEnum;
use Illuminate\Cache\Repository;

use function PHPStan\Testing\assertType;

/** @var Repository $repository */
$repository = cache()->driver();

assertType('int<1, max>', cache()->rememberWithTtl('count', fn (): int => time()));
assertType('non-empty-list<string>', cache()->rememberUnlessEmpty('names', fn (): array => explode(',', php_uname()), CacheTagEnum::Properties));
assertType('string', $repository->rememberWithTtl('name', fn (): string => php_uname()));
assertType('bool', $repository->rememberUnlessEmpty('flag', fn (): bool => is_file(__FILE__)));
assertType('mixed', cache()->rememberWithTtl('count'));
assertType('mixed', cache()->rememberWithTtl('count', 'not-a-callback'));
assertType('mixed', cache()->get('count'));
