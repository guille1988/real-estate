<?php

declare(strict_types=1);

use App\Enums\AssetEnum;
use App\Enums\ImageQualityEnum;
use App\Enums\PageEnum;
use App\Extensions\Head\Heads\PropertyHead;
use App\Extensions\Head\PageHeads;
use App\Models\Amenity;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Collection;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Head\Enums\RobotsRule;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('names a page after the title its head gives it', function (string $route, PageEnum $page): void {
    $title = app(PageHeads::class)->getHead($page);

    throw_unless(is_string($title), "[$page->name] has no title of its own.");

    $name = config()->string('app.name');
    $titleElement = "<title data-inertia=\"title\">$title - $name</title>";

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->get(route($route))
        ->assertInertia(function (Assert $inertia) use ($titleElement): void {
            $inertia->where('head', fn (Collection $head): bool => $head->contains($titleElement));
        });
})->with([
    'a public page' => ['about', PageEnum::About],
    'a page of the panel' => ['admin.amenities.index', PageEnum::AdminAmenitiesIndex],
]);

it('names a property after its title, describes it shortly and shares it with its main photo', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create(['description' => str()->repeat('A long description. ', 30)]);

    $name = config()->string('app.name');
    $titleElement = "<title data-inertia=\"title\">$property->title - $name</title>";

    $description = str($property->description)
        ->squish()
        ->limit(PropertyHead::DESCRIPTION_LENGTH)
        ->toString();

    $descriptionElement = '<meta data-inertia="description" name="description" content="'.e($description).'">';
    $image = $property->getDefaultImageUrl(ImageQualityEnum::High);

    get(route('properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($titleElement, $descriptionElement, $image): void {
            $page->where('head', function (Collection $head) use ($titleElement, $descriptionElement, $image): bool {
                $sharesThePhoto = function (string $element) use ($image): bool {
                    return str($element)->contains("property=\"og:image\" content=\"$image\"");
                };

                return $head->contains($titleElement)
                    && $head->contains($descriptionElement)
                    && $head->contains($sharesThePhoto);
            });
        });
});

it('shares a property that has no default photo with the image of the site', function (): void {
    $property = Property::factory()
        ->has(Image::factory())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $image = AssetEnum::Logo->getUrl();

    get(route('properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($image): void {
            $page->where('head', function (Collection $head) use ($image): bool {
                return $head->contains(function (string $element) use ($image): bool {
                    return str($element)->contains("property=\"og:image\" content=\"$image\"");
                });
            });
        });
});

it('names a property of the panel after its title, hidden from search engines', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $name = config()->string('app.name');
    $titleElement = "<title data-inertia=\"title\">$property->title - $name</title>";

    $robots = RobotsRule::None->value;
    $robotsElement = "<meta data-inertia=\"robots\" name=\"robots\" content=\"$robots\">";

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->get(route('admin.properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($titleElement, $robotsElement): void {
            $page->where('head', function (Collection $head) use ($titleElement, $robotsElement): bool {
                return $head->contains($titleElement) && $head->contains($robotsElement);
            });
        });
});

it('names a pricing detail of the panel after its name', function (): void {
    $pricingDetail = PricingDetail::factory()
        ->create();

    $name = config()->string('app.name');
    $titleElement = "<title data-inertia=\"title\">$pricingDetail->name - $name</title>";

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->get(route('admin.pricing-details.show', $pricingDetail->uuid))
        ->assertInertia(function (Assert $page) use ($titleElement): void {
            $page->where('head', fn (Collection $head): bool => $head->contains($titleElement));
        });
});

it('hides the panel from search engines', function (string $route): void {
    $robots = RobotsRule::None->value;
    $robotsElement = "<meta data-inertia=\"robots\" name=\"robots\" content=\"$robots\">";

    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->get(route($route))
        ->assertInertia(function (Assert $page) use ($robotsElement): void {
            $page->where('head', fn (Collection $head): bool => $head->contains($robotsElement));
        });
})->with([
    'the dashboard' => ['admin.dashboard'],
    'a list of the panel' => ['admin.properties.index'],
    'a form of the panel' => ['admin.properties.create'],
]);

it('hides the login from search engines', function (): void {
    $robots = RobotsRule::None->value;
    $robotsElement = "<meta data-inertia=\"robots\" name=\"robots\" content=\"$robots\">";

    get(route('admin.login.create'))
        ->assertInertia(function (Assert $page) use ($robotsElement): void {
            $page->where('head', fn (Collection $head): bool => $head->contains($robotsElement));
        });
});

it('lets search engines index the public site', function (string $route): void {
    get(route($route))
        ->assertInertia(function (Assert $page): void {
            $page->where('head', fn (Collection $head): bool => $head->doesntContain(
                fn (string $element): bool => str($element)->contains('name="robots"'),
            ));
        });
})->with([
    'the home' => ['home'],
    'the list of properties' => ['properties.index'],
    'the contact page' => ['contact.index'],
]);
