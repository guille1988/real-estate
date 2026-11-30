<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ImageQualityEnum;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

final class TestimonialSeeder extends Seeder
{
    /**
     * @var array<int, array<string, string>>
     */
    private const array TESTIMONIALS = [
        [
            'title' => 'Exceptional Attention',
            'description' => "Our experience with Real estate was outstanding. Their team's dedication and professionalism made finding our dream home a breeze. Highly recommended!",
            'name' => 'Wade Warren',
            'location' => 'USA, California',
            'thumbnail' => 'wade_warren',
        ],
        [
            'title' => 'Efficient and Reliable',
            'description' => "Real estate provided us with top-notch service. They helped us sell our property quickly and at a great price. We couldn't be happier with the results.",
            'name' => 'Emelie Thompson',
            'location' => 'USA, Florida',
            'thumbnail' => 'emelie_thompson',
        ],
        [
            'title' => 'Trusted Advisors',
            'description' => 'The Real estate team guided us through the entire buying process. Their knowledge and commitment to our needs were impressive. Thank you for your support!',
            'name' => 'John Mans',
            'location' => 'USA, Nevada',
            'thumbnail' => 'john_mans',
        ],
        [
            'title' => 'Great Service',
            'description' => 'The Real Estate team supported us every step of the way. Their expertise and dedication to understanding our needs made the process smooth and stress-free. Thank you!',
            'name' => 'Devon Ackley',
            'location' => 'USA, Denver',
            'thumbnail' => 'devon_ackley',
        ],
        [
            'title' => 'Remarkable Work',
            'description' => "The Real Estate team made the entire buying experience effortless. Their professionalism and attention to our needs were outstanding. We're grateful for their guidance!",
            'name' => 'James Hogan',
            'location' => 'USA, Phoenix',
            'thumbnail' => 'james_hogan',
        ],
    ];

    public function run(): void
    {
        $isProduction = app()->isProduction();

        $hasContent = Testimonial::query()->exists();

        // Production keeps the content it already has, and never deletes its images.
        if ($isProduction && $hasContent) {
            return;
        }

        if (! $isProduction) {
            $this->deleteCurrentTestimonials();
        }

        $this->copyTestimonialsToSeed();
        $this->seedTestimonials();
    }

    private function deleteCurrentTestimonials(): void
    {
        File::deleteDirectory(storage_path('app/public/testimonials'));
    }

    private function copyTestimonialsToSeed(): void
    {
        File::copyDirectory(
            storage_path('app/private/seeders/testimonials'),
            storage_path('app/public/testimonials'),
        );
    }

    // A thumbnail is kept in the low quality, so its file has the extension of that format.
    private function seedTestimonials(): void
    {
        $extension = ImageQualityEnum::Low->getFormat()->getExtension();

        $rows = collect(self::TESTIMONIALS)
            ->map(function (array $testimonial) use ($extension): array {
                /**
                 * @var string $thumbnail
                 */
                $thumbnail = data_get($testimonial, 'thumbnail');

                return [...$testimonial, 'thumbnail' => $thumbnail.$extension];
            })
            ->all();

        Testimonial::query()
            ->fillAndInsert($rows);
    }
}
