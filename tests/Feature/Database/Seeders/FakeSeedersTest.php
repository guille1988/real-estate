<?php

declare(strict_types=1);

use App\Models\Amenity;
use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\PropertyMessage;
use App\Models\Subscriber;
use Database\Seeders\AmenitySeeder;
use Database\Seeders\ContactMessageSeeder;
use Database\Seeders\InquirySeeder;
use Database\Seeders\PricingDetailSeeder;
use Database\Seeders\PropertyMessageSeeder;
use Database\Seeders\PropertySeeder;
use Database\Seeders\SubscriberSeeder;
use Illuminate\Support\Facades\File;

it('seeds no made-up record in production and touches no image.', function (string $seeder, string $model): void {
    File::shouldReceive('deleteDirectory', 'copyDirectory')
        ->never();

    app()->detectEnvironment(fn (): string => 'production');

    app($seeder)->__invoke();

    expect($model::query()->count())->toBe(0);
})->with([
    'properties' => [PropertySeeder::class, Property::class],
    'amenities' => [AmenitySeeder::class, Amenity::class],
    'pricing details' => [PricingDetailSeeder::class, PricingDetail::class],
    'property messages' => [PropertyMessageSeeder::class, PropertyMessage::class],
    'inquiries' => [InquirySeeder::class, Inquiry::class],
    'contact messages' => [ContactMessageSeeder::class, ContactMessage::class],
    'subscribers' => [SubscriberSeeder::class, Subscriber::class],
]);

it('seeds the made-up records outside production.', function (string $seeder, string $model): void {
    Property::factory()
        ->create();

    $this->seed($seeder);

    expect($model::query()->count())->toBeGreaterThan(0);
})->with([
    'amenities' => [AmenitySeeder::class, Amenity::class],
    'pricing details' => [PricingDetailSeeder::class, PricingDetail::class],
    'property messages' => [PropertyMessageSeeder::class, PropertyMessage::class],
    'contact messages' => [ContactMessageSeeder::class, ContactMessage::class],
    'subscribers' => [SubscriberSeeder::class, Subscriber::class],
]);
