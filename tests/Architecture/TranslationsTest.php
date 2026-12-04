<?php

declare(strict_types=1);

use App\Enums\BackendTranslationGroupEnum;
use App\Enums\LocaleEnum;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;
use Tests\Support\Translations;

it('has a folder of translations for every language of the site and no other', function (): void {
    $languageFolders = Finder::create()
        ->directories()
        ->in(lang_path())
        ->depth(0);

    $folders = collect(iterator_to_array($languageFolders))
        ->map->getBasename()
        ->values()
        ->all();

    expect($folders)->toEqualCanonicalizing(array_column(LocaleEnum::cases(), 'value'));
});

it('has the same texts, under the same keys and in the same order, in every language', function (LocaleEnum $locale): void {
    $keys = Translations::of($locale)
        ->keys()
        ->all();

    $englishKeys = Translations::of(LocaleEnum::English)
        ->keys()
        ->all();

    expect($keys)->toBe($englishKeys);
})->with(LocaleEnum::cases());

it('uses the same placeholders in every language', function (LocaleEnum $locale): void {
    $placeholdersOf = function (string $text): string {
        return str($text)
            ->matchAll('/(:[a-z_]+(?:-[a-z]+)*)/')
            ->sort()
            ->implode(',');
    };

    $englishPlaceholders = Translations::of(LocaleEnum::English)->map($placeholdersOf);

    $mismatches = Translations::of($locale)
        ->map($placeholdersOf)
        ->filter(fn (string $placeholders, string $key): bool => $englishPlaceholders->get($key) !== $placeholders)
        ->keys();

    expect($mismatches->all())->toBeEmpty();
})->with(LocaleEnum::cases());

it('leaves no text empty', function (LocaleEnum $locale): void {
    $emptyTexts = Translations::of($locale)
        ->filter(fn (string $text): bool => blank($text))
        ->keys();

    expect($emptyTexts->all())->toBeEmpty();
})->with(LocaleEnum::cases());

// A test that reads a text that does not exist would look for the key itself on the page and pass without checking anything.
it('sends the user only messages that have a translation, and the tests read only those', function (): void {
    $files = Finder::create()
        ->files()
        ->in([app_path(), base_path('routes'), base_path('bootstrap'), base_path('tests')])
        ->exclude(['cache', 'Fixtures'])
        ->name('*.php');

    $keys = Translations::of(LocaleEnum::English)->keys();

    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($keys): Collection {
        return str($file->getContents())
            ->matchAll('/\b(?:__|trans|trans_choice)\(\s*[\'"]([^\'"]*)[\'"]/')
            ->reject(function (string $key) use ($keys): bool {
                // A key built with a variable names a text through each value the variable takes.
                $pattern = str($key)
                    ->replaceMatches('/\$\w+/', '*')
                    ->toString();

                return $keys->contains(fn (string $text): bool => str($text)->is($pattern));
            })
            ->map(fn (string $key): string => $file->getRelativePathname().": $key");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('keeps no text of the application that nothing uses', function (): void {
    // Laravel's own texts, which its validator, password broker and paginator read.
    $frameworkGroups = ['validation', 'passwords', 'pagination'];
    $frameworkKeys = ['auth.password', 'auth.throttle'];

    $sources = Finder::create()
        ->files()
        ->in([app_path(), base_path('routes'), base_path('bootstrap'), resource_path('js')])
        ->exclude(['cache', 'lang', 'actions', 'routes', 'wayfinder'])
        ->name(['*.php', '*.vue', '*.ts']);

    $code = collect(iterator_to_array($sources))
        ->map->getContents()
        ->implode('');

    // The content of the site (the offices, the team, the FAQ) is read as a whole group, never by key.
    $groupsReadWhole = str($code)
        ->matchAll("/content\\('([a-z]+)'\\)/")
        ->unique();

    // The backend reads the title of an error page with the status of the error in its key.
    $keysWithStatus = ['errors.403.title', 'errors.404.title', 'errors.500.title', 'errors.503.title'];

    $unusedKeys = Translations::of(LocaleEnum::English)
        ->keys()
        ->reject(function (string $key) use ($frameworkGroups, $frameworkKeys, $groupsReadWhole, $keysWithStatus): bool {
            $group = str($key)
                ->before('.')
                ->toString();

            return in_array($group, $frameworkGroups, true)
                || in_array($key, $frameworkKeys, true)
                || in_array($key, $keysWithStatus, true)
                || $groupsReadWhole->contains($group);
        })
        ->reject(fn (string $key): bool => str($code)->contains(["'$key'", "\"$key\""]))
        ->values();

    expect($unusedKeys->all())->toBeEmpty();
});

it('writes the name of the brand always the same way, in every language and in the frontend', function (): void {
    $brand = config()->string('app.name');

    $trade = str($brand)
        ->lower()
        ->toString();

    $files = Finder::create()
        ->files()
        ->in([lang_path(), resource_path('js')])
        ->notPath(['actions', 'routes/', 'wayfinder', 'lang/'])
        ->name(['*.php', '*.vue', '*.ts']);

    // The trade itself ("the real estate market") is written in lowercase; only the brand has capitals.
    $violations = collect(iterator_to_array($files))->flatMap(function (SplFileInfo $file) use ($brand, $trade): Collection {
        return str($file->getContents())
            ->matchAll('/\b'.preg_quote($brand, '/').'\b/i')
            ->reject(fn (string $name): bool => in_array($name, [$brand, $trade], true))
            ->map(fn (string $name): string => $file->getRelativePathname().": $name");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('takes the name of the brand in the frontend only from its own file', function (): void {
    $brand = config()->string('app.name');

    $files = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->notPath(['actions', 'routes/', 'wayfinder', 'lang/'])
        ->notName('appName.ts')
        ->name(['*.vue', '*.ts']);

    $violations = collect(iterator_to_array($files))
        ->filter(function (SplFileInfo $file) use ($brand): bool {
            return str($file->getContents())->contains([$brand, 'import.meta.env.VITE_APP_NAME']);
        })
        ->map->getRelativePathname()
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('translates every sentence the packages write, the same ones in every language', function (LocaleEnum $locale): void {
    $sentences = collect(File::json(lang_path("$locale->value.json")))
        ->keys()
        ->sort()
        ->values();

    $packageSentences = collect(File::allFiles(base_path('vendor/laravel/fortify/src')))
        ->flatMap(function (SplFileInfo $file): array {
            return str($file->getContents())
                ->matchAll("/__\\('([^']+)'\\)/")
                ->all();
        })
        ->unique()
        ->sort()
        ->values();

    expect($sentences->all())->toBe($packageSentences->all());
})->with([LocaleEnum::Spanish, LocaleEnum::French, LocaleEnum::Italian]);

// The frontend downloads every group the export sends it, so a group only the backend reads stays out of it.
it('sends the frontend only the groups of translations it reads', function (): void {
    $sources = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->exclude(['lang', 'actions', 'routes', 'wayfinder'])
        ->name(['*.vue', '*.ts']);

    $code = collect(iterator_to_array($sources))
        ->map->getContents()
        ->implode('');

    $exportedGroups = collect(File::files(lang_path(LocaleEnum::English->value)))
        ->map(fn (SplFileInfo $file): string => $file->getBasename('.php'))
        ->filter(fn (string $group): bool => is_null(BackendTranslationGroupEnum::tryFrom($group)));

    $unread = $exportedGroups
        ->reject(function (string $group) use ($code): bool {
            return str($code)->contains(["'$group.", "\"$group.", "`$group.", "content('$group')"]);
        })
        ->values();

    expect($exportedGroups)->not->toBeEmpty()
        ->and($unread->all())->toBeEmpty($unread->toJson());
});
