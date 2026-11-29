<?php

declare(strict_types=1);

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

function titleElement(string $title): string
{
    $name = config()->string('app.name');

    return "<title data-inertia=\"title\">$title - $name</title>";
}

function robotsElement(): string
{
    $robots = RobotsRule::None->value;

    return "<meta data-inertia=\"robots\" name=\"robots\" content=\"$robots\">";
}

function showableProperty(): Property
{
    return Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create(['description' => str()->repeat('A long description. ', 30)]);
}

it('names a page after the title its head gives it.', function (string $route, PageEnum $page): void {
    $title = app(PageHeads::class)->getHead($page);

    throw_unless(is_string($title), "[$page->name] has no title of its own.");

    $this->actingAs(User::factory()->admin()->create())
        ->get(route($route))
        ->assertInertia(function (Assert $inertia) use ($title): void {
            $inertia->where('head', fn (Collection $head): bool => $head->contains(titleElement($title)));
        });
})->with([
    'a public page' => ['about', PageEnum::About],
    'a page of the panel' => ['admin.amenities.index', PageEnum::AdminAmenitiesIndex],
]);

it('names a property after its title, describes it shortly and shares it with its main photo.', function (): void {
    $property = showableProperty();

    $description = e(str($property->description)->squish()->limit(PropertyHead::DESCRIPTION_LENGTH)->toString());
    $image = $property->getDefaultImage();

    $this->get(route('properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($property, $description, $image): void {
            $page->where('head', function (Collection $head) use ($property, $description, $image): bool {
                return $head->contains(titleElement($property->title))
                    && $head->contains("<meta data-inertia=\"description\" name=\"description\" content=\"$description\">")
                    && $head->contains(fn (string $element): bool => str($element)->contains("property=\"og:image\" content=\"$image\""));
            });
        });
});

it('names a property of the panel after its title, hidden from search engines.', function (): void {
    $property = showableProperty();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.properties.show', $property->uuid))
        ->assertInertia(function (Assert $page) use ($property): void {
            $page->where('head', fn (Collection $head): bool => $head->contains(titleElement($property->title))
                && $head->contains(robotsElement()));
        });
});

it('names a pricing detail of the panel after its name.', function (): void {
    $pricingDetail = PricingDetail::factory()
        ->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.pricing-details.show', $pricingDetail->uuid))
        ->assertInertia(function (Assert $page) use ($pricingDetail): void {
            $page->where('head', fn (Collection $head): bool => $head->contains(titleElement($pricingDetail->name)));
        });
});

it('hides the panel from search engines.', function (string $route): void {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route($route))
        ->assertInertia(function (Assert $page): void {
            $page->where('head', fn (Collection $head): bool => $head->contains(robotsElement()));
        });
})->with([
    'the dashboard' => ['admin.dashboard'],
    'a list of the panel' => ['admin.properties.index'],
    'a form of the panel' => ['admin.properties.create'],
]);

it('hides the login from search engines.', function (): void {
    $this->get(route('admin.login.create'))
        ->assertInertia(function (Assert $page): void {
            $page->where('head', fn (Collection $head): bool => $head->contains(robotsElement()));
        });
});

it('lets search engines index the public site.', function (string $route): void {
    $this->get(route($route))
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
