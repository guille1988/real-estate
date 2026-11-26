<?php

declare(strict_types=1);

use App\Data\AbstractData;
use App\Data\Admin\ChartData;
use App\Models\Property;

final readonly class ExampleData extends AbstractData
{
    public function __construct(
        public string $property,
        public bool $isDefault,
    ) {}
}

it('reads snake_case keys into the camelCase properties.', function (): void {
    $data = ExampleData::from([
        'property' => 'a-uuid',
        'is_default' => true,
    ]);

    expect($data->property)->toBe('a-uuid')
        ->and($data->isDefault)->toBeTrue();
});

it('gives the properties back with snake_case keys.', function (): void {
    $data = ExampleData::from([
        'property' => 'a-uuid',
        'is_default' => true,
    ]);

    expect($data->toArray())->toBe([
        'property' => 'a-uuid',
        'is_default' => true,
    ]);
});

it('refuses a key that is not one of its properties.', function (): void {
    ExampleData::from([
        'property' => 'a-uuid',
        'is_default' => true,
        'is_admin' => true,
    ]);
})->throws(Error::class, 'Unknown named parameter $isAdmin');

it('refuses input that is missing a property.', function (): void {
    ExampleData::from(['property' => 'a-uuid']);
})->throws(ArgumentCountError::class);

it('refuses a value of the wrong type.', function (): void {
    ExampleData::from([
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
