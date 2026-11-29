<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Faq;
use App\Models\FaqItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FaqItem>
 */
final class FaqItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subtitle' => $this->faker->words($this->faker->numberBetween(3, 5), true),
            'paragraphs' => [$this->faker->realTextBetween(), $this->faker->realTextBetween()],
            'faq_id' => Faq::factory(),
        ];
    }
}
