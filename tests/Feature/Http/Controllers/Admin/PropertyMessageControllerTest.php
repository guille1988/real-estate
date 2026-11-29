<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\PropertyLocationEnum;
use App\Enums\PropertyMessageBudgetEnum;
use App\Enums\PropertyTypeEnum;
use App\Enums\SortDirectionEnum;
use App\Models\PropertyMessage;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows the property messages with the property types.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages')
                ->has('propertyTypes');
        });
});

it('shows the requested page of property messages.', function (): void {
    $perPage = 9;

    $user = User::factory()
        ->admin()
        ->create();

    PropertyMessage::factory($perPage + 1)
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 1);
        });
});

it('validates page query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['page' => 'abc']))
        ->assertSessionHasErrors('page');
});

it('shows only the property messages whose first name, last name or email has the searched text.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PropertyMessage::factory()
        ->create(['first_name' => 'AdminTest Alpha']);

    PropertyMessage::factory()
        ->create(['last_name' => 'AdminTest Beta']);

    PropertyMessage::factory()
        ->create(['email' => 'admintest@example.com']);

    PropertyMessage::factory()
        ->create(['first_name' => 'Gamma']);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 3);
        });
});

it('takes a wildcard of LIKE in the searched text as the character itself.', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = PropertyMessage::factory()
        ->create(['first_name' => 'Ann 100%_real', 'email' => 'ann@example.com']);

    PropertyMessage::factory()
        ->create(['first_name' => 'Gamma', 'email' => 'gamma@example.com']);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 1)
                ->where('propertyMessages.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('filters by read flag true.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $read = PropertyMessage::factory()
        ->create(['read_at' => $readAt = now()]);

    PropertyMessage::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['read' => true]))
        ->assertInertia(function (Assert $page) use ($read, $readAt): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 1)
                ->where('propertyMessages.data.0.uuid', $read->uuid)
                ->where('propertyMessages.data.0.readAt', $readAt->toDateTimeString());
        });
});

it('filters by read flag false.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    PropertyMessage::factory()
        ->create(['read_at' => now()]);

    $unread = PropertyMessage::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['read' => false]))
        ->assertInertia(function (Assert $page) use ($unread): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 1)
                ->where('propertyMessages.data.0.uuid', $unread->uuid)
                ->where('propertyMessages.data.0.readAt', null);
        });
});

it('filters by property type query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $apt = PropertyMessage::factory()
        ->create(['property_type' => PropertyTypeEnum::Apartment]);

    PropertyMessage::factory()
        ->create(['property_type' => PropertyTypeEnum::House]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['property_type' => PropertyTypeEnum::Apartment->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($apt): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 1)
                ->where('propertyMessages.data.0.uuid', $apt->uuid);
        });
});

it('validates property type query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['property_type' => 'castle']))
        ->assertSessionHasErrors('property_type');
});

it('orders by default id asc when sort is not provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = PropertyMessage::factory()
        ->create(['first_name' => 'Zeta']);

    $second = PropertyMessage::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index'))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 2)
                ->where('propertyMessages.data.0.uuid', $first->uuid)
                ->where('propertyMessages.data.1.uuid', $second->uuid);
        });
});

it('orders by id desc when direction is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = PropertyMessage::factory()
        ->create(['first_name' => 'Zeta']);

    $second = PropertyMessage::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 2)
                ->where('propertyMessages.data.0.uuid', $second->uuid)
                ->where('propertyMessages.data.1.uuid', $first->uuid);
        });
});

it('validates direction query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['direction' => 'down']))
        ->assertSessionHasErrors('direction');
});

it('validates sort query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['sort' => 'id']))
        ->assertSessionHasErrors('sort');
});

it('orders by firstName asc when sort is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = PropertyMessage::factory()
        ->create(['first_name' => 'Zeta']);

    $alpha = PropertyMessage::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['sort' => 'firstName']))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 2)
                ->where('propertyMessages.data.0.uuid', $alpha->uuid)
                ->where('propertyMessages.data.1.uuid', $zeta->uuid);
        });
});

it('orders by lastName desc when sort and direction are provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = PropertyMessage::factory()
        ->create(['last_name' => 'Zeta']);

    $alpha = PropertyMessage::factory()
        ->create(['last_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', [
            'sort' => 'lastName',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 2)
                ->where('propertyMessages.data.0.uuid', $zeta->uuid)
                ->where('propertyMessages.data.1.uuid', $alpha->uuid);
        });
});

it('orders by numeric fields.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $highBedrooms = PropertyMessage::factory()
        ->create(['bedrooms' => 3]);

    $lowBedrooms = PropertyMessage::factory()
        ->create(['bedrooms' => 1]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['sort' => 'bedrooms']))
        ->assertInertia(function (Assert $page) use ($lowBedrooms, $highBedrooms): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->where('propertyMessages.data.0.uuid', $lowBedrooms->uuid)
                ->where('propertyMessages.data.1.uuid', $highBedrooms->uuid);
        });
});

it('orders by enum fields.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $villa = PropertyMessage::factory()
        ->create(['property_type' => PropertyTypeEnum::Villa]);

    $apartment = PropertyMessage::factory()
        ->create(['property_type' => PropertyTypeEnum::Apartment]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', [
            'sort' => 'propertyType',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))->assertInertia(function (Assert $page) use ($villa, $apartment): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->where('propertyMessages.data.0.uuid', $villa->uuid)
                ->where('propertyMessages.data.1.uuid', $apartment->uuid);
        });
});

it('filters by budget query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $low = PropertyMessage::factory()
        ->create(['budget' => PropertyMessageBudgetEnum::Under100000]);

    PropertyMessage::factory()
        ->create(['budget' => PropertyMessageBudgetEnum::MoreThan1000000]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['budget' => PropertyMessageBudgetEnum::Under100000->value]))
        ->assertInertia(function (Assert $page) use ($low): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 1)
                ->where('propertyMessages.data.0.uuid', $low->uuid);
        });
});

it('validates budget query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index', ['budget' => '1-2-3']))
        ->assertSessionHasErrors('budget');
});

it('includes property types with all enum values.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyTypes', count(PropertyTypeEnum::cases()));
        });
});

it('returns empty dataset when no records exist.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.property-messages.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertyMessagesIndex->value)
                ->has('propertyMessages.data', 0);
        });
});

it('shows a property message.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $propertyMessage = PropertyMessage::factory()
        ->unread()
        ->create(['location' => PropertyLocationEnum::NewYork]);

    $this->actingAs($user)
        ->get(route('admin.property-messages.show', $propertyMessage->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminPropertyMessagesShow->value)
                ->where('propertyMessage.location', 'New York');
        });

    expect($propertyMessage->refresh()->read_at)
        ->not()
        ->toBeNull();
});

it('deletes a property message.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $propertyMessage = PropertyMessage::factory()
        ->create();

    $this->actingAs($user)
        ->delete(route('admin.property-messages.destroy', $propertyMessage->uuid))
        ->assertRedirectBack();

    $this->assertModelMissing($propertyMessage);
});

it('bulks delete property messages.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $propertyMessages = PropertyMessage::factory(2)
        ->create();

    $this->actingAs($user)
        ->post(
            route('admin.property-messages.bulk-delete'),
            ['uuids' => $propertyMessages->pluck('uuid')->all()],
        )->assertRedirectBack();

    $propertyMessages->each(function (PropertyMessage $propertyMessage): void {
        $this->assertModelMissing($propertyMessage);
    });
});

it('keeps the cache of the site when an unread property message is opened, and marks it as read.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $propertyMessage = PropertyMessage::factory()
        ->create(['read_at' => null]);

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->get(route('admin.property-messages.show', $propertyMessage->uuid))
        ->assertOk();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and($propertyMessage->refresh()->read_at)->not->toBeNull();
});

it('keeps the cache of the site when a property message is deleted.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $propertyMessage = PropertyMessage::factory()
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->delete(route('admin.property-messages.destroy', $propertyMessage->uuid))
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(PropertyMessage::query()->count())->toBe(0);
});

it('keeps the cache of the site when several property messages are deleted at once.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $propertyMessages = PropertyMessage::factory(2)
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->post(route('admin.property-messages.bulk-delete'), ['uuids' => $propertyMessages->pluck('uuid')->all()])
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(PropertyMessage::query()->count())->toBe(0);
});
