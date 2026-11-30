<?php

declare(strict_types=1);

use App\Enums\ImageFormatEnum;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

use function Pest\Laravel\artisan;

it('formats images', function (ImageFormatEnum $format): void {
    File::deleteDirectory(base_path('tests/Fixtures/Feature/Console/format_images/images'));

    $basePath = base_path('tests/Fixtures/Feature/Console/format_images/default_images');
    $path = base_path('tests/Fixtures/Feature/Console/format_images/images');

    File::copyDirectory($basePath, $path);

    artisan('format:images', [
        '--path' => $path,
        '--format' => $format->value,
    ])->assertSuccessful();

    $isProperFormat = collect(File::allFiles($path))
        ->every(function (SplFileInfo $file) use ($format): bool {
            return str($file->getFilename())
                ->endsWith($format->getExtension());
        });

    expect($isProperFormat)->toBeTrue();
})->with(ImageFormatEnum::cases());

it("doesn't perform formatting if there are no images to format", function (): void {
    File::deleteDirectory(base_path('tests/Fixtures/Feature/Console/format_images/images'));

    $format = ImageFormatEnum::Avif;
    $basePath = base_path('tests/Fixtures/Feature/Console/format_images/default_images');
    $path = base_path('tests/Fixtures/Feature/Console/format_images/images');

    File::copyDirectory($basePath, $path);

    collect(File::allFiles($path))
        ->each(function (SplFileInfo $file): void {
            File::delete($file->getPathname());
        });

    artisan('format:images', [
        '--path' => $path,
        '--format' => $format->value,
    ])
        ->assertSuccessful()
        ->expectsOutputToContain('There are no images to format.');
});

it("doesn't perform formatting if all images are of the same destination format", function (): void {
    File::deleteDirectory(base_path('tests/Fixtures/Feature/Console/format_images/images'));

    $format = ImageFormatEnum::Jpeg;
    $basePath = base_path('tests/Fixtures/Feature/Console/format_images/default_images');
    $path = base_path('tests/Fixtures/Feature/Console/format_images/images');

    File::copyDirectory($basePath, $path);

    artisan('format:images', [
        '--path' => $path,
        '--format' => $format->value,
    ])
        ->assertSuccessful()
        ->expectsOutputToContain('There are no images to format.');
});

it('ignores files', function (): void {
    File::deleteDirectory(base_path('tests/Fixtures/Feature/Console/format_images/images'));

    $basePath = base_path('tests/Fixtures/Feature/Console/format_images/default_images');
    $path = base_path('tests/Fixtures/Feature/Console/format_images/images');

    File::copyDirectory($basePath, $path);
    File::put($fileName = "$path/fail.txt", 'Failed content.');

    artisan('format:images', [
        '--path' => $path,
        '--format' => ImageFormatEnum::Jpeg->value,
    ])->assertSuccessful();

    expect(File::exists($fileName))
        ->toBeTrue();
});

it('should fail due to invalid path', function (): void {
    File::deleteDirectory(base_path('tests/Fixtures/Feature/Console/format_images/images'));

    artisan('format:images', [
        '--path' => 'invalid/path',
        '--format' => ImageFormatEnum::Jpeg->value,
    ])
        ->expectsOutputToContain("The path must be a path inside the project's directory.")
        ->assertFailed();
});

it('should fail due to invalid format', function (): void {
    File::deleteDirectory(base_path('tests/Fixtures/Feature/Console/format_images/images'));

    artisan('format:images', [
        '--format' => 'invalid',
        '--path' => base_path('tests/Fixtures/Feature/Console/format_images/images'),
    ])
        ->assertFailed()
        ->expectsOutputToContain('The selected format is invalid.');
});
