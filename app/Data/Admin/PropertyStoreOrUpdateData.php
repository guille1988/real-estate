<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyTypeEnum;

final readonly class PropertyStoreOrUpdateData extends AbstractData
{
    public function __construct(
        public string $title,
        public string $caption,
        public string $address,
        public string $description,
        public int $bedrooms,
        public int $bathrooms,
        public int $area,
        public int $price,
        public PropertyTypeEnum $type,
        public PropertyLocationEnum $location,
        public bool $isFeatured,
    ) {}

}
