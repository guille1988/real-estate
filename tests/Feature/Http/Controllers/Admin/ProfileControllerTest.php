<?php

declare(strict_types=1);

use App\Enums\ImageFormatEnum;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('displays profile page.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->get(route('admin.profile.edit'))
        ->assertOk();
});

it("doesn't update if the password is the same.", function (): void {
    $data = [
        'name' => fake()->name(),
        'current_password' => $password = config()->string('admin.credentials.password'),
        'password' => $password,
        'password_confirmation' => $password,
    ];

    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), $data)
        ->assertSessionHasErrors('password');
});

it('updates profile without thumbnail.', function (array $data): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), $data)
        ->assertRedirectBack();

    $updatedUser = $user->fresh();

    expect($updatedUser->thumbnail)
        ->toBeNull()
        ->and($updatedUser->name)
        ->toBe($data['name']);

    if (isset($data['password'])) {
        expect(Hash::check($data['password'], $updatedUser->password))
            ->toBeTrue();
    }
})->with([
    [
        [
            'name' => fake()->name(),
        ],
        [
            'name' => fake()->name(),
            'current_password' => 'a-password-only-for-tests',
            'password' => $password = fake()->password(10),
            'password_confirmation' => $password,
        ],
    ],
]);

it('updates profile with all thumbnail formats.', function (array $data, ImageFormatEnum $format): void {
    Storage::fake('users');

    Storage::disk('users')
        ->makeDirectory('thumbnails');

    $thumbnail = UploadedFile::fake()
        ->image("avatar.$format->value");

    $data['thumbnail'] = $thumbnail;

    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), $data)
        ->assertRedirectBack();

    $updatedUser = $user->fresh();

    expect($updatedUser->thumbnail)
        ->not->toBeNull()
        ->and($updatedUser->name)
        ->toBe($data['name']);

    if (isset($data['password'])) {
        expect(Hash::check($data['password'], $updatedUser->password))
            ->toBeTrue();
    }

    Storage::disk('users')
        ->assertCount('thumbnails', 1);
})->with([
    [
        [
            'name' => fake()->name(),
        ],
    ],
    [
        [
            'name' => fake()->name(),
            'current_password' => 'a-password-only-for-tests',
            'password' => $password = fake()->password(10),
            'password_confirmation' => $password,
        ],
    ],
])->with(ImageFormatEnum::eachAsArray());

it('replaces the previous thumbnail with the new one, in every format.', function (array $data, ImageFormatEnum $format): void {
    Storage::fake('users');

    Storage::disk('users')
        ->makeDirectory('thumbnails');

    $thumbnail = UploadedFile::fake()
        ->image("avatar.$format->value");

    $data['thumbnail'] = $thumbnail;

    $user = User::factory()
        ->admin()
        ->create(['thumbnail' => $path = 'thumbnails/test.txt']);

    Storage::disk('users')
        ->put($path, 'test');

    $this->actingAs($user->fresh())
        ->patch(route('admin.profile.update'), $data)
        ->assertRedirectBack();

    $updatedUser = $user->fresh();

    expect($updatedUser->thumbnail)
        ->not->toBeNull()
        ->and($updatedUser->name)
        ->toBe($data['name']);

    if (isset($data['password'])) {
        expect(Hash::check($data['password'], $updatedUser->password))
            ->toBeTrue();
    }

    Storage::disk('users')
        ->assertExists($updatedUser->thumbnail)
        ->assertMissing($path);
})->with([
    [
        [
            'name' => fake()->name(),
        ],
    ],
    [
        [
            'name' => fake()->name(),
            'current_password' => 'a-password-only-for-tests',
            'password' => $password = fake()->password(10),
            'password_confirmation' => $password,
        ],
    ],
])->with(ImageFormatEnum::eachAsArray());

it('redirects a guest to the login instead of showing or updating the profile.', function (string $method): void {
    $this->call($method, route('admin.profile.edit'))
        ->assertRedirect(route('admin.login.create'));
})->with(['GET', 'PATCH']);

it('rejects a new password when the current one is missing or wrong.', function (array $currentPassword): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
            ...$currentPassword,
        ])
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('a-password-only-for-tests', $user->fresh()->password))->toBeTrue();
})->with([
    'missing' => [[]],
    'wrong' => [['current_password' => 'not-the-current-password']],
]);

it('changes the password when the current one is right.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'current_password' => 'a-password-only-for-tests',
            'password' => 'a-brand-new-password',
            'password_confirmation' => 'a-brand-new-password',
        ])
        ->assertSessionHasNoErrors();

    expect(Hash::check('a-brand-new-password', $user->fresh()->password))->toBeTrue();
});

it('updates the name without asking for any password.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), ['name' => 'Ada Lovelace'])
        ->assertSessionHasNoErrors();

    expect($user->fresh()->name)->toBe('Ada Lovelace')
        ->and(Hash::check('a-password-only-for-tests', $user->fresh()->password))->toBeTrue();
});

it('signs out a session that was opened before the password changed.', function (): void {
    $user = User::factory()
        ->admin()
        ->create();

    $passwordWhenTheSessionOpened = $user->password;

    $user->update(['password' => 'a-brand-new-password']);

    $this->actingAs($user)
        ->withSession(['password_hash_web' => $passwordWhenTheSessionOpened])
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('admin.login.create'));

    $this->assertGuest();
});

it('rejects a thumbnail wider than six thousand pixels.', function (): void {
    Storage::fake('public');

    $user = User::factory()
        ->admin()
        ->create();

    $this->actingAs($user)
        ->patch(route('admin.profile.update'), [
            'name' => 'Ada Lovelace',
            'thumbnail' => UploadedFile::fake()->image('huge.jpg', 6001, 10),
        ])
        ->assertSessionHasErrors(['thumbnail' => 'The thumbnail must not be larger than 6000 × 6000 pixels.']);

    expect($user->fresh()->thumbnail)->toBeNull();
});
