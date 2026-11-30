<?php

declare(strict_types=1);

use App\Exceptions\NotFoundPropertyTypeException;
use App\Models\Amenity;
use App\Models\ContactMessage;
use App\Models\Image;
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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\seed;

it('seeds no made-up record in production and touches no image', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    File::shouldReceive('deleteDirectory', 'copyDirectory')
        ->never();

    app()->detectEnvironment(fn (): string => 'production');

    $instance = app($seeder);

    throw_unless($instance instanceof Seeder, "[$seeder] is not a seeder.");

    $instance->__invoke();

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

it('seeds the made-up records outside production', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($seeder, Seeder::class), "[$seeder] is not a seeder.");
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    Property::factory()
        ->create();

    seed($seeder);

    expect($model::query()->count())->toBeGreaterThan(0);
})->with([
    'amenities' => [AmenitySeeder::class, Amenity::class],
    'pricing details' => [PricingDetailSeeder::class, PricingDetail::class],
    'property messages' => [PropertyMessageSeeder::class, PropertyMessage::class],
    'contact messages' => [ContactMessageSeeder::class, ContactMessage::class],
    'subscribers' => [SubscriberSeeder::class, Subscriber::class],
]);

it('seeds made-up properties, each with its photos and one of them the default', function (): void {
    app(PropertySeeder::class)->seedFillingFactories(2);

    $properties = Property::query()
        ->withCount('images')
        ->get();

    $defaultImages = Image::query()
        ->where('is_default', true)
        ->get();

    expect($properties)->toHaveCount(2);

    $properties->each(function (Property $property) use ($defaultImages): void {
        $defaultImagesOfTheProperty = $defaultImages->where('property_id', $property->id);

        expect($property->images_count)->toBeGreaterThan(1)
            ->and($defaultImagesOfTheProperty)->toHaveCount(1);
    });
});

it('refuses to seed the photos of a folder whose property type does not exist, and creates no property', function (): void {
    $castles = storage_path('app/public/images/castles');

    File::partialMock()
        ->shouldReceive('deleteDirectory', 'copyDirectory')
        ->andReturnTrue();

    File::shouldReceive('directories')
        ->with(storage_path('app/public/images'))
        ->andReturn([$castles]);

    File::shouldReceive('directories')
        ->with($castles)
        ->andReturn(["$castles/a-castle"]);

    expect(fn (): mixed => seed(PropertySeeder::class))
        ->toThrow(NotFoundPropertyTypeException::class)
        ->and(Property::query()->count())
        ->toBe(0);
});
