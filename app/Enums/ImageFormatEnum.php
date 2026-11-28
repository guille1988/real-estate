<?php

declare(strict_types=1);

namespace App\Enums;

use Illuminate\Image\Image;
use Illuminate\Support\Stringable;

enum ImageFormatEnum: string
{
    case Avif = 'avif';
    case Jpg = 'jpg';
    case Jpeg = 'jpeg';
    case Png = 'png';
    case Webp = 'webp';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(
            fn (self $case): string => $case->value,
            self::cases(),
        );
    }

    /**
     * Only the tests use it, so it is left out of the code coverage.
     *
     * @return array<int, array{self}>
     *
     * @codeCoverageIgnore
     */
    public static function eachAsArray(): array
    {
        return array_map(
            fn (self $case): array => [$case],
            self::cases(),
        );
    }

    public function isJpg(): bool
    {
        return $this === self::Jpg;
    }

    public function equalsTo(self $format): bool
    {
        return $this === $format;
    }

    public function isNotEqualTo(self $format): bool
    {
        return ! $this->equalsTo($format);
    }

    public function toUpper(): string
    {
        return str($this->value)
            ->upper()
            ->toString();
    }

    public function getEncodeMethod(Image $image): Image
    {
        return match ($this) {
            self::Avif => $image->toAvif(),
            self::Jpg, self::Jpeg => $image->toJpeg(),
            self::Png => $image->toPng(),
            self::Webp => $image->toWebp(),
        };
    }

    public function getExtension(): string
    {
        return str($this->value)
            ->when(
                $this->isJpg(),
                fn (): Stringable => str(self::Jpeg->value)
            )
            ->prepend('.')
            ->toString();
    }
}
