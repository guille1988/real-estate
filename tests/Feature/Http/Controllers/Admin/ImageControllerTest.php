<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Image;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

it('works on index page.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($perPage = 7)->create();

    $this->actingAs($user)
        ->get(route('admin.images.index'))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images')
                ->has('images.data', $perPage);
        });
});

it('works with page query string.', function (): void {
    $perPage = 7;

    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($perPage + 1)
        ->create();

    $this->actingAs($user)
        ->get(route('admin.images.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', 1);
        });
});

it('works with search query string (by related property title).', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $matchingOne = Property::factory()
        ->create(['title' => 'AdminTest Alpha']);

    $matchingTwo = Property::factory()
        ->create(['title' => 'AdminTest Beta']);

    $nonMatching = Property::factory()
        ->create(['title' => 'Gamma']);

    Image::factory()->for($matchingOne)->create();
    Image::factory()->for($matchingTwo)->create();
    Image::factory()->for($nonMatching)->create();

    $this->actingAs($user)
        ->get(route('admin.images.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', 2);
        });
});

it('works with is default true query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($count = 2)
        ->default()
        ->create();

    Image::factory()
        ->notDefault()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.images.index', ['isDefault' => true]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', $count);
        });
});

it('works with is default false query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($count = 2)
        ->notDefault()
        ->create();

    Image::factory()
        ->default()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.images.index', ['is_default' => false]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', $count);
        });
});

it('works with sort created at and direction asc query strings.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $older = Image::factory()
        ->create(['created_at' => now()->subDays(2)]);

    $middle = Image::factory()
        ->create(['created_at' => now()->subDay()]);

    $newer = Image::factory()
        ->create(['created_at' => now()]);

    $this->actingAs($user)
        ->get(route('admin.images.index', ['sort' => 'createdAt', 'direction' => SortDirectionEnum::Asc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($older, $middle, $newer): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->where('images.data.0.uuid', $older->uuid)
                ->where('images.data.1.uuid', $middle->uuid)
                ->where('images.data.2.uuid', $newer->uuid);
        });
});

it('works with sort updated at and direction desc query strings.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Image::factory()
        ->create(['updated_at' => now()->subDays(2)]);

    $second = Image::factory()
        ->create(['updated_at' => now()->subDay()]);

    $third = Image::factory()
        ->create(['updated_at' => now()]);

    $this->actingAs($user)
        ->get(route('admin.images.index', ['sort' => 'updatedAt', 'direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($first, $second, $third): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->where('images.data.0.uuid', $third->uuid)
                ->where('images.data.1.uuid', $second->uuid)
                ->where('images.data.2.uuid', $first->uuid);
        });
});

it('works showing create images page.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 10)
        ->create();

    $this->actingAs($user)
        ->get(route('admin.images.create'))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminImagesCreate->value)
                ->has('properties', $count);
        });
});

it('edits an image.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $image = Image::factory()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.images.edit', $image->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminImagesEdit->value)
                ->has('properties');
        });
});

it('stores images and redirects back.', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    config()->set('images.default_format', 'jpg');

    $file = UploadedFile::fake()
        ->image('photo.jpg', 100, 100)
        ->size(100);

    $this->from(route('admin.images.create'))
        ->actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => $file, 'is_default' => true],
            ],
        ])->assertRedirectBack();
});

it('stores multiple images when valid.', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    config()->set('images.default_format', 'jpg');

    $fileOne = UploadedFile::fake()
        ->image('a.png')
        ->size(200);

    $fileTwo = UploadedFile::fake()
        ->image('b.webp')
        ->size(300);

    $this->actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => $fileOne, 'is_default' => true],
                ['file' => $fileTwo, 'is_default' => false],
            ],
        ])->assertRedirectBack();
});

it('bubbles the exception when storing images fails.', function (): void {
    $this->withoutExceptionHandling();

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    Storage::fake('images');

    config()->set('images.default_format', 'invalid-format');

    $file = UploadedFile::fake()
        ->image('photo.jpg')
        ->size(100);

    expect(function () use ($user, $property, $file): TestResponse {
        return $this->actingAs($user)
            ->post(route('admin.images.store'), [
                'property' => $property->uuid,
                'images' => [
                    ['file' => $file, 'is_default' => false],
                ],
            ]);
    })->toThrow(ValueError::class);
});

it('bulk deletes images and clears cache, removing files from storage.', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $images = Image::factory(3)
        ->create();

    foreach ($images as $image) {
        Storage::disk('images')
            ->put($image->path, 'content');
    }

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    $this->from(route('admin.images.index'))
        ->actingAs($user)
        ->post(route('admin.images.bulk-delete'), [
            'uuids' => $images->pluck('uuid')->toArray(),
        ])->assertRedirect(route('admin.images.index'));

    foreach ($images as $image) {
        Storage::disk('images')
            ->assertMissing($image->path);

        expect(Image::query()->whereKey($image->getKey())->exists())
            ->toBeFalse();
    }

    expect(propertiesCache()->has('properties'))
        ->toBeFalse()
        ->and(cache()->get('faq'))
        ->toBe('the questions the public site has cached');
});

it('validates bulk delete request.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->post(route('admin.images.bulk-delete'))
        ->assertSessionHasErrors(['uuids']);

    $valid = Image::factory()
        ->create();

    $this->actingAs($user)
        ->post(route('admin.images.bulk-delete'), [
            'uuids' => ['non-existent', $valid->uuid],
        ])->assertSessionHasErrors(['uuids.0']);

    expect(Image::query()->whereKey($valid->getKey())->exists())
        ->toBeTrue();
});

it('updates image as non-default.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $image = Image::factory()
        ->default()
        ->create();

    $property = Property::factory()
        ->create();

    $this->actingAs($user)
        ->put(
            route('admin.images.update', $image->uuid),
            [
                'property' => $property->uuid,
                'is_default' => false,
            ],
        )->assertRedirectBack();

    expect($image->fresh()->isDefault())
        ->toBeFalse();
});

it('updates image as default.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $defaultImage = Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    $image = Image::factory()
        ->notDefault()
        ->create(['property_id' => $property->id]);

    $this->actingAs($user)
        ->put(
            route('admin.images.update', $image->uuid),
            [
                'property' => $property->uuid,
                'is_default' => true,
            ],
        )->assertRedirectBack();

    expect($image->fresh()->isDefault())
        ->toBeTrue()
        ->and($defaultImage->fresh()->isDefault())
        ->toBeFalse();
});

it('destroys a single image completely and clears cache, keeping folder until last file is removed.', function (): void {
    Storage::fake('images');

    $user = User::factory()->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $folder = "properties/$property->uuid";

    $first = Image::factory()
        ->for($property)
        ->create(['path' => "$folder/a.jpg"]);

    $second = Image::factory()
        ->for($property)
        ->create(['path' => "$folder/b.jpg"]);

    Storage::disk('images')
        ->put($first->path, 'a');

    Storage::disk('images')
        ->put($second->path, 'b');

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    $this->from(route('admin.images.index'))
        ->actingAs($user)
        ->delete(route('admin.images.destroy', $first))
        ->assertRedirect(route('admin.images.index'));

    Storage::disk('images')
        ->assertMissing($first->path);

    Storage::disk('images')
        ->assertExists($second->path);

    expect(Image::query()->whereKey($first->getKey())->exists())
        ->toBeFalse()
        ->and(propertiesCache()->has('properties'))
        ->toBeFalse()
        ->and(cache()->get('faq'))
        ->toBe('the questions the public site has cached');

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    $this->from(route('admin.images.index'))
        ->actingAs($user)
        ->delete(route('admin.images.destroy', $second))
        ->assertRedirect(route('admin.images.index'));

    Storage::disk('images')
        ->assertMissing($second->path);

    expect(Storage::disk('images')
        ->allFiles($folder))->toBeEmpty();
});

it('returns 404 when destroying a non-existing image.', function (): void {
    $user = User::factory()->admin()->create();

    $this->actingAs($user)
        ->delete(route('admin.images.destroy', '00000000-0000-0000-0000-000000000000'))
        ->assertNotFound();
});

it('requires authentication to store images.', function (): void {
    $this->post(route('admin.images.store'))
        ->assertRedirect(route('admin.login.create'));
});

it('keeps the images stored before and removes only the new ones when an upload fails.', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $storedBefore = $property->getFolderPathForNewImages().'/stored-before.webp';

    Storage::disk('images')->put($storedBefore, 'an image uploaded last week');

    // The second image of the upload fails once its file is already written.
    $created = 0;

    Image::creating(function () use (&$created): void {
        throw_if(++$created === 2, RuntimeException::class, 'The image could not be saved.');
    });

    $this->actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('first.jpg'), 'is_default' => false],
                ['file' => UploadedFile::fake()->image('second.jpg'), 'is_default' => false],
            ],
        ])
        ->assertServerError();

    expect(Storage::disk('images')->files($property->getFolderPathForNewImages()))->toBe([$storedBefore])
        ->and($property->images()->count())->toBe(0);
});

it('rejects an image wider or taller than six thousand pixels.', function (int $width, int $height): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $this->actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('huge.jpg', $width, $height), 'is_default' => false],
            ],
        ])
        ->assertSessionHasErrors('images.0.file');

    expect($property->images()->count())->toBe(0);
})->with([
    'too wide' => [6001, 10],
    'too tall' => [10, 6001],
]);

it('says which image of the upload each error is about.', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $this->actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('fine.jpg'), 'is_default' => false],
                ['file' => UploadedFile::fake()->image('huge.jpg', 6001, 10), 'is_default' => false],
                ['file' => UploadedFile::fake()->image('heavy.jpg')->size(3000), 'is_default' => false],
                ['is_default' => false],
            ],
        ])
        ->assertSessionHasErrors([
            'images.1.file' => 'The 2nd image must not be larger than 6000 × 6000 pixels.',
            'images.2.file' => 'The 3rd image must not be greater than 2MB.',
            'images.3.file' => 'The 4th image field is required.',
        ]);
});
