<?php

declare(strict_types=1);

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Models\ContactMessage;
use App\Models\OfficeLocation;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('renders contact page', function (): void {
    OfficeLocation::factory($officeLocationsCount = 4)
        ->create();

    $contactPageResponse = [
        'office_locations' => $officeLocationsCount,
        'inquiry_types' => ContactMessageInquiryTypeEnum::toResponse()->count(),
        'sources' => ContactMessageSourceEnum::toResponse()->count(),
    ];

    get(route('contact.index'))
        ->assertInertia(function (Assert $page) use ($contactPageResponse): void {
            $component = $page->component(PageEnum::Contact->value);

            foreach ($contactPageResponse as $key => $count) {
                $prop = str($key)
                    ->camel()
                    ->toString();

                $component->has($prop, $count);
            }
        });
});

it('stores a contact message with every inquiry type and source', function (string $field, ContactMessageInquiryTypeEnum|ContactMessageSourceEnum $case): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $data = [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()
            ->unique()
            ->safeEmail(),
        'phone' => fake()->phoneNumber(),
        'inquiry_type' => collect(ContactMessageInquiryTypeEnum::cases())
            ->random()
            ->toFrontend(),
        'source' => collect(ContactMessageSourceEnum::cases())
            ->random()
            ->toFrontend(),
        'message' => fake()->realText(),
        'terms_agreed' => true,
        'captcha_token' => 'a-token',
        $field => $case->toFrontend(),
    ];

    post(route('contact.store'), $data)
        ->assertRedirect();

    assertDatabaseHas(ContactMessage::class, [$field => $case->value]);
})->with(fn (): array => [
    ...array_map(function (ContactMessageInquiryTypeEnum $case): array {
        return ['inquiry_type', $case];
    }, ContactMessageInquiryTypeEnum::cases()),
    ...array_map(fn (ContactMessageSourceEnum $case): array => ['source', $case], ContactMessageSourceEnum::cases()),
]);

it('rejects an email longer than two hundred characters', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    $email = str('a')
        ->repeat(189)
        ->append('@example.com')
        ->toString();

    post(route('contact.store'), [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => $email,
        'phone' => '+1 555 0100',
        'inquiry_type' => ContactMessageInquiryTypeEnum::Buy->toFrontend(),
        'source' => ContactMessageSourceEnum::Search->toFrontend(),
        'terms_agreed' => true,
        'captcha_token' => 'a-token',
    ])->assertSessionHasErrors('email');

    expect(ContactMessage::query()->count())->toBe(0);
});

it('refuses a message whose terms are not accepted', function (): void {
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => true])]);

    post(route('contact.store'), [
        'first_name' => fake()->firstName(),
        'last_name' => fake()->lastName(),
        'email' => fake()->safeEmail(),
        'phone' => fake()->phoneNumber(),
        'inquiry_type' => ContactMessageInquiryTypeEnum::Buy->toFrontend(),
        'source' => ContactMessageSourceEnum::Search->toFrontend(),
        'message' => fake()->realText(),
        'terms_agreed' => false,
        'captcha_token' => 'a-token',
    ])
        ->assertSessionHasErrors('terms_agreed');

    expect(ContactMessage::query()->count())
        ->toBe(0);
});
