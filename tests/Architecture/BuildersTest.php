<?php

declare(strict_types=1);

use App\Data\PropertyData;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\SplFileInfo;

it('makes every public method of a builder return the builder itself', function (): void {
    $violations = collect(File::files(base_path('app/Builders')))->flatMap(function (SplFileInfo $file): Collection {
        $class = str($file->getFilenameWithoutExtension())
            ->prepend('App\\Builders\\')
            ->toString();

        throw_unless(class_exists($class), "The class [$class] does not exist.");

        return collect(new ReflectionClass($class)->getMethods(ReflectionMethod::IS_PUBLIC))
            ->filter(fn (ReflectionMethod $method): bool => $method->getDeclaringClass()->getName() === $class)
            ->reject(function (ReflectionMethod $method): bool {
                $returnType = $method->getReturnType();

                return $returnType instanceof ReflectionNamedType
                    && ($returnType->getName() === 'self' || is_a($returnType->getName(), Builder::class, true));
            })
            ->map(fn (ReflectionMethod $method): string => "$class::{$method->getName()}");
    });

    expect($violations->all())->toBeEmpty($violations->toJson());
});

/*
 * MySQL gives the rows that tie in the order of a page in any order, so the next page could repeat
 * or skip one of them: every listing that is paginated ends its order with the id, which never ties.
 */
it('orders every listing of the panel by the id after the column asked for', function (): void {
    $violations = collect(File::files(base_path('app/Builders')))
        ->filter(fn (SplFileInfo $file): bool => str($file->getContents())->contains('$data->getSort()'))
        ->reject(function (SplFileInfo $file): bool {
            return str($file->getContents())->isMatch('/->orderBy\(\$data->getSort\(\), \$data->getDirection\(\)\)\s*->orderBy\(\'id\'\);/');
        })
        ->map->getFilename()
        ->values();

    expect($violations->all())->toBeEmpty($violations->toJson());
});

it('orders the listings of the site by the id', function (): void {
    $featured = Property::query()
        ->featured()
        ->getQuery()
        ->orders;

    $search = Property::query()
        ->search(PropertyData::from([]))
        ->getQuery()
        ->orders;

    expect($featured)->toBe([['column' => 'id', 'direction' => 'asc']])
        ->and($search)->toBe([['column' => 'id', 'direction' => 'asc']]);
});
