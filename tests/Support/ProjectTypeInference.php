<?php

declare(strict_types=1);

namespace Tests\Support;

use PHPStan\Testing\TypeInferenceTestCase;

/*
 * Lets a test run PHPStan's real type inference with Larastan and the project's own
 * extensions loaded, as the project's analysis does, instead of calling an extension with a
 * mocked scope.
 */
final class ProjectTypeInference extends TypeInferenceTestCase
{
    /**
     * @return list<string>
     */
    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__.'/../../vendor/larastan/larastan/extension.neon',
            __DIR__.'/../../app/Extensions/PHPStan/extension.neon',
        ];
    }
}
