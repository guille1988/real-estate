<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Enums\PricingDetailCategoryEnum;

final readonly class PricingDetailUpdateData extends AbstractData
{
    public function __construct(
        public string $property,
        public string $name,
        public PricingDetailCategoryEnum $category,
        public int $price,
        public string $description,
    ) {}

    /**
     * The pricing detail as it is stored: the property is looked up by whoever stores it.
     *
     * @return array<string, mixed>
     */
    public function toPricingDetail(): array
    {
        return collect($this->toArray())
            ->except(['property'])
            ->toArray();
    }
}
