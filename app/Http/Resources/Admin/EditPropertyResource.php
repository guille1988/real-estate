<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Property */
final class EditPropertyResource extends JsonResource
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
            'address' => $this->address,
            'type' => $this->type->toFrontend(),
            'location' => $this->location->toFrontend(),
            'bathrooms' => $this->bathrooms,
            'bedrooms' => $this->bedrooms,
            'area' => $this->area,
            'price' => $this->price,
            'is_featured' => $this->is_featured,
        ];
    }
}
