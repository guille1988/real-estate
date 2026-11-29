<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ImageFormatEnum;
use App\Rules\IsValidPath;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\ValidatedInput;
use Illuminate\Validation\Rule;
use Symfony\Component\Finder\SplFileInfo;
use Throwable;

final class FormatImagesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'format:images {--format=} {--path=}';

    /**
     * @var string
     */
    protected $description = 'This command formats images to the desired format given a path.';

    private string $successMessage = 'There are no images to format.';

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        /**
         * @var array<string,string> $options
         */
        $options = $this->options();

        $validated = $this->validateInput($options);

        $this->formatSeederImages(
            ImageFormatEnum::from($validated->string('format')->toString()),
            $validated->string('path')->toString(),
        );
    }

    /**
     * @param  array<string,string>  $options
     *
     * @throws Throwable
     */
    private function validateInput(array $options): ValidatedInput
    {
        $validator = validator($options, [
            'format' => ['required', 'string', Rule::enum(ImageFormatEnum::class)],
            'path' => ['required', 'string', Rule::custom(IsValidPath::class)],
        ]);

        if ($validator->fails()) {
            $this->fail($validator->errors()->first());
        }

        return $validator->safe();
    }

    private function formatSeederImages(ImageFormatEnum $format, string $path): void
    {
        $this->startMessage($format->toUpper());

        $images = $this->filterUnformattedImages($path, $format);

        if ($images->isNotEmpty()) {
            $this->formatImages($images, $format);
        }

        $this->outputSuccessMessage();
    }

    private function startMessage(string $format): void
    {
        $this->newLine();
        $this->info("Formatting images to $format format...");
    }

    private function isImage(string $path): bool
    {
        return rescue(function () use ($path): bool {
            Image::fromPath($path)->dimensions();

            return true;
        }, false, report: false);
    }

    /**
     * @return LazyCollection<int, SplFileInfo>
     */
    private function filterUnformattedImages(string $folderPath, ImageFormatEnum $format): LazyCollection
    {
        return LazyCollection::make(File::allFiles($folderPath))
            ->filter(function (SplFileInfo $file): bool {
                return $this->isImage($file->getPathname());
            })->filter(function (SplFileInfo $file) use ($format): bool {
                return $this->getImageFormat($file->getPathname())
                    ->isNotEqualTo($format);
            });
    }

    /**
     * @throws Throwable
     */
    private function getImageFormat(string $path): ImageFormatEnum
    {
        $imageFormat = str($path)
            ->afterLast('.')
            ->toString();

        return ImageFormatEnum::from($imageFormat);
    }

    /**
     * @param  LazyCollection<int, SplFileInfo>  $images
     */
    private function formatImages(LazyCollection $images, ImageFormatEnum $format): void
    {
        $this->newLine();

        $bar = $this->output->createProgressBar($count = $images->count());
        $bar->start();

        $images->each(function (SplFileInfo $file) use ($format, $bar): void {
            $this->formatImage($file->getPathname(), $format);
            $bar->advance();
        });

        $bar->finish();

        $this->successMessage = str('image')
            ->plural($count > 1 ? 2 : 1)
            ->prepend("$count ")
            ->append(' have been formatted successfully.')
            ->toString();
    }

    private function formatImage(string $path, ImageFormatEnum $format): void
    {
        $image = str($path)
            ->beforeLast('.')
            ->append($format->getExtension())
            ->toString();

        File::put(
            $image,
            $format->getEncodeMethod(Image::fromPath($path))->toBytes(),
        );

        File::delete($path);
    }

    private function outputSuccessMessage(): void
    {
        $this->newLine(2);
        $this->output->success($this->successMessage);
    }
}
