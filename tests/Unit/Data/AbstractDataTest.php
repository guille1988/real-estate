<?php

declare(strict_types=1);

use App\Data\PropertyInquireData;

it('reads snake_case keys into the camelCase properties.', function (): void {
    $data = PropertyInquireData::from([
        'property_uuid' => 'a-uuid',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'message' => null,
        'terms_agreed' => true,
    ]);

    expect($data->propertyUuid)->toBe('a-uuid')
        ->and($data->firstName)->toBe('Ada')
        ->and($data->termsAgreed)->toBeTrue();
});

it('gives the properties back with snake_case keys.', function (): void {
    $data = PropertyInquireData::from([
        'property_uuid' => 'a-uuid',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'message' => null,
        'terms_agreed' => true,
    ]);

    expect($data->toArray())->toBe([
        'property_uuid' => 'a-uuid',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'message' => null,
        'terms_agreed' => true,
    ]);
});

it('refuses a key that is not one of its properties.', function (): void {
    PropertyInquireData::from([
        'property_uuid' => 'a-uuid',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'message' => null,
        'terms_agreed' => true,
        'is_admin' => true,
    ]);
})->throws(Error::class, 'Unknown named parameter $isAdmin');

it('refuses input that is missing a property.', function (): void {
    PropertyInquireData::from(['first_name' => 'Ada']);
})->throws(ArgumentCountError::class);

it('refuses a value of the wrong type.', function (): void {
    PropertyInquireData::from([
        'property_uuid' => 'a-uuid',
        'first_name' => 123,
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'message' => null,
        'terms_agreed' => true,
    ]);
})->throws(TypeError::class);
