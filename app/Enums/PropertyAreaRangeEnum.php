<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;
use Illuminate\Support\Stringable;

enum PropertyAreaRangeEnum: string
{
    use TravelsToFrontend;

    case Between500And1000 = '500-1000';
    case Between1000And1500 = '1000-1500';
    case Between1500And2000 = '1500-2000';
    case Between2000And3000 = '2000-3000';
    case MoreThan3000 = '3000-plus';

    private static function toBackend(string $value): string
    {
        return $value;
    }

    /**
     * @return Collection<int, array{label: string, value: string}>
     *
     * Returns the label and value response version of all area ranges.
     */
    public static function toResponse(): Collection
    {
        return collect(self::cases())
            ->map(fn (self $case): array => [
                'label' => $case->getLabel(),
                'value' => $case->toFrontend(),
            ]);
    }

    /*
     * A range is written the same on both sides: turning it
     * to camelCase would break it, so it travels as it is.
     */
    public function toFrontend(): string
    {
        return $this->value;
    }

    /*
     * Returns the label version of the area range value.
     */
    public function getLabel(): string
    {
        $label = str($this->value)
            ->explode('-')
            ->map(function (string $number): string {
                if (is_numeric($number)) {
                    /**
                     * @var string $number
                     */
                    $number = Number::format(
                        number: (int) $number,
                        precision: 0,
                    );
                }

                return $number;
            })->implode(' - ');

        return str($label)
            ->whenContains(
                'plus',
                fn (Stringable $value): Stringable => $value->replace(' - plus', '+')
            )
            ->append(' sq ft')
            ->toString();
    }

    /**
     * Get the range of areas for the given area range.
     *
     * @return array<int, int<min, -1>|int<1, max>>
     */
    public function toArray(): array
    {
        /**
         * @var array<int, int<min, -1>|int<1, max>>
         */
        return str($this->value)
            ->explode('-')
            ->reject(fn (string $value): bool => $value === 'plus')
            ->map(fn (string $value): int => (int) $value)
            ->toArray();
    }

    /**
     * Get the range of areas for the given area range.
     *
     * @return Collection<int, int<min, -1>|int<1, max>>
     */
    public function collect(): Collection
    {
        return collect($this->toArray());
    }
}
