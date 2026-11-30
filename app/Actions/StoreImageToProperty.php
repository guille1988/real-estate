<?php

declare(strict_types=1);

namespace App\Actions;

use App\Data\Admin\UploadedImageData;
use App\Enums\ImageQualityEnum;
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
        $storedImage = $property->images()
            ->create([
                'low_quality_format' => ImageQualityEnum::Low->getFormat(),
                'high_quality_format' => ImageQualityEnum::High->getFormat(),
                'is_default' => $image->isDefault,
            ]);

        collect(ImageQualityEnum::cases())
            ->each(function (ImageQualityEnum $quality) use ($image, $storedImage): void {
                $format = $storedImage->getFormat($quality);

                $quality->encode(ImageFacade::fromUpload($image->file), $format)
                    ->storeAs($storedImage->getFolderPath(), $quality->getFileName($format), 'images');
            });
    }
}
