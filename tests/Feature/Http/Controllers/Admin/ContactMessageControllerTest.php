<?php

declare(strict_types=1);

use App\Enums\ContactMessageInquiryTypeEnum;
use App\Enums\ContactMessageSourceEnum;
use App\Enums\PageEnum;
use App\Enums\SortDirectionEnum;
use App\Models\ContactMessage;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows the contact messages with the inquiry types and the sources.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages')
                ->has('inquiryTypes')
                ->has('sources');
        });
});

it('shows the requested page of contact messages.', function (): void {
    $perPage = 9;

    $user = User::factory()
        ->admin()
        ->create();

    ContactMessage::factory($perPage + 1)
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 1);
        });
});

it('validates page query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['page' => 'abc']))
        ->assertSessionHasErrors('page');
});

it('shows only the contact messages whose first name, last name, email or phone has the searched text.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    ContactMessage::factory()
        ->create(['first_name' => 'AdminTest Alpha']);

    ContactMessage::factory()
        ->create(['last_name' => 'AdminTest Beta']);

    ContactMessage::factory()
        ->create(['email' => 'admintest@example.com']);

    ContactMessage::factory()
        ->create(['phone' => '1234567890-test']);

    ContactMessage::factory()
        ->create(['first_name' => 'Gamma']);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['search' => 'test']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 4);
        });
});

it('takes a wildcard of LIKE in the searched text as the character itself.', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = ContactMessage::factory()
        ->create(['first_name' => 'Ann 100%_real', 'email' => 'ann@example.com']);

    ContactMessage::factory()
        ->create(['first_name' => 'Gamma', 'email' => 'gamma@example.com']);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 1)
                ->where('contactMessages.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('filters by read flag true.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $read = ContactMessage::factory()
        ->create(['read_at' => $readAt = now()]);

    ContactMessage::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['read' => true]))
        ->assertInertia(function (Assert $page) use ($read, $readAt): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 1)
                ->where('contactMessages.data.0.uuid', $read->uuid)
                ->where('contactMessages.data.0.readAt', $readAt->toDateTimeString());
        });
});

it('filters by read flag false.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    ContactMessage::factory()
        ->create(['read_at' => now()]);

    $unread = ContactMessage::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['read' => false]))
        ->assertInertia(function (Assert $page) use ($unread): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 1)
                ->where('contactMessages.data.0.uuid', $unread->uuid)
                ->where('contactMessages.data.0.readAt', null);
        });
});

it('filters by inquiry type.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $buy = ContactMessage::factory()
        ->create(['inquiry_type' => ContactMessageInquiryTypeEnum::Buy]);

    ContactMessage::factory()
        ->create(['inquiry_type' => ContactMessageInquiryTypeEnum::Rent]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['inquiryType' => ContactMessageInquiryTypeEnum::Buy->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($buy): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 1)
                ->where('contactMessages.data.0.uuid', $buy->uuid);
        });
});

it('filters by source.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $search = ContactMessage::factory()
        ->create(['source' => ContactMessageSourceEnum::Search]);

    ContactMessage::factory()
        ->create(['source' => ContactMessageSourceEnum::Social]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['source' => ContactMessageSourceEnum::Search->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($search): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 1)
                ->where('contactMessages.data.0.uuid', $search->uuid);
        });
});

it('orders by default id asc when sort is not provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = ContactMessage::factory()
        ->create(['first_name' => 'Zeta']);

    $second = ContactMessage::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index'))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 2)
                ->where('contactMessages.data.0.uuid', $first->uuid)
                ->where('contactMessages.data.1.uuid', $second->uuid);
        });
});

it('orders by firstName asc when sort is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = ContactMessage::factory()
        ->create(['first_name' => 'Zeta']);

    $alpha = ContactMessage::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['sort' => 'firstName']))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 2)
                ->where('contactMessages.data.0.uuid', $alpha->uuid)
                ->where('contactMessages.data.1.uuid', $zeta->uuid);
        });
});

it('orders by lastName desc when sort and direction are provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = ContactMessage::factory()
        ->create(['last_name' => 'Zeta']);

    $alpha = ContactMessage::factory()
        ->create(['last_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', [
            'sort' => 'lastName',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 2)
                ->where('contactMessages.data.0.uuid', $zeta->uuid)
                ->where('contactMessages.data.1.uuid', $alpha->uuid);
        });
});

it('orders by enum fields inquiry type.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $rent = ContactMessage::factory()
        ->create(['inquiry_type' => ContactMessageInquiryTypeEnum::Rent]);

    $buy = ContactMessage::factory()
        ->create(['inquiry_type' => ContactMessageInquiryTypeEnum::Buy]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', [
            'sort' => 'inquiryType',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($buy, $rent): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->where('contactMessages.data.0.uuid', $rent->uuid)
                ->where('contactMessages.data.1.uuid', $buy->uuid);
        });
});

it('orders by enum fields by source.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $social = ContactMessage::factory()
        ->create(['source' => ContactMessageSourceEnum::Social]);

    $search = ContactMessage::factory()
        ->create(['source' => ContactMessageSourceEnum::Search]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', [
            'sort' => 'source',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($search, $social): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->where('contactMessages.data.0.uuid', $social->uuid)
                ->where('contactMessages.data.1.uuid', $search->uuid);
        });
});

it('validates direction query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['direction' => 'down']))
        ->assertSessionHasErrors('direction');
});

it('validates sort query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index', ['sort' => 'id']))
        ->assertSessionHasErrors('sort');
});

it('includes inquiry types and sources with all enum values.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('inquiryTypes', count(ContactMessageInquiryTypeEnum::cases()))
                ->has('sources', count(ContactMessageSourceEnum::cases()));
        });
});

it('returns empty dataset when no records exist.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.contact-messages.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminContactMessagesIndex->value)
                ->has('contactMessages.data', 0);
        });
});

it('shows a contact message.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $contactMessage = ContactMessage::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.contact-messages.show', $contactMessage->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminContactMessagesShow->value)
                ->has('contactMessage');
        });

    expect($contactMessage->refresh()->read_at)
        ->not()
        ->toBeNull();
});

it('deletes a contact message.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $contactMessage = ContactMessage::factory()
        ->create();

    $this->actingAs($user)
        ->delete(route('admin.contact-messages.destroy', $contactMessage->uuid))
        ->assertRedirectBack();

    $this->assertModelMissing($contactMessage);
});

it('bulks delete contact messages.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $contactMessages = ContactMessage::factory(2)
        ->create();

    $this->actingAs($user)
        ->post(
            route('admin.contact-messages.bulk-delete'),
            ['uuids' => $contactMessages->pluck('uuid')->all()],
        )->assertRedirectBack();

    $contactMessages->each(function (ContactMessage $contactMessage): void {
        $this->assertModelMissing($contactMessage);
    });
});

it('keeps the cache of the site when an unread contact message is opened, and marks it as read.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $contactMessage = ContactMessage::factory()
        ->create(['read_at' => null]);

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->get(route('admin.contact-messages.show', $contactMessage->uuid))
        ->assertOk();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and($contactMessage->refresh()->read_at)->not->toBeNull();
});

it('keeps the cache of the site when a contact message is deleted.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $contactMessage = ContactMessage::factory()
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->delete(route('admin.contact-messages.destroy', $contactMessage->uuid))
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(ContactMessage::query()->count())->toBe(0);
});

it('keeps the cache of the site when several contact messages are deleted at once.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $contactMessages = ContactMessage::factory(2)
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->post(route('admin.contact-messages.bulk-delete'), ['uuids' => $contactMessages->pluck('uuid')->all()])
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(ContactMessage::query()->count())->toBe(0);
});
