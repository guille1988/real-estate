<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

/*
 * An action keeps nothing from one call to the next, so it is readonly, and nothing extends it. One that
 * keeps a fixed value of its own in a property with a default is not, because a readonly property cannot
 * have a default.
 */
it('makes every action final, and readonly unless it keeps a fixed value of its own', function (): void {
    $violations = collect(File::files(app_path('Actions')))
        ->map(fn (SplFileInfo $file): string => 'App\\Actions\\'.$file->getFilenameWithoutExtension())
        ->reject(function (string $class): bool {
            throw_unless(class_exists($class), "The class [$class] does not exist.");

            $reflection = new ReflectionClass($class);

            $keepsAFixedValue = collect($reflection->getProperties())->contains->hasDefaultValue();

            return $reflection->isFinal() && ($reflection->isReadOnly() || $keepsAFixedValue);
        })
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});
