<?php

declare(strict_types=1);

use App\Enums\ImageFormatEnum;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\call;

/**
 * The fields the profile form sends to change the password, or none when it stays the same.
 *
 * @return array<string, string>
 */
it('displays profile page', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->get(route('admin.profile.edit'))
        ->assertOk();
});

it("doesn't update if the password is the same", function (): void {
    $data = [
        'name' => fake()->name(),
        'current_password' => $password = config()->string('admin.credentials.password'),
        'password' => $password,
        'password_confirmation' => $password,
    ];

    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), $data)
        ->assertSessionHasErrors('password');
});

it('updates profile without thumbnail', function (array $passwordChange, string $password): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), ['name' => 'Ada Lovelace', ...$passwordChange])
        ->assertRedirectBack();

    $user->refresh();

    expect($user->thumbnail)
        ->toBeNull()
        ->and($user->name)
        ->toBe('Ada Lovelace')
        ->and(Hash::check($password, $user->password))
        ->toBeTrue();
})->with([
    'keeping the password' => [[], 'a-password-only-for-tests'],
    'changing the password' => [
        [
            'current_password' => 'a-password-only-for-tests',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
        ],
        'a-brand-new-password',
    ],
]);

it('updates profile with all thumbnail formats', function (array $passwordChange, string $password, ImageFormatEnum $format): void {
    Storage::fake('users');

    Storage::disk('users')
        ->makeDirectory('thumbnails');

    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'thumbnail' => UploadedFile::fake()->image("avatar.$format->value"),
            ...$passwordChange,
        ])
        ->assertRedirectBack();

    $user->refresh();

    expect($user->thumbnail)
        ->not->toBeNull()
        ->and($user->name)
        ->toBe('Ada Lovelace')
        ->and(Hash::check($password, $user->password))
        ->toBeTrue();

    Storage::disk('users')
        ->assertCount('thumbnails', 1);
})->with([
    'keeping the password' => [[], 'a-password-only-for-tests'],
    'changing the password' => [
        [
            'current_password' => 'a-password-only-for-tests',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
        ],
        'a-brand-new-password',
    ],
])->with(ImageFormatEnum::cases());

it('replaces the previous thumbnail with the new one, in every format', function (array $passwordChange, string $password, ImageFormatEnum $format): void {
    Storage::fake('users');

    Storage::disk('users')
        ->makeDirectory('thumbnails');

    $user = User::factory()
        ->admin()
        ->create(['thumbnail' => $path = 'thumbnails/test.txt']);

    Storage::disk('users')
        ->put($path, 'test');

    actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'thumbnail' => UploadedFile::fake()->image("avatar.$format->value"),
            ...$passwordChange,
        ])
        ->assertRedirectBack();

    $user->refresh();

    expect($user->thumbnail)
        ->toBeString()
        ->not->toBe($path)
        ->and($user->name)
        ->toBe('Ada Lovelace')
        ->and(Hash::check($password, $user->password))
        ->toBeTrue();

    Storage::disk('users')
        ->assertExists((string) $user->thumbnail)
        ->assertMissing($path);
})->with([
    'keeping the password' => [[], 'a-password-only-for-tests'],
    'changing the password' => [
        [
            'current_password' => 'a-password-only-for-tests',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
        ],
        'a-brand-new-password',
    ],
])->with(ImageFormatEnum::cases());

it('redirects a guest to the login instead of showing or updating the profile', function (string $method): void {
    call($method, route('admin.profile.edit'))
        ->assertRedirect(route('admin.login.create'));
})->with(['GET', 'PATCH']);

it('rejects a new password when the current one is missing or wrong', function (array $currentPassword): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
            ...$currentPassword,
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('a-password-only-for-tests', $user->refresh()->password))->toBeTrue();
})->with([
    'missing' => [[]],
    'wrong' => [['current_password' => 'not-the-current-password']],
]);

it('changes the password when the current one is right', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'current_password' => 'a-password-only-for-tests',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
        ])
        ->assertSessionHasNoErrors();

    expect(Hash::check('a-brand-new-password', $user->refresh()->password))->toBeTrue();
});

it('updates the name without asking for any password', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), ['name' => 'Ada Lovelace'])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->name)->toBe('Ada Lovelace')
        ->and(Hash::check('a-password-only-for-tests', $user->refresh()->password))->toBeTrue();
});

it('updates the profile of the signed-in user and of no one else', function (bool $isOtherUserOlder): void {
    $createOtherUser = fn (): User => User::factory()
        ->create(['name' => 'Grace Hopper']);

    $otherUser = $isOtherUserOlder ? $createOtherUser() : null;

    $user = User::factory()
        ->admin()
        ->create();

    $otherUser ??= $createOtherUser();

    actingAs($user)
        ->patch(route('admin.profile.update'), ['name' => 'Ada Lovelace'])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->name)->toBe('Ada Lovelace')
        ->and($otherUser->refresh()->name)->toBe('Grace Hopper');
})->with([
    'the other user signed up before' => [true],
    'the other user signed up after' => [false],
]);

it('signs out a session that was opened before the password changed', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $passwordWhenTheSessionOpened = $user->password;

    $user->update(['password' => 'a-brand-new-password']);

    actingAs($user)
        ->withSession(['password_hash_web' => $passwordWhenTheSessionOpened])
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login.create'));

    assertGuest();
});

it('rejects a thumbnail wider than six thousand pixels', function (): void {
    Storage::fake('public');

    $user = User::factory()
        ->admin()
        ->create();

    actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'thumbnail' => UploadedFile::fake()->image('huge.jpg', 6001, 10),
        ])
        ->assertSessionHasErrors(['thumbnail' => 'The thumbnail must not be larger than 6000 × 6000 pixels.']);

    expect($user->refresh()->thumbnail)->toBeNull();
});
