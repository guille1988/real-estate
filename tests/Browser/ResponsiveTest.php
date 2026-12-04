<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Enums\LocaleEnum;
use App\Models\Amenity;
use App\Models\ContactMessage;
use App\Models\Image;
use App\Models\Inquiry;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\PropertyMessage;
use App\Models\Subscriber;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('fits the public pages on the screen of a phone', function (string $route, LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    /*
     * The elements that make the page wider than the screen of a phone: the ones that stick out
     * sideways with no ancestor that clips them. A carousel hides its cards past the edge on purpose,
     * inside a container that clips them, so they do not count. The toasts wait off screen too.
     */
    $elementsOutsideThePhone = <<<'JS'
        Array.from(document.querySelectorAll('body *'))
            .filter((element) => element.closest('.Toastify') === null)
            .filter((element) => {
                const box = element.getBoundingClientRect();

                if (box.width === 0 || box.right <= document.documentElement.clientWidth + 1) {
                    return false;
                }

                for (let ancestor = element.parentElement; ancestor; ancestor = ancestor.parentElement) {
                    if (['hidden', 'clip', 'auto', 'scroll'].includes(getComputedStyle(ancestor).overflowX)) {
                        return false;
                    }
                }

                return true;
            })
            .map((element) => `${element.tagName}.${String(element.className).slice(0, 60)}`)
        JS;

    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    Property::factory()
        ->featured()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $page = visit(route($route))
        ->withLocale($locale->value)
        ->on()
        ->iPhoneSE();

    expect($page->script($elementsOutsideThePhone))->toBe([])
        ->and($page->script('document.documentElement.scrollWidth <= document.documentElement.clientWidth'))->toBeTrue();
})->with(['home', 'about', 'services', 'contact.index', 'properties.index', 'admin.login.create'])
    ->with('languages')
    ->with('systemAppearances');

it('fits the page of a property on the screen of a phone', function (LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    /*
     * The elements that make the page wider than the screen of a phone: the ones that stick out
     * sideways with no ancestor that clips them. A carousel hides its cards past the edge on purpose,
     * inside a container that clips them, so they do not count. The toasts wait off screen too.
     */
    $elementsOutsideThePhone = <<<'JS'
        Array.from(document.querySelectorAll('body *'))
            .filter((element) => element.closest('.Toastify') === null)
            .filter((element) => {
                const box = element.getBoundingClientRect();

                if (box.width === 0 || box.right <= document.documentElement.clientWidth + 1) {
                    return false;
                }

                for (let ancestor = element.parentElement; ancestor; ancestor = ancestor.parentElement) {
                    if (['hidden', 'clip', 'auto', 'scroll'].includes(getComputedStyle(ancestor).overflowX)) {
                        return false;
                    }
                }

                return true;
            })
            .map((element) => `${element.tagName}.${String(element.className).slice(0, 60)}`)
        JS;

    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    $page = visit(route('properties.show', $property->uuid))
        ->withLocale($locale->value)
        ->on()
        ->iPhoneSE();

    expect($page->script($elementsOutsideThePhone))->toBe([])
        ->and($page->script('document.documentElement.scrollWidth <= document.documentElement.clientWidth'))->toBeTrue();
})->with('languages')->with('systemAppearances');

it('fits the pages of the panel on the screen of a phone', function (string $route, LocaleEnum $locale, AppearanceEnum $systemAppearance): void {
    /*
     * The elements that make the page wider than the screen of a phone: the ones that stick out
     * sideways with no ancestor that clips them. A carousel hides its cards past the edge on purpose,
     * inside a container that clips them, so they do not count. The toasts wait off screen too.
     */
    $elementsOutsideThePhone = <<<'JS'
        Array.from(document.querySelectorAll('body *'))
            .filter((element) => element.closest('.Toastify') === null)
            .filter((element) => {
                const box = element.getBoundingClientRect();

                if (box.width === 0 || box.right <= document.documentElement.clientWidth + 1) {
                    return false;
                }

                for (let ancestor = element.parentElement; ancestor; ancestor = ancestor.parentElement) {
                    if (['hidden', 'clip', 'auto', 'scroll'].includes(getComputedStyle(ancestor).overflowX)) {
                        return false;
                    }
                }

                return true;
            })
            .map((element) => `${element.tagName}.${String(element.className).slice(0, 60)}`)
        JS;

    if ($systemAppearance === AppearanceEnum::Dark) {
        pest()
            ->browser()
            ->inDarkMode();
    }

    $administrator = User::factory()
        ->admin()
        ->create();

    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory())
        ->create();

    ContactMessage::factory()
        ->create();

    Inquiry::factory()
        ->for($property)
        ->create();

    PropertyMessage::factory()
        ->create();

    Subscriber::factory()
        ->create();

    actingAs($administrator);

    $page = visit(route($route))
        ->withLocale($locale->value)
        ->on()
        ->iPhoneSE();

    expect($page->script($elementsOutsideThePhone))->toBe([])
        ->and($page->script('document.documentElement.scrollWidth <= document.documentElement.clientWidth'))->toBeTrue();
})->with([
    'admin.dashboard',
    'admin.profile.edit',
    'admin.properties.index',
    'admin.properties.create',
    'admin.images.index',
    'admin.images.create',
    'admin.amenities.index',
    'admin.amenities.create',
    'admin.pricing-details.index',
    'admin.pricing-details.create',
    'admin.contact-messages.index',
    'admin.inquiries.index',
    'admin.property-messages.index',
    'admin.subscribers.index',
])
    ->with('languages')
    ->with('systemAppearances');
