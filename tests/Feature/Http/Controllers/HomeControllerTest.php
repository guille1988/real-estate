<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Enums\PageEnum;
use App\Models\Image;
use App\Models\Property;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\get;

it('shows only the featured properties on the home page', function (): void {
    $featured = Property::factory()
        ->has(Image::factory()->default())
        ->featured()
        ->create();

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['is_featured' => false]);

    get(route('home'))
        ->assertInertia(function (Assert $page) use ($featured): void {
            $page->component(PageEnum::Home->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $featured->uuid);
        });
});

it('shows twenty featured properties per page', function (): void {
    $perPage = 20;

    Property::factory($perPage + 10)
        ->featured()
        ->create()
        ->each(function (Property $property): void {
            Image::factory()
                ->default()
                ->create(['property_id' => $property->id]);
        });

    get(route('home', ['page' => 1]))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::Home->value)
                ->has('properties.data', $perPage);
        });
});

it('sends the photo of every person of the testimonials, under the key the testimonials give each one', function (): void {
    $people = collect((array) trans()->get('testimonials'))
        ->keys();

    get(route('home'))
        ->assertInertia(function (Assert $page) use ($people): void {
            $page->component(PageEnum::Home->value)
                ->has('testimonialPhotos', $people->count());

            $people->each(function (int|string $person) use ($page): void {
                $key = str((string) $person)
                    ->camel()
                    ->toString();

                $page->where("testimonialPhotos.$key", AssetEnum::from((string) $person)->getUrl());
            });
        });
});

it('keeps nothing in the cache for a page of featured properties that does not exist', function (): void {
    get(route('home', ['page' => 999]))
        ->assertOk();

    expect(propertiesCache()->has('featured_properties_page:999'))->toBeFalse();
});

it('rejects a page beyond the hundred thousand', function (): void {
    get(route('home', ['page' => 100001]))
        ->assertSessionHasErrors('page');
});

it('sends the featured properties so the carousel can load them one page after another', function (): void {
    Property::factory(21)
        ->featured()
        ->has(Image::factory()->default())
        ->create();

    $page = get(route('home'))
        ->viewData('page');

    expect(data_get($page, 'scrollProps.properties'))
        ->toMatchArray([
            'pageName' => 'page',
            'previousPage' => null,
            'currentPage' => 1,
            'nextPage' => 2,
        ]);
});
