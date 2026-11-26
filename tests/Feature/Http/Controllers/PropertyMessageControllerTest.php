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

    expect(PropertyMessage::count())
        ->toBe(1);
})->with(PropertyLocationEnum::cases(), PropertyTypeEnum::cases(), PropertyMessageBudgetEnum::cases());
