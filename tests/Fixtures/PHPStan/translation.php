<?php

declare(strict_types=1);

use function PHPStan\Testing\assertType;

$headOf = function (string $page): void {
    assertType('non-empty-string', __("heads.$page"));
};

$textOf = function (string $key): void {
    assertType('(array|string)', __($key));
};

$validationOf = function (string $rule): void {
    assertType('(array|string)', __("validation.$rule"));
};

assertType('non-empty-string', __('heads.about'));
assertType('non-empty-string', trans('auth.failed'));
assertType('array', __('heads'));
assertType('array', __('validation.between'));
assertType('(array|string)', __('a.key.that.does.not.exist'));
assertType('Illuminate\\Contracts\\Translation\\Translator', trans());
