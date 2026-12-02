<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\PricingDetailCategoryEnum;
use App\Enums\SortDirectionEnum;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\from;
use function Pest\Laravel\post;

it('shows the pricing details', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory($perPage = 7)
        ->create();

    actingAs($user)
        ->get(route('admin.pricing-details.index'))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails')
                ->has('pricingDetails.data', $perPage);
        });
});

it('shows the requested page of pricing details', function (): void {
    $perPage = 7;

    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory($perPage + 1)
        ->create();

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails.data', 1);
        });
});

it('shows only the pricing details whose name has the searched text', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory()
        ->create(['name' => 'AdminTest Alpha']);

    PricingDetail::factory()
        ->create(['name' => 'AdminTest Beta']);

    PricingDetail::factory()
        ->create(['name' => 'Gamma']);

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails.data', 2);
        });
});

it('takes a wildcard of LIKE in the searched name as the character itself', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = PricingDetail::factory()
        ->create(['name' => 'Fee 100%_off']);

    PricingDetail::factory()
        ->create(['name' => 'Gamma']);

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails.data', 1)
                ->where('pricingDetails.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('shows only the pricing details of the properties whose title has the searched text', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create(['title' => 'AdminTest Alpha']);

    PricingDetail::factory(2)
        ->for($property)
        ->create();

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['search' => 'Admin']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails.data', 2);
        });
});

it('takes a wildcard of LIKE in the searched property title as the character itself', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = PricingDetail::factory()
        ->for(Property::factory()->state(['title' => 'A house 100%_new']))
        ->create(['name' => 'Gamma']);

    PricingDetail::factory()
        ->for(Property::factory()->state(['title' => 'Cozy Cabin']))
        ->create(['name' => 'Delta']);

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails.data', 1)
                ->where('pricingDetails.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('shows only the pricing details of the requested category', function (PricingDetailCategoryEnum $category): void {
    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory(2)
        ->create(['category' => $category]);

    $oppositeCategory = collect(PricingDetailCategoryEnum::cases())
        ->first(fn (PricingDetailCategoryEnum $other): bool => $other !== $category);

    PricingDetail::factory()
        ->create(['category' => $oppositeCategory]);

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['category' => $category->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->has('pricingDetails.data', 2);
        });
})->with(function (): array {
    return PricingDetailCategoryEnum::cases();
});

it('orders the pricing details by price ascending', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory()
        ->create(['price' => 100]);

    PricingDetail::factory()
        ->create(['price' => 300]);

    PricingDetail::factory()
        ->create(['price' => 200]);

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['sort' => 'price', 'direction' => SortDirectionEnum::Asc->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->where('pricingDetails.data.0.price', '$1.00')
                ->where('pricingDetails.data.1.price', '$2.00')
                ->where('pricingDetails.data.2.price', '$3.00');
        });
});

it('orders the pricing details by price descending', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory()
        ->create(['price' => 100]);

    PricingDetail::factory()
        ->create(['price' => 300]);

    PricingDetail::factory()
        ->create(['price' => 200]);

    actingAs($user)
        ->get(route('admin.pricing-details.index', ['sort' => 'price', 'direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->where('pricingDetails.data.0.price', '$3.00')
                ->where('pricingDetails.data.1.price', '$2.00')
                ->where('pricingDetails.data.2.price', '$1.00');
        });
});

it('shows the create page with the categories and the properties', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.pricing-details.create'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsCreate->value)
                ->has('categories')
                ->has('properties');
        });
});

it('shows a pricing detail', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetail = PricingDetail::factory()
        ->create();

    actingAs($user)
        ->get(route('admin.pricing-details.show', $pricingDetail->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsShow->value)
                ->has('pricingDetail');
        });
});

it('shows, instead of a price of zero, the special price of the category of the pricing detail', function (PricingDetailCategoryEnum $category): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetail = PricingDetail::factory()
        ->withoutPrice()
        ->create(['category' => $category]);

    actingAs($user)
        ->get(route('admin.pricing-details.show', $pricingDetail->uuid))
        ->assertInertia(function (Assert $page) use ($category): void {
            $page->component(PageEnum::AdminPricingDetailsShow->value)
                ->where('pricingDetail.price', $category->getSpecialPrice());
        });
})->with(PricingDetailCategoryEnum::cases());

it('edits a pricing detail', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetail = PricingDetail::factory()
        ->create();

    actingAs($user)
        ->get(route('admin.pricing-details.edit', $pricingDetail->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsEdit->value)
                ->has('pricingDetail')
                ->has('categories')
                ->has('properties');
        });
});

it('stores pricing details successfully and clears cache', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $payload = [
        'property' => $property->uuid,
        'category' => PricingDetailCategoryEnum::MonthlyCosts->toFrontend(),
        'pricing_details' => [
            [
                'name' => 'Test name one',
                'description' => 'Test description one',
                'price' => 100,
            ],
            [
                'name' => 'Test name two',
                'description' => 'Test description two',
                'price' => 200,
            ],
        ],
    ];

    from(route('admin.pricing-details.create'))
        ->actingAs($user)
        ->post(route('admin.pricing-details.store'), $payload)
        ->assertRedirect(route('admin.pricing-details.create'));

    $details = $property->pricingDetails()->get();

    $categories = $details
        ->pluck('category')
        ->unique();

    expect($details)
        ->toHaveCount(2)
        ->and($categories->first())
        ->toBe(PricingDetailCategoryEnum::MonthlyCosts);
});

it('requires authentication to store pricing details', function (): void {
    $property = Property::factory()
        ->create();

    $payload = [
        'property' => $property->uuid,
        'category' => PricingDetailCategoryEnum::MonthlyCosts->toFrontend(),
        'pricing_details' => [
            [
                'name' => 'Test name one',
                'description' => 'Test description one',
                'price' => 100,
            ],
        ],
    ];

    post(route('admin.pricing-details.store'), $payload)
        ->assertRedirect(route('admin.login.create'));
});

it('updates a pricing detail', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $pricingDetail = PricingDetail::factory()
        ->create();

    actingAs($user)
        ->put(route('admin.pricing-details.update', $pricingDetail->uuid), [
            'property' => $property->uuid,
            'name' => 'Test name.',
            'category' => PricingDetailCategoryEnum::MonthlyCosts->toFrontend(),
            'price' => 888888,
            'description' => 'Test description.',
        ])
        ->assertRedirectBack();

    $pricingDetail->refresh();

    expect($pricingDetail->name)
        ->toBe('Test name.')
        ->and($pricingDetail->category)
        ->toBe(PricingDetailCategoryEnum::MonthlyCosts)
        ->and($pricingDetail->property_id)
        ->toBe($property->id)
        ->and($pricingDetail->price)
        ->toBe(888888)
        ->and($pricingDetail->description)
        ->toBe('Test description.');
});

it('deletes a pricing detail', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetail = PricingDetail::factory()
        ->create();

    actingAs($user)
        ->delete(route('admin.pricing-details.destroy', $pricingDetail->uuid))
        ->assertRedirectBack();

    assertModelMissing($pricingDetail);
});

it('bulks delete pricing details', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetails = PricingDetail::factory(2)
        ->create();

    actingAs($user)
        ->post(
            route('admin.pricing-details.bulk-delete'),
            ['uuids' => $pricingDetails->pluck('uuid')->all()],
        )->assertRedirectBack();

    $pricingDetails->each(function (PricingDetail $pricingDetail): void {
        assertModelMissing($pricingDetail);
    });
});

it('sends the category of a pricing detail as the frontend writes it', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PricingDetail::factory()
        ->create(['category' => PricingDetailCategoryEnum::MonthlyCosts]);

    actingAs($user)
        ->get(route('admin.pricing-details.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPricingDetailsIndex->value)
                ->where('pricingDetails.data.0.category', 'monthlyCosts')
                ->where('categories.1.value', 'monthlyCosts');
        });
});

it('says which pricing detail of the list each error is about', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.pricing-details.store'), [
            'property' => $property->uuid,
            'category' => PricingDetailCategoryEnum::MonthlyCosts->toFrontend(),
            'pricing_details' => [
                ['name' => 'Property taxes', 'description' => 'Paid every month', 'price' => 100],
                ['name' => '', 'description' => 'Paid every month', 'price' => 'free'],
            ],
        ])
        ->assertSessionHasErrors([
            'pricing_details.1.name' => 'The name of the 2nd pricing detail field is required.',
            'pricing_details.1.price' => 'The price of the 2nd pricing detail field must be an integer.',
        ]);
});

it('empties the cache of the site when a pricing detail is deleted', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetail = PricingDetail::factory()
        ->create();

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    actingAs($user)
        ->delete(route('admin.pricing-details.destroy', $pricingDetail->uuid))
        ->assertRedirect();

    expect(propertiesCache()->has('properties'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions the public site has cached');
});

it('empties the cache of the site when several pricing details are deleted at once', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $pricingDetails = PricingDetail::factory(2)
        ->create();

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    actingAs($user)
        ->post(route('admin.pricing-details.bulk-delete'), ['uuids' => $pricingDetails->pluck('uuid')->all()])
        ->assertRedirect();

    expect(propertiesCache()->has('properties'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions the public site has cached');
});

it('refuses to store a pricing detail whose price is outside the range the edition accepts', function (int $price): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.pricing-details.store'), [
            'property' => $property->uuid,
            'category' => PricingDetailCategoryEnum::MonthlyCosts->toFrontend(),
            'pricing_details' => [
                ['name' => 'Property taxes', 'description' => 'Paid every month', 'price' => $price],
            ],
        ])
        ->assertSessionHasErrors('pricing_details.0.price');

    expect(PricingDetail::query()->count())->toBe(0);
})->with([
    'zero' => [0],
    'above one hundred million' => [100_000_001],
    'more than the column holds' => [99_999_999_999],
]);

it('stores none of the pricing details of a form when one of them fails, so sending it again repeats none', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    // The second pricing detail fails as a lost connection to the database would.
    $created = 0;

    PricingDetail::creating(function () use (&$created): void {
        throw_if(++$created === 2, RuntimeException::class, 'The pricing detail could not be saved.');
    });

    actingAs($user)
        ->post(route('admin.pricing-details.store'), [
            'property' => $property->uuid,
            'category' => PricingDetailCategoryEnum::MonthlyCosts->toFrontend(),
            'pricing_details' => [
                ['name' => 'Property taxes', 'description' => 'Paid every month', 'price' => 100],
                ['name' => 'Insurance', 'description' => 'Paid every year', 'price' => 200],
            ],
        ])
        ->assertServerError();

    expect($property->pricingDetails()->exists())->toBeFalse();
});
