<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;
use App\Jobs\ConvertImageJob;
use App\Models\Image;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/*
 * Each photo remembers the format it was stored in,
 * so changing the format of a quality breaks none of
 * them. This sends the ones stored in an older format
 * to the queue, to be stored again in the new one.
 */
#[Signature('format:images')]
#[Description('Store again, in the background, the photos whose format the configuration no longer asks for.')]
final class FormatImagesCommand extends Command
{
    public function handle(): void
    {
        $outdatedImages = Image::query()
            ->with('property:id,uuid')
            ->whereFormatIsOutdated();

        $count = $outdatedImages->count();

        $outdatedImages->lazyById()
            ->each(function (Image $image): void {
                ConvertImageJob::dispatch(
                    $image,
                    $this->getOutdatedFormat($image, ImageQualityEnum::Low),
                    $this->getOutdatedFormat($image, ImageQualityEnum::High),
                );
            });

        $this->newLine();

        if ($count === 0) {
            $this->output->success('There are no images to format.');

            return;
        }

        $images = str('image')
            ->plural($count)
            ->toString();

        $this->output->success("$count $images will be formatted in the background.");
    }

    // The format the configuration asks for, or null when the version is already in it and stays as it is.
    private function getOutdatedFormat(Image $image, ImageQualityEnum $quality): ?ImageFormatEnum
    {
        $format = $quality->getFormat();

        return $image->getFormat($quality)->isNotEqualTo($format)
            ? $format
            : null;
    }
}
