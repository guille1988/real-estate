<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

arch('a validation rule is used only by the form requests, which receive it in rules()')
    ->expect('App\Rules')
    ->toOnlyBeUsedIn('App\Http\Requests');

it('never builds a validation rule with new: rules() receives it as a parameter', function (): void {
    $rules = collect(File::files(app_path('Rules')))
        ->map->getFilenameWithoutExtension();

    $violations = collect([app_path(), base_path('tests')])
        ->flatMap(fn (string $folder): array => File::allFiles($folder))
        ->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'php')
        ->filter(function (SplFileInfo $file) use ($rules): bool {
            $contents = $file->getContents();

            return $rules->contains(fn (string $rule): bool => str($contents)->contains("new $rule"));
        })
        ->map->getRelativePathname()
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
