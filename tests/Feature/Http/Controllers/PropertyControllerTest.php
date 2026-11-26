<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\PricingDetailCategoryEnum;
use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\Amenity;
use App\Models\Faq;
use App\Models\FaqItem;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use Inertia\Testing\AssertableInertia as Assert;

it('indexes properties.', function (): void {
    Property::factory($propertyCount = 10)
        ->create()
        ->each(function (Property $property): void {
            Image::factory()
                ->default()
                ->create(['property_id' => $property->id]);
        });

    $propertyPageResponse = [
        'properties.data' => $propertyCount,
        'areas' => PropertyAreaRangeEnum::toResponse()->count(),
        'locations' => PropertyLocationEnum::toResponse()->count(),
        'prices' => PropertyPriceRangeEnum::toResponse()->count(),
        'types' => PropertyTypeEnum::toResponse()->count(),
        'budgets' => PropertyMessageBudgetEnum::toResponse()->count(),
    ];

    $this->get(route('properties.index'))
        ->assertInertia(function (Assert $page) use ($propertyPageResponse): void {
            $component = $page->component(PageEnum::Properties->value);

            foreach ($propertyPageResponse as $key => $count) {
                $component->has($key, $count);
            }
        });
});

it('works with pagination.', function (): void {
    $perPage = 20;

    Property::factory($perPage + 10)
        ->create()
        ->each(function (Property $property): void {
            Image::factory()
                ->default()
                ->create(['property_id' => $property->id]);
        });

    $this->get(route('properties.index', ['page' => 1]))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', $perPage);
        });
});

it('works searching for a property.', function (string $title): void {
    $propertyOne = Property::factory()
        ->create([
            'title' => "$title one",
        ]);

    $propertyTwo = Property::factory()
        ->create([
            'title' => "$title two",
        ]);

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyOne->id]);

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyTwo->id]);

    $this->get(route('properties.index', ['search' => $title]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 2);
        });
})->with(['Test']);

it('works searching for a property by location.', function (PropertyLocationEnum $location): void {
    $propertyOne = Property::factory()
        ->create(compact('location'));

    $propertyTwo = Property::factory()
        ->create(compact('location'));

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyOne->id]);

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyTwo->id]);

    $this->get(route('properties.index', ['location' => $location->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 2);
        });
})->with(PropertyLocationEnum::cases());

it('works searching for a property by type.', function (PropertyTypeEnum $type): void {
    $propertyOne = Property::factory()
        ->create(compact('type'));

    $propertyTwo = Property::factory()
        ->create(compact('type'));

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyOne->id]);

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyTwo->id]);

    $this->get(route('properties.index', ['type' => $type->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 2);
        });
})->with(PropertyTypeEnum::cases());

it('works searching for a property by price range.', function (PropertyPriceRangeEnum $range): void {
    $price = fake()->numberBetween(...$range->toArray());

    $property = Property::factory()
        ->create(compact('price'));

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    $this->get(route('properties.index', ['price' => $range->value]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1);
        });
})->with(PropertyPriceRangeEnum::cases());

it("doesn't work by price range if the query string is invalid.", function (string $price): void {
    $this->get(route('properties.index', compact('price')))
        ->assertSessionHasErrors('price');
})->with([
    '100000/300000',
    '100000-',
    '300000-100000',
    'plus-plus',
]);

it('works searching for a property by area range.', function (PropertyAreaRangeEnum $range): void {
    $area = fake()->numberBetween(...$range->toArray());

    $property = Property::factory()
        ->create(compact('area'));

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    $this->get(route('properties.index', ['area' => $range->value]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1);
        });
})->with(PropertyAreaRangeEnum::cases());

it("doesn't work by area range if the query string is invalid.", function (string $area): void {
    $this->get(route('properties.index', compact('area')))
        ->assertSessionHasErrors('area');
})->with([
    '500/1000',
    '500-',
    '1000-500',
    'plus-plus',
]);

it('works searching for a property by featured.', function (bool $isFeatured): void {
    $propertyOne = Property::factory()
        ->create(['is_featured' => $isFeatured]);

    $propertyTwo = Property::factory()
        ->create(['is_featured' => $isFeatured]);

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyOne->id]);

    Image::factory()
        ->default()
        ->create(['property_id' => $propertyTwo->id]);

    $this->get(route('properties.index', ['is_featured' => $isFeatured]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 2);
        });
})->with([true, false]);

it('works showing a specific property.', function (): void {
    $property = Property::factory()
        ->create();

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    Image::factory(8)
        ->create(['property_id' => $property->id]);

    Amenity::factory(8)
        ->create(['property_id' => $property->id]);

    collect(PricingDetailCategoryEnum::cases())
        ->each(function (PricingDetailCategoryEnum $category) use ($property): void {
            PricingDetail::factory(4)
                ->create([
                    'category' => $category,
                    'property_id' => $property->id,
                ]);
        });

    Faq::factory($count = 4)
        ->create()
        ->each(function (Faq $faq) use ($count): void {
            FaqItem::factory($count)
                ->create(['faq_id' => $faq->id]);
        });

    $this->get(route('properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::PropertyDetails->value)
                ->has('property');

            foreach (range(0, $count - 1) as $index) {
                $page->component(PageEnum::PropertyDetails->value)
                    ->has('faq', $count)
                    ->has("faq.$index.faqItems", $count);
            }
        });
});

it("doesn't show a property if the property doesn't have images.", function (): void {
    $property = Property::factory()
        ->create();

    Amenity::factory(8)
        ->create(['property_id' => $property->id]);

    collect(PricingDetailCategoryEnum::cases())
        ->each(function (PricingDetailCategoryEnum $category) use ($property): void {
            PricingDetail::factory(4)
                ->create([
                    'category' => $category,
                    'property_id' => $property->id,
                ]);
        });

    $this->get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it("doesn't show a property if the property doesn't have amenities.", function (): void {
    $property = Property::factory()
        ->create();

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    Image::factory(8)
        ->create(['property_id' => $property->id]);

    collect(PricingDetailCategoryEnum::cases())
        ->each(function (PricingDetailCategoryEnum $category) use ($property): void {
            PricingDetail::factory(4)
                ->create([
                    'category' => $category,
                    'property_id' => $property->id,
                ]);
        });

    $this->get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it("doesn't show a property if the property doesn't have pricing details.", function (): void {
    $property = Property::factory()
        ->create();

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    Image::factory(8)
        ->create(['property_id' => $property->id]);

    Amenity::factory(8)
        ->create(['property_id' => $property->id]);

    $this->get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it('submits an inquiry.', function (array $data): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    $this->post(route('properties.inquiries', $property), $data)
        ->assertRedirect();

    expect($property->fresh()->inquiries->count())
        ->toBe(1);
})->with([
    [
        [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'message' => fake()->realText(),
            'terms_agreed' => true,
        ],
    ],
]);

it('sends the filters back as the frontend writes them.', function (): void {
    Property::factory()
        ->create(['location' => PropertyLocationEnum::NewYork, 'is_featured' => true]);

    $this->get(route('properties.index', ['location' => 'newYork', 'isFeatured' => 1]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->where('filters.location', 'newYork')
                ->where('filters.isFeatured', true);
        });
});

it('renders the properties page without filters of rooms when there are no properties.', function (): void {
    $this->get(route('properties.index'))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 0)
                ->has('bedrooms', 0)
                ->has('bathrooms', 0);
        });
});

it('keeps in the cache a page of properties that exists.', function (): void {
    Property::factory()
        ->create();

    $this->get(route('properties.index'))
        ->assertOk();

    expect(propertiesCache()->has('properties'))->toBeTrue();
});

it('keeps nothing in the cache for a search by text.', function (): void {
    Property::factory()
        ->create(['title' => 'Alpha House']);

    $this->get(route('properties.index', ['search' => 'Alpha']))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 1));

    expect(propertiesCache()->has('properties_search:Alpha'))->toBeFalse();
});

it('keeps nothing in the cache for a page of properties that does not exist.', function (): void {
    Property::factory()
        ->create();

    $this->get(route('properties.index', ['page' => 999]))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 0));

    expect(propertiesCache()->has('properties_page:999'))->toBeFalse();
});

it('rejects a page beyond the hundred thousand.', function (): void {
    $this->get(route('properties.index', ['page' => 100001]))
        ->assertSessionHasErrors('page');
});

it('keeps the options of the rooms in the cache only once a property exists.', function (): void {
    $this->get(route('properties.index'))
        ->assertOk();

    expect(propertiesCache()->has('bedrooms_range'))->toBeFalse();

    Property::factory()
        ->create(['bedrooms' => 2]);

    $this->get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('bedrooms', 2));

    expect(propertiesCache()->has('bedrooms_range'))->toBeTrue();
});

it('keeps the resolved records in the cache, not the models.', function (): void {
    Property::factory()
        ->create();

    $this->get(route('properties.index'))
        ->assertOk();

    expect(propertiesCache()->get('properties')->items())->each->toBeArray();
});

it('answers a page of properties from the cache until it expires, four hours later.', function (): void {
    $property = Property::factory()
        ->create();

    $this->get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 1));

    // Deleted without going through the panel, which is what empties the cache.
    $property->delete();

    $this->get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 1));

    $this->travel(4)->hours();
    $this->travel(1)->seconds();

    $this->get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 0));
});

it('rejects an inquiry whose email is longer than two hundred characters.', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    $this->post(route('properties.inquiries', $property), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => $email,
        'phone' => '+1 555 0100',
        'terms_agreed' => true,
    ])->assertSessionHasErrors('email');

    expect($property->inquiries()->count())->toBe(0);
});

it('refuses an inquiry for a property the public site does not show.', function (): void {
    $property = Property::factory()
        ->create();

    $this->post(route('properties.inquiries', $property), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'terms_agreed' => true,
    ])->assertForbidden();

    expect($property->inquiries()->count())->toBe(0);
});
