<?php

declare(strict_types=1);

use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\PropertyMessage;

it('submits property message form.', function (PropertyLocationEnum $location, PropertyTypeEnum $propertyType, PropertyMessageBudgetEnum $budget): void {
    $data = [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()->unique()->safeEmail(),
        'phone' => fake()->phoneNumber(),
        'location' => $location->toFrontend(),
        'property_type' => $propertyType->toFrontend(),
        'budget' => $budget->value,
        'bedrooms' => fake()->numberBetween(1, 4),
        'bathrooms' => fake()->numberBetween(1, 4),
        'message' => fake()->realText(),
        'terms_agreed' => true,
    ];

    $this->post(route('properties.messages'), $data)
        ->assertRedirect();

    expect(PropertyMessage::query()->count())
        ->toBe(1);
})->with(PropertyLocationEnum::cases(), PropertyTypeEnum::cases(), PropertyMessageBudgetEnum::cases());

it('rejects an email longer than two hundred characters.', function (): void {
    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    $this->post(route('properties.messages'), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => $email,
        'phone' => '+1 555 0100',
        'location' => PropertyLocationEnum::NewYork->toFrontend(),
        'property_type' => PropertyTypeEnum::House->toFrontend(),
        'budget' => PropertyMessageBudgetEnum::Under100000->value,
        'bedrooms' => 2,
        'bathrooms' => 1,
        'terms_agreed' => true,
    ])->assertSessionHasErrors('email');

    expect(PropertyMessage::query()->count())->toBe(0);
});

it('refuses more bedrooms or bathrooms than a property can have.', function (string $field): void {
    $this->post(route('properties.messages'), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'location' => PropertyLocationEnum::Austin->toFrontend(),
        'property_type' => PropertyTypeEnum::House->toFrontend(),
        'budget' => PropertyMessageBudgetEnum::Under100000->toFrontend(),
        'bedrooms' => 2,
        'bathrooms' => 1,
        'terms_agreed' => true,
        $field => 11,
    ])->assertSessionHasErrors($field);

    expect(PropertyMessage::query()->count())->toBe(0);
})->with(['bedrooms', 'bathrooms']);
