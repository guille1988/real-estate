<?php

declare(strict_types=1);

use App\Enums\Traits\TravelsToFrontend;
use Illuminate\Support\Facades\File;

/*
 * The values of these enums are ranges of numbers, written the same on both sides: they have no words to convert.
 */
const ENUMS_WRITTEN_THE_SAME_ON_BOTH_SIDES = ['PropertyAreaRangeEnum', 'PropertyMessageBudgetEnum', 'PropertyPriceRangeEnum'];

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

    $travels = in_array(TravelsToFrontend::class, class_uses($backendEnum) ?: [], true);

    expect($travels || in_array($name, ENUMS_WRITTEN_THE_SAME_ON_BOTH_SIDES, true))->toBeTrue("[$backendEnum] does not travel to the frontend.");

    $backendValuesByCase = collect($backendEnum::cases())->mapWithKeys(fn (BackedEnum $case): array => [
        $case->name => $travels
            ? $case->toFrontend()
            : $case->value,
    ]);

    expect($frontendValuesByCase->only($backendValuesByCase->keys())->toArray())->toEqualCanonicalizing($backendValuesByCase->toArray());
})->with(function (): array {
    $paths = glob(dirname(__DIR__, 3).'/resources/js/Types/*/Enums/*.ts') ?: [];

    return array_values(array_filter($paths, function (string $path): bool {
        $name = basename($path, '.ts');

        return is_file(dirname(__DIR__, 3)."/app/Enums/$name.php") && ! in_array($name, ENUMS_THAT_DO_NOT_TRAVEL, true);
    }));
});
