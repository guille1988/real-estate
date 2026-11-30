<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Finder\SplFileInfo;

it('resolves every model in a route by its uuid, which the model generates on its own', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $withoutUuid = $models->reject(function (string $model): bool {
        $record = Factory::factoryForModel($model)
            ->createOne();

        $key = $record->getRouteKey();

        return $record->getRouteKeyName() === 'uuid' && is_string($key) && str($key)->isUuid();
    });

    expect($withoutUuid->all())->toBeEmpty();
});

it('declares on every model its own factory', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $withoutItsFactory = $models->reject(function (string $model): bool {
        $reflection = new ReflectionClass($model);

        $factories = collect($reflection->getAttributes(UseFactory::class))
            ->map->getArguments();

        $name = $reflection->getShortName();

        return $factories->all() === [["Database\\Factories\\{$name}Factory"]];
    });

    expect($withoutItsFactory->all())->toBeEmpty();
});

it('declares on every model the table it reads, even when Laravel would guess the same one', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $withoutTable = $models->reject(
        fn (string $model): bool => filled(new ReflectionClass($model)->getAttributes(Table::class)),
    );

    expect($withoutTable->all())->toBeEmpty($withoutTable->toJson());
});

it('keeps the secret columns of every model out of its array and its JSON', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $showingSecrets = $models->filter(function (string $model): bool {
        $record = Factory::factoryForModel($model)
            ->createOne();

        $json = str($record->toJson());

        return collect(Schema::getColumnListing($record->getTable()))
            ->filter(fn (string $column): bool => str($column)->contains(['password', 'token', 'secret']))
            ->contains(function (string $column) use ($record, $json): bool {
                return array_key_exists($column, $record->toArray()) || $json->contains("\"$column\":");
            });
    });

    expect($showingSecrets->all())->toBeEmpty();
});

it('keeps the id and the foreign keys of every model out of its array and its JSON', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $showingKeys = $models->mapWithKeys(function (string $model): array {
        $record = Factory::factoryForModel($model)
            ->createOne();

        $json = str($record->toJson());

        $shown = collect(Schema::getColumnListing($record->getTable()))
            ->filter(fn (string $column): bool => $column === 'id' || str($column)->endsWith('_id'))
            ->filter(function (string $column) use ($record, $json): bool {
                return array_key_exists($column, $record->toArray()) || $json->contains("\"$column\":");
            });

        return [$model => $shown->values()->all()];
    })->filter();

    expect($showingKeys->all())->toBeEmpty($showingKeys->toJson());
});

it('casts every column of the table of every model, and nothing else', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $wrongCasts = $models->mapWithKeys(function (string $model): array {
        $instance = Factory::factoryForModel($model)->newModel();

        // getCasts() would add the id on its own: what is checked is what the model declares.
        $declared = collect((fn (): array => $this->casts())->call($instance))->keys();

        $columns = collect(Schema::getColumnListing($instance->getTable()));

        $wrong = $columns
            ->diff($declared)
            ->merge($declared->diff($columns))
            ->values();

        return [$model => $wrong->all()];
    })->filter();

    expect($wrongCasts->all())->toBeEmpty($wrongCasts->toJson());
});

it('describes every column and every relation of every model as read only', function (): void {
    $models = collect(File::files(base_path('app/Models')))->map(
        /** @return class-string<Model> */
        function (SplFileInfo $file): string {
            $model = str($file->getFilenameWithoutExtension())
                ->prepend('App\\Models\\')
                ->toString();

            throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

            return $model;
        },
    );

    $undocumented = $models->mapWithKeys(function (string $model): array {
        $reflection = new ReflectionClass($model);

        $docComment = str((string) $reflection->getDocComment());

        $readOnly = $docComment->matchAll('/@property-read [^$\n]+ \$(\w+)/');
        $writable = $docComment->matchAll('/@property(?:-write)? [^$\n]+ \$(\w+)/');

        $relations = collect($reflection->getMethods(ReflectionMethod::IS_PUBLIC))
            ->filter(function (ReflectionMethod $method): bool {
                $returnType = $method->getReturnType();

                return $returnType instanceof ReflectionNamedType && is_subclass_of($returnType->getName(), Relation::class);
            })
            ->map->getName();

        $table = Factory::factoryForModel($model)
            ->newModel()
            ->getTable();

        $missing = collect(Schema::getColumnListing($table))
            ->merge($relations)
            ->diff($readOnly)
            ->merge($writable);

        return [$model => $missing->values()->all()];
    })->filter();

    expect($undocumented->all())->toBeEmpty($undocumented->toJson());
});
