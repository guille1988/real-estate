<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Inquiry;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows the inquiries.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries');
        });
});

it('shows the requested page of inquiries.', function (): void {
    $perPage = 9;

    $user = User::factory()
        ->admin()
        ->create();

    Inquiry::factory($perPage + 1)->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 1);
        });
});

it('validates page query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['page' => 'abc']))
        ->assertSessionHasErrors('page');
});

it('shows only the inquiries whose first name, last name, email or phone has the searched text.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Inquiry::factory()
        ->create(['first_name' => 'AdminTest Alpha']);

    Inquiry::factory()
        ->create(['last_name' => 'AdminTest Beta']);

    Inquiry::factory()
        ->create(['email' => 'admintest@example.com']);

    Inquiry::factory()
        ->create(['phone' => '1234567890-AdminTest']);

    Inquiry::factory()
        ->create(['first_name' => 'Gamma']);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['search' => 'AdminTest']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 4);
        });
});

it('takes a wildcard of LIKE in the searched text as the character itself.', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = Inquiry::factory()
        ->create(['first_name' => 'Ann 100%_real', 'email' => 'ann@example.com']);

    Inquiry::factory()
        ->create(['first_name' => 'Gamma', 'email' => 'gamma@example.com']);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 1)
                ->where('inquiries.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('filters by read flag true.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $read = Inquiry::factory()
        ->create(['read_at' => $readAt = now()]);

    Inquiry::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['read' => true]))
        ->assertInertia(function (Assert $page) use ($read, $readAt): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 1)
                ->where('inquiries.data.0.uuid', $read->uuid)
                ->where('inquiries.data.0.readAt', $readAt->toDateTimeString());
        });
});

it('filters by read flag false.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Inquiry::factory()
        ->create(['read_at' => now()]);

    $unread = Inquiry::factory()
        ->create(['read_at' => null]);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['read' => false]))
        ->assertInertia(function (Assert $page) use ($unread): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 1)
                ->where('inquiries.data.0.uuid', $unread->uuid)
                ->where('inquiries.data.0.readAt', null);
        });
});

it('orders by default id asc when sort is not provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Inquiry::factory()
        ->create(['first_name' => 'Zeta']);

    $second = Inquiry::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index'))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 2)
                ->where('inquiries.data.0.uuid', $first->uuid)
                ->where('inquiries.data.1.uuid', $second->uuid);
        });
});

it('orders by id desc when direction is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Inquiry::factory()
        ->create(['first_name' => 'Zeta']);

    $second = Inquiry::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 2)
                ->where('inquiries.data.0.uuid', $second->uuid)
                ->where('inquiries.data.1.uuid', $first->uuid);
        });
});

it('validates direction query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['direction' => 'down']))
        ->assertSessionHasErrors('direction');
});

it('validates sort query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['sort' => 'id']))
        ->assertSessionHasErrors('sort');
});

it('orders by firstName asc when sort is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = Inquiry::factory()
        ->create(['first_name' => 'Zeta']);

    $alpha = Inquiry::factory()
        ->create(['first_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', ['sort' => 'firstName']))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 2)
                ->where('inquiries.data.0.uuid', $alpha->uuid)
                ->where('inquiries.data.1.uuid', $zeta->uuid);
        });
});

it('orders by lastName desc when sort and direction are provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = Inquiry::factory()
        ->create(['last_name' => 'Zeta']);

    $alpha = Inquiry::factory()
        ->create(['last_name' => 'Alpha']);

    $this->actingAs($user)
        ->get(route('admin.inquiries.index', [
            'sort' => 'lastName',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 2)
                ->where('inquiries.data.0.uuid', $zeta->uuid)
                ->where('inquiries.data.1.uuid', $alpha->uuid);
        });
});

it('returns empty dataset when no records exist.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminInquiriesIndex->value)
                ->has('inquiries.data', 0);
        });
});

it('shows an inquiry.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $inquiry = Inquiry::factory()
        ->unread()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.inquiries.show', $inquiry->uuid))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminInquiriesShow->value)
                ->has('inquiry');
        });

    expect($inquiry->refresh()->read_at)
        ->not()
        ->toBeNull();
});

it('deletes an inquiry.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $inquiry = Inquiry::factory()
        ->create();

    $this->actingAs($user)
        ->delete(route('admin.inquiries.destroy', $inquiry->uuid))
        ->assertRedirectBack();

    $this->assertModelMissing($inquiry);
});

it('bulks delete inquiries.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $inquiries = Inquiry::factory(2)
        ->create();

    $this->actingAs($user)
        ->post(
            route('admin.inquiries.bulk-delete'),
            ['uuids' => $inquiries->pluck('uuid')->all()],
        )->assertRedirectBack();

    $inquiries->each(function (Inquiry $inquiry): void {
        $this->assertModelMissing($inquiry);
    });
});

it('keeps the cache of the site when an unread inquiry is opened, and marks it as read.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $inquiry = Inquiry::factory()
        ->create(['read_at' => null]);

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->get(route('admin.inquiries.show', $inquiry->uuid))
        ->assertOk();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and($inquiry->refresh()->read_at)->not->toBeNull();
});

it('keeps the cache of the site when a inquiry is deleted.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $inquiry = Inquiry::factory()
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->delete(route('admin.inquiries.destroy', $inquiry->uuid))
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(Inquiry::query()->count())->toBe(0);
});

it('keeps the cache of the site when several inquiries are deleted at once.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $inquirys = Inquiry::factory(2)
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->post(route('admin.inquiries.bulk-delete'), ['uuids' => $inquirys->pluck('uuid')->all()])
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(Inquiry::query()->count())->toBe(0);
});
