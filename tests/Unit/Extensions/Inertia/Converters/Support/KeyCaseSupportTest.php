<?php

declare(strict_types=1);

use App\Extensions\Inertia\Converters\Support\KeyCaseSupport;
use Illuminate\Support\Js;

it('turns every key into camelCase at every level and leaves the values as they are.', function (): void {
    $converted = app(KeyCaseSupport::class)->toCamelKeys([
        'password_rules' => 'minlength: 8;',
        'users' => [
            'current_page' => 1,
            'items' => [
                ['is_admin' => true, 'email' => 'first_admin@example.com'],
            ],
        ],
    ]);

    expect($converted)->toBe([
        'passwordRules' => 'minlength: 8;',
        'users' => [
            'currentPage' => 1,
            'items' => [
                ['isAdmin' => true, 'email' => 'first_admin@example.com'],
            ],
        ],
    ]);
});

it('turns every key into snake_case at every level and leaves the values as they are.', function (): void {
    $converted = app(KeyCaseSupport::class)->toSnakeKeys([
        'passwordConfirmation' => 'secret_word',
        'filters' => ['isAdmin' => true, 'tags' => ['firstTag']],
    ]);

    expect($converted)->toBe([
        'password_confirmation' => 'secret_word',
        'filters' => ['is_admin' => true, 'tags' => ['firstTag']],
    ]);
});

it('keeps an object an object, also when it is empty.', function (): void {
    $converted = app(KeyCaseSupport::class)->toCamelKeys([
        'errors' => (object) ['current_password' => 'The password is incorrect.'],
        'no_errors' => (object) [],
    ]);

    expect(data_get($converted, 'errors'))->toEqual((object) ['currentPassword' => 'The password is incorrect.'])
        ->and(Js::encode(data_get($converted, 'noErrors')))->toBe('{}');
});

it('turns each segment of a prop name that is a path.', function (): void {
    $keyCaseSupport = app(KeyCaseSupport::class);

    expect($keyCaseSupport->toCamelPath('user_rows.next_page'))->toBe('userRows.nextPage')
        ->and($keyCaseSupport->toSnakePath('userRows.nextPage'))->toBe('user_rows.next_page');
});
