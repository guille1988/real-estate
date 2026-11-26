<?php

declare(strict_types=1);

namespace App\Enums\Traits;

use BackedEnum;

/**
 * The backend keeps the value in snake_case; the frontend writes and reads it in camelCase.
 *
 * @phpstan-require-implements BackedEnum
 */
trait TravelsToFrontend
{
    private static function toBackend(string $value): string
    {
        return str($value)
            ->snake()
            ->toString();
    }

    public static function fromFrontend(string $value): self
    {
        return self::from(self::toBackend($value));
    }

    /**
     * @return list<string>
     */
    public static function frontendValues(): array
    {
        return array_map(fn (self $case): string => $case->toFrontend(), self::cases());
    }

    public function toFrontend(): string
    {
        return str($this->value)
            ->camel()
            ->toString();
    }
}
