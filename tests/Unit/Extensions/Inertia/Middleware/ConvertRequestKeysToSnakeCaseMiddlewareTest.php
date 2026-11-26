<?php

declare(strict_types=1);

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

it('turns the camelCase keys the frontend sends into the snake_case the backend validates.', function (): void {
    $this->post(route('contact.store'), [
        'firstName' => 'Ada',
        'lastName' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+1 555 0100',
        'inquiryType' => ContactMessageInquiryTypeEnum::Buy->toFrontend(),
        'source' => ContactMessageSourceEnum::Search->toFrontend(),
        'termsAgreed' => true,
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas(ContactMessage::class, [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
    ]);
});

it('finds the props a partial reload names in camelCase.', function (): void {
    $version = data_get($this->get(route('contact.index'))->viewData('page'), 'version');

    $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
        'X-Inertia-Partial-Component' => PageEnum::Contact->value,
        'X-Inertia-Partial-Data' => 'officeLocations',
    ])
        ->get(route('contact.index'))
        ->assertOk()
        ->assertJsonStructure(['props' => ['officeLocations']])
        ->assertJsonMissingPath('props.inquiryTypes');
});

it('leaves out the props a partial reload excludes by their camelCase name.', function (): void {
    $version = data_get($this->get(route('contact.index'))->viewData('page'), 'version');

    $this->withHeaders([
        'X-Inertia' => 'true',
        'X-Inertia-Version' => $version,
        'X-Inertia-Partial-Component' => PageEnum::Contact->value,
        'X-Inertia-Partial-Except' => 'officeLocations',
    ])
        ->get(route('contact.index'))
        ->assertOk()
        ->assertJsonStructure(['props' => ['inquiryTypes']])
        ->assertJsonMissingPath('props.officeLocations');
});

it('leaves the keys as sent when the route is not handled by a controller of the application.', function (): void {
    Route::middleware('web')
        ->post('keys-as-sent', fn (Request $request): JsonResponse => response()->json($request->toArray()));

    $this->post('keys-as-sent', ['firstName' => 'Ada'])
        ->assertOk()
        ->assertExactJson(['firstName' => 'Ada']);
});
