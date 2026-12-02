<?php

declare(strict_types=1);

use App\Enums\ImageQualityEnum;
use App\Enums\PageEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyPriceRangeEnum;
use App\Enums\PropertyRoomEnum;
use App\Enums\PropertyTypeEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Amenity;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;

it('shows the properties with the options of the filters', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 7)
        ->create();

    actingAs($user)
        ->get(route('admin.properties.index'))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count)
                ->has('types')
                ->has('bathrooms')
                ->has('bedrooms');
        });
});

it('shows the requested page of properties', function (): void {
    $perPage = 7;

    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($perPage + 1)->create();

    actingAs($user)
        ->get(route('admin.properties.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', 1);
        });
});

it('shows only the properties whose title has the searched text', function (): void {
    $cases = ['alpha, beta'];

    $user = User::factory()
        ->admin()
        ->create();

    foreach ($cases as $title) {
        Property::factory()
            ->create(['title' => "AdminTest $title"]);
    }

    Property::factory()
        ->create(['title' => 'Gamma']);

    actingAs($user)
        ->get(route('admin.properties.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page) use ($cases): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', count($cases));
        });
});

it('takes a wildcard of LIKE in the searched text as the character itself', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = Property::factory()
        ->create(['title' => 'A house 100%_new']);

    Property::factory()
        ->create(['title' => 'Gamma']);

    actingAs($user)
        ->get(route('admin.properties.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', 1)
                ->where('properties.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('shows only the properties with the requested bathrooms', function (int $bathrooms): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 2)
        ->create(['bathrooms' => $bathrooms]);

    Property::factory()
        ->create(['bathrooms' => $bathrooms + 1]);

    actingAs($user)
        ->get(route('admin.properties.index', ['bathrooms' => $bathrooms]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count);
        });
})->with([1, 2]);

it('shows only the properties with the requested bedrooms', function (int $bedrooms): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 2)
        ->create(['bedrooms' => $bedrooms]);

    Property::factory()
        ->create(['bedrooms' => $bedrooms + 1]);

    actingAs($user)
        ->get(route('admin.properties.index', ['bedrooms' => $bedrooms]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count);
        });
})->with([1, 3]);

it('shows only the properties of the requested type', function (PropertyTypeEnum $type): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 2)
        ->create(['type' => $type]);

    $otherType = collect(PropertyTypeEnum::cases())->first(fn (PropertyTypeEnum $case): bool => $case !== $type);

    Property::factory()
        ->create(['type' => $otherType]);

    actingAs($user)
        ->get(route('admin.properties.index', ['type' => $type->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count);
        });
})->with(PropertyTypeEnum::cases());

it('shows only the properties of the requested location', function (PropertyLocationEnum $location): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 2)
        ->create(['location' => $location]);

    Property::factory()
        ->create(['location' => PropertyLocationEnum::Charlotte]);

    actingAs($user)
        ->get(route('admin.properties.index', ['location' => $location->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count);
        });
})->with([PropertyLocationEnum::Austin, PropertyLocationEnum::Miami]);

it('shows only the featured properties when asked', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 2)
        ->create(['is_featured' => true]);

    Property::factory()
        ->create(['is_featured' => false]);

    actingAs($user)
        ->get(route('admin.properties.index', ['is_featured' => true]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count);
        });
});

it('shows only the properties that are not featured when asked', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 2)
        ->create(['is_featured' => false]);

    Property::factory()
        ->create(['is_featured' => true]);

    actingAs($user)
        ->get(route('admin.properties.index', ['is_featured' => false]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->has('properties.data', $count);
        });
});

it('orders the properties by title ascending', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory()
        ->create(['title' => 'Zeta']);

    Property::factory()
        ->create(['title' => 'Alpha']);

    Property::factory()
        ->create(['title' => 'Omega']);

    actingAs($user)
        ->get(route('admin.properties.index', ['sort' => 'title', 'direction' => SortDirectionEnum::Asc->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->where('properties.data.0.title', 'Alpha')
                ->where('properties.data.1.title', 'Omega')
                ->where('properties.data.2.title', 'Zeta');
        });
});

it('orders the properties by price descending', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory()
        ->create(['price' => 100]);

    Property::factory()
        ->create(['price' => 300]);

    Property::factory()
        ->create(['price' => 200]);

    actingAs($user)
        ->get(route('admin.properties.index', ['sort' => 'price', 'direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->where('properties.data.0.price', '$300')
                ->where('properties.data.1.price', '$200')
                ->where('properties.data.2.price', '$100');
        });
});

it('shows the create page with the types and the locations', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.properties.create'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesCreate->value)
                ->has('types')
                ->has('locations');
        });
});

it('shows the edit page with the property, the types and the locations', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->get(route('admin.properties.edit', ['property' => $property]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesEdit->value)
                ->has('types')
                ->has('locations')
                ->has('property');
        });
});

it('shows a property', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->get(route('admin.properties.show', ['property' => $property]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesShow->value)
                ->has('property');
        });
});

it('stores a property', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $data = Property::factory()
        ->make(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork])
        ->toArray();

    actingAs($user)
        ->post(route('admin.properties.store'), [
            ...$data,
            'type' => PropertyTypeEnum::House->toFrontend(),
            'location' => PropertyLocationEnum::NewYork->toFrontend(),
        ])
        ->assertRedirectBack();

    assertDatabaseHas(Property::class, $data);
});

it('updates a property', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $data = Property::factory()
        ->make(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork])
        ->toArray();

    actingAs($user)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$data,
            'type' => PropertyTypeEnum::House->toFrontend(),
            'location' => PropertyLocationEnum::NewYork->toFrontend(),
        ])
        ->assertRedirectBack();

    $property->refresh();

    $sent = collect($data)->except(['type', 'location']);

    expect($property->except(['id', 'uuid', 'created_at', 'updated_at', 'type', 'location']))
        ->toEqual($sent->all())
        ->and($property->type)
        ->toBe(PropertyTypeEnum::House)
        ->and($property->location)
        ->toBe(PropertyLocationEnum::NewYork);
});

it('destroys a property together with its records and its folder of photos', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $folderPath = $property->getFolderPath();

    $defaultImage = Image::factory()
        ->default()
        ->for($property)
        ->create();

    $imageOne = Image::factory()
        ->notDefault()
        ->for($property)
        ->create();

    $imageTwo = Image::factory()
        ->notDefault()
        ->for($property)
        ->create();

    foreach ([$defaultImage, $imageOne, $imageTwo] as $image) {
        Storage::disk('images')
            ->put($image->getFilePath(ImageQualityEnum::Low), 'photo');
    }

    $amenityOne = Amenity::factory()
        ->for($property)
        ->create();

    $amenityTwo = Amenity::factory()
        ->for($property)
        ->create();

    $pricingDetailOne = PricingDetail::factory()
        ->for($property)
        ->create();

    $pricingDetailTwo = PricingDetail::factory()
        ->for($property)
        ->create();

    actingAs($user)
        ->delete(route('admin.properties.destroy', ['property' => $property->uuid]))
        ->assertRedirectBack();

    $missingModels = [
        $property,
        $defaultImage,
        $imageOne,
        $imageTwo,
        $amenityOne,
        $amenityTwo,
        $pricingDetailOne,
        $pricingDetailTwo,
    ];

    foreach ($missingModels as $model) {
        assertModelMissing($model);
    }

    $paths = [
        $folderPath,
        $defaultImage->getFolderPath(),
        $imageOne->getFolderPath(),
        $imageTwo->getFolderPath(),
    ];

    foreach ($paths as $path) {
        Storage::disk('images')
            ->assertMissing($path);
    }
});

it('bulk destroys the selected properties together with their records and their folders of photos', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $folderPath = $property->getFolderPath();

    $defaultImage = Image::factory()
        ->default()
        ->for($property)
        ->create();

    $imageOne = Image::factory()
        ->notDefault()
        ->for($property)
        ->create();

    $imageTwo = Image::factory()
        ->notDefault()
        ->for($property)
        ->create();

    foreach ([$defaultImage, $imageOne, $imageTwo] as $image) {
        Storage::disk('images')
            ->put($image->getFilePath(ImageQualityEnum::Low), 'photo');
    }

    $amenityOne = Amenity::factory()
        ->for($property)
        ->create();

    $amenityTwo = Amenity::factory()
        ->for($property)
        ->create();

    $pricingDetailOne = PricingDetail::factory()
        ->for($property)
        ->create();

    $pricingDetailTwo = PricingDetail::factory()
        ->for($property)
        ->create();

    actingAs($user)
        ->post(route('admin.properties.bulk-delete'), ['uuids' => [$property->uuid]])
        ->assertRedirectBack();

    $missingModels = [
        $property,
        $defaultImage,
        $imageOne,
        $imageTwo,
        $amenityOne,
        $amenityTwo,
        $pricingDetailOne,
        $pricingDetailTwo,
    ];

    foreach ($missingModels as $model) {
        assertModelMissing($model);
    }

    $paths = [
        $folderPath,
        $defaultImage->getFolderPath(),
        $imageOne->getFolderPath(),
        $imageTwo->getFolderPath(),
    ];

    foreach ($paths as $path) {
        Storage::disk('images')
            ->assertMissing($path);
    }
});

it('sends the location and the type of the property to edit as the frontend writes them', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork]);

    actingAs($user)
        ->get(route('admin.properties.edit', ['property' => $property]))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->component(PageEnum::AdminPropertiesEdit->value)
                ->where('property.uuid', $property->uuid)
                ->where('property.title', $property->title)
                ->where('property.isFeatured', $property->is_featured)
                ->missing('property.id')
                ->where('property.type', 'house')
                ->where('property.location', 'newYork')
                ->where('locations.12.value', 'newYork');
        });
});

it('rejects a location written as the backend stores it', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.properties.index', ['location' => 'new_york']))
        ->assertSessionHasErrors('location');
});

it('keeps the filters in the links of the pages as the frontend writes them', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory(8)
        ->create(['location' => PropertyLocationEnum::NewYork, 'is_featured' => true]);

    actingAs($user)
        ->get(route('admin.properties.index', ['location' => 'newYork', 'isFeatured' => 1, 'sort' => 'title', 'direction' => 'desc']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesIndex->value)
                ->where('properties.nextPageUrl', function (string $nextPageUrl): bool {
                    return str($nextPageUrl)->containsAll(['location=newYork', 'isFeatured=1', 'sort=title', 'direction=desc'])
                        && str($nextPageUrl)->doesntContain('is_featured');
                });
        });
});

it('sends the property to show with the names the frontend reads', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create(['is_featured' => true]);

    actingAs($user)
        ->get(route('admin.properties.show', ['property' => $property]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertiesShow->value)
                ->where('property.isFeatured', true)
                ->has('property.createdAt')
                ->has('property.updatedAt')
                ->missing('property.is_featured');
        });
});

it('empties the cache of the site when a property is updated', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $data = Property::factory()
        ->make(['type' => PropertyTypeEnum::House, 'location' => PropertyLocationEnum::NewYork])
        ->toArray();

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    actingAs($user)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$data,
            'type' => PropertyTypeEnum::House->toFrontend(),
            'location' => PropertyLocationEnum::NewYork->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    expect(propertiesCache()->has('properties'))->toBeFalse()
        ->and(cache()->get('faq'))->toBe('the questions the public site has cached');
});

it('destroys a property that has no images yet', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    actingAs($user)
        ->delete(route('admin.properties.destroy', $property))
        ->assertRedirectBack();

    assertModelMissing($property);

    expect(Amenity::query()->count())->toBe(0)
        ->and(PricingDetail::query()->count())->toBe(0);
});

it('bulk destroys every property of the selection when some have no images yet', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $properties = Property::factory(3)
        ->create();

    actingAs($user)
        ->post(route('admin.properties.bulk-delete'), ['uuids' => $properties->pluck('uuid')->all()])
        ->assertRedirectBack();

    expect(Property::query()->count())->toBe(0);
});

it('refuses to filter the properties by more bedrooms or bathrooms than a property can have', function (PropertyRoomEnum $room): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.properties.index', [$room->value => 11]))
        ->assertSessionHasErrors($room->value);
})->with(PropertyRoomEnum::cases());

it('destroys a property together with the inquiries made about it', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->has(Inquiry::factory(2))
        ->create();

    $inquiryOfAnotherProperty = Inquiry::factory()
        ->create();

    actingAs($user)
        ->delete(route('admin.properties.destroy', $property))
        ->assertRedirectBack();

    assertModelMissing($property);
    assertModelExists($inquiryOfAnotherProperty);

    expect(Inquiry::query()->count())->toBe(1);
});

it('refuses to store a property with the title of another one', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $otherProperty = Property::factory()
        ->create();

    $data = Property::factory()
        ->make()
        ->toArray();

    actingAs($user)
        ->post(route('admin.properties.store'), [
            ...$data,
            'title' => $otherProperty->title,
            'type' => PropertyTypeEnum::House->toFrontend(),
            'location' => PropertyLocationEnum::NewYork->toFrontend(),
        ])
        ->assertSessionHasErrors('title');

    expect(Property::query()->count())
        ->toBe(1);
});

it('refuses to give a property the title of another one', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $otherProperty = Property::factory()
        ->create();

    actingAs($user)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->toArray(),
            'title' => $otherProperty->title,
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasErrors('title');
});

it('lets a property keep its own title when it is updated', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->patch(route('admin.properties.update', ['property' => $property]), [
            ...$property->toArray(),
            'caption' => 'A new caption',
            'type' => $property->type->toFrontend(),
            'location' => $property->location->toFrontend(),
        ])
        ->assertSessionHasNoErrors();

    expect($property->refresh()->caption)
        ->toBe('A new caption');
});

it('refuses a property without bedrooms or bathrooms, or with more than ten', function (string $action, PropertyRoomEnum $room, int $rooms): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $attributes = Property::factory()
        ->make()
        ->toArray();

    $data = [
        ...$attributes,
        'type' => PropertyTypeEnum::House->toFrontend(),
        'location' => PropertyLocationEnum::NewYork->toFrontend(),
        $room->value => $rooms,
    ];

    $request = $action === 'store'
        ? actingAs($user)->post(route('admin.properties.store'), $data)
        : actingAs($user)->patch(route('admin.properties.update', ['property' => $property]), $data);

    $request->assertSessionHasErrors($room->value);
})->with(['store', 'update'])
    ->with(PropertyRoomEnum::cases())
    ->with([0, 11]);

it('refuses a property cheaper than the lowest range of price the site filters by', function (string $action): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $attributes = Property::factory()
        ->make()
        ->toArray();

    $lowestRange = collect(PropertyPriceRangeEnum::cases())->firstOrFail();

    $lowestPrice = $lowestRange->collect()->firstOrFail();

    $data = [
        ...$attributes,
        'type' => PropertyTypeEnum::House->toFrontend(),
        'location' => PropertyLocationEnum::NewYork->toFrontend(),
        'price' => $lowestPrice - 1,
    ];

    $request = $action === 'store'
        ? actingAs($user)->post(route('admin.properties.store'), $data)
        : actingAs($user)->patch(route('admin.properties.update', ['property' => $property]), $data);

    $request->assertSessionHasErrors('price');
})->with(['store', 'update']);
