<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

/*
 * macOS finds `Components/Icons` in the folder `components/icons`, so a wrong case only breaks
 * on Linux, where CI and production run. These tests catch it on any machine.
 */
it('names every folder of the frontend in lowercase, with a hyphen between words', function (): void {
    $folders = Finder::create()
        ->directories()
        ->in(resource_path('js'))
        ->exclude(['actions', 'routes', 'wayfinder', 'lang']);

    $violations = collect(iterator_to_array($folders))
        ->map->getRelativePathname()
        ->reject(function (string $path): bool {
            return str($path)
                ->explode('/')
                ->every(fn (string $name): bool => str($name)->isMatch('/^[a-z0-9]+(-[a-z0-9]+)*$/'));
        })
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('names every component in PascalCase, every helper and composable in camelCase and every type in PascalCase', function (): void {
    $files = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->exclude(['actions', 'routes', 'wayfinder', 'lang', 'types/core'])
        ->name(['*.vue', '*.ts'])
        ->notName('app.ts');

    $violations = collect(iterator_to_array($files))
        ->reject(function (SplFileInfo $file): bool {
            $pattern = str($file->getRelativePath())->startsWith(['lib', 'composables'])
                ? '/^[a-z][A-Za-z0-9]*\.ts$/'
                : '/^[A-Z][A-Za-z0-9]*\.(vue|ts)$/';

            return str($file->getFilename())->isMatch($pattern);
        })
        ->map->getRelativePathname()
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('imports every file of the frontend by the exact case of its folders and its name', function (): void {
    $files = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->exclude(['actions', 'routes', 'wayfinder', 'lang'])
        ->name(['*.vue', '*.ts']);

    // Walks the path one name at a time against what each folder holds, because macOS ignores the case.
    $existsWithItsCase = function (string $path): bool {
        $found = str($path)
            ->explode('/')
            ->filter()
            ->reduce(function (?string $current, string $name): ?string {
                if (is_null($current) || ! File::isDirectory($current)) {
                    return null;
                }

                $children = Finder::create()
                    ->depth(0)
                    ->in($current);

                $names = collect(iterator_to_array($children))->map->getFilename();

                return $names->contains($name)
                    ? "$current/$name"
                    : null;
            }, resource_path());

        return isset($found);
    };

    $violations = collect(iterator_to_array($files))->flatMap(
        function (SplFileInfo $file) use ($existsWithItsCase): Collection {
            $static = str($file->getContents())->matchAll('/(?:from|import)\s+[\'"]((?:\.{1,2}\/|@\/)[^\'"]+)[\'"]/');
            $dynamic = str($file->getContents())->matchAll('/import\(\s*[\'"`]((?:\.{1,2}\/|@\/)[^\'"`]+)[\'"`]/');

            return $static->merge($dynamic)
                ->reject(function (string $import): bool {
                    return str($import)->startsWith(['@/actions', '@/routes', '@/wayfinder', '@/lang']);
                })
                ->reject(function (string $import) use ($file, $existsWithItsCase): bool {
                    $start = str($import)->startsWith('@/')
                        ? 'js'
                        : 'js/'.$file->getRelativePath();

                    $beforeVariable = str($import)->before('${');

                    $fromStart = $beforeVariable
                        ->after('@/')
                        ->prepend($start, '/');

                    // The path from resources, with every `..` taken back and the part a variable picks cut off.
                    $segments = $fromStart
                        ->explode('/')
                        ->reduce(function (Collection $path, string $name): Collection {
                            return match ($name) {
                                '', '.' => $path,
                                '..' => $path->slice(0, -1),
                                default => $path->push($name),
                            };
                        }, collect());

                    $path = $segments->implode('/');

                    if (str($import)->contains('${')) {
                        return $beforeVariable->endsWith('/') && $existsWithItsCase($path);
                    }

                    return collect([$path, "$path.ts", "$path.vue", "$path/index.ts"])->contains($existsWithItsCase);
                })
                ->map(fn (string $import): string => $file->getRelativePathname().": $import");
        },
    );

    expect($violations->all())->toBeEmpty($violations->toJson());
});
