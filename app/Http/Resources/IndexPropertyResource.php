<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\CacheTagEnum;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Property */
final class IndexPropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'caption' => $this->caption,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type->toFrontend(),
            'bathrooms' => $this->bathrooms,
            'bedrooms' => $this->bedrooms,
            'price' => $this->getDollarPrice(),
            'image' => $this->getDefaultImage(),
            'can_show_property' => cache()->rememberWithTtl(
                $this->getCanShowPropertyCacheKey(),
                fn (): bool => $this->canShowProperty(),
                CacheTagEnum::Properties,
            ),
        ];
    }
}
