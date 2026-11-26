<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Enums\PricingDetailCategoryEnum;

final readonly class PricingDetailStoreData extends AbstractData
{
    public function __construct(
        public string $property,
        public PricingDetailCategoryEnum $category,
        /**
         * @var array<int, array{name: string, description: string, price: int}>
         */
        public array $pricingDetails,
    ) {}

}
