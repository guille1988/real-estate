<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ImageQualityEnum;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\LazyCollection;
use Symfony\Component\Finder\SplFileInfo;

/*
 * The photos of the seeders are kept already converted, so seeding only copies them. A photo of a
 * property is a folder with one file per quality (houses/lake/1/low_quality.webp); a thumbnail of the
 * team or the testimonials is a single file in the low quality (team/david_brown.webp). A new
 * photo dropped as it comes (houses/lake/2.jpeg), or a version left in a format the configuration no
 * longer asks for, is converted here and then deleted. These are files without a record, so they are
 * converted right here, not by ConvertImageJob: the seeders that run next copy what this writes.
 */
#[Signature('format:seeder-images')]
#[Description('Convert the photos of the seeders that are not yet in the formats of the configuration.')]
final class FormatSeederImagesCommand extends Command
{
    public const array PROPERTY_PHOTOS = ['app/private/seeders/images', 'app/private/seeders/filler'];

    public const array THUMBNAILS = ['app/private/seeders/team', 'app/private/seeders/testimonials'];

    public function handle(): void
    {
        $this->newLine();
        $this->info('Formatting the images of the seeders...');

        $outdatedPhotos = $this->getOutdatedPropertyPhotos()
            ->concat($this->getOutdatedThumbnails())
            ->remember();

        $count = $outdatedPhotos->count();

        if ($count === 0) {
            $this->newLine();
            $this->output->success('There are no images to format.');

            return;
        }

        $this->newLine();

        $this->withProgressBar($outdatedPhotos, function (SplFileInfo $photo): void {
            $this->convert($photo);
            File::delete($photo->getPathname());
        });

        $images = str('image')
            ->plural($count)
            ->toString();

        $this->newLine(2);
        $this->output->success("$count $images formatted successfully.");
    }

    /**
     * A photo dropped as it comes, or a version whose format is not the one of its quality.
     *
     * @return LazyCollection<int, SplFileInfo>
     */
    private function getOutdatedPropertyPhotos(): LazyCollection
    {
        return LazyCollection::make(self::PROPERTY_PHOTOS)
            ->filter(fn (string $folder): bool => File::isDirectory(storage_path($folder)))
            ->flatMap(fn (string $folder): array => File::allFiles(storage_path($folder)))
            ->filter(function (SplFileInfo $file): bool {
                $quality = ImageQualityEnum::tryFrom($file->getFilenameWithoutExtension());

                return is_null($quality) || $this->isNotIn($file, $quality);
            })->filter(fn (SplFileInfo $file): bool => $this->isImage($file));
    }

    /**
     * @return LazyCollection<int, SplFileInfo>
     */
    private function getOutdatedThumbnails(): LazyCollection
    {
        return LazyCollection::make(self::THUMBNAILS)
            ->filter(fn (string $folder): bool => File::isDirectory(storage_path($folder)))
            ->flatMap(fn (string $folder): array => File::allFiles(storage_path($folder)))
            ->filter(fn (SplFileInfo $file): bool => $this->isNotIn($file, ImageQualityEnum::Low))
            ->filter(fn (SplFileInfo $file): bool => $this->isImage($file));
    }

    private function isNotIn(SplFileInfo $file, ImageQualityEnum $quality): bool
    {
        return ".{$file->getExtension()}" !== $quality->getFormat()->getExtension();
    }

    private function isImage(SplFileInfo $file): bool
    {
        return rescue(function () use ($file): bool {
            Image::fromPath($file->getPathname())->dimensions();

            return true;
        }, false, report: false);
    }

    private function convert(SplFileInfo $photo): void
    {
        $source = $photo->getPathname();
        $destination = "{$photo->getPath()}/{$photo->getFilenameWithoutExtension()}";
        $quality = ImageQualityEnum::tryFrom($photo->getFilenameWithoutExtension());
        $isPropertyPhoto = str($source)->startsWith(array_map(storage_path(...), self::PROPERTY_PHOTOS));

        // A photo of a property dropped as it comes becomes a folder of its own name, with every quality.
        if (is_null($quality) && $isPropertyPhoto) {
            collect(ImageQualityEnum::cases())
                ->each(function (ImageQualityEnum $quality) use ($source, $destination): void {
                    $this->write($source, "$destination/$quality->value", $quality);
                });

            return;
        }

        // A version keeps its name and its quality; a thumbnail keeps its name, in the low quality.
        $this->write($source, $destination, $quality ?? ImageQualityEnum::Low);
    }

    // The destination has no extension: the format of the quality gives it.
    private function write(string $source, string $destination, ImageQualityEnum $quality): void
    {
        $format = $quality->getFormat();
        $convertedImage = $quality->encode(Image::fromPath($source), $format);

        File::ensureDirectoryExists(File::dirname($destination));
        File::put($destination.$format->getExtension(), $convertedImage->toBytes());
    }
}
