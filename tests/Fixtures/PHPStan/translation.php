<?php

declare(strict_types=1);

use function PHPStan\Testing\assertType;

$authMessageOf = function (string $key): void {
    assertType('non-empty-string', __("auth.$key"));
};

$textOf = function (string $key): void {
    assertType('(array|string)', __($key));
};

$validationOf = function (string $rule): void {
    assertType('(array|string)', __("validation.$rule"));
};

assertType('non-empty-string', __('about.head'));
assertType('non-empty-string', trans('auth.failed'));
assertType('array', __('auth'));
assertType('array', __('validation.between'));
assertType('(array|string)', __('a.key.that.does.not.exist'));
assertType('Illuminate\\Contracts\\Translation\\Translator', trans());
