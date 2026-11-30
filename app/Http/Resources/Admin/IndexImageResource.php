<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Enums\ImageQualityEnum;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Image */
final class IndexImageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'property' => $this->property->title,
            'low_quality_url' => $this->getUrl(ImageQualityEnum::Low),
            'high_quality_url' => $this->getUrl(ImageQualityEnum::High),
            'is_default' => $this->isDefault(),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
