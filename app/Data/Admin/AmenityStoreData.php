<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;

final readonly class AmenityStoreData extends AbstractData
{
    public function __construct(
        public string $property,
        /**
         * @var array<int, array{description: string}>
         */
        public array $amenities,
    ) {}

}
