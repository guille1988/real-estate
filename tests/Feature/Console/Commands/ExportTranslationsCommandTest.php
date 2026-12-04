<?php

declare(strict_types=1);

use App\Enums\BackendTranslationGroupEnum;
use App\Enums\LocaleEnum;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

it('writes one json file per language to the frontend with every group of that language the frontend reads', function (LocaleEnum $locale): void {
    expect(Artisan::call('lang:export'))->toBe(0);

    $groups = collect(File::files(lang_path($locale->value)))
        ->reject(function (SplFileInfo $file): bool {
            return ! is_null(BackendTranslationGroupEnum::tryFrom($file->getBasename('.php')));
        })
        ->mapWithKeys(function (SplFileInfo $file): array {
            return [$file->getBasename('.php') => File::getRequire($file->getPathname())];
        })
        ->all();

    expect(File::json(resource_path("js/lang/$locale->value.json")))->toEqual($groups);
})->with(LocaleEnum::cases());

it('leaves out of the frontend the groups only the backend reads', function (LocaleEnum $locale): void {
    expect(Artisan::call('lang:export'))->toBe(0);

    $exported = array_keys(File::json(resource_path("js/lang/$locale->value.json")));

    $backendGroups = collect(BackendTranslationGroupEnum::cases())->pluck('value');

    expect($backendGroups)->not->toBeEmpty()
        ->and($backendGroups->intersect($exported)->all())->toBeEmpty();
})->with(LocaleEnum::cases());
