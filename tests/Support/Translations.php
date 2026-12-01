<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Enums\LocaleEnum;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

final class Translations
{
    /**
     * Every text of a language, under its full key (`heads.about`, `faq.searching.items.0.subtitle`).
     *
     * @return Collection<string, string>
     */
    public static function of(LocaleEnum $locale): Collection
    {
        $groups = collect(File::files(lang_path($locale->value)))
            ->mapWithKeys(function (SplFileInfo $file): array {
                return [$file->getBasename('.php') => File::getRequire($file->getPathname())];
            })
            ->all();

        return collect(Arr::dot($groups))
            ->filter(fn (mixed $text, int|string $key): bool => is_string($key) && is_string($text))
            ->mapWithKeys(fn (string $text, int|string $key): array => [(string) $key => $text]);
    }
}
