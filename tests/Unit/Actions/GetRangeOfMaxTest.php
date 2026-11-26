<?php

declare(strict_types=1);

use App\Actions\GetRangeOfMax;
use App\Models\Property;

it("doesn't get range with invalid fields.", function (): void {
    $this->app->make(GetRangeOfMax::class)->execute('invalid');
})->throws(
    InvalidArgumentException::class,
    'The field invalid is not permitted.'
);

it('get ranges with bedrooms and bathrooms.', function (string $field): void {
    Property::factory(3)
        ->create();

    Property::factory()
        ->featured()
        ->create([$field => $max = 8]);

    $result = $this->app->make(GetRangeOfMax::class)->execute($field);

    expect($result->last()->label)->toBe('Eight')
        ->and($result->last()->value)->toBe(8)
        ->and($result)->toHaveCount(8);

})->with(['bathrooms', 'bedrooms']);

it('returns no options when there are no properties.', function (string $field): void {
    $result = $this->app->make(GetRangeOfMax::class)->execute($field);

    expect($result)->toBeEmpty();
})->with(['bathrooms', 'bedrooms']);

it('offers the options again once the first property exists.', function (): void {
    $action = $this->app->make(GetRangeOfMax::class);

    $action->execute('bedrooms');

    Property::factory()
        ->create(['bedrooms' => 2]);

    expect($action->execute('bedrooms')->map->toArray()->toArray())->toBe([
        ['label' => 'One', 'value' => 1],
        ['label' => 'Two', 'value' => 2],
    ]);
});
