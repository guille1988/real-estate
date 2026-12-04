<?php

declare(strict_types=1);

use App\Enums\CookieEnum;
use App\Enums\LocaleEnum;
use App\Enums\PageEnum;
use App\Enums\PricingDetailCategoryEnum;
use App\Enums\PropertyAreaRangeEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyTypeEnum;
use App\Http\Resources\IndexPropertyResource;
use App\Models\Amenity;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\travel;
use function Pest\Laravel\withUnencryptedCookie;

it('indexes properties', function (): void {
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

    get(route('properties.index'))
        ->assertInertia(function (Assert $page) use ($propertyPageResponse): void {
            $component = $page->component(PageEnum::Properties->value);

            foreach ($propertyPageResponse as $key => $count) {
                $component->has($key, $count);
            }
        });
});

it('shows twenty properties per page', function (): void {
    $perPage = 20;

    Property::factory($perPage + 10)
        ->create()
        ->each(function (Property $property): void {
            Image::factory()
                ->default()
                ->create(['property_id' => $property->id]);
        });

    get(route('properties.index', ['page' => 1]))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', $perPage);
        });
});

it('shows only the properties whose title or caption has the searched text', function (): void {
    $byTitle = Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'A house in the Hills', 'caption' => 'Quiet place']);

    $byCaption = Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'Sea view flat', 'caption' => 'Close to the hills']);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'Downtown loft', 'caption' => 'Near the station']);

    get(route('properties.index', ['search' => 'hills']))
        ->assertInertia(function (Assert $page) use ($byTitle, $byCaption): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 2)
                ->where('properties.data.0.uuid', $byTitle->uuid)
                ->where('properties.data.1.uuid', $byCaption->uuid);
        });
});

it('takes a wildcard of LIKE in the searched text as the character itself', function (string $wildcard): void {
    $withWildcard = Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'A house 100%_new', 'caption' => 'Quiet place']);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'Downtown loft', 'caption' => 'Near the station']);

    get(route('properties.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('shows only the properties of the searched location', function (PropertyLocationEnum $location): void {
    $otherLocation = collect(PropertyLocationEnum::cases())
        ->first(fn (PropertyLocationEnum $case): bool => $case !== $location);

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['location' => $location]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['location' => $otherLocation]);

    get(route('properties.index', ['location' => $location->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with(PropertyLocationEnum::cases());

it('shows only the properties of the searched type', function (PropertyTypeEnum $type): void {
    $otherType = collect(PropertyTypeEnum::cases())
        ->first(fn (PropertyTypeEnum $case): bool => $case !== $type);

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['type' => $type]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['type' => $otherType]);

    get(route('properties.index', ['type' => $type->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with(PropertyTypeEnum::cases());

it('shows only the properties inside the searched price range', function (PropertyPriceRangeEnum $range): void {
    $lowestPrice = $range->collect()->firstOrFail();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['price' => fake()->numberBetween(...$range->toArray())]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['price' => $lowestPrice - 1]);

    get(route('properties.index', ['price' => $range->value]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with(PropertyPriceRangeEnum::cases());

it('leaves out the properties above the top of a closed price range', function (PropertyPriceRangeEnum $range): void {
    $highestPrice = $range
        ->collect()
        ->reverse()
        ->firstOrFail();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['price' => $highestPrice]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['price' => $highestPrice + 1]);

    get(route('properties.index', ['price' => $range->value]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with(function (): array {
    return collect(PropertyPriceRangeEnum::cases())
        ->filter(fn (PropertyPriceRangeEnum $range): bool => $range->collect()->count() > 1)
        ->values()
        ->all();
});

it('rejects a price range that is written wrong', function (string $price): void {
    get(route('properties.index', ['price' => $price]))
        ->assertSessionHasErrors('price');
})->with([
    '100000/300000',
    '100000-',
    '300000-100000',
    'plus-plus',
]);

it('shows only the properties inside the searched area range', function (PropertyAreaRangeEnum $range): void {
    $smallestArea = $range->collect()->firstOrFail();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['area' => fake()->numberBetween(...$range->toArray())]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['area' => $smallestArea - 1]);

    get(route('properties.index', ['area' => $range->value]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with(PropertyAreaRangeEnum::cases());

it('leaves out the properties above the top of a closed area range', function (PropertyAreaRangeEnum $range): void {
    $largestArea = $range
        ->collect()
        ->reverse()
        ->firstOrFail();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['area' => $largestArea]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['area' => $largestArea + 1]);

    get(route('properties.index', ['area' => $range->value]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with(function (): array {
    return collect(PropertyAreaRangeEnum::cases())
        ->filter(fn (PropertyAreaRangeEnum $range): bool => $range->collect()->count() > 1)
        ->values()
        ->all();
});

it('rejects an area range that is written wrong', function (string $area): void {
    get(route('properties.index', ['area' => $area]))
        ->assertSessionHasErrors('area');
})->with([
    '500/1000',
    '500-',
    '1000-500',
    'plus-plus',
]);

it('shows only the featured or only the not featured properties, as searched', function (bool $isFeatured): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->create(['is_featured' => $isFeatured]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['is_featured' => ! $isFeatured]);

    get(route('properties.index', ['is_featured' => $isFeatured]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $property->uuid);
        });
})->with([true, false]);

it("doesn't show a property if the property doesn't have images", function (): void {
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

    get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it("doesn't show a property if the property doesn't have amenities", function (): void {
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

    get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it("doesn't show a property if the property doesn't have pricing details", function (): void {
    $property = Property::factory()
        ->create();

    Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    Image::factory(8)
        ->create(['property_id' => $property->id]);

    Amenity::factory(8)
        ->create(['property_id' => $property->id]);

    get(route('properties.show', $property->uuid))
        ->assertForbidden();
});

it('submits an inquiry', function (array $data): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    post(route('properties.inquiries', $property), $data)
        ->assertRedirect();

    $stored = collect($data)
        ->except(['terms_agreed', 'captcha_token'])
        ->all();

    $inquiry = $property->inquiries()
        ->sole()
        ->toArray();

    expect($inquiry)->toMatchArray($stored);
})->with([
    'a short message' => [
        [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()
                ->unique()
                ->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'message' => fake()->realText(),
            'terms_agreed' => true,
            'captcha_token' => 'a-token',
        ],
    ],
    'a message as long as the form accepts' => [
        [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()
                ->unique()
                ->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'message' => str('a')
                ->repeat(2000)
                ->toString(),
            'terms_agreed' => true,
            'captcha_token' => 'a-token',
        ],
    ],
]);

it('sends the filters back as the frontend writes them', function (): void {
    Property::factory()
        ->create(['location' => PropertyLocationEnum::NewYork, 'is_featured' => true]);

    get(route('properties.index', ['location' => 'newYork', 'isFeatured' => 1]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->where('filters.location', 'newYork')
                ->where('filters.isFeatured', true);
        });
});

it('renders the properties page without filters of rooms when there are no properties', function (): void {
    get(route('properties.index'))
        ->assertOk()
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::Properties->value)
                ->has('properties.data', 0)
                ->has('bedrooms', 0)
                ->has('bathrooms', 0);
        });
});

it('keeps in the cache a page of properties that exists', function (): void {
    Property::factory()
        ->create();

    get(route('properties.index'))
        ->assertOk();

    expect(propertiesCache()->has('properties'))->toBeTrue();
});

it('keeps nothing in the cache for a search by text', function (): void {
    Property::factory()
        ->create(['title' => 'Alpha House']);

    get(route('properties.index', ['search' => 'Alpha']))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 1));

    expect(propertiesCache()->has('properties_search:Alpha'))->toBeFalse();
});

it('keeps nothing in the cache for a page of properties that does not exist', function (): void {
    Property::factory()
        ->create();

    get(route('properties.index', ['page' => 999]))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 0));

    expect(propertiesCache()->has('properties_page:999'))->toBeFalse();
});

it('rejects a page beyond the hundred thousand', function (): void {
    get(route('properties.index', ['page' => 100001]))
        ->assertSessionHasErrors('page');
});

it('keeps the options of the rooms in the cache only once a property exists', function (): void {
    $key = 'bedrooms_range_'.app()->getLocale();

    get(route('properties.index'))
        ->assertOk();

    expect(propertiesCache()->has($key))->toBeFalse();

    Property::factory()
        ->create(['bedrooms' => 2]);

    get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('bedrooms', 2));

    expect(propertiesCache()->has($key))->toBeTrue();
});

it('keeps the page of properties in the cache as its resources, each with its model', function (): void {
    Property::factory()
        ->create();

    get(route('properties.index'))
        ->assertOk();

    $cachedProperties = propertiesCache()->get('properties');

    throw_unless($cachedProperties instanceof LengthAwarePaginator, 'The properties are not cached as a page.');

    expect($cachedProperties->items())->toContainOnlyInstancesOf(IndexPropertyResource::class);
});

it('answers a page of properties from the cache until it expires, four hours later', function (): void {
    $property = Property::factory()
        ->create();

    get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 1));

    // Deleted without going through the panel, which is what empties the cache.
    $property->delete();

    get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 1));

    travel(4)->hours();
    travel(1)->seconds();

    get(route('properties.index'))
        ->assertInertia(fn (Assert $page): Assert => $page->has('properties.data', 0));
});

it('rejects an inquiry whose email is longer than two hundred characters', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    post(route('properties.inquiries', $property), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => $email,
        'phone' => '+1 555 0100',
        'terms_agreed' => true,
        'captcha_token' => 'a-token',
    ])->assertSessionHasErrors('email');

    expect($property->inquiries()->count())->toBe(0);
});

it('refuses an inquiry for a property the public site does not show', function (): void {
    $property = Property::factory()
        ->create();

    post(route('properties.inquiries', $property), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'terms_agreed' => true,
    ])->assertForbidden();

    expect($property->inquiries()->count())->toBe(0);
});

it('refuses an inquiry whose terms are not accepted', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    post(route('properties.inquiries', $property), [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()->safeEmail(),
        'phone' => fake()->phoneNumber(),
        'message' => fake()->realText(),
        'terms_agreed' => false,
        'captcha_token' => 'a-token',
    ])->assertSessionHasErrors('terms_agreed');

    expect($property->inquiries()->count())
        ->toBe(0);
});

it('sends the properties so the carousel can load them one page after another', function (): void {
    Property::factory(21)
        ->has(Image::factory()->default())
        ->create();

    $page = get(route('properties.index'))
        ->viewData('page');

    expect(data_get($page, 'scrollProps.properties'))
        ->toMatchArray([
            'pageName' => 'page',
            'previousPage' => null,
            'currentPage' => 1,
            'nextPage' => 2,
        ]);
});

it('keeps a property in the cache once per language, with its area and its prices written in that language', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyCosts]))
        ->create();

    $categoryIn = function (LocaleEnum $locale): string {
        return __('enums.pricing_detail_categories.monthly_costs', locale: $locale->value);
    };

    foreach ([LocaleEnum::Spanish, LocaleEnum::English] as $locale) {
        withUnencryptedCookie(CookieEnum::Locale->toFrontend(), $locale->toFrontend())
            ->get(route('properties.show', $property->uuid))
            ->assertInertia(function (Assert $page) use ($categoryIn, $locale): void {
                $page->where('property.pricingDetails.0.category', $categoryIn($locale));
            });
    }
});

it('tells the frontend which pricing detail shows a word instead of a price', function (int $price, bool $hasPrice): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory()->state(['category' => PricingDetailCategoryEnum::MonthlyExpenses, 'price' => $price]))
        ->create();

    get(route('properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($hasPrice): void {
            $page->where('property.pricingDetails.0.details.0.hasPrice', $hasPrice);
        });
})->with([
    'a price' => [1500, true],
    'no price' => [0, false],
]);
