<?php

declare(strict_types=1);

use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;
use App\Jobs\ConvertImageJob;
use App\Models\Image;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image as ImageFacade;
use Illuminate\Support\Facades\Storage;

it('stores a version again in the format it is given, points the record to it and deletes the old file', function (): void {
    Storage::fake('images');

    $image = Image::factory()
        ->create(['high_quality_format' => ImageFormatEnum::Png]);

    $oldHighQuality = $image->getFilePath(ImageQualityEnum::High);
    $photo = UploadedFile::fake()->image('photo.png', 2400, 1200);

    Storage::disk('images')->put($oldHighQuality, $photo->getContent());

    ConvertImageJob::dispatch($image, null, ImageFormatEnum::Webp);

    $image->refresh();

    $newHighQuality = Storage::disk('images')->path($image->getFilePath(ImageQualityEnum::High));

    expect($image->high_quality_format)->toBe(ImageFormatEnum::Webp)
        ->and(ImageFacade::fromPath($newHighQuality)->mimeType())->toBe('image/'.ImageFormatEnum::Webp->value)
        ->and(Storage::disk('images')->exists($oldHighQuality))->toBeFalse();
});

it('leaves as it is the version given null, its file and its format', function (): void {
    Storage::fake('images');

    $image = Image::factory()
        ->create();

    $lowQuality = $image->getFilePath(ImageQualityEnum::Low);
    $lowQualityFormat = $image->low_quality_format;
    $photo = UploadedFile::fake()->image('photo.png');

    Storage::disk('images')->put($image->getFilePath(ImageQualityEnum::High), $photo->getContent());
    Storage::disk('images')->put($lowQuality, 'the low quality as it was');

    ConvertImageJob::dispatch($image, null, ImageFormatEnum::Png);

    $image->refresh();

    expect($image->low_quality_format)->toBe($lowQualityFormat)
        ->and(Storage::disk('images')->get($lowQuality))->toBe('the low quality as it was');
});

it('makes every version from the high quality one, in the width of its quality', function (): void {
    Storage::fake('images');

    $image = Image::factory()
        ->create(['low_quality_format' => ImageFormatEnum::Png]);

    $photo = UploadedFile::fake()->image('photo.png', 2400, 1200);

    Storage::disk('images')->put($image->getFilePath(ImageQualityEnum::High), $photo->getContent());

    ConvertImageJob::dispatch($image, ImageFormatEnum::Webp, null);

    $image->refresh();

    $newLowQuality = Storage::disk('images')->path($image->getFilePath(ImageQualityEnum::Low));

    expect(ImageFacade::fromPath($newLowQuality)->width())
        ->toBe(config()->integer('images.'.ImageQualityEnum::Low->value.'.width'));
});

it('empties the cache of the public site, so no listing keeps the url of a deleted file', function (): void {
    Storage::fake('images');

    $image = Image::factory()
        ->create(['high_quality_format' => ImageFormatEnum::Png]);

    $photo = UploadedFile::fake()->image('photo.png');

    Storage::disk('images')->put($image->getFilePath(ImageQualityEnum::High), $photo->getContent());

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    ConvertImageJob::dispatch($image, null, ImageFormatEnum::Webp);

    expect(propertiesCache()->has('properties'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions the public site has cached');
});

it('lets go the job of a photo deleted before it runs, instead of failing', function (): void {
    $image = Image::factory()
        ->create();

    $image->delete();

    ConvertImageJob::dispatch($image, ImageFormatEnum::Webp, null);
})->throwsNoExceptions();
