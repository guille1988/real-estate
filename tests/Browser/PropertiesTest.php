<?php

declare(strict_types=1);

use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\Image;
use App\Models\Property;
use App\Models\PropertyMessage;
use Illuminate\Support\Facades\Http;

it('finds the properties whose title has the searched text, and shows them all again once the filters are cleared', function (): void {
    Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'Sunny house by the lake']);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'Downtown loft']);

    visit(route('properties.index'))
        ->assertSee('Sunny house by the lake')
        ->assertSee('Downtown loft')
        ->type('input[placeholder="Search For A Property"]', 'lake')
        ->press(__('properties.search.submit'))
        ->assertSee(__('properties.search.applied'))
        ->assertSee('Sunny house by the lake')
        ->assertDontSee('Downtown loft')
        ->click('button[aria-label="'.__('properties.search.clear').'"]')
        ->assertSee(__('properties.search.cleared'))
        ->assertSee('Downtown loft')
        ->assertNoJavaScriptErrors();
});

it('shows only the properties of the location the visitor picks', function (): void {
    Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'A house in New York', 'location' => PropertyLocationEnum::NewYork]);

    Property::factory()
        ->has(Image::factory()->default())
        ->create(['title' => 'A house in Miami', 'location' => PropertyLocationEnum::Miami]);

    visit(route('properties.index'))
        ->click(__('properties.filters.location'))
        ->click(PropertyLocationEnum::NewYork->title())
        ->press(__('properties.search.submit'))
        ->assertSee(__('properties.search.applied'))
        ->assertSee('A house in New York')
        ->assertDontSee('A house in Miami')
        ->assertNoJavaScriptErrors();
});

it('lets a visitor ask for the property they are looking for', function (): void {
    Property::factory()
        ->has(Image::factory()->default())
        ->create(['bedrooms' => 3, 'bathrooms' => 2]);

    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $page = visit(route('properties.index'))
        ->type('#make-it-happen #firstName', 'Ada')
        ->type('#make-it-happen #lastName', 'Lovelace')
        ->type('#make-it-happen #email', 'ada@example.com')
        ->type('#make-it-happen #phone', '1234567890')
        ->select('#location', PropertyLocationEnum::Miami->toFrontend())
        ->select('#propertyType', PropertyTypeEnum::House->toFrontend())
        ->select('#bathroomCount', '2')
        ->select('#bedroomCount', '3')
        ->select('#budget', PropertyMessageBudgetEnum::Between250000And500000->toFrontend())
        ->type('#make-it-happen #message', 'A house near the beach.')
        ->check('#make-it-happen #terms');

    // The widget hands over its token a moment after it appears.
    $page->script(<<<'JS'
        new Promise((resolve, reject) => {
            const giveUp = setTimeout(() => reject(new Error('The captcha widget never handed over a token.')), 15000);
            const waitForToken = () => document.querySelector('#make-it-happen [name="captchaToken"]').value !== ''
                ? resolve(clearTimeout(giveUp))
                : requestAnimationFrame(waitForToken);

            waitForToken();
        })
        JS);

    $page->press('#make-it-happen button[type="submit"]')
        ->assertSee(__('contact.form.sent'))
        ->assertNoJavaScriptErrors();

    $message = PropertyMessage::query()->sole();

    expect($message->email)->toBe('ada@example.com')
        ->and($message->location)->toBe(PropertyLocationEnum::Miami)
        ->and($message->budget)->toBe(PropertyMessageBudgetEnum::Between250000And500000)
        ->and($message->bedrooms)->toBe(3);
});
