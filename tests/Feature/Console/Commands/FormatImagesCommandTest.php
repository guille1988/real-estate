<?php

declare(strict_types=1);

use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;
use App\Jobs\ConvertImageJob;
use App\Models\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\artisan;

it('sends to the queue only the photos stored in an older format, with only the format of the outdated version', function (): void {
    Queue::fake();

    $outdatedImage = Image::factory()
        ->create(['low_quality_format' => ImageFormatEnum::Png]);

    Image::factory()
        ->create();

    artisan('format:images')
        ->expectsOutputToContain('1 image will be formatted in the background.')
        ->assertSuccessful();

    Queue::assertPushed(ConvertImageJob::class, 1);

    Queue::assertPushed(function (ConvertImageJob $job) use ($outdatedImage): bool {
        return $job->image->is($outdatedImage)
            && $job->lowQualityFormat === ImageQualityEnum::Low->getFormat()
            && is_null($job->highQualityFormat);
    });
});

it('has nothing to format when every photo is in the format of the configuration', function (): void {
    Queue::fake();

    Image::factory()
        ->create();

    artisan('format:images')
        ->expectsOutputToContain('There are no images to format.')
        ->assertSuccessful();

    Queue::assertNothingPushed();
});

it('stores the photo again in the new format, points the record to it and deletes only the old file', function (): void {
    Storage::fake('images');

    $olderFormat = ImageFormatEnum::Png;

    $image = Image::factory()
        ->create(['high_quality_format' => $olderFormat]);

    $oldHighQuality = $image->getFilePath(ImageQualityEnum::High);
    $lowQuality = $image->getFilePath(ImageQualityEnum::Low);
    $photo = UploadedFile::fake()->image('photo.png', 2400, 1200);

    Storage::disk('images')->put($oldHighQuality, $photo->getContent());
    Storage::disk('images')->put($lowQuality, 'the low quality, already in the format of the configuration');

    artisan('format:images')
        ->assertSuccessful();

    $image->refresh();

    $newHighQuality = $image->getFilePath(ImageQualityEnum::High);

    expect($image->getFormat(ImageQualityEnum::High))->toBe(ImageQualityEnum::High->getFormat())
        ->and(Storage::disk('images')->exists($newHighQuality))->toBeTrue()
        ->and(Storage::disk('images')->exists($oldHighQuality))->toBeFalse()
        ->and(Storage::disk('images')->get($lowQuality))->toBe('the low quality, already in the format of the configuration');
});
