<?php

declare(strict_types=1);

use App\Enums\AppearanceEnum;
use App\Enums\CookieEnum;
use App\Enums\LocaleEnum;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Number;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\withHeader;
use function Pest\Laravel\withUnencryptedCookie;

it('shows the public site in the language the visitor picked', function (): void {
    withUnencryptedCookie(CookieEnum::Locale->toFrontend(), LocaleEnum::Spanish->toFrontend())
        ->get(route('about'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::Spanish->toFrontend()));
});

it('shows the public site in the language of the browser while the visitor picked none', function (): void {
    $response = withHeader('Accept-Language', 'fr-FR,fr;q=0.9,en;q=0.8')
        ->get(route('about'));

    $response->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::French->toFrontend()));

    // The first page is painted on the server already in that language.
    expect($response->getContent())->toMatch('/<html\s+lang="fr"/');
});

it('shows the public site in English when neither the cookie nor the browser name a language it has', function (string $cookie): void {
    withHeader('Accept-Language', 'de-DE,de;q=0.9')
        ->withUnencryptedCookie(CookieEnum::Locale->toFrontend(), $cookie)
        ->get(route('about'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::English->toFrontend()));
})->with([
    'no cookie' => [''],
    'a cookie with a language the site does not have' => ['de'],
]);

it('shows the panel in the language its administrator saved, whatever the cookie says', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['locale' => LocaleEnum::Italian]);

    actingAs($administrator)
        ->withUnencryptedCookie(CookieEnum::Locale->toFrontend(), LocaleEnum::French->toFrontend())
        ->get(route('admin.dashboard'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::Italian->toFrontend()));
});

it('shows the panel like the public site while its administrator saved no language', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create();

    actingAs($administrator)
        ->withUnencryptedCookie(CookieEnum::Locale->toFrontend(), LocaleEnum::French->toFrontend())
        ->get(route('admin.dashboard'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::French->toFrontend()));
});

it('shows the public site in the language of the visitor even to an administrator who saved another one for the panel', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['locale' => LocaleEnum::Italian]);

    actingAs($administrator)
        ->withUnencryptedCookie(CookieEnum::Locale->toFrontend(), LocaleEnum::French->toFrontend())
        ->get(route('about'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('locale', LocaleEnum::French->toFrontend()));
});

it('answers the messages of a request in its language, numbers included', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['locale' => LocaleEnum::Spanish]);

    $property = Property::factory()
        ->create();

    // The name the list gives the field holds dots of its own, so it is read from its group, not by a key.
    $attribute = collect((array) trans()->get('validation.attributes', [], LocaleEnum::Spanish->value))
        ->get('amenities.*.description');

    $first = Number::ordinal(1, LocaleEnum::Spanish->value);

    throw_unless(is_string($attribute) && is_string($first), 'The amenities have no name for their fields.');

    $field = str($attribute)
        ->replace(':ordinal-position', $first)
        ->toString();

    actingAs($administrator)
        ->post(route('admin.amenities.store'), [
            'property' => $property->uuid,
            'amenities' => [['description' => '']],
        ])
        ->assertSessionHasErrors([
            'amenities.0.description' => __('validation.required', ['attribute' => $field], LocaleEnum::Spanish->value),
        ]);
});

it('leaves the numbers of whatever runs after a request in the language they had', function (): void {
    withUnencryptedCookie(CookieEnum::Locale->toFrontend(), LocaleEnum::Spanish->toFrontend())
        ->get(route('about'))
        ->assertOk();

    expect(Number::defaultLocale())->toBe(LocaleEnum::English->value);
});

it('paints the public site in the appearance the visitor picked, dark from the server so the page never flashes', function (): void {
    $response = withUnencryptedCookie(CookieEnum::Appearance->toFrontend(), AppearanceEnum::Dark->toFrontend())
        ->get(route('about'));

    $response->assertInertia(function (Assert $page): Assert {
        return $page->where('appearance', AppearanceEnum::Dark->toFrontend());
    });

    expect($response->getContent())->toMatch('/<html\s[^>]*class="dark"/');
});

it('paints the public site light when the visitor picked it, and asks the system for nothing', function (): void {
    $response = withUnencryptedCookie(CookieEnum::Appearance->toFrontend(), AppearanceEnum::Light->toFrontend())
        ->get(route('about'));

    $response->assertInertia(function (Assert $page): Assert {
        return $page->where('appearance', AppearanceEnum::Light->toFrontend());
    });

    expect($response->getContent())->not->toMatch('/<html\s[^>]*class="dark"/')
        ->not->toContain('prefers-color-scheme');
});

it('follows the system while the visitor picked no appearance, deciding it before the page shows', function (string $cookie): void {
    $response = withUnencryptedCookie(CookieEnum::Appearance->toFrontend(), $cookie)
        ->get(route('about'));

    $response->assertInertia(function (Assert $page): Assert {
        return $page->where('appearance', AppearanceEnum::System->toFrontend());
    });

    expect($response->getContent())->toContain('prefers-color-scheme: dark')
        ->not->toMatch('/<html\s[^>]*class="dark"/');
})->with([
    'no cookie' => [''],
    'a cookie with an appearance the site does not have' => ['sepia'],
]);

it('paints the panel in the appearance its administrator saved, whatever the cookie says', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['appearance' => AppearanceEnum::Light]);

    actingAs($administrator)
        ->withUnencryptedCookie(CookieEnum::Appearance->toFrontend(), AppearanceEnum::Dark->toFrontend())
        ->get(route('admin.dashboard'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('appearance', AppearanceEnum::Light->toFrontend()));
});

it('paints the public site in the appearance of the visitor even to an administrator who saved another one for the panel', function (): void {
    $administrator = User::factory()
        ->admin()
        ->create(['appearance' => AppearanceEnum::Light]);

    actingAs($administrator)
        ->withUnencryptedCookie(CookieEnum::Appearance->toFrontend(), AppearanceEnum::Dark->toFrontend())
        ->get(route('about'))
        ->assertInertia(fn (Assert $page): Assert => $page->where('appearance', AppearanceEnum::Dark->toFrontend()));
});
