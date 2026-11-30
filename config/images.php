<?php

declare(strict_types=1);

use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Image Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default image processing driver that will be
    | used when manipulating or converting images. This driver is always
    | utilized unless another driver is explicitly specified instead.
    |
    | Supported: "gd", "imagick"
    |
    */

    'default' => env('IMAGE_DRIVER', 'imagick'),

    /*
    |--------------------------------------------------------------------------
    | Default Image Format
    |--------------------------------------------------------------------------
    |
    | This value is the format of the fixed images of the site: the logo and
    | the pictures of its pages, kept in the "assets" disk.
    |
    */

    'default_format' => ImageFormatEnum::Jpeg->value,

    /*
    |--------------------------------------------------------------------------
    | Image Qualities
    |--------------------------------------------------------------------------
    |
    | Every photo of a property is kept in two versions. The low quality one
    | is shown where many photos appear at once (listings, thumbnails, the
    | avatars of the team, the testimonials and the users); the high quality
    | one where a single photo fills the screen (the gallery, its preview and
    | the picture shared on social networks). A photo is never enlarged: the
    | width is the most it may have. The format only applies to the photos
    | stored from now on; each photo remembers the format it was stored in.
    |
    */

    ImageQualityEnum::Low->value => [
        'format' => ImageFormatEnum::Webp->value,
        'width' => 800,
        'quality' => 65,
    ],

    ImageQualityEnum::High->value => [
        'format' => ImageFormatEnum::Jpeg->value,
        'width' => 1920,
        'quality' => 80,
    ],

];
