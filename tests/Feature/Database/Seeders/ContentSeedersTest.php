<?php

declare(strict_types=1);

use App\Models\Client;
use App\Models\Faq;
use App\Models\FaqItem;
use App\Models\OfficeLocation;
use App\Models\Team;
use App\Models\Testimonial;
use Database\Seeders\ClientSeeder;
use Database\Seeders\FaqItemSeeder;
use Database\Seeders\FaqSeeder;
use Database\Seeders\OfficeLocationSeeder;
use Database\Seeders\TeamSeeder;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\seed;

it('seeds the content in production while its table is empty', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($seeder, Seeder::class), "[$seeder] is not a seeder.");
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    app()->detectEnvironment(fn (): string => 'production');

    $instance = app($seeder);

    throw_unless($instance instanceof Seeder, "[$seeder] is not a seeder.");

    $instance->__invoke();

    expect($model::query()->count())->toBeGreaterThan(0);
})->with([
    'the questions' => [FaqSeeder::class, Faq::class],
    'the clients' => [ClientSeeder::class, Client::class],
    'the office locations' => [OfficeLocationSeeder::class, OfficeLocation::class],
]);

it('seeds the answers of every question in production while there are none', function (): void {
    Faq::factory()
        ->create();

    app()->detectEnvironment(fn (): string => 'production');

    app(FaqItemSeeder::class)->__invoke();

    expect(FaqItem::query()->count())->toBeGreaterThan(0);
});

it('keeps in production the content that already exists', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($seeder, Seeder::class), "[$seeder] is not a seeder.");
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    Factory::factoryForModel($model)
        ->create();

    app()->detectEnvironment(fn (): string => 'production');

    $instance = app($seeder);

    throw_unless($instance instanceof Seeder, "[$seeder] is not a seeder.");

    $instance->__invoke();

    expect($model::query()->count())->toBe(1);
})->with([
    'the questions' => [FaqSeeder::class, Faq::class],
    'the answers' => [FaqItemSeeder::class, FaqItem::class],
    'the clients' => [ClientSeeder::class, Client::class],
    'the office locations' => [OfficeLocationSeeder::class, OfficeLocation::class],
    'the team' => [TeamSeeder::class, Team::class],
    'the testimonials' => [TestimonialSeeder::class, Testimonial::class],
]);

it('copies the images and seeds the content in production while its table is empty, without deleting any image', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($seeder, Seeder::class), "[$seeder] is not a seeder.");
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    File::partialMock()
        ->shouldReceive('copyDirectory')
        ->once()
        ->andReturnTrue();

    File::shouldReceive('deleteDirectory')
        ->never();

    app()->detectEnvironment(fn (): string => 'production');

    $instance = app($seeder);

    throw_unless($instance instanceof Seeder, "[$seeder] is not a seeder.");

    $instance->__invoke();

    expect($model::query()->count())->toBeGreaterThan(0);
})->with([
    'the team' => [TeamSeeder::class, Team::class],
    'the testimonials' => [TestimonialSeeder::class, Testimonial::class],
]);

it('seeds the content again outside production, replacing its images', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($seeder, Seeder::class), "[$seeder] is not a seeder.");
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    File::partialMock()
        ->shouldReceive('deleteDirectory')
        ->once()
        ->andReturnTrue();

    File::shouldReceive('copyDirectory')
        ->once()
        ->andReturnTrue();

    seed($seeder);

    expect($model::query()->count())->toBeGreaterThan(0);
})->with([
    'the team' => [TeamSeeder::class, Team::class],
    'the testimonials' => [TestimonialSeeder::class, Testimonial::class],
]);

it('seeds the content outside production', function (string $seeder, string $model): void {
    throw_unless(is_subclass_of($seeder, Seeder::class), "[$seeder] is not a seeder.");
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    Faq::factory()
        ->create();

    seed($seeder);

    expect($model::query()->count())->toBeGreaterThan(1);
})->with([
    'the questions' => [FaqSeeder::class, Faq::class],
    'the answers' => [FaqItemSeeder::class, FaqItem::class],
    'the clients' => [ClientSeeder::class, Client::class],
    'the office locations' => [OfficeLocationSeeder::class, OfficeLocation::class],
]);
