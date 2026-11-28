<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * Every model of the application, by its short name.
 *
 * @return array<string, array{string}>
 */
function everyModel(): array
{
    return collect(glob(dirname(__DIR__, 2).'/app/Models/*.php') ?: [])
        ->mapWithKeys(fn (string $path): array => [basename($path, '.php') => ['App\\Models\\'.basename($path, '.php')]])
        ->toArray();
}

it('resolves each model in a route by its uuid, which the model generates on its own.', function (string $model): void {
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    $record = Factory::factoryForModel($model)
        ->createOne();

    expect($record->getRouteKeyName())
        ->toBe('uuid')
        ->and($record->getRouteKey())
        ->toBeUuid();
})->with(everyModel());

it('declares on each model its own factory.', function (string $model): void {
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    $name = new ReflectionClass($model)
        ->getShortName();

    $factories = array_map(
        fn (ReflectionAttribute $attribute): array => $attribute->getArguments(),
        new ReflectionClass($model)->getAttributes(UseFactory::class),
    );

    expect($factories)
        ->toBe([["Database\\Factories\\{$name}Factory"]]);
})->with(everyModel());

it('keeps the secret columns of each model out of its array and its JSON.', function (string $model): void {
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    $record = Factory::factoryForModel($model)
        ->createOne();

    $secretColumns = collect(Schema::getColumnListing($record->getTable()))
        ->filter(fn (string $column): bool => str($column)->contains(['password', 'token', 'secret']));

    expect($secretColumns->intersect(array_keys($record->toArray())))
        ->toBeEmpty()
        ->and($secretColumns->intersect(array_keys((array) json_decode($record->toJson(), true))))
        ->toBeEmpty();
})->with(everyModel());
