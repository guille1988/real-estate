<?php

declare(strict_types=1);

use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\Amenity;
use App\Models\ContactMessage;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\PropertyMessage;
use App\Models\User;
use Database\Seeders\PropertySeeder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

use function Pest\Laravel\actingAs;

it('lets the administrator create a property from its form', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator);

    visit(route('admin.properties.create'))
        ->type('#title', 'Sunny house by the lake')
        ->type('#caption', 'Wake up to the water')
        ->type('#address', '12 Lake Road')
        ->type('#description', 'Three bedrooms and a garden that reaches the lake.')
        ->select('#type', PropertyTypeEnum::House->toFrontend())
        ->select('#location', PropertyLocationEnum::Miami->toFrontend())
        ->type('#bathrooms', '2')
        ->type('#bedrooms', '3')
        ->type('#area', '1200')
        ->type('#price', '450000')
        ->press(__('shared.actions.save'))
        ->assertSee(__('admin.properties.create.created'))
        ->assertNoJavaScriptErrors();

    $property = Property::query()->sole();

    expect($property->title)->toBe('Sunny house by the lake')
        ->and($property->type)->toBe(PropertyTypeEnum::House)
        ->and($property->location)->toBe(PropertyLocationEnum::Miami)
        ->and($property->bedrooms)->toBe(3)
        ->and($property->price)->toBe(450000);
});

it('lets the administrator add an amenity to a property', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->create(['title' => 'Sunny house by the lake']);

    actingAs($administrator);

    visit(route('admin.amenities.create'))
        ->type('#property', 'Sunny house')
        ->click('Sunny house by the lake')
        ->press(__('shared.actions.add'))
        ->type('#amenity-description-0', 'A private dock')
        ->press(__('shared.actions.save'))
        ->assertSee(__('admin.amenities.create.created'))
        ->assertNoJavaScriptErrors();

    $amenity = Amenity::query()->sole();

    expect($amenity->description)->toBe('A private dock')
        ->and($amenity->property_id)->toBe($property->id);
});

it('lets the administrator mark only one of the photos to upload as the main one', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator);

    $photo = storage_path(PropertySeeder::FILLER_PHOTO.'/high_quality.jpeg');

    visit(route('admin.images.create'))
        ->attach('input[type="file"][multiple]', $photo)
        ->attach('input[type="file"][multiple]', $photo)
        ->click('label:has(#image-default-0)')
        ->assertChecked('#image-default-0')
        ->click('label:has(#image-default-1)')
        ->assertChecked('#image-default-1')
        ->assertNotChecked('#image-default-0')
        ->assertNoJavaScriptErrors();
});

it('lets the administrator delete several properties at once from the list', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    Property::factory()
        ->create(['title' => 'Sunny house by the lake']);

    Property::factory()
        ->create(['title' => 'Downtown loft']);

    $kept = Property::factory()
        ->create(['title' => 'Cozy cabin']);

    actingAs($administrator);

    $page = visit(route('admin.properties.index'))
        ->check('input[aria-label="Select Sunny house by the lake"]')
        ->check('input[aria-label="Select Downtown loft"]')
        ->assertSee(__('shared.table.delete_selected', ['count' => 2]));

    // The browser of the tests dismisses every confirmation, so this one is answered beforehand.
    $page->script('window.confirm = () => true');

    $page->click('button[title="'.__('shared.table.delete_selected', ['count' => 2]).'"]')
        ->assertDontSee('Downtown loft')
        ->assertSee('Cozy cabin')
        ->assertNoJavaScriptErrors();

    $remaining = Property::query()->sole();

    expect($remaining->is($kept))->toBeTrue();
});

it('shows a message as read in its list once the administrator opens it and goes back', function (string $model, string $path): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    $message = Factory::factoryForModel($model)->createOne(['read_at' => null]);
    $uuid = $message->getAttribute('uuid');

    throw_unless(is_string($uuid), "[$model] has no uuid.");

    actingAs($administrator);

    visit("/admin/$path")
        ->assertSee(__('admin.messages.unread'))
        ->click("a[href$=\"/admin/$path/$uuid\"]")
        ->assertPathIs("/admin/$path/$uuid")
        ->back()
        ->assertSee(__('admin.messages.read'))
        ->assertDontSee(__('admin.messages.unread'))
        ->assertNoJavaScriptErrors();

    expect($message->refresh()->getAttribute('read_at'))->not->toBeNull();
})->with([
    'a contact message' => [ContactMessage::class, 'contact-messages'],
    'an inquiry' => [Inquiry::class, 'inquiries'],
    'a property message' => [PropertyMessage::class, 'property-messages'],
]);

it('lets the administrator change their name from the profile', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['name' => 'Ada']);

    actingAs($administrator);

    visit(route('admin.profile.edit'))
        ->clear('#name')
        ->type('#name', 'Ada Lovelace')
        ->press(__('shared.actions.save'))
        ->assertSee(__('admin.profile.saved'))
        ->assertNoJavaScriptErrors();

    expect($administrator->refresh()->name)->toBe('Ada Lovelace');
});
