<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Amenity;
use App\Models\Property;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertModelMissing;

it('shows the amenities', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value);
        });
});

it('shows the requested page of amenities', function (): void {
    $perPage = 7;

    $user = User::factory()
        ->admin()
        ->create();

    Amenity::factory($perPage + 1)->create();

    actingAs($user)
        ->get(route('admin.amenities.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 1);
        });
});

it('validates page query string', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.index', ['page' => 'abc']))
        ->assertSessionHasErrors('page');
});

it('shows only the amenities whose description has the searched text', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Amenity::factory()
        ->create(['description' => 'AdminTest Alpha']);

    Amenity::factory()
        ->create(['description' => 'AdminTest Beta']);

    Amenity::factory()
        ->create(['description' => 'Gamma']);

    actingAs($user)
        ->get(route('admin.amenities.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2);
        });
});

it('takes a wildcard of LIKE in the searched description as the character itself', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = Amenity::factory()
        ->create(['description' => 'Pool 100%_heated']);

    Amenity::factory()
        ->create(['description' => 'Gamma']);

    actingAs($user)
        ->get(route('admin.amenities.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 1)
                ->where('amenities.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('orders by default id asc when sort is not provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Amenity::factory()
        ->create(['description' => 'Zeta']);

    $second = Amenity::factory()
        ->create(['description' => 'Alpha']);

    actingAs($user)
        ->get(route('admin.amenities.index'))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $first->uuid)
                ->where('amenities.data.1.uuid', $second->uuid);
        });
});

it('orders by id desc when direction is provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Amenity::factory()
        ->create(['description' => 'Zeta']);

    $second = Amenity::factory()
        ->create(['description' => 'Alpha']);

    actingAs($user)
        ->get(route('admin.amenities.index', ['direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $second->uuid)
                ->where('amenities.data.1.uuid', $first->uuid);
        });
});

it('validates direction query string', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.index', ['direction' => 'down']))
        ->assertSessionHasErrors('direction');
});

it('validates sort query string', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.index', ['sort' => 'id']))
        ->assertSessionHasErrors('sort');
});

it('orders by description asc when sort is provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = Amenity::factory()
        ->create(['description' => 'Zeta']);

    $alpha = Amenity::factory()
        ->create(['description' => 'Alpha']);

    actingAs($user)
        ->get(route('admin.amenities.index', ['sort' => 'description']))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $alpha->uuid)
                ->where('amenities.data.1.uuid', $zeta->uuid);
        });
});

it('orders by description desc when sort and direction are provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = Amenity::factory()
        ->create(['description' => 'Zeta']);

    $alpha = Amenity::factory()
        ->create(['description' => 'Alpha']);

    actingAs($user)
        ->get(route('admin.amenities.index', [
            'sort' => 'description',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $zeta->uuid)
                ->where('amenities.data.1.uuid', $alpha->uuid);
        });
});

it('searches, orders and pages the amenities at the same time', function (): void {
    $perPage = 7;

    $user = User::factory()
        ->admin()
        ->create();

    Amenity::factory()
        ->create(['description' => 'AdminTest 1']);

    Amenity::factory()
        ->create(['description' => 'AdminTest 2']);

    Amenity::factory($perPage)
        ->create(['description' => 'Other']);

    actingAs($user)
        ->get(route('admin.amenities.index', [
            'search' => 'AdminTest',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
            'page' => 1,
        ]))->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2);
        });
});

it('orders by createdAt asc when sort is provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $newer = Amenity::factory()
        ->create([
            'description' => 'Newer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    $older = Amenity::factory()
        ->create([
            'description' => 'Older',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

    actingAs($user)
        ->get(route('admin.amenities.index', ['sort' => 'createdAt']))
        ->assertInertia(function (Assert $page) use ($older, $newer): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $older->uuid)
                ->where('amenities.data.1.uuid', $newer->uuid);
        });
});

it('orders by createdAt desc when sort and direction are provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $newer = Amenity::factory()
        ->create([
            'description' => 'Newer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    $older = Amenity::factory()
        ->create([
            'description' => 'Older',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

    actingAs($user)
        ->get(route('admin.amenities.index', [
            'sort' => 'createdAt',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($older, $newer): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $newer->uuid)
                ->where('amenities.data.1.uuid', $older->uuid);
        });
});

it('orders by updatedAt asc when sort is provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $moreRecentUpdate = Amenity::factory()
        ->create([
            'description' => 'More Recent',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDay(),
        ]);

    $lessRecentUpdate = Amenity::factory()
        ->create([
            'description' => 'Less Recent',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

    actingAs($user)
        ->get(route('admin.amenities.index', ['sort' => 'updatedAt']))
        ->assertInertia(function (Assert $page) use ($lessRecentUpdate, $moreRecentUpdate): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $lessRecentUpdate->uuid)
                ->where('amenities.data.1.uuid', $moreRecentUpdate->uuid);
        });
});

it('orders by updatedAt desc when sort and direction are provided', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $moreRecentUpdate = Amenity::factory()
        ->create([
            'description' => 'More Recent',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDay(),
        ]);

    $lessRecentUpdate = Amenity::factory()
        ->create([
            'description' => 'Less Recent',
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(3),
        ]);

    actingAs($user)
        ->get(route('admin.amenities.index', [
            'sort' => 'updatedAt',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($lessRecentUpdate, $moreRecentUpdate): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 2)
                ->where('amenities.data.0.uuid', $moreRecentUpdate->uuid)
                ->where('amenities.data.1.uuid', $lessRecentUpdate->uuid);
        });
});

it('searches by property title when search matches related property', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $matchingProperty = Property::factory()
        ->create([
            'title' => 'AdminTest Sunny House',
        ]);

    Amenity::factory()
        ->create([
            'description' => 'Does not contain term',
            'property_id' => $matchingProperty->id,
        ]);

    $otherProperty = Property::factory()
        ->create([
            'title' => 'Cozy Cabin',
        ]);

    Amenity::factory()
        ->create([
            'description' => 'Also without keyword',
            'property_id' => $otherProperty->id,
        ]);

    actingAs($user)
        ->get(route('admin.amenities.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 1);
        });
});

it('takes a wildcard of LIKE in the searched property title as the character itself', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = Amenity::factory()
        ->for(Property::factory()->state(['title' => 'A house 100%_new']))
        ->create(['description' => 'Gamma']);

    Amenity::factory()
        ->for(Property::factory()->state(['title' => 'Cozy Cabin']))
        ->create(['description' => 'Delta']);

    actingAs($user)
        ->get(route('admin.amenities.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminAmenitiesIndex->value)
                ->has('amenities.data', 1)
                ->where('amenities.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('shows create page of amenities', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.create'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesCreate->value)
                ->has('properties');
        });
});

it('stores an amenity', function (string $description): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $descriptions = ["$description A", "$description B", "$description C"];

    actingAs($user)
        ->post(route('admin.amenities.store'), [
            'property' => $property->uuid,
            'amenities' => array_map(fn (string $text): array => ['description' => $text], $descriptions),
        ])
        ->assertRedirectBack();

    $saved = Amenity::query()
        ->whereBelongsTo($property)
        ->pluck('description');

    expect($saved->all())
        ->toEqualCanonicalizing($descriptions);

})->with([
    'Test description one',
    'Test description two',
    'Test description three',
]);

it('shows an amenity', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenity = Amenity::factory()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.show', $amenity->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesShow->value)
                ->has('amenity');
        });
});

it('edits an amenity', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenity = Amenity::factory()
        ->create();

    actingAs($user)
        ->get(route('admin.amenities.edit', $amenity->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminAmenitiesEdit->value)
                ->has('amenity')
                ->has('properties');
        });
});

it('updates an amenity', function (string $description): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenity = Amenity::factory()
        ->create();

    $property = Property::factory()
        ->create();

    $data = [
        'property' => $property->uuid,
        'description' => $description,
    ];

    actingAs($user)
        ->put(route('admin.amenities.update', $amenity->uuid), $data)
        ->assertRedirectBack();

    $freshAmenity = $amenity->refresh();

    expect($freshAmenity->description)
        ->toBe($description)
        ->and($freshAmenity->property_id)
        ->toBe($property->id);
})->with(['Test description one', 'Test description two', 'Test description three']);

it('deletes an amenity', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenity = Amenity::factory()
        ->create();

    actingAs($user)
        ->delete(route('admin.amenities.destroy', $amenity->uuid))
        ->assertRedirectBack();

    assertModelMissing($amenity);
});

it('bulks delete amenities', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenities = Amenity::factory(2)
        ->create();

    actingAs($user)
        ->post(
            route('admin.amenities.bulk-delete'),
            ['uuids' => $amenities->pluck('uuid')->all()],
        )->assertRedirectBack();

    $amenities->each(function (Amenity $amenity): void {
        assertModelMissing($amenity);
    });
});

it('says which amenity of the list each error is about', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.amenities.store'), [
            'property' => $property->uuid,
            'amenities' => [
                ['description' => 'Swimming pool'],
                ['description' => ''],
            ],
        ])
        ->assertSessionHasErrors(['amenities.1.description' => 'The description of the 2nd amenity field is required.']);
});

it('empties the cache of the site when an amenity is deleted', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenity = Amenity::factory()
        ->create();

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    actingAs($user)
        ->delete(route('admin.amenities.destroy', $amenity->uuid))
        ->assertRedirect();

    expect(propertiesCache()->has('properties'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions the public site has cached');
});

it('empties the cache of the site when several amenities are deleted at once', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $amenitys = Amenity::factory(2)
        ->create();

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    actingAs($user)
        ->post(route('admin.amenities.bulk-delete'), ['uuids' => $amenitys->pluck('uuid')->all()])
        ->assertRedirect();

    expect(propertiesCache()->has('properties'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions the public site has cached');
});

it('stores none of the amenities of a form when one of them fails, so sending it again repeats none', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    // The second amenity fails as a lost connection to the database would.
    $created = 0;

    Amenity::creating(function () use (&$created): void {
        throw_if(++$created === 2, RuntimeException::class, 'The amenity could not be saved.');
    });

    actingAs($user)
        ->post(route('admin.amenities.store'), [
            'property' => $property->uuid,
            'amenities' => [
                ['description' => 'Private dock'],
                ['description' => 'Swimming pool'],
            ],
        ])
        ->assertServerError();

    expect($property->amenities()->exists())->toBeFalse();
});
