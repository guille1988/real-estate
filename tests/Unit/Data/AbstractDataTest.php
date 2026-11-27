<?php

declare(strict_types=1);

use App\Data\AbstractData;
use App\Data\Admin\ChartData;
use App\Models\Property;

/**
 * A data object that only exists for these tests, so they do not depend on the
 * fields of a real one. It is anonymous because a class with a name needs its
 * own file to be autoloaded.
 *
 * @var class-string<AbstractData> $exampleData
 */
$exampleData = new readonly class('a-uuid', false) extends AbstractData
{
    public function __construct(
        public string $property,
        public bool $isDefault,
    ) {}
}::class;

it('reads snake_case keys into the camelCase properties.', function () use ($exampleData): void {
    $data = $exampleData::from([
        'property' => 'a-uuid',
        'is_default' => true,
    ]);

    expect($data->property)->toBe('a-uuid')
        ->and($data->isDefault)->toBeTrue();
});

it('gives the properties back with snake_case keys.', function () use ($exampleData): void {
    $data = $exampleData::from([
        'property' => 'a-uuid',
        'is_default' => true,
    ]);

    expect($data->toArray())->toBe([
        'property' => 'a-uuid',
        'is_default' => true,
    ]);
});

it('refuses a key that is not one of its properties.', function () use ($exampleData): void {
    $exampleData::from([
        'property' => 'a-uuid',
        'is_default' => true,
        'is_admin' => true,
    ]);
})->throws(Error::class, 'Unknown named parameter $isAdmin');

it('refuses input that is missing a property.', function () use ($exampleData): void {
    $exampleData::from(['property' => 'a-uuid']);
})->throws(ArgumentCountError::class);

it('refuses a value of the wrong type.', function () use ($exampleData): void {
    $exampleData::from([
        'property' => 'a-uuid',
        'is_default' => 'yes',
    ]);
})->throws(TypeError::class);

it('keeps a collection as it is, on the way in and on the way out.', function (): void {
    $labels = collect(['Mon 23', 'Tue 24']);
    $counts = collect([3, 0]);

    $data = ChartData::from(['labels' => $labels, 'counts' => $counts]);

    expect($data->labels)->toBe($labels)
        ->and($data->counts)->toBe($counts)
        ->and($data->toArray())->toBe(['labels' => $labels, 'counts' => $counts]);
});

it('keeps a model as it is, on the way in and on the way out.', function (): void {
    $property = Property::factory()
        ->create();

    // No data object of the application holds a model yet, so one is declared here.
    $dataWithModel = new readonly class($property) extends AbstractData
    {
        public function __construct(public Property $featuredProperty) {}
    };

    $data = $dataWithModel::from(['featured_property' => $property]);

    expect($data->featuredProperty)->toBe($property)
        ->and($data->toArray())->toBe(['featured_property' => $property]);
});
