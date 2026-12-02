<?php

declare(strict_types=1);

use App\Enums\ImageQualityEnum;
use App\Enums\PageEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Image;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Image as ImageFacade;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\from;
use function Pest\Laravel\post;
use function Pest\Laravel\withoutExceptionHandling;

it('shows the images', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($perPage = 7)->create();

    actingAs($user)
        ->get(route('admin.images.index'))
        ->assertInertia(function (Assert $page) use ($perPage): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images')
                ->has('images.data', $perPage);
        });
});

it('shows the requested page of images', function (): void {
    $perPage = 7;

    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($perPage + 1)
        ->create();

    actingAs($user)
        ->get(route('admin.images.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', 1);
        });
});

it('shows only the images of the properties whose title has the searched text', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $matchingOne = Property::factory()
        ->create(['title' => 'AdminTest Alpha']);

    $matchingTwo = Property::factory()
        ->create(['title' => 'AdminTest Beta']);

    $nonMatching = Property::factory()
        ->create(['title' => 'Gamma']);

    Image::factory()
        ->for($matchingOne)
        ->create();
    Image::factory()
        ->for($matchingTwo)
        ->create();
    Image::factory()
        ->for($nonMatching)
        ->create();

    actingAs($user)
        ->get(route('admin.images.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', 2);
        });
});

it('takes a wildcard of LIKE in the searched property title as the character itself', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = Image::factory()
        ->for(Property::factory()->state(['title' => 'A house 100%_new']))
        ->create();

    Image::factory()
        ->for(Property::factory()->state(['title' => 'Gamma']))
        ->create();

    actingAs($user)
        ->get(route('admin.images.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', 1)
                ->where('images.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('shows only the default images when asked', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($count = 2)
        ->default()
        ->create();

    Image::factory()
        ->notDefault()
        ->create();

    actingAs($user)
        ->get(route('admin.images.index', ['isDefault' => true]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', $count);
        });
});

it('shows only the images that are not the default when asked', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Image::factory($count = 2)
        ->notDefault()
        ->create();

    Image::factory()
        ->default()
        ->create();

    actingAs($user)
        ->get(route('admin.images.index', ['is_default' => false]))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->has('images.data', $count);
        });
});

it('orders the images by creation date ascending', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $newer = Image::factory()
        ->create(['created_at' => now()]);

    $middle = Image::factory()
        ->create(['created_at' => now()->subDay()]);

    $older = Image::factory()
        ->create(['created_at' => now()->subDays(2)]);

    actingAs($user)
        ->get(route('admin.images.index', ['sort' => 'createdAt', 'direction' => SortDirectionEnum::Asc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($older, $middle, $newer): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->where('images.data.0.uuid', $older->uuid)
                ->where('images.data.1.uuid', $middle->uuid)
                ->where('images.data.2.uuid', $newer->uuid);
        });
});

it('orders the images by update date descending', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $third = Image::factory()
        ->create(['updated_at' => now()]);

    $second = Image::factory()
        ->create(['updated_at' => now()->subDay()]);

    $first = Image::factory()
        ->create(['updated_at' => now()->subDays(2)]);

    actingAs($user)
        ->get(route('admin.images.index', ['sort' => 'updatedAt', 'direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($first, $second, $third): void {
            $page->component(PageEnum::AdminImagesIndex->value)
                ->where('images.data.0.uuid', $third->uuid)
                ->where('images.data.1.uuid', $second->uuid)
                ->where('images.data.2.uuid', $first->uuid);
        });
});

it('shows the page to upload images with every property', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Property::factory($count = 10)
        ->create();

    actingAs($user)
        ->get(route('admin.images.create'))
        ->assertInertia(function (Assert $page) use ($count): void {
            $page->component(PageEnum::AdminImagesCreate->value)
                ->has('properties', $count);
        });
});

it('stores the uploaded image as the default one of the property', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $file = UploadedFile::fake()
        ->image('photo.jpg', 100, 100)
        ->size(100);

    from(route('admin.images.create'))
        ->actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => $file, 'is_default' => true],
            ],
        ])->assertRedirectBack();

    $images = $property->images()
        ->get();

    expect($images)
        ->toHaveCount(1)
        ->and($images->where('is_default', true))
        ->toHaveCount(1);

    $images->each(function (Image $image): void {
        collect(ImageQualityEnum::cases())
            ->each(function (ImageQualityEnum $quality) use ($image): void {
                Storage::disk('images')
                    ->assertExists($image->getFilePath($quality));
            });
    });
});

it('stores every uploaded image of the property, with only one as the default', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $fileOne = UploadedFile::fake()
        ->image('a.png')
        ->size(200);

    $fileTwo = UploadedFile::fake()
        ->image('b.webp')
        ->size(300);

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => $fileOne, 'is_default' => true],
                ['file' => $fileTwo, 'is_default' => false],
            ],
        ])->assertRedirectBack();

    $images = $property->images()
        ->get();

    expect($images)
        ->toHaveCount(2)
        ->and($images->where('is_default', true))
        ->toHaveCount(1);

    $images->each(function (Image $image): void {
        collect(ImageQualityEnum::cases())
            ->each(function (ImageQualityEnum $quality) use ($image): void {
                Storage::disk('images')
                    ->assertExists($image->getFilePath($quality));
            });
    });
});

it('refuses an upload with more than one image as the default, and stores none of them', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('first.jpg'), 'is_default' => '1'],
                ['file' => UploadedFile::fake()->image('second.jpg'), 'is_default' => '0'],
                ['file' => UploadedFile::fake()->image('third.jpg'), 'is_default' => '1'],
            ],
        ])->assertSessionHasErrors(['images' => __('validation.custom.images.single_default')]);

    expect($property->images()->exists())->toBeFalse();
});

it('stores every uploaded photo in each quality, with the format and the width the configuration gives it', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('wide.png', 2400, 1200), 'is_default' => true],
            ],
        ])->assertRedirectBack();

    $image = $property->images()
        ->sole();

    collect(ImageQualityEnum::cases())
        ->each(function (ImageQualityEnum $quality) use ($image): void {
            $file = ImageFacade::fromPath(Storage::disk('images')->path($image->getFilePath($quality)));
            $format = $quality->getFormat();

            expect($image->getFormat($quality))->toBe($format)
                ->and($file->mimeType())->toBe("image/$format->value")
                ->and($file->width())->toBe(config()->integer("images.$quality->value.width"));
        });
});

it('never enlarges a photo smaller than the width of a quality', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('small.jpg', 300, 200), 'is_default' => true],
            ],
        ])->assertRedirectBack();

    $image = $property->images()
        ->sole();

    collect(ImageQualityEnum::cases())
        ->each(function (ImageQualityEnum $quality) use ($image): void {
            $file = ImageFacade::fromPath(Storage::disk('images')->path($image->getFilePath($quality)));

            expect($file->width())->toBe(300);
        });
});

it('marks as the default the image the form sent as default when the booleans arrive as text', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('first.jpg'), 'is_default' => '0'],
                ['file' => UploadedFile::fake()->image('second.jpg'), 'is_default' => '1'],
            ],
        ])->assertRedirectBack();

    $images = Image::query()
        ->whereBelongsTo($property)
        ->orderBy('id')
        ->get();

    expect($images->pluck('is_default')->all())
        ->toBe([false, true]);
});

it('bubbles the exception when storing images fails', function (): void {
    withoutExceptionHandling();

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    Storage::fake('images');

    config()->set('images.'.ImageQualityEnum::Low->value.'.format', 'invalid-format');

    $file = UploadedFile::fake()
        ->image('photo.jpg')
        ->size(100);

    expect(function () use ($user, $property, $file): TestResponse {
        return actingAs($user)
            ->post(route('admin.images.store'), [
                'property' => $property->uuid,
                'images' => [
                    ['file' => $file, 'is_default' => false],
                ],
            ]);
    })->toThrow(ValueError::class);
});

it('bulk deletes images and clears cache, removing files from storage', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $images = Image::factory(3)
        ->create();

    $images->each(function (Image $image): void {
        Storage::disk('images')
            ->put($image->getFilePath(ImageQualityEnum::Low), 'content');
    });

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    from(route('admin.images.index'))
        ->actingAs($user)
        ->post(route('admin.images.bulk-delete'), [
            'uuids' => $images->pluck('uuid')->all(),
        ])->assertRedirect(route('admin.images.index'));

    $images->each(function (Image $image): void {
        Storage::disk('images')
            ->assertMissing($image->getFolderPath());

        $imageExists = Image::query()
            ->whereKey($image->getKey())
            ->exists();

        expect($imageExists)
            ->toBeFalse();
    });

    expect(propertiesCache()->has('properties'))
        ->toBeFalse()
        ->and(cache()->get('faq'))
        ->toBe('the questions the public site has cached');
});

it('validates bulk delete request', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->post(route('admin.images.bulk-delete'))
        ->assertSessionHasErrors(['uuids']);

    $valid = Image::factory()
        ->create();

    actingAs($user)
        ->post(route('admin.images.bulk-delete'), [
            'uuids' => ['non-existent', $valid->uuid],
        ])->assertSessionHasErrors(['uuids.0']);

    $validExists = Image::query()
        ->whereKey($valid->getKey())
        ->exists();

    expect($validExists)
        ->toBeTrue();
});

it('marks an image as the default one of its property and takes the mark from the previous one', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $previousDefault = Image::factory()
        ->default()
        ->for($property)
        ->create();

    $image = Image::factory()
        ->notDefault()
        ->for($property)
        ->create();

    $defaultOfAnotherProperty = Image::factory()
        ->default()
        ->create();

    actingAs($user)
        ->patch(route('admin.images.default', $image))
        ->assertRedirectBack();

    expect($image->refresh()->isDefault())->toBeTrue()
        ->and($previousDefault->refresh()->isDefault())->toBeFalse()
        ->and($defaultOfAnotherProperty->refresh()->isDefault())->toBeTrue();
});

it('keeps an image that already is the default one as the default', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $image = Image::factory()
        ->default()
        ->create();

    actingAs($user)
        ->patch(route('admin.images.default', $image))
        ->assertRedirectBack();

    expect($image->refresh()->isDefault())->toBeTrue();
});

it('destroys a single image completely and clears cache, keeping the folder of the property until its last photo is removed', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $first = Image::factory()
        ->for($property)
        ->create();

    $second = Image::factory()
        ->for($property)
        ->create();

    collect([$first, $second])->each(function (Image $image): void {
        collect(ImageQualityEnum::cases())
            ->each(function (ImageQualityEnum $quality) use ($image): void {
                Storage::disk('images')
                    ->put($image->getFilePath($quality), 'photo');
            });
    });

    propertiesCache()->put('properties', 'the listing the public site has cached');
    cache()->put('faq', 'the questions the public site has cached');

    from(route('admin.images.index'))
        ->actingAs($user)
        ->delete(route('admin.images.destroy', $first))
        ->assertRedirect(route('admin.images.index'));

    Storage::disk('images')
        ->assertMissing($first->getFolderPath());

    Storage::disk('images')
        ->assertExists($second->getFilePath(ImageQualityEnum::Low));

    $firstExists = Image::query()
        ->whereKey($first->getKey())
        ->exists();

    expect($firstExists)
        ->toBeFalse()
        ->and(propertiesCache()->has('properties'))
        ->toBeFalse()
        ->and(cache()->get('faq'))
        ->toBe('the questions the public site has cached');

    from(route('admin.images.index'))
        ->actingAs($user)
        ->delete(route('admin.images.destroy', $second))
        ->assertRedirect(route('admin.images.index'));

    Storage::disk('images')
        ->assertMissing($property->getFolderPath());
});

it('returns 404 when destroying a non-existing image', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->delete(route('admin.images.destroy', '00000000-0000-0000-0000-000000000000'))
        ->assertNotFound();
});

it('requires authentication to store images', function (): void {
    post(route('admin.images.store'))
        ->assertRedirect(route('admin.login.create'));
});

it('keeps the images stored before and removes only the new ones when an upload fails', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $storedBefore = "{$property->getFolderPath()}/a-photo-uploaded-last-week";

    $lowQuality = ImageQualityEnum::Low;

    Storage::disk('images')->put("$storedBefore/{$lowQuality->getFileName($lowQuality->getFormat())}", 'an image uploaded last week');

    // The second image of the upload fails once its file is already written.
    $created = 0;

    Image::creating(function () use (&$created): void {
        throw_if(++$created === 2, RuntimeException::class, 'The image could not be saved.');
    });

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('first.jpg'), 'is_default' => false],
                ['file' => UploadedFile::fake()->image('second.jpg'), 'is_default' => false],
            ],
        ])
        ->assertServerError();

    expect(Storage::disk('images')->directories($property->getFolderPath()))->toBe([$storedBefore])
        ->and($property->images()->count())->toBe(0);
});

it('keeps the default image of the property as the default when an upload that brings a new one fails', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $defaultImage = Image::factory()
        ->default()
        ->create(['property_id' => $property->id]);

    Image::creating(function (Image $image): void {
        throw_if($image->is_default, RuntimeException::class, 'The new default image could not be saved.');
    });

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('new-default.jpg'), 'is_default' => true],
            ],
        ])
        ->assertServerError();

    expect($defaultImage->refresh()->is_default)->toBeTrue()
        ->and($property->images()->count())->toBe(1);
});

it('rejects an image wider or taller than six thousand pixels', function (int $width, int $height): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    actingAs($user)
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

it('says which image of the upload each error is about', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $heavyImage = UploadedFile::fake()
        ->image('heavy.jpg')
        ->size(3000);

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => [
                ['file' => UploadedFile::fake()->image('fine.jpg'), 'is_default' => false],
                ['file' => UploadedFile::fake()->image('huge.jpg', 6001, 10), 'is_default' => false],
                ['file' => $heavyImage, 'is_default' => false],
                ['is_default' => false],
            ],
        ])
        ->assertSessionHasErrors([
            'images.1.file' => 'The 2nd image must not be larger than 6000 × 6000 pixels.',
            'images.2.file' => 'The 3rd image must not be greater than 2MB.',
            'images.3.file' => 'The 4th image field is required.',
        ]);
});

it('refuses more than thirty images in one upload', function (): void {
    Storage::fake('images');

    $user = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create();

    $images = collect()
        ->times(31, fn (int $number): array => [
            'file' => UploadedFile::fake()->image("photo-$number.jpg", 10, 10),
            'is_default' => $number === 1,
        ])
        ->all();

    actingAs($user)
        ->post(route('admin.images.store'), [
            'property' => $property->uuid,
            'images' => $images,
        ])
        ->assertSessionHasErrors('images');

    expect($property->images()->count())
        ->toBe(0);
});
