<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use Illuminate\Support\Collection;

final readonly class ImageStoreData extends AbstractData
{
    public function __construct(
        public string $property,
        /**
         * @var Collection<int, UploadedImageData>
         */
        public Collection $images,
    ) {}

    public function containsDefaultImage(): bool
    {
        return $this->images->contains->isDefault;
    }
}
