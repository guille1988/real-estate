<?php

declare(strict_types=1);

use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;

/*
 * The backend names the page components with it; the frontend names the links of its menus.
 */
const ENUMS_THAT_DO_NOT_TRAVEL = ['PageEnum'];

it('mirrors in each frontend enum the cases of the backend enum of the same name, with the values the backend sends.', function (string $path): void {
    $name = basename($path, '.ts');
    $backendEnum = "App\\Enums\\$name";

    $frontendValuesByCase = str(File::get($path))
        ->matchAll("/(\\w+) = '[^']+',/")
        ->combine(str(File::get($path))->matchAll("/\\w+ = '([^']+)',/"));

    $backendValuesByCase = collect($backendEnum::cases())
        ->mapWithKeys(fn (BackedEnum $case): array => [$case->name => $case->toFrontend()]);

    expect($frontendValuesByCase->only($backendValuesByCase->keys())->toArray())->toEqualCanonicalizing($backendValuesByCase->toArray());
})->with(function (): array {
    $paths = glob(dirname(__DIR__, 2).'/resources/js/Types/*/Enums/*.ts') ?: [];

    return array_values(array_filter($paths, function (string $path): bool {
        $name = basename($path, '.ts');

        return is_file(dirname(__DIR__, 2)."/app/Enums/$name.php") && ! in_array($name, ENUMS_THAT_DO_NOT_TRAVEL, true);
    }));
});

/*
 * A cache tag, an image format and the name of a page component are
 * only read by the backend: they are the enums that have no way out.
 */
const ENUMS_THAT_NEVER_REACH_THE_FRONTEND = ['CacheTagEnum', 'ImageFormatEnum', 'PageEnum'];

it('gives every enum that reaches the frontend the same way out and back: TravelsToFrontend.', function (): void {
    $enums = Finder::create()
        ->files()
        ->in(dirname(__DIR__, 2).'/app/Enums')
        ->depth(0)
        ->name('*.php');

    $withoutTheTrait = collect(iterator_to_array($enums))
        ->map->getBasename('.php')
        ->reject(fn (string $name): bool => in_array($name, ENUMS_THAT_NEVER_REACH_THE_FRONTEND, true))
        ->reject(fn (string $name): bool => in_array(TravelsToFrontend::class, class_uses("App\\Enums\\$name") ?: [], true))
        ->values();

    expect($withoutTheTrait->toArray())->toBeEmpty();
});

it('sends a range to the frontend, and reads it back, exactly as the backend writes it.', function (string $enum): void {
    foreach ($enum::cases() as $case) {
        expect($case->toFrontend())->toBe($case->value)
            ->and($enum::fromFrontend($case->value))->toBe($case);
    }

    expect($enum::frontendValues())->toBe(array_column($enum::cases(), 'value'));
})->with([
    App\Enums\PropertyAreaRangeEnum::class,
    App\Enums\PropertyMessageBudgetEnum::class,
    App\Enums\PropertyPriceRangeEnum::class,
]);
