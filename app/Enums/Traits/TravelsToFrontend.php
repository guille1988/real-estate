<?php

declare(strict_types=1);

namespace App\Enums\Traits;

use BackedEnum;
use Illuminate\Support\Collection;

/**
 * The backend keeps the value in snake_case; the frontend writes and reads it in camelCase.
 *
 * @phpstan-require-implements BackedEnum
 */
trait TravelsToFrontend
{
    public static function fromFrontend(string $value): self
    {
        return self::from(self::toBackend($value));
    }

    // For what the browser keeps by itself, such as a cookie, which may hold anything.
    public static function tryFromFrontend(string $value): ?self
    {
        return self::tryFrom(self::toBackend($value));
    }

    /**
     * @return list<string>
     */
    public static function frontendValues(): array
    {
        return array_map(fn (self $case): string => $case->toFrontend(), self::cases());
    }

    /**
     * The options a select of the frontend offers: every case with its label and its value.
     *
     * @return Collection<int, array{label: string, value: string}>
     */
    public static function toResponse(): Collection
    {
        return collect(self::cases())
            ->map(fn (self $case): array => [
                'label' => $case->title(),
                'value' => $case->toFrontend(),
            ]);
    }

    public function toFrontend(): string
    {
        return str($this->value)
            ->camel()
            ->toString();
    }

    // The value as a person reads it: 'new_york' is 'New York'.
    public function title(): string
    {
        return str($this->value)
            ->replace('_', ' ')
            ->title()
            ->toString();
    }

    private static function toBackend(string $value): string
    {
        return str($value)
            ->snake()
            ->toString();
    }
}
