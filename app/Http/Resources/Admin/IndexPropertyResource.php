<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Enums\ImageQualityEnum;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Property */
final class IndexPropertyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'type' => $this->type->toFrontend(),
            'bathrooms' => $this->bathrooms,
            'bedrooms' => $this->bedrooms,
            'is_featured' => $this->is_featured,
            'price' => $this->getDollarPrice(),
            'low_quality_image' => $this->getDefaultImageUrl(ImageQualityEnum::Low),
            'high_quality_image' => $this->getDefaultImageUrl(ImageQualityEnum::High),
        ];
    }
}
