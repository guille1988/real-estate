<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Collection;

enum PropertyMessageBudgetEnum: string
{
    use TravelsToFrontend;

    case Under100000 = 'under-100000';
    case Between100000And250000 = '100000-250000';
    case Between250000And500000 = '250000-500000';
    case Between500000And750000 = '500000-750000';
    case Between750000And1000000 = '750000-1000000';
    case MoreThan1000000 = '1000000-plus';

    private static function toBackend(string $value): string
    {
        return $value;
    }

    /**
     * @return Collection<int, array{label: string, value: string}>
     *
     * Returns the label and value response version of all property budgets.
     */
    public static function toResponse(): Collection
    {
        return collect(self::cases())
            ->map(fn (self $propertyBudget): array => [
                'label' => $propertyBudget->getLabel(),
                'value' => $propertyBudget->toFrontend(),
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
     * Returns the label version of the budget value.
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::Under100000 => 'Under $100,000',
            self::Between100000And250000 => '$100,000 - $250,000',
            self::Between250000And500000 => '$250,000 - $500,000',
            self::Between500000And750000 => '$500,000 - $750,000',
            self::Between750000And1000000 => '$750,000 - $1,000,000',
            self::MoreThan1000000 => 'More than $1,000,000',
        };
    }
}
