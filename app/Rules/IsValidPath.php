<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class IsValidPath implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        /**
         * @var string $value
         */
        if ($this->isNotValidPath($value)) {
            $fail("The $attribute must be a path inside the project's directory.");
        }
    }

    private function isNotValidPath(string $path): bool
    {
        return ! $this->isValidPath($path);
    }

    private function isValidPath(string $path): bool
    {
        return str($path)->contains(base_path());
    }
}
