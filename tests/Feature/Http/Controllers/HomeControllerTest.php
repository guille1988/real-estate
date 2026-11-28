<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Models\Faq;
use App\Models\FaqItem;
use App\Models\Image;
use App\Models\Property;
use App\Models\Testimonial;
use Inertia\Testing\AssertableInertia as Assert;

it('shows only the featured properties on the home page.', function (): void {
    $featured = Property::factory()
        ->has(Image::factory()->default())
        ->featured()
        ->create();

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['is_featured' => false]);

    $this->get(route('home'))
        ->assertInertia(function (Assert $page) use ($featured): void {
            $page->component(PageEnum::Home->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $featured->uuid);
        });
});

it('shows twenty featured properties per page.', function (): void {
    $perPage = 20;

    Property::factory($perPage + 10)
        ->featured()
        ->create()
        ->each(function (Property $property): void {
            Image::factory()
                ->default()
                ->create(['property_id' => $property->id]);
        });

    $this->get(route('home', ['page' => 1]))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::Home->value)
                ->has('properties.data', $perPage);
        });
});

it('renders testimonials on home page.', function (string $key): void {
    $testimonials = Testimonial::factory(4)
        ->create();

    $this->get(route('home'))
        ->assertInertia(function (Assert $page) use ($key, $testimonials): void {
            $page->component(PageEnum::Home->value)
                ->has($key, $testimonials->count());
        });
})->with(['testimonials']);

it('renders frequently asked questions with respective items on home page.', function (string $key, string $field): void {
    Faq::factory($count = 4)
        ->create()
        ->each(function (Faq $faq) use ($count): void {
            FaqItem::factory($count)
                ->create(['faq_id' => $faq->id]);
        });

    $this->get(route('home'))
        ->assertInertia(function (Assert $page) use ($key, $count, $field): void {
            $field = str($field)
                ->camel()
                ->toString();

            foreach (range(0, $count - 1) as $index) {
                $page->component(PageEnum::Home->value)
                    ->has($key, $count)
                    ->has("$key.$index.$field", $count);
            }
        });
})->with(['faq'], ['faq_items']);

it('keeps nothing in the cache for a page of featured properties that does not exist.', function (): void {
    $this->get(route('home', ['page' => 999]))
        ->assertOk();

    expect(propertiesCache()->has('featured_properties_page:999'))->toBeFalse();
});

it('rejects a page beyond the hundred thousand.', function (): void {
    $this->get(route('home', ['page' => 100001]))
        ->assertSessionHasErrors('page');
});

it('sends the featured properties so the carousel can load them one page after another.', function (): void {
    Property::factory(21)
        ->featured()
        ->has(Image::factory()->default())
        ->create();

    $page = $this->get(route('home'))
        ->viewData('page');

    expect(data_get($page, 'scrollProps.properties'))
        ->toMatchArray([
            'pageName' => 'page',
            'previousPage' => null,
            'currentPage' => 1,
            'nextPage' => 2,
        ]);
});
