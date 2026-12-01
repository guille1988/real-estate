<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\CacheTagEnum;
use App\Enums\ImageFormatEnum;
use App\Enums\ImageQualityEnum;
use App\Models\Image;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\DeleteWhenMissingModels;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Image as ImageFacade;
use Illuminate\Support\Facades\Storage;

/*
 * Stores again the versions of a photo in the formats it is given; a version given null keeps the one
 * it has. Both versions are made from the high quality one. The new files are written before the record
 * points to them, and the old ones are deleted only after, so the photo is shown at every moment.
 * The cache is emptied last, when no cached listing can still point to a deleted file.
 */
#[DeleteWhenMissingModels]
final class ConvertImageJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public function __construct(
        public readonly Image $image,
        public readonly ?ImageFormatEnum $lowQualityFormat,
        public readonly ?ImageFormatEnum $highQualityFormat,
    ) {}

    public function handle(): void
    {
        $disk = Storage::disk('images');
        $qualities = collect(ImageQualityEnum::cases());
        $source = $disk->path($this->image->getFilePath(ImageQualityEnum::High));
        $oldFiles = $qualities->map(fn (ImageQualityEnum $quality): string => $this->image->getFilePath($quality));

        $qualities->each(function (ImageQualityEnum $quality) use ($disk, $source): void {
            $format = $this->getNewFormat($quality);

            if (is_null($format)) {
                return;
            }

            $convertedImage = $quality->encode(ImageFacade::fromPath($source), $format);

            $disk->put("{$this->image->getFolderPath()}/{$quality->getFileName($format)}", $convertedImage->toBytes());
        });

        $this->image->update([
            'low_quality_format' => $this->lowQualityFormat ?? $this->image->low_quality_format,
            'high_quality_format' => $this->highQualityFormat ?? $this->image->high_quality_format,
        ]);

        $newFiles = $qualities->map(fn (ImageQualityEnum $quality): string => $this->image->getFilePath($quality));

        $disk->delete($oldFiles->diff($newFiles)->all());

        cache()->flushTag(CacheTagEnum::Properties);
    }

    private function getNewFormat(ImageQualityEnum $quality): ?ImageFormatEnum
    {
        return match ($quality) {
            ImageQualityEnum::Low => $this->lowQualityFormat,
            ImageQualityEnum::High => $this->highQualityFormat,
        };
    }
}
