<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\ImageQualityEnum;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Image */
final class ImageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'low_quality_url' => $this->getUrl(ImageQualityEnum::Low),
            'high_quality_url' => $this->getUrl(ImageQualityEnum::High),
        ];
    }
}
