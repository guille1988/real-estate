<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\UploadedImageData;
use App\Enums\ImageFormatEnum;
use App\Models\Property;
use Illuminate\Support\Facades\Image as ImageFacade;
use Throwable;

final readonly class StoreImageToProperty
{
    /**
     * @throws Throwable
     */
    public function execute(Property $property, UploadedImageData $image): void
    {
        ImageFormatEnum::from(config()->string('images.default_format'))
            ->getEncodeMethod(ImageFacade::fromUpload($image->file))
            ->storeAs($path = $property->getFilePathForNewImages(), disk: 'images');

        $property->images()
            ->create([
                'path' => $path,
                'is_default' => $image->isDefault,
            ]);
    }
}
