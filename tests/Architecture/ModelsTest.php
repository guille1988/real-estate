<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Every model of the application.
 *
 * @return Collection<int, class-string<Model>>
 */
function everyModel(): Collection
{
    $models = collect(File::files(base_path('app/Models')))
        ->map(
            /** @return class-string<Model> */
            function (SplFileInfo $file): string {
                $model = str($file->getFilenameWithoutExtension())->prepend('App\\Models\\')->toString();

                throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

                return $model;
            },
        );

    throw_if($models->isEmpty(), 'No model was found.');

    return $models;
}

it('resolves every model in a route by its uuid, which the model generates on its own.', function (): void {
    $withoutUuid = everyModel()->reject(function (string $model): bool {
        $record = Factory::factoryForModel($model)
            ->createOne();

        $key = $record->getRouteKey();

        return $record->getRouteKeyName() === 'uuid' && is_string($key) && str($key)->isUuid();
    });

    expect($withoutUuid->all())->toBeEmpty();
});

it('declares on every model its own factory.', function (): void {
    $withoutItsFactory = everyModel()->reject(function (string $model): bool {
        $reflection = new ReflectionClass($model);

        $factories = collect($reflection->getAttributes(UseFactory::class))
            ->map(fn (ReflectionAttribute $attribute): array => $attribute->getArguments());

        $name = $reflection->getShortName();

        return $factories->all() === [["Database\\Factories\\{$name}Factory"]];
    });

    expect($withoutItsFactory->all())->toBeEmpty();
});

it('keeps the secret columns of every model out of its array and its JSON.', function (): void {
    $showingSecrets = everyModel()->filter(function (string $model): bool {
        $record = Factory::factoryForModel($model)
            ->createOne();

        $json = str($record->toJson());

        return collect(Schema::getColumnListing($record->getTable()))
            ->filter(fn (string $column): bool => str($column)->contains(['password', 'token', 'secret']))
            ->contains(fn (string $column): bool => array_key_exists($column, $record->toArray()) || $json->contains("\"$column\":"));
    });

    expect($showingSecrets->all())->toBeEmpty();
});
