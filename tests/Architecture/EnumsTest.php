<?php

declare(strict_types=1);

use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('mirrors in every frontend enum the cases of the backend enum of the same name, with the values the backend sends', function (): void {
    // The backend names the page components with it; the frontend names the links of its menus.
    $enumsThatDoNotTravel = ['PageEnum'];

    $frontendEnums = collect(File::allFiles(base_path('resources/js/types')))
        ->filter(function (SplFileInfo $file): bool {
            return str($file->getRelativePath())->endsWith('enums') && $file->getExtension() === 'ts';
        })
        ->mapWithKeys(fn (SplFileInfo $file): array => [$file->getFilenameWithoutExtension() => $file->getPathname()])
        ->filter(fn (string $path, string $name): bool => File::isFile(base_path("app/Enums/$name.php")))
        ->except($enumsThatDoNotTravel);

    throw_if($frontendEnums->isEmpty(), 'No frontend enum was found.');

    $different = $frontendEnums->reject(function (string $path, string $name): bool {
        $backendEnum = "App\\Enums\\$name";

        throw_unless(is_subclass_of($backendEnum, BackedEnum::class), "[$backendEnum] is not a backed enum.");

        $frontendValuesByCase = str(File::get($path))
            ->matchAll("/(\\w+) = '[^']+',/")
            ->combine(str(File::get($path))->matchAll("/\\w+ = '([^']+)',/"));

        $backendValuesByCase = collect($backendEnum::cases())
            ->mapWithKeys(function (BackedEnum $case): array {
                throw_unless(method_exists($case, 'toFrontend'), "[$case->name] does not travel to the frontend.");

                return [$case->name => $case->toFrontend()];
            });

        $frontendValues = $frontendValuesByCase
            ->only($backendValuesByCase->keys()->all())
            ->sortKeys()
            ->all();

        return $frontendValues === $backendValuesByCase->sortKeys()->all();
    });

    expect($different->keys()->all())->toBeEmpty();
});

it('gives every enum that reaches the frontend the same way out and back: TravelsToFrontend', function (): void {
    /*
     * A fixed image of the site, a group of translations, a group of people of the site, a cache tag, an image
     * format, an image quality, a log, the name of a page component, a room of a property and a folder of the
     * photos of the seeders are only read by the backend: they are the enums that have no way out. The page
     * receives the url of an image of the site, never its case, nor its group.
     */
    $enumsThatNeverReachTheFrontend = [
        'AssetEnum',
        'BackendTranslationGroupEnum',
        'CacheTagEnum',
        'ImageFormatEnum',
        'ImageQualityEnum',
        'LogEnum',
        'PageEnum',
        'PeopleGroupEnum',
        'PropertyRoomEnum',
        'SeederPhotoEnum',
    ];

    $enums = Finder::create()
        ->files()
        ->in(base_path('app/Enums'))
        ->depth(0)
        ->name('*.php');

    $withoutTheTrait = collect(iterator_to_array($enums))
        ->map->getBasename('.php')
        ->reject(fn (string $name): bool => in_array($name, $enumsThatNeverReachTheFrontend, true))
        ->reject(function (string $name): bool {
            return in_array(TravelsToFrontend::class, class_uses("App\\Enums\\$name") ?: [], true);
        })
        ->values();

    expect($withoutTheTrait->all())->toBeEmpty();
});

it('sends a range to the frontend, and reads it back, exactly as the backend writes it', function (PropertyAreaRangeEnum|PropertyMessageBudgetEnum|PropertyPriceRangeEnum $case): void {
    expect($case->toFrontend())->toBe($case->value)
        ->and($case::fromFrontend($case->value))->toBe($case)
        ->and($case::frontendValues())->toContain($case->value);
})->with([
    ...PropertyAreaRangeEnum::cases(),
    ...PropertyMessageBudgetEnum::cases(),
    ...PropertyPriceRangeEnum::cases(),
]);
