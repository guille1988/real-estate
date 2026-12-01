<?php

declare(strict_types=1);

use App\Enums\LocaleEnum;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

it('writes one json file per language to the frontend with every translation of that language', function (LocaleEnum $locale): void {
    expect(Artisan::call('lang:export'))->toBe(0);

    $groups = collect(File::files(lang_path($locale->value)))
        ->mapWithKeys(function (SplFileInfo $file): array {
            return [$file->getBasename('.php') => File::getRequire($file->getPathname())];
        })
        ->all();

    expect(File::json(resource_path("js/lang/$locale->value.json")))->toEqual($groups);
})->with(LocaleEnum::cases());
