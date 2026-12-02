<?php

declare(strict_types=1);

use Symfony\Component\Finder\Finder;
use Symfony\Component\Finder\SplFileInfo;

it('declares every v-model of a component with defineModel(), never with a prop and an emit written by hand', function (): void {
    $components = Finder::create()
        ->files()
        ->in(resource_path('js'))
        ->name('*.vue');

    $violations = collect(iterator_to_array($components))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->contains("emit('update:modelValue'"))
        ->map->getRelativePathname()
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
