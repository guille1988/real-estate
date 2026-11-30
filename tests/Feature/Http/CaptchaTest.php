<?php

declare(strict_types=1);

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Models\Amenity;
use App\Models\ContactMessage;
use App\Models\Image;
use App\Models\PricingDetail;
use App\Models\Property;
use App\Models\PropertyMessage;
use App\Models\Subscriber;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

use function Pest\Laravel\post;

it('refuses a form of a guest whose captcha Cloudflare does not confirm, and keeps nothing', function (string $route, array $form, string $model): void {
    throw_unless(is_subclass_of($model, Model::class), "[$model] is not a model.");

    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

    post(route($route), [...$form, 'captcha_token' => 'a-token'])
        ->assertSessionHasErrors(['captcha_token' => __('captcha.failed')]);

    expect($model::query()->count())->toBe(0);
})->with([
    'the newsletter' => ['subscribers', ['email' => 'ada@example.com'], Subscriber::class],
    'the contact form' => [
        'contact.store',
        [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+1 555 0100',
            'inquiry_type' => ContactMessageInquiryTypeEnum::Buy->toFrontend(),
            'source' => ContactMessageSourceEnum::Search->toFrontend(),
            'terms_agreed' => true,
        ],
        ContactMessage::class,
    ],
    'make it happen' => [
        'properties.messages',
        [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+1 555 0100',
            'location' => PropertyLocationEnum::Austin->toFrontend(),
            'property_type' => PropertyTypeEnum::House->toFrontend(),
            'budget' => PropertyMessageBudgetEnum::Under100000->toFrontend(),
            'bedrooms' => 2,
            'bathrooms' => 1,
            'terms_agreed' => true,
        ],
        PropertyMessage::class,
    ],
]);

it('refuses an inquiry whose captcha Cloudflare does not confirm, and keeps nothing', function (): void {
    $property = Property::factory()
        ->has(Image::factory()->default())
        ->has(Amenity::factory())
        ->has(PricingDetail::factory(), 'pricingDetails')
        ->create();

    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => false])]);

    post(route('properties.inquiries', $property), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'terms_agreed' => true,
        'captcha_token' => 'a-token',
    ])->assertSessionHasErrors(['captcha_token' => __('captcha.failed')]);

    expect($property->inquiries()->count())->toBe(0);
});
