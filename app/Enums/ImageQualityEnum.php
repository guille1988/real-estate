<?php

declare(strict_types=1);

namespace App\Enums;

use Illuminate\Image\Image;

// The versions a photo is stored in; the value is also the name of its file.
enum ImageQualityEnum: string
{
    case Low = 'low_quality';
    case High = 'high_quality';

    public function getFormat(): ImageFormatEnum
    {
        return ImageFormatEnum::from(config()->string("images.$this->value.format"));
    }

    public function getFileName(ImageFormatEnum $format): string
    {
        return $this->value.$format->getExtension();
    }

    public function encode(Image $image, ImageFormatEnum $format): Image
    {
        /**
         * @var int<1, max> $width
         */
        $width = config()->integer("images.$this->value.width");

        /**
         * @var int<1, 100> $quality
         */
        $quality = config()->integer("images.$this->value.quality");

        $resizedImage = $image->orient()
            ->scale($width)
            ->quality($quality);

        return $format->getEncodeMethod($resizedImage);
    }
}
