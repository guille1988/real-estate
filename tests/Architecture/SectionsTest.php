<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;

// A link to a section whose id no component has leaves the visitor at the top of the page.
it('gives every section a link can point at an element with its id', function (): void {
    $sections = str(File::get(resource_path('js/lib/section.ts')))
        ->matchAll("/\['([a-z-]+)'\]:/");

    $components = Finder::create()
        ->files()
        ->in(resource_path('js/components'))
        ->name('*.vue');

    $contents = collect(iterator_to_array($components))
        ->map->getContents()
        ->implode("\n");

    $withoutId = $sections
        ->reject(fn (string $section): bool => str($contents)->contains("id=\"$section\""))
        ->values();

    expect($sections)->not->toBeEmpty()
        ->and($withoutId->all())->toBeEmpty($withoutId->toJson());
});
