<?php

declare(strict_types=1);

use App\Actions\GetRangeOfMax;
use App\Enums\PropertyRoomEnum;
use App\Models\Property;

it('get ranges with bedrooms and bathrooms.', function (PropertyRoomEnum $room): void {
    Property::factory(3)
        ->create();

    Property::factory()
        ->featured()
        ->create([$room->value => 8]);

    $result = $this->app->make(GetRangeOfMax::class)->execute($room);

    $highest = $result->reverse()->firstOrFail();

    expect($highest->label)->toBe('Eight')
        ->and($highest->value)->toBe(8)
        ->and($result)->toHaveCount(8);

})->with(PropertyRoomEnum::cases());

it('returns no options when there are no properties.', function (PropertyRoomEnum $room): void {
    $result = $this->app->make(GetRangeOfMax::class)->execute($room);

    expect($result)->toBeEmpty();
})->with(PropertyRoomEnum::cases());

it('offers the options again once the first property exists.', function (): void {
    $action = $this->app->make(GetRangeOfMax::class);

    $action->execute(PropertyRoomEnum::Bedrooms);

    Property::factory()
        ->create([PropertyRoomEnum::Bedrooms->value => 2]);

    expect($action->execute(PropertyRoomEnum::Bedrooms)->toArray())->toBe([
        ['label' => 'One', 'value' => 1],
        ['label' => 'Two', 'value' => 2],
    ]);
});
