<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;

final readonly class AmenityUpdateData extends AbstractData
{
    public function __construct(
        public string $property,
        public string $description,
    ) {}

}
