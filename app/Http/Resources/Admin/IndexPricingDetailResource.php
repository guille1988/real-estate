<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Enums\ImageQualityEnum;
use App\Models\PricingDetail;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PricingDetail */
final class IndexPricingDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'price' => $this->getDollarPrice(),
            'category' => $this->category->toFrontend(),
            'property_title' => $this->property->title,
            'property_low_quality_image' => $this->property->getDefaultImageUrl(ImageQualityEnum::Low),
            'property_high_quality_image' => $this->property->getDefaultImageUrl(ImageQualityEnum::High),
        ];
    }
}
