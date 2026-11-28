<?php

declare(strict_types=1);

namespace App\Data\Admin;

use App\Data\AbstractData;
use Illuminate\Http\UploadedFile;

final readonly class UploadedImageData extends AbstractData
{
    public function __construct(
        public UploadedFile $file,
        public bool $isDefault,
    ) {}
}
