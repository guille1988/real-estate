<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use Illuminate\Http\UploadedFile;

final readonly class ImageStoreData extends AbstractData
{
    public function __construct(
        public string $property,
        /**
         * @var array<int, array{file: UploadedFile, is_default: bool}>
         */
        public array $images,
    ) {}

    /*
     * Check if the image array contains at least one default image.
     */
    public function containsDefaultImage(): bool
    {
        return array_any(
            $this->images,
            fn (array $image): bool => (bool) $image['is_default'],
        );
    }
}
