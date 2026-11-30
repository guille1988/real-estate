<?php

declare(strict_types=1);

use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyRoomEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\PropertyMessage;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\post;

it('saves a message with every location, type of property and budget', function (string $field, BackedEnum $case, string $sent): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $data = [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()
            ->unique()
            ->safeEmail(),
        'phone' => fake()->phoneNumber(),
        'location' => collect(PropertyLocationEnum::cases())
            ->random()
            ->toFrontend(),
        'property_type' => collect(PropertyTypeEnum::cases())
            ->random()
            ->toFrontend(),
        'budget' => collect(PropertyMessageBudgetEnum::cases())->random()->value,
        'bedrooms' => fake()->numberBetween(1, 4),
        'bathrooms' => fake()->numberBetween(1, 4),
        'message' => fake()->realText(),
        'terms_agreed' => true,
        'captcha_token' => 'a-token',
        $field => $sent,
    ];

    post(route('properties.messages'), $data)
        ->assertRedirect();

    assertDatabaseHas(PropertyMessage::class, [$field => $case->value]);
})->with(fn (): array => [
    ...array_map(function (PropertyLocationEnum $case): array {
        return ['location', $case, $case->toFrontend()];
    }, PropertyLocationEnum::cases()),
    ...array_map(function (PropertyTypeEnum $case): array {
        return ['property_type', $case, $case->toFrontend()];
    }, PropertyTypeEnum::cases()),
    ...array_map(function (PropertyMessageBudgetEnum $case): array {
        return ['budget', $case, $case->value];
    }, PropertyMessageBudgetEnum::cases()),
]);

it('rejects an email longer than two hundred characters', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    post(route('properties.messages'), [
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
        'captcha_token' => 'a-token',
    ])->assertSessionHasErrors('email');

    expect(PropertyMessage::query()->count())->toBe(0);
});

it('refuses more bedrooms or bathrooms than a property can have', function (PropertyRoomEnum $room): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $validMessage = [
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
        'captcha_token' => 'a-token',
    ];

    post(route('properties.messages'), [...$validMessage, $room->value => 11])
        ->assertSessionHasErrors($room->value);

    expect(PropertyMessage::query()->count())->toBe(0);
})->with(PropertyRoomEnum::cases());

it('refuses a message whose terms are not accepted', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    post(route('properties.messages'), [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()->safeEmail(),
        'phone' => fake()->phoneNumber(),
        'location' => PropertyLocationEnum::Austin->toFrontend(),
        'property_type' => PropertyTypeEnum::Apartment->toFrontend(),
        'budget' => PropertyMessageBudgetEnum::Under100000->value,
        'bedrooms' => 2,
        'bathrooms' => 2,
        'message' => fake()->realText(),
        'terms_agreed' => false,
        'captcha_token' => 'a-token',
    ])
        ->assertSessionHasErrors('terms_agreed');

    expect(PropertyMessage::query()->count())
        ->toBe(0);
});
