<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ImageQualityEnum;
use App\Models\Image;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
final class ImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // The uuid is known before the image is saved, because the folder of its photo is named after it.
        return [
            'uuid' => str()->uuid7()->toString(),
            'low_quality_format' => ImageQualityEnum::Low->getFormat(),
            'high_quality_format' => ImageQualityEnum::High->getFormat(),
            'is_default' => false,
            'property_id' => Property::factory(),
        ];
    }

    public function default(): self
    {
        return $this->state(['is_default' => true]);
    }

    public function notDefault(): self
    {
        return $this->state(['is_default' => false]);
    }
}
