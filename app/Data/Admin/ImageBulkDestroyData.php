<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;

final readonly class ImageBulkDestroyData extends AbstractData
{
    public function __construct(
        /**
         * @var string[]
         */
        public array $uuids
    ) {}

}
