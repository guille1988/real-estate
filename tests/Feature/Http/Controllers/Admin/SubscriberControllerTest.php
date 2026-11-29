<?php

declare(strict_types=1);

use App\Enums\PageEnum;
use App\Enums\SortDirectionEnum;
use App\Models\Subscriber;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('shows the subscribers.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.subscribers.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers');
        });
});

it('shows the requested page of subscribers.', function (): void {
    $perPage = 10;

    $user = User::factory()
        ->admin()
        ->create();

    Subscriber::factory($perPage + 1)
        ->create();

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['page' => 2]))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 1);
        });
});

it('validates page query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['page' => 'abc']))
        ->assertSessionHasErrors('page');
});

it('shows only the subscribers whose email has the searched text.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    Subscriber::factory()
        ->create(['email' => 'admin-test.alpha@example.com']);

    Subscriber::factory()
        ->create(['email' => 'admin-test.beta@example.com']);

    Subscriber::factory()
        ->create(['email' => 'other@example.com']);

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['search' => 'admin-test']))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 2);
        });
});

it('takes a wildcard of LIKE in the searched email as the character itself.', function (string $wildcard): void {
    $user = User::factory()
        ->admin()
        ->create();

    $withWildcard = Subscriber::factory()
        ->create(['email' => 'ann%_real@example.com']);

    Subscriber::factory()
        ->create(['email' => 'other@example.com']);

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['search' => $wildcard]))
        ->assertInertia(function (Assert $page) use ($withWildcard): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 1)
                ->where('subscribers.data.0.uuid', $withWildcard->uuid);
        });
})->with('likeWildcards');

it('orders by default id asc when sort is not provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Subscriber::factory()
        ->create(['email' => 'zeta@example.com']);

    $second = Subscriber::factory()
        ->create(['email' => 'alpha@example.com']);

    $this->actingAs($user)
        ->get(route('admin.subscribers.index'))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 2)
                ->where('subscribers.data.0.uuid', $first->uuid)
                ->where('subscribers.data.1.uuid', $second->uuid);
        });
});

it('orders by id desc when direction is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $first = Subscriber::factory()
        ->create(['email' => 'zeta@example.com']);

    $second = Subscriber::factory()
        ->create(['email' => 'alpha@example.com']);

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['direction' => SortDirectionEnum::Desc->toFrontend()]))
        ->assertInertia(function (Assert $page) use ($first, $second): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 2)
                ->where('subscribers.data.0.uuid', $second->uuid)
                ->where('subscribers.data.1.uuid', $first->uuid);
        });
});

it('validates direction query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['direction' => 'down']))
        ->assertSessionHasErrors('direction');
});

it('validates sort query string.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['sort' => 'id']))
        ->assertSessionHasErrors('sort');
});

it('orders by email asc when sort is provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = Subscriber::factory()
        ->create(['email' => 'zeta@example.com']);

    $alpha = Subscriber::factory()
        ->create(['email' => 'alpha@example.com']);

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', ['sort' => 'email']))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 2)
                ->where('subscribers.data.0.uuid', $alpha->uuid)
                ->where('subscribers.data.1.uuid', $zeta->uuid);
        });
});

it('orders by email desc when sort and direction are provided.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $zeta = Subscriber::factory()
        ->create(['email' => 'zeta@example.com']);

    $alpha = Subscriber::factory()
        ->create(['email' => 'alpha@example.com']);

    $this->actingAs($user)
        ->get(route('admin.subscribers.index', [
            'sort' => 'email',
            'direction' => SortDirectionEnum::Desc->toFrontend(),
        ]))
        ->assertInertia(function (Assert $page) use ($alpha, $zeta): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 2)
                ->where('subscribers.data.0.uuid', $zeta->uuid)
                ->where('subscribers.data.1.uuid', $alpha->uuid);
        });
});

it('returns empty dataset when no records exist.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.subscribers.index'))
        ->assertInertia(function (Assert $page): void {
            $page->component(PageEnum::AdminSubscribersIndex->value)
                ->has('subscribers.data', 0);
        });
});

it('deletes a subscriber.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $subscriber = Subscriber::factory()
        ->create();

    $this->actingAs($user)
        ->delete(route('admin.subscribers.destroy', $subscriber->uuid))
        ->assertRedirectBack();

    $this->assertModelMissing($subscriber);
});

it('bulks delete subscribers.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $subscribers = Subscriber::factory(2)
        ->create();

    $this->actingAs($user)
        ->post(
            route('admin.subscribers.bulk-delete'),
            ['uuids' => $subscribers->pluck('uuid')->all()],
        )->assertRedirectBack();

    $subscribers->each(function (Subscriber $subscriber): void {
        $this->assertModelMissing($subscriber);
    });
});

it('keeps the cache of the site when a subscriber is deleted.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $subscriber = Subscriber::factory()
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->delete(route('admin.subscribers.destroy', $subscriber->uuid))
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(Subscriber::query()->count())->toBe(0);
});

it('keeps the cache of the site when several subscribers are deleted at once.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $subscribers = Subscriber::factory(2)
        ->create();

    cache()->put('faq', 'the questions the public site has cached');

    $this->actingAs($user)
        ->post(route('admin.subscribers.bulk-delete'), ['uuids' => $subscribers->pluck('uuid')->all()])
        ->assertRedirect();

    expect(cache()->get('faq'))->toBe('the questions the public site has cached')
        ->and(Subscriber::query()->count())->toBe(0);
});
